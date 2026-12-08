@extends('admin.layouts.theme', [
    'title' => 'Attachment Details',
    'activeMenu' => 'attachments',
    'breadcrumbsText' => 'Workspace | Attachments | Details'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Attachments</span>
            <h1 class="hero-title">{{ $item->name ?? 'Record' }}</h1>
            <p class="hero-sub">{{ __('label.complete_details_overview') }}</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.attachments.edit', $item->id) }}" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                Edit Attachment
            </a>
            {{ btn_cancel(route('admin.attachments.index')) }}
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">{{ __('label.information_detail') }}</span>
                    <h2 class="card-title">Attachment overview</h2>
                </div>
                @if($item->is_active)
                    <span class="badge success dot">{{ __('label.active') }}</span>
                @else
                    <span class="badge dot" style="color:var(--t-light)">{{ __('label.inactive') }}</span>
                @endif
            </div>

            <div class="form-grid">
                <div class="field">
                    <label class="field-label">{{ __('label.category') }}</label>
                    <input class="input" type="text" value="{{ $item->category }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.title') }}</label>
                    <input class="input" type="text" value="{{ $item->title }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.subtitle') }}</label>
                    <input class="input" type="text" value="{{ $item->subtitle }}" readonly disabled>
                </div>
                <div class="field span-2">
                    <label class="field-label">{{ __('label.description') }}</label>
                    <textarea class="textarea" readonly disabled>{{ $item->description ?? '-' }}</textarea>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.file') }}</label>
                    <input class="input" type="text" value="{{ $item->file }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.period_month') }}</label>
                    <input class="input" type="text" value="{{ $item->period_month }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.period_year') }}</label>
                    <input class="input" type="text" value="{{ $item->period_year }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.is_published') }}</label>
                    <input class="input" type="text" value="{{ $item->is_published }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.published_at') }}</label>
                    <input class="input" type="text" value="{{ $item->published_at }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.published_by') }}</label>
                    <input class="input" type="text" value="{{ $item->published_by }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">{{ __('label.published_by_name') }}</label>
                    <input class="input" type="text" value="{{ $item->published_by_name }}" readonly disabled>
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
                <a href="{{ route('admin.attachments.edit', $item->id) }}" class="btn btn--primary">Edit Attachment</a>
                {{ btn_delete_action(route('admin.attachments.destroy', $item->id), null, $item->name ?? 'Attachment') }}
                <span class="spacer"></span>
                {{ btn_cancel(route('admin.attachments.index')) }}
            </div>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection