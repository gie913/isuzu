@extends('admin.layouts.theme', [
    'title' => 'Edit halaman',
    'activeMenu' => 'pages',
    'breadcrumbsText' => 'Workspace | halamen | Edit halaman'
])

@section('css')
<link href="{{ asset('plugins/summernote/summernote-lite.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · halamen</span>
            <h1 class="hero-title">Edit halaman</h1>
            <p class="hero-sub">{!! __('label.update_record_details_for', ['name' => e($item->name ?? __('label.record'))]) !!}</p>
        </div>
        <div class="hero-actions">
            {{ btn_update(null, 'editForm') }}
            {{ btn_cancel(route('admin.pages.index')) }}
        </div>
    </section>

    @if ($errors->any())
        <div class="alert danger" style="margin-bottom: 20px;">
            <span class="ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
            <div class="body">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">{{ __('label.information') }}</span>
                    <h2 class="card-title">Edit halaman</h2>
                </div>
                <span class="badge {{ $item->is_active ? 'success dot' : 'dot' }}">
                    {{ $item->is_active ? __('label.active') : __('label.inactive') }}
                </span>
            </div>

            <form id="editForm" action="{{ route('admin.pages.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field">
                        <label class="field-label" for="title">
                            {{ __('label.title') }} <span class="req">*</span>
                        </label>
                        <input id="title" name="title" class="input @error('title') is-invalid @enderror" type="text" value="{{ old('title', $item->title) }}" required>
                        @error('title')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="subtitle">
                            {{ __('label.subtitle') }} <span class="req">*</span>
                        </label>
                        <input id="subtitle" name="subtitle" class="input @error('subtitle') is-invalid @enderror" type="text" value="{{ old('subtitle', $item->subtitle) }}" required>
                        @error('subtitle')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="layout">
                            {{ __('label.layout') }} <span class="req">*</span>
                        </label>
                        <select id="layout" name="layout" class="select @error('layout') is-invalid @enderror" required>
                            <option value="">-- {{ __('general.select') }} Layout --</option>
                            @foreach($layouts ?? [] as $opt)
                                @php
                                    $layoutVal = $opt->list_data ?? $opt->code ?? $opt->id;
                                @endphp
                                <option value="{{ $layoutVal }}" {{ old('layout', $item->layout) == $layoutVal ? 'selected' : '' }}>
                                    {{ $opt->list_data }}
                                </option>
                            @endforeach
                            @if(!empty($item->layout) && !($layouts ?? collect())->pluck('list_data')->contains($item->layout))
                                <option value="{{ $item->layout }}" selected>{{ $item->layout }}</option>
                            @endif
                        </select>
                        @error('layout')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="resource_class">{{ __('label.resource_controller_class') }}</label>
                        <input id="resource_class" name="resource_class" class="input @error('resource_class') is-invalid @enderror" type="text" placeholder="e.g. PageController@index or App\Http\Resources\PageResource" value="{{ old('resource_class', $item->resource_class) }}">
                        <div class="field-help">Optional controller class reference or API resource class name.</div>
                        @error('resource_class')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field span-2">
                        <label class="field-label" for="description">{{ __('label.description') }}</label>
                        <textarea id="description" name="description" class="textarea @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>
                        @error('description')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- SEO Section -->
                    <div class="field span-2">
                        <div class="card" style="border: 1px solid var(--border); padding: 18px; border-radius: 8px; background: var(--bg-card);">
                            <div class="card-head" style="margin-bottom: 14px; padding-bottom: 8px; border-bottom: 1px solid var(--border-soft);">
                                <div class="card-title-wrap">
                                    <span class="eyebrow">{{ __('general.search_engine_optimization') }}</span>
                                    <h3 class="card-title" style="font-size: 15px; margin: 0;">{{ __('general.seo') }}</h3>
                                </div>
                            </div>
                            <div class="form-grid">
                                <div class="field">
                                    <label class="field-label" for="slug">
                                        {{ __('general.slug') }} <span class="req">*</span>
                                    </label>
                                    <input id="slug" name="slug" class="input @error('slug') is-invalid @enderror" type="text" value="{{ old('slug', $item->slug) }}" required>
                                    @error('slug')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="field">
                                    <label class="field-label" for="meta_description">
                                        {{ __('general.meta_description') }} <span class="req">*</span>
                                    </label>
                                    <input id="meta_description" name="meta_description" class="input @error('meta_description') is-invalid @enderror" type="text" value="{{ old('meta_description', $item->meta_description) }}" required>
                                    @error('meta_description')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="field">
                        <label class="field-label" for="file_background">
                            {{ __('label.background') }}
                        </label>
                        <div id="preview_background" class="upload-preview-container">
                            @if(old('background', $item->background))
                                @php $currentImgRaw = old('background', $item->background); $currentImg = \Illuminate\Support\Str::startsWith($currentImgRaw, ['http://', 'https://', '//']) ? $currentImgRaw : asset($currentImgRaw); @endphp
                                <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                    <a href="{{ $currentImg }}" class="glightbox" data-gallery="pages-edit-images" data-title="Background" style="display:inline-block; line-height:0; text-decoration:none;">
                                        <img src="{{ $currentImg }}" alt="Preview" style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                    </a>
                                    <div style="font-size:12px; line-height:1.4;">
                                        <div style="font-weight:600; color:var(--success, #10b981);">{{ __('label.image_ready') }}</div>
                                        <a href="{{ $currentImg }}" class="glightbox" data-gallery="pages-edit-images" data-title="Background" style="color:var(--t-body, #1e293b); text-decoration:underline;">{{ __('label.view_full_image') }}</a>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="input-icon">
                            <span class="ico">
                                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            </span>
                            <input type="file" id="file_background" class="input upload_file @error('background') is-invalid @enderror" accept="image/*" {!! upload_setup_attrs('page', 'background', ['preview' => '#preview_background', 'setvalue' => '#background']) !!}>
                        </div>
                        <input type="hidden" id="background" name="background" value="{{ old('background', $item->background) }}">
                        @error('background')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="is_published">
                            {{ __('general.is_published') }}
                        </label>
                        <div>
                            <input type="hidden" name="is_published" value="0">
                            <label class="ui-switch">
                                <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $item->is_published ? '1' : '0') == '1' ? 'checked' : '' }}>
                                <span class="ui-switch-track"></span>
                                <span class="ui-switch-label">{{ __('general.published') ?? 'Published' }}</span>
                            </label>
                        </div>
                        @error('is_published')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field" id="field_published_at">
                        <label class="field-label" for="published_at">
                            {{ __('general.published_at') }}
                        </label>
                        <input id="published_at" name="published_at" class="input @error('published_at') is-invalid @enderror" type="datetime-local" value="{{ old('published_at', $item->published_at ? \Illuminate\Support\Carbon::parse($item->published_at)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}">
                        @error('published_at')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Page Contents Dual List Box --}}
                <input type="hidden" name="page_contents_submitted" value="1">
                <div class="card" style="margin-top: 24px; border: 1px solid var(--border, #e2e8f0); padding: 18px; border-radius: 8px; background: var(--bg-card);">
                    <div class="card-head" style="margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid var(--border-soft, #e2e8f0);">
                        <div class="card-title-wrap">
                            <span class="eyebrow">Content Assignment</span>
                            <h3 class="card-title" style="font-size: 15px; margin: 0;">Page Contents (Active &amp; Published)</h3>
                        </div>
                        <span class="badge" id="assignedCountBadge">{{ isset($assignedPageContents) ? $assignedPageContents->count() : 0 }} assigned</span>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr auto 1fr; gap: 16px; align-items: stretch;">
                        {{-- Left Box: Available Active & Published Contents --}}
                        <div style="display:flex; flex-direction:column; border:1px solid var(--border, #e2e8f0); border-radius:8px; overflow:hidden; background:var(--bg-sub, #f8fafc);">
                            <div style="padding:10px 12px; border-bottom:1px solid var(--border, #e2e8f0); background:var(--bg-card, #fff);">
                                <div style="font-size:12px; font-weight:600; margin-bottom:6px; color:var(--t-muted, #64748b); text-transform:uppercase; letter-spacing:0.04em;">
                                    Available Contents
                                </div>
                                <input type="text" id="availableContentSearch" class="input" placeholder="Search available contents..." style="width:100%; font-size:13px; padding:6px 10px;">
                            </div>
                            <div id="availableContentList" style="flex:1; min-height:240px; max-height:340px; overflow-y:auto; padding:8px; display:flex; flex-direction:column; gap:6px;">
                                @foreach(($availableContents ?? collect()) as $content)
                                    <div class="pc-listbox-item" data-id="{{ $content->id }}" data-title="{{ $content->title }}" data-slug="{{ $content->slug }}" style="display:flex; align-items:center; gap:8px; padding:8px 10px; border:1px solid var(--border, #e2e8f0); border-radius:6px; background:var(--bg-card, #fff);">
                                        <label style="display:flex; align-items:center; gap:10px; flex:1; min-width:0; cursor:pointer; margin:0;">
                                            <input type="checkbox" class="pc-check-available" value="{{ $content->id }}">
                                            <div style="flex:1; min-width:0;">
                                                <div style="font-size:13px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $content->title }}</div>
                                                @if($content->slug)
                                                    <div style="font-size:11.5px; color:var(--t-muted, #64748b); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">/{{ $content->slug }}</div>
                                                @endif
                                            </div>
                                        </label>
                                        @if(!empty($contentAccess->can_create))
                                            <div style="display:flex; align-items:center; gap:4px;">
                                                <a href="{{ route('admin.contents.show', $content->id) }}" target="_blank" class="btn btn--ghost" style="padding:2px 7px; font-size:12px;" title="View Content">View</a>
                                                <a href="{{ route('admin.contents.edit', $content->id) }}" target="_blank" class="btn btn--ghost" style="padding:2px 7px; font-size:12px;" title="Edit Content">Edit</a>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Center Controls --}}
                        <div style="display:flex; flex-direction:column; justify-content:center; gap:8px;">
                            <button type="button" id="btnMoveToAssigned" class="btn btn--primary" title="Move checked to page">
                                {{ __('form.add') }} &rarr;
                            </button>
                            <button type="button" id="btnMoveToAvailable" class="btn btn--ghost" title="Remove checked from page">
                                &larr; {{ __('form.remove') }}
                            </button>
                        </div>

                        {{-- Right Box: Assigned Contents (Ordered by sort_number) --}}
                        <div style="display:flex; flex-direction:column; border:1px solid var(--border, #e2e8f0); border-radius:8px; overflow:hidden; background:var(--bg-sub, #f8fafc);">
                            <div style="padding:10px 12px; border-bottom:1px solid var(--border, #e2e8f0); background:var(--bg-card, #fff);">
                                <div style="font-size:12px; font-weight:600; color:var(--t-muted, #64748b); text-transform:uppercase; letter-spacing:0.04em;">
                                    Assigned to This Page (Sort Order)
                                </div>
                                <div style="font-size:11.5px; color:var(--t-light, #94a3b8); margin-top:2px;">
                                    Use &uarr; / &darr; to change display order
                                </div>
                            </div>
                            <div id="assignedContentList" style="flex:1; min-height:240px; max-height:340px; overflow-y:auto; padding:8px; display:flex; flex-direction:column; gap:6px;">
                                @foreach(($assignedPageContents ?? collect()) as $idx => $pc)
                                    @if($pc->content)
                                        <div class="pc-assigned-item" data-id="{{ $pc->content->id }}" data-title="{{ $pc->content->title }}" data-slug="{{ $pc->content->slug }}" style="display:flex; align-items:center; gap:8px; padding:8px 10px; border:1px solid var(--border, #e2e8f0); border-radius:6px; background:var(--bg-card, #fff);">
                                            <input type="checkbox" class="pc-check-assigned" value="{{ $pc->content->id }}">
                                            <span class="badge pc-sort-badge" style="min-width:28px; text-align:center;">#{{ $idx + 1 }}</span>
                                            <div style="flex:1; min-width:0;">
                                                <div style="font-size:13px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $pc->content->title }}</div>
                                                @if($pc->content->slug)
                                                    <div style="font-size:11.5px; color:var(--t-muted, #64748b); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">/{{ $pc->content->slug }}</div>
                                                @endif
                                            </div>
                                            <div style="display:flex; align-items:center; gap:4px;">
                                                <button type="button" class="btn btn--ghost pc-move-up" style="padding:2px 7px; font-size:12px;" title="Move up">&uarr;</button>
                                                @if(!empty($contentAccess->can_create))
                                                    <a href="{{ route('admin.contents.show', $pc->content->id) }}" target="_blank" class="btn btn--ghost" style="padding:2px 7px; font-size:12px;" title="View Content">
                                                        View
                                                    </a>
                                                    <a href="{{ route('admin.contents.edit', $pc->content->id) }}" target="_blank" class="btn btn--ghost" style="padding:2px 7px; font-size:12px;" title="Edit Content">
                                                        Edit
                                                    </a>
                                                @endif
                                                <button type="button" class="btn btn--ghost pc-move-down" style="padding:2px 7px; font-size:12px;" title="Move down">&darr;</button>
                                            </div>
                                            <input type="hidden" name="content_ids[]" value="{{ $pc->content->id }}">
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions" style="margin-top: 24px;">
                    {{ btn_update() }}
                    <span class="spacer"></span>
                    {{ btn_cancel(route('admin.pages.index')) }}
                </div>
            </form>
        </section>
    </div>
</main>
@endsection

@section('js')
<script src="{{ asset('plugins/datatable/1.12.1/js/jquery.js') }}"></script>
<script src="{{ asset('plugins/summernote/summernote-lite.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.AppHelper && typeof window.AppHelper.initSluggable === 'function') {
        window.AppHelper.initSluggable('#title', '#slug', false);
    }

    if (window.AppHelper && typeof window.AppHelper.initPublishedToggle === 'function') {
        window.AppHelper.initPublishedToggle('#is_published', '#published_at', '#field_published_at');
    }

    if (window.jQuery && typeof window.jQuery.fn.summernote === 'function') {
        $('#description').summernote({
            placeholder: 'Enter Description...',
            tabsize: 2,
            height: 250,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            callbacks: {
                onBlur: function () {
                    const rawVal = $('#description').summernote('code') || '';
                    const metaDescInput = document.querySelector('#meta_description');
                    if (metaDescInput && (!metaDescInput.value || metaDescInput.value.trim() === '')) {
                        if (window.AppHelper && typeof window.AppHelper.createMetaDescription === 'function') {
                            metaDescInput.value = window.AppHelper.createMetaDescription(rawVal, 150);
                        } else {
                            metaDescInput.value = (rawVal || '').substring(0, 150);
                        }
                        metaDescInput.dispatchEvent(new Event('input', { bubbles: true }));
                        metaDescInput.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                }
            }
        });
    }

    if (window.AppHelper && typeof window.AppHelper.initMetaDescriptionSync === 'function') {
        window.AppHelper.initMetaDescriptionSync('#description', '#meta_description', 150, false);
    }

    // Page Contents Dual List Box
    const availableList = document.getElementById('availableContentList');
    const assignedList = document.getElementById('assignedContentList');
    const searchInput = document.getElementById('availableContentSearch');
    const btnMoveToAssigned = document.getElementById('btnMoveToAssigned');
    const btnMoveToAvailable = document.getElementById('btnMoveToAvailable');
    const assignedCountBadge = document.getElementById('assignedCountBadge');
    const canManageContent = @json(!empty($contentAccess->can_create));
    const contentShowUrlTemplate = @json(route('admin.contents.show', '__ID__'));
    const contentEditUrlTemplate = @json(route('admin.contents.edit', '__ID__'));

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function refreshAssignedOrder() {
        if (!assignedList) return;
        const items = assignedList.querySelectorAll('.pc-assigned-item');
        items.forEach((el, idx) => {
            const badge = el.querySelector('.pc-sort-badge');
            if (badge) badge.textContent = '#' + (idx + 1);
        });
        if (assignedCountBadge) {
            assignedCountBadge.textContent = items.length + ' assigned';
        }
    }

    function createAvailableElement(id, title, slug) {
        const div = document.createElement('div');
        div.className = 'pc-listbox-item';
        div.dataset.id = id;
        div.dataset.title = title;
        div.dataset.slug = slug || '';
        div.style.cssText = 'display:flex; align-items:center; gap:8px; padding:8px 10px; border:1px solid var(--border, #e2e8f0); border-radius:6px; background:var(--bg-card, #fff);';
        const showUrl = contentShowUrlTemplate.replace('__ID__', encodeURIComponent(id));
        const editUrl = contentEditUrlTemplate.replace('__ID__', encodeURIComponent(id));
        const actionLinksHtml = canManageContent
            ? `<div style="display:flex; align-items:center; gap:4px;">
                   <a href="${showUrl}" target="_blank" class="btn btn--ghost" style="padding:2px 7px; font-size:12px;" title="View Content">View</a>
                   <a href="${editUrl}" target="_blank" class="btn btn--ghost" style="padding:2px 7px; font-size:12px;" title="Edit Content">Edit</a>
               </div>`
            : '';
        div.innerHTML = `
            <label style="display:flex; align-items:center; gap:10px; flex:1; min-width:0; cursor:pointer; margin:0;">
                <input type="checkbox" class="pc-check-available" value="${escapeHtml(id)}">
                <div style="flex:1; min-width:0;">
                    <div style="font-size:13px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${escapeHtml(title)}</div>
                    ${slug ? `<div style="font-size:11.5px; color:var(--t-muted, #64748b); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">/${escapeHtml(slug)}</div>` : ''}
                </div>
            </label>
            ${actionLinksHtml}`;
        return div;
    }

    function createAssignedElement(id, title, slug) {
        const div = document.createElement('div');
        div.className = 'pc-assigned-item';
        div.dataset.id = id;
        div.dataset.title = title;
        div.dataset.slug = slug || '';
        div.style.cssText = 'display:flex; align-items:center; gap:8px; padding:8px 10px; border:1px solid var(--border, #e2e8f0); border-radius:6px; background:var(--bg-card, #fff);';
        const showUrl = contentShowUrlTemplate.replace('__ID__', encodeURIComponent(id));
        const editUrl = contentEditUrlTemplate.replace('__ID__', encodeURIComponent(id));
        const actionLinksHtml = canManageContent
            ? `<a href="${showUrl}" target="_blank" class="btn btn--ghost" style="padding:2px 7px; font-size:12px;" title="View Content">View</a>
               <a href="${editUrl}" target="_blank" class="btn btn--ghost" style="padding:2px 7px; font-size:12px;" title="Edit Content">Edit</a>`
            : '';
        div.innerHTML = `
            <input type="checkbox" class="pc-check-assigned" value="${escapeHtml(id)}">
            <span class="badge pc-sort-badge" style="min-width:28px; text-align:center;">#1</span>
            <div style="flex:1; min-width:0;">
                <div style="font-size:13px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${escapeHtml(title)}</div>
                ${slug ? `<div style="font-size:11.5px; color:var(--t-muted, #64748b); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">/${escapeHtml(slug)}</div>` : ''}
            </div>
            <div style="display:flex; align-items:center; gap:4px;">
                <button type="button" class="btn btn--ghost pc-move-up" style="padding:2px 7px; font-size:12px;" title="Move up">&uarr;</button>
                ${actionLinksHtml}
                <button type="button" class="btn btn--ghost pc-move-down" style="padding:2px 7px; font-size:12px;" title="Move down">&darr;</button>
            </div>
            <input type="hidden" name="content_ids[]" value="${escapeHtml(id)}">`;
        return div;
    }

    if (btnMoveToAssigned && availableList && assignedList) {
        btnMoveToAssigned.addEventListener('click', function () {
            const checked = availableList.querySelectorAll('.pc-check-available:checked');
            checked.forEach(cb => {
                const row = cb.closest('.pc-listbox-item');
                if (!row) return;
                const el = createAssignedElement(row.dataset.id, row.dataset.title, row.dataset.slug);
                assignedList.appendChild(el);
                row.remove();
            });
            refreshAssignedOrder();
        });
    }

    if (btnMoveToAvailable && availableList && assignedList) {
        btnMoveToAvailable.addEventListener('click', function () {
            const checked = assignedList.querySelectorAll('.pc-check-assigned:checked');
            checked.forEach(cb => {
                const row = cb.closest('.pc-assigned-item');
                if (!row) return;
                const el = createAvailableElement(row.dataset.id, row.dataset.title, row.dataset.slug);
                availableList.appendChild(el);
                row.remove();
            });
            refreshAssignedOrder();
        });
    }

    if (assignedList) {
        assignedList.addEventListener('click', function (e) {
            const upBtn = e.target.closest('.pc-move-up');
            const downBtn = e.target.closest('.pc-move-down');
            if (upBtn) {
                const row = upBtn.closest('.pc-assigned-item');
                if (row && row.previousElementSibling) {
                    assignedList.insertBefore(row, row.previousElementSibling);
                    refreshAssignedOrder();
                }
            } else if (downBtn) {
                const row = downBtn.closest('.pc-assigned-item');
                if (row && row.nextElementSibling) {
                    assignedList.insertBefore(row.nextElementSibling, row);
                    refreshAssignedOrder();
                }
            }
        });
    }

    if (searchInput && availableList) {
        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            availableList.querySelectorAll('.pc-listbox-item').forEach(item => {
                const title = (item.dataset.title || '').toLowerCase();
                const slug = (item.dataset.slug || '').toLowerCase();
                item.style.display = (!q || title.includes(q) || slug.includes(q)) ? 'flex' : 'none';
            });
        });
    }
});
</script>
@endsection