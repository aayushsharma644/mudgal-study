{{-- START: admin/users.blade.php - Unified Blue & White User Directory with Pro, Teacher & Admin toggles --}}
@extends('layouts.app-admin')

@section('title', 'Manage Users — Admin Console')

@section('content')
<main class="nb-dash space-y-6">
    <div class="nb-dash__head">
        <div>
            <h1 class="nb-dash__title">Accounts &amp; Role Access</h1>
            <p class="nb-dash__sub">Manage Pro plans, Teacher Studio access, and Administrator permissions.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.users') }}" class="nb-filter-bar">
        <input type="search" name="q" value="{{ $search }}" placeholder="Search name or email…" class="nb-input">
        <button type="submit" class="nb-btn nb-btn--primary">Search</button>
    </form>

    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="nb-alert nb-alert--error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Name</th>
                        <th class="px-5 py-3.5">Email</th>
                        <th class="px-5 py-3.5">Notebooks</th>
                        <th class="px-5 py-3.5">Plan</th>
                        <th class="px-5 py-3.5">Roles</th>
                        <th class="px-5 py-3.5">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($users as $user)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5 font-semibold text-[#2E3856]">{{ $user->name }}</td>
                            <td class="px-5 py-3.5 text-xs text-[#7A849E]">{{ $user->email }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#586380]">{{ $user->courses_count }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $user->plan_type === 'pro' ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#EEF0FF] text-[#4255FF]' }}">
                                    {{ strtoupper($user->plan_type) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap gap-1.5">
                                    @if ($user->isAdmin())
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#EEF0FF] text-[#2F3EC2]">Admin</span>
                                    @endif
                                    @if ($user->hasTeacherRole())
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700">Teacher</span>
                                    @endif
                                    @if (! $user->isAdmin() && ! $user->hasTeacherRole())
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">Student</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap gap-1.5">
                                    <form method="POST" action="{{ route('admin.users.toggle-pro', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="nb-btn nb-btn--sm">
                                            {{ $user->plan_type === 'pro' ? 'Set Free' : 'Set Pro' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.toggle-teacher', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="nb-btn nb-btn--sm">
                                            {{ $user->hasTeacherRole() ? 'Remove Teacher' : 'Make Teacher' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.toggle-admin', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="nb-btn nb-btn--sm">
                                            {{ $user->isAdmin() ? 'Remove Admin' : 'Make Admin' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $users->links() }}</div>
</main>
@endsection
{{-- END: admin/users.blade.php --}}
