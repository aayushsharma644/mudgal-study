{{-- START: admin/courses.blade.php - Platform Course & Notebook Moderation Directory (Dedicated Admin Shell) --}}
@extends('layouts.app-admin')

@section('title', 'Courses Moderation — Admin Console')

@section('content')
<main class="nb-dash space-y-6">
    <div class="nb-dash__head">
        <div>
            <h1 class="nb-dash__title">Courses Moderation</h1>
            <p class="nb-dash__sub">Review, publish, unpublish, or remove official courses and student notebooks across Mudgal-Study.</p>
        </div>
        <a href="{{ route('courses.explore') }}" class="nb-btn nb-btn--sm rounded-full">View Live Catalog ↗</a>
    </div>

    <form method="GET" action="{{ route('admin.courses') }}" class="nb-filter-bar">
        <input type="search" name="q" value="{{ $search }}" placeholder="Search course title…" class="nb-input flex-1">
        <select name="filter" class="nb-select w-auto min-w-[160px]" aria-label="Filter courses">
            <option value="all" @selected($filter === 'all')>All Courses</option>
            <option value="official" @selected($filter === 'official')>Official Only</option>
            <option value="public" @selected($filter === 'public')>Published Public</option>
            <option value="private" @selected($filter === 'private')>Draft / Private</option>
        </select>
        <button type="submit" class="nb-btn nb-btn--primary">Filter</button>
    </form>

    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Course</th>
                        <th class="px-5 py-3.5">Creator</th>
                        <th class="px-5 py-3.5">Stats</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($courses as $c)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-[#2E3856]">{{ $c->title }}</p>
                                <p class="text-[11px] text-[#7A849E]">{{ $c->is_official ? 'Official Course' : 'Notebook' }} · {{ $c->goal_type_label }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                <p class="font-semibold text-[#2E3856]">{{ $c->user?->name ?? 'Deleted' }}</p>
                                <p class="text-[#7A849E]">{{ $c->user?->email }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-[#586380]">
                                {{ (int) $c->topics_count }} lessons · {{ (int) $c->enrollments_count }} enrolled
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $c->isPublic() ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#EEF0FF] text-[#4255FF]' }}">
                                    {{ $c->isPublic() ? 'PUBLIC' : 'PRIVATE' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap gap-1.5">
                                    <a href="{{ route('courses.show', $c) }}" class="nb-btn nb-btn--sm">View</a>
                                    <form method="POST" action="{{ route('admin.courses.toggle-visibility', $c) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="nb-btn nb-btn--sm">
                                            {{ $c->isPublic() ? 'Unpublish' : 'Publish' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.courses.destroy', $c) }}" onsubmit="return confirm('Permanently delete this course?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="nb-btn nb-btn--sm nb-btn--danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-sm text-[#7A849E] py-10">No courses match this filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $courses->links() }}</div>
</main>
@endsection
{{-- END: admin/courses.blade.php --}}
