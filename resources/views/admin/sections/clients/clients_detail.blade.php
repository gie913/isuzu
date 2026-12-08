@extends('admin.layouts.theme', [
    'title' => 'Klien Details',
    'activeMenu' => 'clients',
    'breadcrumbsText' => 'Workspace | Kliens | Details'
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
            <span class="eyebrow">Workspace · Kliens</span>
            <h1 class="hero-title">{{ $item->name ?? 'Record' }}</h1>
            <p class="hero-sub">{{ __('label.complete_details_overview') }}</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.clients.edit', $item->id) }}" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                Edit Klien
            </a>
            {{ btn_cancel(route('admin.clients.index')) }}
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">{{ __('label.information_detail') }}</span>
                    <h2 class="card-title">Klien overview</h2>
                </div>
                @if($item->is_active)
                    <span class="badge success dot">{{ __('label.active') }}</span>
                @else
                    <span class="badge dot" style="color:var(--t-light)">{{ __('label.inactive') }}</span>
                @endif
            </div>

            <div class="form-grid">
                <div class="field detail-item">
                    <div class="detail-label">Name</div>
                    <div class="detail-value {{ empty($item->name) ? 'detail-value--empty' : '' }}">
                        {{ $item->name ?: '-' }}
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
                    <div class="detail-label">Image Large</div>
                    @if(!empty($item->image_large))
                        @php $imgUrl = Str::startsWith($item->image_large, ['http://', 'https://', '//']) ? $item->image_large : asset($item->image_large); @endphp
                        <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                            <a href="{{ $imgUrl }}" class="glightbox" data-gallery="clients-images" data-title="Image Large" style="display:inline-block; line-height:0; text-decoration:none;">
                                <img src="{{ $imgUrl }}" alt="Preview" style="width:52px; height:52px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                            </a>
                            <div style="font-size:12px; line-height:1.4;">
                                <div style="font-weight:600; color:var(--success, #10b981);">{{ __('label.image_ready') }}</div>
                                <a href="{{ $imgUrl }}" class="glightbox" data-gallery="clients-images" data-title="Image Large" style="color:var(--t-body, #1e293b); text-decoration:underline;">{{ __('label.view_full_image') }}</a>
                            </div>
                        </div>
                    @else
                        <div class="detail-value detail-value--empty">-</div>
                    @endif
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Image Small</div>
                    @if(!empty($item->image_small))
                        @php $imgUrl = Str::startsWith($item->image_small, ['http://', 'https://', '//']) ? $item->image_small : asset($item->image_small); @endphp
                        <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                            <a href="{{ $imgUrl }}" class="glightbox" data-gallery="clients-images" data-title="Image Small" style="display:inline-block; line-height:0; text-decoration:none;">
                                <img src="{{ $imgUrl }}" alt="Preview" style="width:52px; height:52px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                            </a>
                            <div style="font-size:12px; line-height:1.4;">
                                <div style="font-weight:600; color:var(--success, #10b981);">{{ __('label.image_ready') }}</div>
                                <a href="{{ $imgUrl }}" class="glightbox" data-gallery="clients-images" data-title="Image Small" style="color:var(--t-body, #1e293b); text-decoration:underline;">{{ __('label.view_full_image') }}</a>
                            </div>
                        </div>
                    @else
                        <div class="detail-value detail-value--empty">-</div>
                    @endif
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Link</div>
                    <div class="detail-value {{ empty($item->link) ? 'detail-value--empty' : '' }}">
                        {{ $item->link ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Link Text</div>
                    <div class="detail-value {{ empty($item->link_text) ? 'detail-value--empty' : '' }}">
                        {{ $item->link_text ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Sort Number</div>
                    <div class="detail-value {{ empty($item->sort_number) ? 'detail-value--empty' : '' }}">
                        {{ $item->sort_number ?: '-' }}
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
                    <div class="detail-label">Published By</div>
                    <div class="detail-value {{ empty($item->published_by) ? 'detail-value--empty' : '' }}">
                        {{ $item->published_by ?: '-' }}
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
                        <span class="eyebrow" style="color: var(--t-light, #64748b);">{{ __('label.audit_system_information') }}</span>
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
                <a href="{{ route('admin.clients.edit', $item->id) }}" class="btn btn--primary">Edit Klien</a>
                {{ btn_delete_action(route('admin.clients.destroy', $item->id), null, $item->name ?? 'Klien') }}
                <span class="spacer"></span>
                {{ btn_cancel(route('admin.clients.index')) }}
            </div>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection