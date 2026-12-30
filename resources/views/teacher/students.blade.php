{{-- START: teacher/students.blade.php - Enrolled Students Roster & Course Progress (Dedicated Teacher Shell) --}}
@extends('layouts.app-teacher')

@section('title', 'Enrolled Students — Teacher Studio')

@section('content')
<main class="nb-dash space-y-6">
    <div class="nb-dash__head">
        <div>
            <h1 class="nb-dash__title">Enrolled Students</h1>
            <p class="nb-dash__sub">Track learners enrolled across your official courses, lesson completion, and certificate status.</p>
        </div>
        <a href="{{ route('teacher.dashboard') }}" class="nb-btn nb-btn--sm rounded-full">← Back to Courses</a>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Student</th>
                        <th class="px-5 py-3.5">Course</th>
                        <th class="px-5 py-3.5">Progress</th>
                        <th class="px-5 py-3.5">Enrolled</th>
                        <th class="px-5 py-3.5">Certificate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($enrollments as $en)
                        @php
                            $total = (int) ($en->course?->topics_count ?? 0);
                            $done = (int) ($en->course?->mastered_topics_count ?? 0);
                            $pct = $total > 0 ? (int) round(($done / $total) * 100) : 0;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-[#2E3856]">{{ $en->user?->name ?? 'Deleted User' }}</p>
                                <p class="text-xs text-[#7A849E]">{{ $en->user?->email }}</p>
                            </td>
                            <td class="px-5 py-3.5 font-semibold text-[#2E3856]">{{ $en->course?->title ?? 'Removed' }}</td>
                            <td class="px-5 py-3.5">
                                <div class="w-36 space-y-1">
                                    <div class="flex items-center justify-between text-xs">
                                        <span>{{ $done }}/{{ $total }}</span>
                                        <span class="font-bold text-[#4255FF]">{{ $pct }}%</span>
                                    </div>
                                    <div class="nb-course-progress">
                                        <div class="nb-course-progress__fill" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-[#7A849E]">{{ $en->enrolled_at?->format('M d, Y') ?? '—' }}</td>
                            <td class="px-5 py-3.5">
                                @if ($en->completed_at || $pct >= 100)
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#ECFDF5] text-[#047857]">Completed</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#EEF0FF] text-[#4255FF]">In Progress</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-sm text-[#7A849E] py-10">No students enrolled yet. Publish a course to start receiving enrollments!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($enrollments instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div>{{ $enrollments->links() }}</div>
    @endif
</main>
@endsection
{{-- END: teacher/students.blade.php --}}
