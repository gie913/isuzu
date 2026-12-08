@extends('admin.layouts.theme', [
    'title' => 'General Data Details',
    'activeMenu' => 'general_datas',
    'breadcrumbsText' => 'Workspace | General Datas | Details'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · General Datas</span>
            <h1 class="hero-title">{{ $item->name ?? 'Record' }}</h1>
            <p class="hero-sub">{{ __('label.complete_details_overview') }}</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.general_datas.edit', $item->id) }}" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                Edit General Data
            </a>
            {{ btn_cancel(route('admin.general_datas.index')) }}
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">{{ __('label.information_detail') }}</span>
                    <h2 class="card-title">General Data overview</h2>
                </div>
                @if($item->is_active)
                    <span class="badge success dot">{{ __('label.active') }}</span>
                @else
                    <span class="badge dot" style="color:var(--t-light)">{{ __('label.inactive') }}</span>
                @endif
            </div>

            <div class="form-grid">
                <div class="field">
                    <label class="field-label">{{ __('label.group') }}</label>
                    <input class="input" type="text" value="{{ $item->group_ }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.code') }}</label>
                    <input class="input" type="text" value="{{ $item->code }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.sort_number') }}</label>
                    <input class="input" type="text" value="{{ $item->sort_number }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.list_data') }}</label>
                    <input class="input" type="text" value="{{ $item->list_data }}" readonly disabled>
                </div>
                <div class="field span-2">
                    <label class="field-label">{{ __('label.description') }}</label>
                    <textarea class="textarea" readonly disabled>{{ $item->description ?? '-' }}</textarea>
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
                <a href="{{ route('admin.general_datas.edit', $item->id) }}" class="btn btn--primary">Edit General Data</a>
                {{ btn_delete_action(route('admin.general_datas.destroy', $item->id), null, $item->name ?? 'General Data') }}
                <span class="spacer"></span>
                {{ btn_cancel(route('admin.general_datas.index')) }}
            </div>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection