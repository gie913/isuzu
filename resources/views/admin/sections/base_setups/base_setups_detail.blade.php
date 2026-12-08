@extends('admin.layouts.theme', [
    'title' => 'Base Setup Details',
    'activeMenu' => 'base_setups',
    'breadcrumbsText' => 'Workspace | Base Setups | Details'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Base Setups</span>
            <h1 class="hero-title">{{ $item->name ?? 'Record' }}</h1>
            <p class="hero-sub">{{ __('label.complete_details_overview') }}</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.base_setups.edit', $item->id) }}" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                Edit Base Setup
            </a>
            {{ btn_cancel(route('admin.base_setups.index')) }}
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">{{ __('label.information_detail') }}</span>
                    <h2 class="card-title">Base Setup overview</h2>
                </div>
                @if($item->is_active)
                    <span class="badge success dot">{{ __('label.active') }}</span>
                @else
                    <span class="badge dot" style="color:var(--t-light)">{{ __('label.inactive') }}</span>
                @endif
            </div>

            <div class="form-grid">
                <div class="field">
                    <label class="field-label">{{ __('label.title') }}</label>
                    <input class="input" type="text" value="{{ $item->title }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.meta_description') }}</label>
                    <input class="input" type="text" value="{{ $item->meta_description }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.meta_keyword') }}</label>
                    <input class="input" type="text" value="{{ $item->meta_keyword }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.long_description') }}</label>
                    <input class="input" type="text" value="{{ $item->long_description }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.using_dual_lang') }}</label>
                    <input class="input" type="text" value="{{ $item->using_dual_lang }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.default_lang') }}</label>
                    <input class="input" type="text" value="{{ $item->default_lang }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.primary_image_src') }}</label>
                    <input class="input" type="text" value="{{ $item->primary_image_src }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.secondary_image_src') }}</label>
                    <input class="input" type="text" value="{{ $item->secondary_image_src }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.alternative1_image_src') }}</label>
                    <input class="input" type="text" value="{{ $item->alternative1_image_src }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.alternative2_image_src') }}</label>
                    <input class="input" type="text" value="{{ $item->alternative2_image_src }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.alternative_image_src') }}</label>
                    <input class="input" type="text" value="{{ $item->alternative_image_src }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.x_icon_src') }}</label>
                    <input class="input" type="text" value="{{ $item->x_icon_src }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.author') }}</label>
                    <input class="input" type="text" value="{{ $item->author }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.address') }}</label>
                    <input class="input" type="text" value="{{ $item->address }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.contact') }}</label>
                    <input class="input" type="text" value="{{ $item->contact }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.dashboard_theme_config') }}</label>
                    <input class="input" type="text" value="{{ $item->dashboard_theme_config }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.asset_version') }}</label>
                    <input class="input" type="text" value="{{ $item->asset_version }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.additional_scripts') }}</label>
                    <input class="input" type="text" value="{{ $item->additional_scripts }}" readonly disabled>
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
                <a href="{{ route('admin.base_setups.edit', $item->id) }}" class="btn btn--primary">Edit Base Setup</a>
                {{ btn_delete_action(route('admin.base_setups.destroy', $item->id), null, $item->name ?? 'Base Setup') }}
                <span class="spacer"></span>
                {{ btn_cancel(route('admin.base_setups.index')) }}
            </div>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection