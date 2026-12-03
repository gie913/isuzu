@extends('admin.layouts.theme', [
    'title' => 'Brosur Details',
    'activeMenu' => 'brochures',
    'breadcrumbsText' => 'Workspace | Brosurs | Details'
])

@section('css')
<style>
.detail-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.detail-label {
    font-size: 11.5px;
    font-weight: 500;
    color: var(--t-muted, #64748b);
    letter-spacing: 0.02em;
    text-transform: uppercase;
}
.detail-value {
    font-size: 14.5px;
    font-weight: 500;
    color: var(--t-base, #1e293b);
    line-height: 1.5;
    word-break: break-word;
}
.detail-value--empty {
    color: var(--t-light, #94a3b8);
    font-style: italic;
    font-weight: 400;
}
.detail-value--text {
    line-height: 1.6;
    white-space: pre-wrap;
    background: var(--bg-hover, #f8fafc);
    border: 1px solid var(--border-soft, #eef1f5);
    padding: 12px 14px;
    border-radius: 8px;
    font-weight: 400;
}
</style>
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Brosurs</span>
            <h1 class="hero-title">{{ $item->name ?? 'Record' }}</h1>
            <p class="hero-sub">Complete details and metadata overview.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.brochures.edit', $item->id) }}" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                Edit Brosur
            </a>
            <a href="{{ route('admin.brochures.index') }}" class="btn btn--ghost">
                {{ __('form.back') }}
            </a>
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">Identity Card</span>
                    <h2 class="card-title">Brosur overview</h2>
                </div>
                @if($item->is_active)
                    <span class="badge success dot">{{ __('label.active') }}</span>
                @else
                    <span class="badge dot" style="color:var(--t-light)">{{ __('label.inactive') }}</span>
                @endif
            </div>

            <div class="form-grid">
                <div class="field detail-item">
                    <div class="detail-label">Title</div>
                    <div class="detail-value {{ empty($item->title) ? 'detail-value--empty' : '' }}">
                        {{ $item->title ?: '-' }}
                    </div>
                </div>
                <div class="field span-2 detail-item">
                    <div class="detail-label">Description</div>
                    <div class="detail-value {{ !empty($item->description) ? 'detail-value--text' : 'detail-value--empty' }}">
                        @if(!empty($item->description))
                            {!! $item->description !!}
                        @else
                            -
                        @endif
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">File</div>
                    @if(!empty($item->file))
                        @php $fileUrl = Str::startsWith($item->file, ['http://', 'https://', '//']) ? $item->file : asset($item->file); @endphp
                        <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                            <div style="width:40px; height:40px; border-radius:6px; background:var(--bg-hover, #f1f5f9); display:flex; align-items:center; justify-content:center; color:var(--t-muted, #64748b);">
                                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            </div>
                            <div style="font-size:12px; line-height:1.4;">
                                <div style="font-weight:600; color:var(--success, #10b981);">File Ready</div>
                                <a href="{{ $fileUrl }}" target="_blank" style="color:var(--t-body, #1e293b); text-decoration:underline;">Download file</a>
                            </div>
                        </div>
                    @else
                        <div class="detail-value detail-value--empty">-</div>
                    @endif
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Brochure Date</div>
                    <div class="detail-value {{ empty($item->brochure_date) ? 'detail-value--empty' : '' }}">
                        {{ !empty($item->brochure_date) ? \Illuminate\Support\Carbon::parse($item->brochure_date)->locale('id')->translatedFormat('d F Y') : '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Total Downloads</div>
                    <div class="detail-value {{ empty($item->total_downloads) ? 'detail-value--empty' : '' }}">
                        {{ $item->total_downloads ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Is Published</div>
                    <div class="detail-value">
                        @if($item->is_published)
                            <span class="badge success dot">Yes / Active</span>
                        @else
                            <span class="badge dot" style="color:var(--t-muted, #94a3b8);">No / Inactive</span>
                        @endif
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Published At</div>
                    <div class="detail-value {{ empty($item->published_at) ? 'detail-value--empty' : '' }}">
                        {{ $item->published_at ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Published By Name</div>
                    <div class="detail-value {{ empty($item->published_by_name) ? 'detail-value--empty' : '' }}">
                        {{ $item->published_by_name ?: '-' }}
                    </div>
                </div>

                <!-- Audit & System Meta Separator -->
                <div class="field span-2" style="margin-top: 10px; padding-top: 16px; border-top: 1px dashed var(--border, #e2e8f0);">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="eyebrow" style="color: var(--t-light, #64748b);">Audit & System Information</span>
                    </div>
                </div>

                <div class="field detail-item">
                    <div class="detail-label">{{ __('label.created_at') }}</div>
                    <div class="detail-value">
                        {{ $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '-' }}
                    </div>
                </div>

                <div class="field detail-item">
                    <div class="detail-label">Created By</div>
                    <div class="detail-value">
                        {{ $item->creator ? ($item->creator->name . ($item->creator->username ? ' (@' . $item->creator->username . ')' : '')) : ($item->created_by ?? '-') }}
                    </div>
                </div>

                <div class="field detail-item">
                    <div class="detail-label">Updated At</div>
                    <div class="detail-value">
                        {{ $item->updated_at ? $item->updated_at->format('Y-m-d H:i:s') : '-' }}
                    </div>
                </div>

                <div class="field detail-item">
                    <div class="detail-label">Updated By</div>
                    <div class="detail-value">
                        {{ $item->updater ? ($item->updater->name . ($item->updater->username ? ' (@' . $item->updater->username . ')' : '')) : ($item->updated_by ?? '-') }}
                    </div>
                </div>
            </div>

            <div class="form-actions" style="margin-top: 24px;">
                <a href="{{ route('admin.brochures.edit', $item->id) }}" class="btn btn--primary">Edit Brosur</a>
                <form action="{{ route('admin.brochures.destroy', $item->id) }}" method="POST" class="form-delete-swal" data-record-name="{{ $item->name ?? 'Brosur' }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn--ghost" style="color:var(--danger, #ef4444); border-color: rgba(239, 68, 68, 0.2);">
                        Delete Brosur
                    </button>
                </form>
                <span class="spacer"></span>
                <a href="{{ route('admin.brochures.index') }}" class="btn btn--ghost">{{ __('form.back') }}</a>
            </div>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection