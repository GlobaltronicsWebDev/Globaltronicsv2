@extends('admin.layouts.admin')

@section('title', 'Dashboard')
@section('header-title', 'Overview')
@section('header-subtitle', 'A snapshot of your website content and incoming requests.')

@section('content')
<div class="space-y-7">
    <section id="admin-dashboard-hero" class="relative overflow-hidden rounded-2xl bg-[#082b61] px-6 py-7 text-white shadow-sm sm:px-8 sm:py-9">
        <div class="absolute -right-10 -top-20 h-64 w-64 rounded-full border-[36px] border-white/5"></div>
        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="max-w-xl">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-200">Admin workspace</p>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">Good {{ now()->format('H') < 12 ? 'morning' : (now()->format('H') < 18 ? 'afternoon' : 'evening') }}, {{ explode(' ', Auth::user()->name)[0] }}.</h2>
                <p class="mt-2 text-sm leading-6 text-blue-100/80">Here’s what’s happening across your Globaltronics website today.</p>
            </div>
            <a href="{{ route('admin.news.create') }}" class="inline-flex w-fit shrink-0 items-center gap-2 rounded-xl bg-white px-4 py-3 text-sm font-semibold text-[#082b61] transition hover:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-white/30">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Create news article</span>
            </a>
        </div>
    </section>

    <section aria-label="Website overview" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('admin.news.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Published articles</p>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $dashboardStats['publishedNews'] }}</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-[#0047ba]"><i class="fa-regular fa-newspaper"></i></span>
            </div>
            <p class="mt-4 flex items-center gap-2 text-xs font-medium text-slate-500 group-hover:text-[#0047ba]">
                <span>Manage website news</span><i class="fa-solid fa-arrow-right text-[10px]"></i>
            </p>
        </a>

        <a href="{{ route('admin.inquiries.index', ['status' => 'new']) }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-amber-200 hover:shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">New enquiries</p>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $dashboardStats['newInquiries'] }}</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700"><i class="fa-regular fa-message"></i></span>
            </div>
            <p class="mt-4 flex items-center gap-2 text-xs font-medium text-slate-500 group-hover:text-amber-700">
                <span>Review client requests</span><i class="fa-solid fa-arrow-right text-[10px]"></i>
            </p>
        </a>

        <a href="{{ route('admin.applications.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-violet-200 hover:shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">New applications</p>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $dashboardStats['newApplications'] }}</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-700"><i class="fa-regular fa-id-card"></i></span>
            </div>
            <p class="mt-4 flex items-center gap-2 text-xs font-medium text-slate-500 group-hover:text-violet-700">
                <span>Review job applications</span><i class="fa-solid fa-arrow-right text-[10px]"></i>
            </p>
        </a>

        <a href="{{ route('admin.careers.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Open positions</p>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $dashboardStats['activeCareers'] }}</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><i class="fa-solid fa-briefcase"></i></span>
            </div>
            <p class="mt-4 flex items-center gap-2 text-xs font-medium text-slate-500 group-hover:text-emerald-700">
                <span>Manage career listings</span><i class="fa-solid fa-arrow-right text-[10px]"></i>
            </p>
        </a>
    </section>

    <section class="grid grid-cols-1 gap-5 xl:grid-cols-[1.4fr_0.8fr]">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">Recently updated articles</h3>
                    <p class="mt-1 text-xs text-slate-500">The latest changes to your website news.</p>
                </div>
                <a href="{{ route('admin.news.index') }}" class="text-xs font-semibold text-[#0047ba] hover:text-[#003896]">View all</a>
            </div>

            @forelse($recentNews as $article)
                <a href="{{ route('admin.news.edit', $article) }}" class="flex items-center gap-4 border-b border-slate-100 px-5 py-4 transition last:border-0 hover:bg-slate-50 sm:px-6">
                    <img src="{{ $article->image_url }}" alt="" class="h-12 w-16 shrink-0 rounded-lg bg-slate-100 object-cover" onerror="this.src='{{ asset('assets/images/news/news1.jpg') }}'">
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-semibold text-slate-800">{{ $article->title }}</span>
                        <span class="mt-1 block text-xs text-slate-500">Updated {{ $article->updated_at->diffForHumans() }}</span>
                    </span>
                    <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-medium {{ $article->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $article->is_active ? 'Published' : 'Draft' }}
                    </span>
                </a>
            @empty
                <div class="px-6 py-12 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-500"><i class="fa-regular fa-newspaper"></i></span>
                    <p class="mt-4 text-sm font-semibold text-slate-800">No articles yet</p>
                    <p class="mt-1 text-xs text-slate-500">Create your first article to see it here.</p>
                    <a href="{{ route('admin.news.create') }}" class="mt-4 inline-flex text-xs font-semibold text-[#0047ba] hover:text-[#003896]">Create an article <i class="fa-solid fa-arrow-right ml-2"></i></a>
                </div>
            @endforelse
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h3 class="text-base font-semibold text-slate-900">Quick access</h3>
            <p class="mt-1 text-xs text-slate-500">Jump straight to a common task.</p>
            <div class="mt-5 space-y-2">
                <a href="{{ route('admin.news.create') }}" class="flex items-center gap-3 rounded-xl border border-slate-100 px-3.5 py-3 transition hover:border-blue-100 hover:bg-blue-50/60">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-[#0047ba]"><i class="fa-solid fa-plus text-xs"></i></span>
                    <span class="flex-1 text-sm font-medium text-slate-700">Publish a news article</span>
                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                </a>
                <a href="{{ route('admin.solutions.create') }}" class="flex items-center gap-3 rounded-xl border border-slate-100 px-3.5 py-3 transition hover:border-blue-100 hover:bg-blue-50/60">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-[#0047ba]"><i class="fa-solid fa-display text-xs"></i></span>
                    <span class="flex-1 text-sm font-medium text-slate-700">Add a LED solution</span>
                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                </a>
                <a href="{{ route('admin.careers.create') }}" class="flex items-center gap-3 rounded-xl border border-slate-100 px-3.5 py-3 transition hover:border-blue-100 hover:bg-blue-50/60">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-[#0047ba]"><i class="fa-solid fa-briefcase text-xs"></i></span>
                    <span class="flex-1 text-sm font-medium text-slate-700">Post a job opening</span>
                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                </a>
                <a href="{{ route('admin.backup.index') }}" class="flex items-center gap-3 rounded-xl border border-slate-100 px-3.5 py-3 transition hover:border-blue-100 hover:bg-blue-50/60">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-[#0047ba]"><i class="fa-solid fa-database text-xs"></i></span>
                    <span class="flex-1 text-sm font-medium text-slate-700">Backup &amp; export data</span>
                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
