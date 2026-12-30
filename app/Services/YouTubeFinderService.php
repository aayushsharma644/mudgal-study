<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/* START: YouTubeFinderService - Official YouTube Data API v3 search + trusted channel & duration scoring */
class YouTubeFinderService
{
    /** @var list<string> */
    private const TRUSTED_CHANNELS = [
        'nptel',
        'gate smashers',
        'neso academy',
        'abdul bari',
        'jenny\'s lectures',
        'knowledge gate',
        'geeksforgeeks',
        'freecodecamp',
        'codewithharry',
        'chai aur code',
        'traversy media',
        'the net ninja',
        'physics wallah',
        'khan academy',
        'mit opencourseware',
        'unacademy',
        'study iq',
        'drishti ias',
    ];

    public function isConfigured(): bool
    {
        return trim((string) config('services.youtube.api_key', '')) !== '';
    }

    /**
     * Find and rank the best educational YouTube videos for a syllabus topic.
     *
     * @return list<array<string, mixed>>
     */
    public function findBestVideos(string $topic, string $courseTitle = '', int $maxResults = 5): array
    {
        $apiKey = trim((string) config('services.youtube.api_key', ''));
        if ($apiKey === '') {
            throw new RuntimeException('YouTube Data API key is not configured yet. Add YOUTUBE_API_KEY to your .env file.');
        }

        $query = trim($topic . ($courseTitle !== '' ? ' ' . $courseTitle : '') . ' lecture');
        $verifyOption = $this->resolveCaBundle();

        $searchHttp = Http::timeout(12);
        if ($verifyOption) {
            $searchHttp = $searchHttp->withOptions(['verify' => $verifyOption]);
        }

        $searchRes = $searchHttp->get('https://www.googleapis.com/youtube/v3/search', [
            'part' => 'snippet',
            'type' => 'video',
            'videoEmbeddable' => 'true',
            'safeSearch' => 'strict',
            'relevanceLanguage' => 'en',
            'maxResults' => min(10, max($maxResults, 6)),
            'q' => $query,
            'key' => $apiKey,
        ]);

        if (! $searchRes->successful()) {
            $errMsg = $searchRes->json('error.message') ?? ('HTTP ' . $searchRes->status());
            throw new RuntimeException('YouTube API error: ' . $errMsg);
        }

        $items = $searchRes->json('items', []);
        $videoIds = collect($items)
            ->pluck('id.videoId')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($videoIds)) {
            return [];
        }

        $detailsHttp = Http::timeout(12);
        if ($verifyOption) {
            $detailsHttp = $detailsHttp->withOptions(['verify' => $verifyOption]);
        }

        $detailsRes = $detailsHttp->get('https://www.googleapis.com/youtube/v3/videos', [
            'part' => 'snippet,contentDetails,statistics',
            'id' => implode(',', $videoIds),
            'key' => $apiKey,
        ]);

        if (! $detailsRes->successful()) {
            return [];
        }

        $keywords = collect(preg_split('/\W+/', mb_strtolower($topic)))
            ->filter(fn ($w) => mb_strlen((string) $w) >= 3)
            ->values()
            ->all();

        $ranked = [];
        foreach ($detailsRes->json('items', []) as $video) {
            $vid = (string) ($video['id'] ?? '');
            $title = (string) ($video['snippet']['title'] ?? '');
            $channel = (string) ($video['snippet']['channelTitle'] ?? '');
            $isoDuration = (string) ($video['contentDetails']['duration'] ?? '');
            $durationMinutes = $this->parseIsoDurationMinutes($isoDuration);
            $views = (int) ($video['statistics']['viewCount'] ?? 0);
            $likes = (int) ($video['statistics']['likeCount'] ?? 0);
            $thumb = (string) ($video['snippet']['thumbnails']['medium']['url'] ?? $video['snippet']['thumbnails']['default']['url'] ?? '');

            $score = 0;
            $lowerChannel = mb_strtolower($channel);
            $lowerTitle = mb_strtolower($title);
            $isTrusted = false;

            foreach (self::TRUSTED_CHANNELS as $trusted) {
                if (str_contains($lowerChannel, $trusted)) {
                    $score += 35;
                    $isTrusted = true;
                    break;
                }
            }

            // Title keyword match
            if (! empty($keywords)) {
                $hits = 0;
                foreach ($keywords as $kw) {
                    if (str_contains($lowerTitle, $kw)) {
                        $hits++;
                    }
                }
                $score += (int) round(($hits / count($keywords)) * 30);
            }

            // Ideal lecture duration (8–45 min)
            if ($durationMinutes >= 8 && $durationMinutes <= 45) {
                $score += 20;
            } elseif ($durationMinutes >= 5 && $durationMinutes <= 75) {
                $score += 10;
            } elseif ($durationMinutes > 0 && $durationMinutes < 3) {
                $score -= 15;
            }

            // Engagement ratio
            if ($views >= 5000) {
                $score += 5;
            }
            if ($views > 0 && ($likes / $views) >= 0.025) {
                $score += 10;
            }

            $ranked[] = [
                'video_id' => $vid,
                'url' => 'https://www.youtube.com/watch?v=' . $vid,
                'embed_url' => 'https://www.youtube-nocookie.com/embed/' . $vid,
                'title' => $title,
                'channel' => $channel,
                'duration_minutes' => $durationMinutes > 0 ? $durationMinutes : null,
                'views' => $views,
                'thumbnail' => $thumb,
                'is_trusted' => $isTrusted,
                'score' => max(0, min(100, $score)),
            ];
        }

        usort($ranked, fn ($a, $b) => $b['score'] <=> $a['score']);

        return array_slice($ranked, 0, $maxResults);
    }

    private function parseIsoDurationMinutes(string $iso): int
    {
        if (! preg_match('/PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?/', $iso, $m)) {
            return 0;
        }
        $hours = (int) ($m[1] ?? 0);
        $mins = (int) ($m[2] ?? 0);
        $secs = (int) ($m[3] ?? 0);

        return max(1, (int) round($hours * 60 + $mins + ($secs / 60)));
    }

    private function resolveCaBundle(): ?string
    {
        if (! empty(ini_get('curl.cainfo')) || ! empty(ini_get('openssl.cafile'))) {
            return null;
        }

        foreach ([
            'H:/xampp/apache/bin/curl-ca-bundle.crt',
            'C:/xampp/apache/bin/curl-ca-bundle.crt',
            base_path('storage/certs/cacert.pem'),
        ] as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }
}
/* END: YouTubeFinderService */
