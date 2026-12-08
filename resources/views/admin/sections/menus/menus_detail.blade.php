@extends('admin.layouts.theme', [
    'title' => 'Menu Details',
    'activeMenu' => 'menus',
    'breadcrumbsText' => 'Workspace | Menus | Details'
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
            <span class="eyebrow">Workspace · Menus</span>
            <h1 class="hero-title">{{ $item->name ?? 'Record' }}</h1>
            <p class="hero-sub">Complete details and metadata overview.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.menus.edit', $item->id) }}" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                Edit Menu
            </a>
            {{ btn_cancel(route('admin.menus.index')) }}
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">Information detail</span>
                    <h2 class="card-title">Menu overview</h2>
                </div>
                @if($item->is_active)
                    <span class="badge success dot">{{ __('label.active') }}</span>
                @else
                    <span class="badge dot" style="color:var(--t-light)">{{ __('label.inactive') }}</span>
                @endif
            </div>

            <div class="form-grid">
                <div class="field detail-item">
                    <div class="detail-label">Code</div>
                    <div class="detail-value {{ empty($item->code) ? 'detail-value--empty' : '' }}">
                        {{ $item->code ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Name</div>
                    <div class="detail-value {{ empty($item->name) ? 'detail-value--empty' : '' }}">
                        {{ $item->name ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Redirect To</div>
                    <div class="detail-value {{ empty($item->redirect_to) ? 'detail-value--empty' : '' }}">
                        {{ $item->redirect_to ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Type</div>
                    <div class="detail-value {{ empty($item->type) ? 'detail-value--empty' : '' }}">
                        {{ $item->type ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Category</div>
                    <div class="detail-value {{ empty($item->category) ? 'detail-value--empty' : '' }}">
                        {{ $item->category ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Sort Number</div>
                    <div class="detail-value {{ empty($item->sort_number) ? 'detail-value--empty' : '' }}">
                        {{ $item->sort_number ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Is Submenu</div>
                    <div class="detail-value">
                        @if($item->is_submenu)
                            <span class="badge success dot">Yes / Active</span>
                        @else
                            <span class="badge dot" style="color:var(--t-muted, #94a3b8);">No / Inactive</span>
                        @endif
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Submenu From Id</div>
                    <div class="detail-value {{ empty($item->submenu_from_id) ? 'detail-value--empty' : '' }}">
                        {{ $item->submenu_from_id ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Icon</div>
                    <div class="detail-value {{ empty($item->icon) ? 'detail-value--empty' : '' }}">
                        {{ $item->icon ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Submenu Level</div>
                    <div class="detail-value {{ empty($item->submenu_level) ? 'detail-value--empty' : '' }}">
                        {{ $item->submenu_level ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Text</div>
                    <div class="detail-value {{ empty($item->text) ? 'detail-value--empty' : '' }}">
                        {{ $item->text ?: '-' }}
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
                    <div class="detail-label">Is Footer</div>
                    <div class="detail-value">
                        @if($item->is_footer)
                            <span class="badge success dot">Yes / Active</span>
                        @else
                            <span class="badge dot" style="color:var(--t-muted, #94a3b8);">No / Inactive</span>
                        @endif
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
                <a href="{{ route('admin.menus.edit', $item->id) }}" class="btn btn--primary">Edit Menu</a>
                {{ btn_delete_action(route('admin.menus.destroy', $item->id), null, $item->name ?? 'Menu') }}
                <span class="spacer"></span>
                {{ btn_cancel(route('admin.menus.index')) }}
            </div>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection