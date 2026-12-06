@extends('admin.layouts.theme', [
    'title' => 'Message Details',
    'activeMenu' => 'messages',
    'breadcrumbsText' => 'Workspace | Messages | Details'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Messages</span>
            <h1 class="hero-title">{{ $item->name ?? 'Record' }}</h1>
            <p class="hero-sub">Complete details and metadata overview.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.messages.edit', $item->id) }}" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                Edit Message
            </a>
            {{ btn_cancel(route('admin.messages.index')) }}
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">Information detail</span>
                    <h2 class="card-title">Message overview</h2>
                </div>
                @if($item->is_active)
                    <span class="badge success dot">{{ __('label.active') }}</span>
                @else
                    <span class="badge dot" style="color:var(--t-light)">{{ __('label.inactive') }}</span>
                @endif
            </div>

            <div class="form-grid">
                <div class="field">
                    <label class="field-label">From User Id</label>
                    <input class="input" type="text" value="{{ $item->from_user_id }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">To User Id</label>
                    <input class="input" type="text" value="{{ $item->to_user_id }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">Name</label>
                    <input class="input" type="text" value="{{ $item->name }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">Phone</label>
                    <input class="input" type="text" value="{{ $item->phone }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">Email</label>
                    <input class="input" type="text" value="{{ $item->email }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">Address</label>
                    <input class="input" type="text" value="{{ $item->address }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">Category</label>
                    <input class="input" type="text" value="{{ $item->category }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">Message</label>
                    <input class="input" type="text" value="{{ $item->message }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">Status</label>
                    <input class="input" type="text" value="{{ $item->status }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">Is Replied</label>
                    <input class="input" type="text" value="{{ $item->is_replied }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">Replied At</label>
                    <input class="input" type="text" value="{{ $item->replied_at }}" readonly disabled>
                </div>
                <div class="field">
                    <label class="field-label">Read At</label>
                    <input class="input" type="text" value="{{ $item->read_at }}" readonly disabled>
                </div>

                <!-- Audit & System Meta Separator -->
                <div class="field span-2" style="margin-top: 10px; padding-top: 16px; border-top: 1px dashed var(--border, #e2e8f0);">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="eyebrow" style="color: var(--t-light, #64748b);">Audit & System Information</span>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label">{{ __('label.created_at') }}</label>
                    <input class="input" type="text" value="{{ $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '-' }}" readonly disabled>
                </div>

                <div class="field">
                    <label class="field-label">Created By</label>
                    <input class="input" type="text" value="{{ $item->creator ? ($item->creator->name . ($item->creator->username ? ' (@' . $item->creator->username . ')' : '')) : ($item->created_by ?? '-') }}" readonly disabled>
                </div>

                <div class="field">
                    <label class="field-label">Updated At</label>
                    <input class="input" type="text" value="{{ $item->updated_at ? $item->updated_at->format('Y-m-d H:i:s') : '-' }}" readonly disabled>
                </div>

                <div class="field">
                    <label class="field-label">Updated By</label>
                    <input class="input" type="text" value="{{ $item->updater ? ($item->updater->name . ($item->updater->username ? ' (@' . $item->updater->username . ')' : '')) : ($item->updated_by ?? '-') }}" readonly disabled>
                </div>
            </div>

            <div class="form-actions" style="margin-top: 24px;">
                <a href="{{ route('admin.messages.edit', $item->id) }}" class="btn btn--primary">Edit Message</a>
                {{ btn_delete_action(route('admin.messages.destroy', $item->id), null, $item->name ?? 'Message') }}
                <span class="spacer"></span>
                {{ btn_cancel(route('admin.messages.index')) }}
            </div>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection