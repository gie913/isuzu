@extends('admin.layouts.theme', [
    'title' => 'Upload setup Details',
    'activeMenu' => 'upload_setups',
    'breadcrumbsText' => 'Workspace | Upload setups | Details'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Upload setups</span>
            <h1 class="hero-title">{{ $item->name ?? 'Record' }}</h1>
            <p class="hero-sub">{{ __('label.complete_details_overview') }}</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.upload_setups.edit', $item->id) }}" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                Edit Upload setup
            </a>
            {{ btn_cancel(route('admin.upload_setups.index')) }}
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">{{ __('label.information_detail') }}</span>
                    <h2 class="card-title">Upload setup overview</h2>
                </div>
                @if($item->is_active)
                    <span class="badge success dot">{{ __('label.active') }}</span>
                @else
                    <span class="badge dot" style="color:var(--t-light)">{{ __('label.inactive') }}</span>
                @endif
            </div>

            <div class="form-grid">
                <div class="field">
                    <label class="field-label">{{ __('label.m_module_id') }}</label>
                    <input class="input" type="text" value="{{ $item->m_module_id }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.name') }}</label>
                    <input class="input" type="text" value="{{ $item->name }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.path') }}</label>
                    <input class="input" type="text" value="{{ $item->path }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.type') }}</label>
                    <input class="input" type="text" value="{{ $item->type }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.allowed_files') }}</label>
                    <input class="input" type="text" value="{{ $item->allowed_files }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.is_resized') }}</label>
                    <input class="input" type="text" value="{{ $item->is_resized }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.pic_height') }}</label>
                    <input class="input" type="text" value="{{ $item->pic_height }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.pic_width') }}</label>
                    <input class="input" type="text" value="{{ $item->pic_width }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.is_cropped') }}</label>
                    <input class="input" type="text" value="{{ $item->is_cropped }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.ratio_height') }}</label>
                    <input class="input" type="text" value="{{ $item->ratio_height }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.ratio_width') }}</label>
                    <input class="input" type="text" value="{{ $item->ratio_width }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.using_thumb') }}</label>
                    <input class="input" type="text" value="{{ $item->using_thumb }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.thumb_height') }}</label>
                    <input class="input" type="text" value="{{ $item->thumb_height }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.thumb_width') }}</label>
                    <input class="input" type="text" value="{{ $item->thumb_width }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.max_size') }}</label>
                    <input class="input" type="text" value="{{ $item->max_size }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.is_external_storage') }}</label>
                    <input class="input" type="text" value="{{ $item->is_external_storage }}" readonly disabled>
                </div>

                <!-- Audit & System Meta Separator -->
                <div class="field span-2" style="margin-top: 10px; padding-top: 16px; border-top: 1px dashed var(--border, #e2e8f0);">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="eyebrow" style="color: var(--t-light, #64748b);">{{ __('label.audit_system_information') }}</span>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label">{{ __('label.created_at') }}</label>
                    <input class="input" type="text" value="{{ $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '-' }}" readonly disabled>
                </div>

                <div class="field">
                    <label class="field-label">{{ __('label.created_by') }}</label>
                    <input class="input" type="text" value="{{ $item->creator ? ($item->creator->name . ($item->creator->username ? ' (@' . $item->creator->username . ')' : '')) : ($item->created_by ?? '-') }}" readonly disabled>
                </div>

                <div class="field">
                    <label class="field-label">{{ __('label.updated_at') }}</label>
                    <input class="input" type="text" value="{{ $item->updated_at ? $item->updated_at->format('Y-m-d H:i:s') : '-' }}" readonly disabled>
                </div>

                <div class="field">
                    <label class="field-label">{{ __('label.updated_by') }}</label>
                    <input class="input" type="text" value="{{ $item->updater ? ($item->updater->name . ($item->updater->username ? ' (@' . $item->updater->username . ')' : '')) : ($item->updated_by ?? '-') }}" readonly disabled>
                </div>
            </div>

            <div class="form-actions" style="margin-top: 24px;">
                <a href="{{ route('admin.upload_setups.edit', $item->id) }}" class="btn btn--primary">Edit Upload setup</a>
                {{ btn_delete_action(route('admin.upload_setups.destroy', $item->id), null, $item->name ?? 'Upload setup') }}
                <span class="spacer"></span>
                {{ btn_cancel(route('admin.upload_setups.index')) }}
            </div>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection