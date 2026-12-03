@extends('admin.layouts.admin')

@section('title', 'Dashboard')
@section('header-title', 'Dashboard')
@section('header-subtitle', 'Overview of your website content and incoming requests.')

@section('content')
<div class="space-y-6">
    <section class="mb-2">
        <h2 id="dashboard-greeting" data-admin-name="{{ Auth::user()->name }}" class="text-xl font-semibold text-slate-900">
            Welcome back, {{ Auth::user()->name }}.
        </h2>
        <p class="mt-1 text-sm text-slate-600">
            <time id="dashboard-local-time" datetime="{{ now()->toIso8601String() }}">{{ now()->format('l, F j, Y · g:i A') }}</time>
        </p>
    </section>

    <section aria-label="Website overview">
        <div class="mb-3">
            <h2 class="text-sm font-semibold text-slate-800">At a glance</h2>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('admin.news.index') }}" class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-slate-300">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Published articles</p>
                    <i class="fa-regular fa-newspaper text-slate-500"></i>
                </div>
                <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $dashboardStats['publishedNews'] }}</p>
                <p class="mt-2 text-xs text-slate-600 group-hover:text-slate-900">Manage website news</p>
            </a>

            <a href="{{ route('admin.inquiries.index', ['status' => 'new']) }}" class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-slate-300">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">New Inquiries</p>
                    <i class="fa-regular fa-message text-slate-500"></i>
                </div>
                <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $dashboardStats['newInquiries'] }}</p>
                <p class="mt-2 text-xs text-slate-600 group-hover:text-slate-900">Review client requests</p>
            </a>

            <a href="{{ route('admin.applications.index') }}" class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-slate-300">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">New applications</p>
                    <i class="fa-regular fa-id-card text-slate-500"></i>
                </div>
                <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $dashboardStats['newApplications'] }}</p>
                <p class="mt-2 text-xs text-slate-600 group-hover:text-slate-900">Review applications</p>
            </a>

            <a href="{{ route('admin.careers.index') }}" class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-slate-300">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Open positions</p>
                    <i class="fa-solid fa-briefcase text-slate-500"></i>
                </div>
                <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $dashboardStats['activeCareers'] }}</p>
                <p class="mt-2 text-xs text-slate-600 group-hover:text-slate-900">Manage career listings</p>
            </a>
        </div>
    </section>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Recently updated articles</h2>
                <p class="mt-1 text-xs text-slate-500">The latest changes to your website news.</p>
            </div>
            <a href="{{ route('admin.news.index') }}" class="text-xs font-semibold text-slate-700 hover:text-slate-900">View all</a>
        </div>

        @forelse($recentNews as $article)
            <a href="{{ route('admin.news.edit', $article) }}" class="flex items-center gap-4 border-b border-slate-100 px-5 py-4 last:border-0 hover:bg-slate-50">
                <img src="{{ $article->image_url }}" alt="" class="h-11 w-14 shrink-0 rounded-md bg-slate-100 object-cover" onerror="this.src='{{ asset('assets/images/news/news1.jpg') }}'">
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-medium text-slate-800">{{ $article->title }}</span>
                    <span class="mt-1 block text-xs text-slate-500">Updated {{ $article->updated_at->diffForHumans() }}</span>
                </span>
                <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-700">
                    {{ $article->is_active ? 'Published' : 'Draft' }}
                </span>
            </a>
        @empty
            <div class="px-5 py-10 text-center">
                <p class="text-sm font-medium text-slate-800">No articles yet</p>
                <p class="mt-1 text-xs text-slate-500">Create your first article to see updates here.</p>
                <a href="{{ route('admin.news.create') }}" class="mt-4 inline-flex items-center text-xs font-semibold text-slate-700 hover:text-slate-900">
                    Create an article
                </a>
            </div>
        @endforelse
    </section>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const dashboardGreeting = document.getElementById('dashboard-greeting');
        const dashboardClock = document.getElementById('dashboard-local-time');

        function updateDashboardDateTime() {
            const currentTime = new Date();
            const adminName = dashboardGreeting.dataset.adminName.trim().split(/\s+/)[0];
            const hour = currentTime.getHours();
            const greeting = hour < 12 ? 'Good morning' : (hour < 18 ? 'Good afternoon' : 'Good evening');

            dashboardGreeting.textContent = `${greeting}, ${adminName}.`;
            dashboardClock.dateTime = currentTime.toISOString();
            dashboardClock.textContent = `${currentTime.toLocaleDateString(undefined, {
                weekday: 'long',
                month: 'long',
                day: 'numeric',
                year: 'numeric'
            })} · ${currentTime.toLocaleTimeString(undefined, {
                hour: 'numeric',
                minute: '2-digit'
            })}`;
        }

        updateDashboardDateTime();
        window.setInterval(updateDashboardDateTime, 60000);
    })();
</script>
@endpush
