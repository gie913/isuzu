@extends('admin.layouts.theme', [
    'title' => 'Dashboard',
    'activeMenu' => 'dashboard',
    'breadcrumbsText' => 'Workspace | Dashboard'
])

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow" id="heroDate">{{ __('label.dashboard') }} · {{ now()->format('F Y') }}</span>
            <h1 class="hero-title">{{ __('label.welcome_back') }}, <span class="accent">{{ Auth::user()?->name ?? 'Administrator' }}</span></h1>
            <p class="hero-sub">{{ __('label.dashboard_overview_sub') }}</p>
        </div>
    </section>

    {{-- Summary KPI Cards --}}
    <section class="kpi-grid" aria-label="Dashboard summary metrics" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
        <article class="kpi-card c-primary">
            <div class="kpi-top">
                <div class="kpi-identity">
                    <div class="kpi-icon primary">
                        <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    </div>
                    <div class="kpi-label">{{ __('label.total_products') }}</div>
                </div>
                <span class="kpi-pill info">{{ __('label.active') }}</span>
            </div>
            <div class="kpi-value">{{ number_format($stats['total_products'] ?? 0) }}</div>
            <div class="kpi-compare"><strong>{{ number_format($stats['product_views'] ?? 0) }}</strong> {{ __('label.total_product_views') }}</div>
        </article>

        <article class="kpi-card c-success">
            <div class="kpi-top">
                <div class="kpi-identity">
                    <div class="kpi-icon success">
                        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    </div>
                    <div class="kpi-label">{{ __('label.total_brochures') }}</div>
                </div>
                <span class="kpi-pill up">{{ __('label.active') }}</span>
            </div>
            <div class="kpi-value">{{ number_format($stats['total_brochures'] ?? 0) }}</div>
            <div class="kpi-compare"><strong>{{ number_format($stats['brochure_downloads'] ?? 0) }}</strong> {{ __('label.total_downloads') }}</div>
        </article>

        <article class="kpi-card c-purple">
            <div class="kpi-top">
                <div class="kpi-identity">
                    <div class="kpi-icon purple">
                        <svg viewBox="0 0 24 24"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8M15 18h-5M10 6h8v4h-8z"/></svg>
                    </div>
                    <div class="kpi-label">{{ __('label.total_news') }}</div>
                </div>
                <span class="kpi-pill flat">{{ __('label.active') }}</span>
            </div>
            <div class="kpi-value">{{ number_format($stats['total_news'] ?? 0) }}</div>
            <div class="kpi-compare"><strong>{{ number_format($stats['news_views'] ?? 0) }}</strong> {{ __('label.total_news_views') }}</div>
        </article>

        <article class="kpi-card c-primary">
            <div class="kpi-top">
                <div class="kpi-identity">
                    <div class="kpi-icon primary">
                        <svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    </div>
                    <div class="kpi-label">{{ __('label.total_contents') }}</div>
                </div>
                <span class="kpi-pill info">{{ __('label.active') }}</span>
            </div>
            <div class="kpi-value">{{ number_format($stats['total_contents'] ?? 0) }}</div>
            <div class="kpi-compare"><strong>{{ number_format($stats['content_views'] ?? 0) }}</strong> {{ __('label.total_content_views') }}</div>
        </article>
    </section>

    {{-- Most Viewed Leaderboards --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
        {{-- Most Viewed Products --}}
        <section class="card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">{{ __('label.top_5') }}</span>
                    <h2 class="card-title">{{ __('label.most_viewed_products') }}</h2>
                </div>
                <a class="card-action" href="{{ route('admin.products.index') }}">{{ __('label.view_all') }} <svg viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
            </div>
            @if(isset($mostViewedProducts) && $mostViewedProducts->isNotEmpty())
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width:40px;">#</th>
                            <th>{{ __('label.product') }}</th>
                            <th style="text-align:right;">{{ __('label.views') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mostViewedProducts as $idx => $product)
                            <tr>
                                <td><span class="badge">{{ $idx + 1 }}</span></td>
                                <td class="cell-name">
                                    <a href="{{ route('admin.products.show', $product->id) }}" style="color:inherit; text-decoration:none;">
                                        {{ $product->name ?? '-' }}
                                    </a>
                                </td>
                                <td style="text-align:right; font-weight:600;">{{ number_format((int) ($product->total_views ?? 0)) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="color:var(--t-muted, #64748b); font-size:13px; margin:12px 0 0;">No product views recorded yet.</p>
            @endif
        </section>

        {{-- Most Viewed News --}}
        <section class="card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">{{ __('label.top_5') }}</span>
                    <h2 class="card-title">{{ __('label.most_viewed_news') }}</h2>
                </div>
                <a class="card-action" href="{{ route('admin.news.index') }}">{{ __('label.view_all') }} <svg viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
            </div>
            @if(isset($mostViewedNews) && $mostViewedNews->isNotEmpty())
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width:40px;">#</th>
                            <th>{{ __('label.news') }}</th>
                            <th style="text-align:right;">{{ __('label.views') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mostViewedNews as $idx => $newsItem)
                            <tr>
                                <td><span class="badge">{{ $idx + 1 }}</span></td>
                                <td class="cell-name">
                                    <a href="{{ route('admin.news.show', $newsItem->id) }}" style="color:inherit; text-decoration:none;">
                                        {{ $newsItem->title ?? '-' }}
                                    </a>
                                </td>
                                <td style="text-align:right; font-weight:600;">{{ number_format((int) ($newsItem->total_views ?? 0)) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="color:var(--t-muted, #64748b); font-size:13px; margin:12px 0 0;">No news views recorded yet.</p>
            @endif
        </section>

        {{-- Most Viewed Contents --}}
        <section class="card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">{{ __('label.top_5') }}</span>
                    <h2 class="card-title">{{ __('label.most_viewed_contents') }}</h2>
                </div>
                <a class="card-action" href="{{ route('admin.contents.index') }}">{{ __('label.view_all') }} <svg viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
            </div>
            @if(isset($mostViewedContents) && $mostViewedContents->isNotEmpty())
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width:40px;">#</th>
                            <th>{{ __('label.content') }}</th>
                            <th style="text-align:right;">{{ __('label.views') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mostViewedContents as $idx => $contentItem)
                            <tr>
                                <td><span class="badge">{{ $idx + 1 }}</span></td>
                                <td class="cell-name">
                                    <a href="{{ route('admin.contents.show', $contentItem->id) }}" style="color:inherit; text-decoration:none;">
                                        {{ $contentItem->title ?? '-' }}
                                    </a>
                                </td>
                                <td style="text-align:right; font-weight:600;">{{ number_format((int) ($contentItem->total_views ?? 0)) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="color:var(--t-muted, #64748b); font-size:13px; margin:12px 0 0;">No content views recorded yet.</p>
            @endif
        </section>
    </div>
</main>
@endsection
