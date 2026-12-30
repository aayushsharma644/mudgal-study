<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\SyllabusTopic;
use App\Models\User;
use Illuminate\Database\Seeder;

/* START: OfficialCourseSeeder - Seeds 2 published structured teacher courses with Modules, Video Links, and Exam Priorities */
class OfficialCourseSeeder extends Seeder
{
    public function run(): void
    {
        $instructor = User::firstOrCreate(
            ['email' => 'faculty@mudgal-study.local'],
            [
                'name' => 'Mudgal Faculty',
                'password' => bcrypt(str()->random(32)),
                'email_verified_at' => now(),
            ]
        );

        $instructor->teacher()->updateOrCreate([], [
            'is_verified' => true,
            'status' => 'active',
        ]);

        $coursesData = [
            [
                'title' => 'GATE CS — Operating Systems Mastery',
                'description' => 'Complete structured Operating Systems course with curated lectures, conceptual diagrams, Hinglish notes, and high-yield PYQ practice.',
                'goal_type' => 'competitive_exam',
                'level' => 'Intermediate',
                'price_inr' => 0,
                'exam_pattern_summary' => [
                    'study_strategy' => 'Finish CPU Scheduling, Synchronization, and Deadlocks first (highest GATE weightage), then master Paging & Virtual Memory numericals.',
                    'weightage_breakdown' => [
                        ['unit' => 'Process & CPU Scheduling', 'percentage' => 25, 'notes' => 'FCFS, SJF, SRTF, Round Robin Gantt chart numericals'],
                        ['unit' => 'Synchronization & Deadlocks', 'percentage' => 30, 'notes' => 'Semaphores, Mutex, Banker’s Algorithm, Coffman conditions'],
                        ['unit' => 'Memory Management & Paging', 'percentage' => 30, 'notes' => 'TLB hit ratio, Multi-level paging, Page replacement'],
                        ['unit' => 'File Systems & Disk Scheduling', 'percentage' => 15, 'notes' => 'Inode size, SSTF/SCAN/LOOK disk arm seek time'],
                    ],
                ],
                'lessons' => [
                    ['Module 1: Process & CPU Scheduling', 'Process States & Context Switching', 'https://www.youtube.com/watch?v=OrM7nZcxXZU', 18, 'medium'],
                    ['Module 1: Process & CPU Scheduling', 'CPU Scheduling Algorithms (FCFS, SJF, RR)', 'https://www.youtube.com/watch?v=EWkQl0n0w5M', 28, 'high'],
                    ['Module 2: Synchronization & Deadlocks', 'Critical Section & Semaphores', 'https://www.youtube.com/watch?v=oazGbhBZvZQ', 24, 'high'],
                    ['Module 2: Synchronization & Deadlocks', 'Deadlock Conditions & Banker’s Algorithm', 'https://www.youtube.com/watch?v=UVo9mGARkhQ', 26, 'high'],
                    ['Module 3: Memory Management', 'Paging, TLB & Virtual Memory', 'https://www.youtube.com/watch?v=pJ6qrCB8pDw', 32, 'high'],
                    ['Module 3: Memory Management', 'Page Replacement Algorithms (LRU, Optimal)', 'https://www.youtube.com/watch?v=8rcUs5RutX0', 22, 'high'],
                ],
            ],
            [
                'title' => 'B.Tech DBMS Complete Semester Course',
                'description' => 'Structured university semester batch covering ER Diagrams, SQL Queries, Normalization, Transactions, and B+ Trees.',
                'goal_type' => 'university_exam',
                'level' => 'Beginner',
                'price_inr' => 0,
                'exam_pattern_summary' => [
                    'study_strategy' => 'Focus heavily on Normalization (1NF to BCNF) and Transaction Serializability — these two modules alone carry 45–55% of semester marks.',
                    'weightage_breakdown' => [
                        ['unit' => 'ER Modeling & Relational Algebra', 'percentage' => 20, 'notes' => 'Cardinality, weak entities, joins & division'],
                        ['unit' => 'SQL & Normalization', 'percentage' => 35, 'notes' => 'Joins, subqueries, FDs, 1NF/2NF/3NF/BCNF'],
                        ['unit' => 'Transactions & Concurrency', 'percentage' => 30, 'notes' => 'ACID, Conflict serializability, 2PL'],
                        ['unit' => 'Indexing & B+ Trees', 'percentage' => 15, 'notes' => 'Dense/sparse index, B+ tree order & insertion'],
                    ],
                ],
                'lessons' => [
                    ['Module 1: ER Model & Relational Algebra', 'ER Diagrams & Keys Explained', 'https://www.youtube.com/watch?v=wOD02sezmX8', 22, 'medium'],
                    ['Module 2: SQL & Normalization', 'Functional Dependencies & Candidate Keys', 'https://www.youtube.com/watch?v=wez3fX1g2G8', 25, 'high'],
                    ['Module 2: SQL & Normalization', 'Normalization: 1NF, 2NF, 3NF & BCNF', 'https://www.youtube.com/watch?v=ABwD8FL0Yz8', 30, 'high'],
                    ['Module 3: Transactions & Concurrency', 'ACID Properties & Conflict Serializability', 'https://www.youtube.com/watch?v=w6cT9v6K9oY', 26, 'high'],
                    ['Module 4: Indexing & Storage', 'B+ Trees Structure & Operations', 'https://www.youtube.com/watch?v=aZjYr87r1b8', 24, 'medium'],
                ],
            ],
        ];

        foreach ($coursesData as $data) {
            $course = Course::firstOrCreate(
                ['user_id' => $instructor->id, 'title' => $data['title']],
                [
                    'description' => $data['description'],
                    'goal_type' => $data['goal_type'],
                    'level' => $data['level'],
                    'price_inr' => $data['price_inr'],
                    'is_official' => true,
                    'visibility' => Course::VISIBILITY_PUBLIC,
                    'exam_pattern_summary' => $data['exam_pattern_summary'],
                ]
            );

            if ($course->topics()->count() === 0) {
                foreach ($data['lessons'] as $idx => [$unit, $title, $videoUrl, $duration, $priority]) {
                    $course->topics()->create([
                        'unit_name' => $unit,
                        'topic_title' => $title,
                        'video_url' => $videoUrl,
                        'duration_minutes' => $duration,
                        'priority' => $priority,
                        'order_index' => $idx + 1,
                        'status' => SyllabusTopic::STATUS_PENDING,
                    ]);
                }
            }
        }
    }
}
/* END: OfficialCourseSeeder */
