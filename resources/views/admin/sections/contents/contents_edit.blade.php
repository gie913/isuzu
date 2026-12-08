@extends('admin.layouts.theme', [
    'title' => 'Edit Content',
    'activeMenu' => 'contents',
    'breadcrumbsText' => 'Workspace | Contents | Edit Content'
])

@section('css')
<link href="{{ asset('plugins/summernote/summernote-lite.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Contents</span>
            <h1 class="hero-title">Edit Content</h1>
            <p class="hero-sub">{!! __('label.update_record_details_for', ['name' => e($item->title ?? __('label.record'))]) !!}</p>
        </div>
        <div class="hero-actions">
            {{ btn_update(null, 'editForm') }}
            {{ btn_cancel(route('admin.contents.index')) }}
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
                    <h2 class="card-title">Edit Content</h2>
                </div>
                <span class="badge {{ $item->is_active ? 'success dot' : 'dot' }}">
                    {{ $item->is_active ? __('label.active') : __('label.inactive') }}
                </span>
            </div>

            <form id="editForm" action="{{ route('admin.contents.update', $item->id) }}" method="POST">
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
                            {{ __('label.subtitle') }}
                        </label>
                        <input id="subtitle" name="subtitle" class="input @error('subtitle') is-invalid @enderror" type="text" value="{{ old('subtitle', $item->subtitle) }}">
                        @error('subtitle')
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
                                        {{ __('general.meta_description') }}
                                    </label>
                                    <input id="meta_description" name="meta_description" class="input @error('meta_description') is-invalid @enderror" type="text" value="{{ old('meta_description', $item->meta_description) }}">
                                    @error('meta_description')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="field">
                        <label class="field-label" for="image_description">
                            {{ __('label.image_description') }}
                        </label>
                        <input id="image_description" name="image_description" class="input @error('image_description') is-invalid @enderror" type="text" value="{{ old('image_description', $item->image_description) }}">
                        @error('image_description')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="file_image_large">
                            {{ __('label.image_large') }}
                        </label>
                        <div id="preview_image_large" class="upload-preview-container">
                            @if(old('image_large', $item->image_large))
                                @php $currentImgRaw = old('image_large', $item->image_large); $currentImg = \Illuminate\Support\Str::startsWith($currentImgRaw, ['http://', 'https://', '//']) ? $currentImgRaw : asset($currentImgRaw); @endphp
                                <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                    <a href="{{ $currentImg }}" class="glightbox" data-gallery="contents-edit-images" data-title="Image Large" style="display:inline-block; line-height:0; text-decoration:none;">
                                        <img src="{{ $currentImg }}" alt="Preview" style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                    </a>
                                    <div style="font-size:12px; line-height:1.4;">
                                        <div style="font-weight:600; color:var(--success, #10b981);">{{ __('label.image_ready') }}</div>
                                        <a href="{{ $currentImg }}" class="glightbox" data-gallery="contents-edit-images" data-title="Image Large" style="color:var(--t-body, #1e293b); text-decoration:underline;">{{ __('label.view_full_image') }}</a>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="input-icon">
                            <span class="ico">
                                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            </span>
                            <input type="file" id="file_image_large" class="input upload_file @error('image_large') is-invalid @enderror" accept="image/*" {!! upload_setup_attrs('content', 'image_large', ['preview' => '#preview_image_large', 'setvalue' => '#image_large']) !!}>
                        </div>
                        <input type="hidden" id="image_large" name="image_large" value="{{ old('image_large', $item->image_large) }}">
                        @error('image_large')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="file_image_small">
                            {{ __('label.image_small') }}
                        </label>
                        <div id="preview_image_small" class="upload-preview-container">
                            @if(old('image_small', $item->image_small))
                                @php $currentImgRaw = old('image_small', $item->image_small); $currentImg = \Illuminate\Support\Str::startsWith($currentImgRaw, ['http://', 'https://', '//']) ? $currentImgRaw : asset($currentImgRaw); @endphp
                                <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                    <a href="{{ $currentImg }}" class="glightbox" data-gallery="contents-edit-images" data-title="Image Small" style="display:inline-block; line-height:0; text-decoration:none;">
                                        <img src="{{ $currentImg }}" alt="Preview" style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                    </a>
                                    <div style="font-size:12px; line-height:1.4;">
                                        <div style="font-weight:600; color:var(--success, #10b981);">{{ __('label.image_ready') }}</div>
                                        <a href="{{ $currentImg }}" class="glightbox" data-gallery="contents-edit-images" data-title="Image Small" style="color:var(--t-body, #1e293b); text-decoration:underline;">{{ __('label.view_full_image') }}</a>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="input-icon">
                            <span class="ico">
                                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            </span>
                            <input type="file" id="file_image_small" class="input upload_file @error('image_small') is-invalid @enderror" accept="image/*" {!! upload_setup_attrs('content', 'image_small', ['preview' => '#preview_image_small', 'setvalue' => '#image_small']) !!}>
                        </div>
                        <input type="hidden" id="image_small" name="image_small" value="{{ old('image_small', $item->image_small) }}">
                        @error('image_small')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="file_file">
                            {{ __('label.file') }}
                        </label>
                        <div id="preview_file" class="upload-preview-container">
                            @if(old('file', $item->file))
                                @php $currentFile = old('file', $item->file); @endphp
                                <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                    <div style="width:40px; height:40px; border-radius:6px; background:var(--bg-hover, #f1f5f9); display:flex; align-items:center; justify-content:center; color:var(--t-muted, #64748b);">
                                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                    </div>
                                    <div style="font-size:12px; line-height:1.4;">
                                        <div style="font-weight:600; color:var(--success, #10b981);">{{ __('label.file_ready') }}</div>
                                        <a href="{{ \Illuminate\Support\Str::startsWith($currentFile, ['http://', 'https://', '//']) ? $currentFile : asset($currentFile) }}" target="_blank" style="color:var(--t-body, #1e293b); text-decoration:underline;">{{ __('label.download_file') }}</a>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="input-icon">
                            <span class="ico">
                                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            </span>
                            <input type="file" id="file_file" class="input upload_file @error('file') is-invalid @enderror" accept=".pdf,.doc,.docx,.xls,.xlsx" {!! upload_setup_attrs('content', 'file', ['preview' => '#preview_file', 'setvalue' => '#file']) !!}>
                        </div>
                        <input type="hidden" id="file" name="file" value="{{ old('file', $item->file) }}">
                        @error('file')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="activity_datetime">
                            {{ __('label.activity_datetime') }}
                        </label>
                        <input id="activity_datetime" name="activity_datetime" class="input @error('activity_datetime') is-invalid @enderror" type="datetime-local" value="{{ old('activity_datetime', $item->activity_datetime ? \Illuminate\Support\Carbon::parse($item->activity_datetime)->format('Y-m-d\TH:i') : '') }}">
                        @error('activity_datetime')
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
                    <div class="field">
                        <label class="field-label" for="redirect_to">
                            {{ __('label.redirect_to') }}
                        </label>
                        <input id="redirect_to" name="redirect_to" class="input @error('redirect_to') is-invalid @enderror" type="text" value="{{ old('redirect_to', $item->redirect_to) }}">
                        @error('redirect_to')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="location">
                            {{ __('label.location') }}
                        </label>
                        <input id="location" name="location" class="input @error('location') is-invalid @enderror" type="text" value="{{ old('location', $item->location) }}">
                        @error('location')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="show_as_banner">
                            {{ __('general.show_as_banner') }}
                        </label>
                        <div>
                            <input type="hidden" name="show_as_banner" value="0">
                            <label class="ui-switch">
                                <input type="checkbox" id="show_as_banner" name="show_as_banner" value="1" {{ old('show_as_banner', $item->show_as_banner ? '1' : '0') == '1' ? 'checked' : '' }}>
                                <span class="ui-switch-track"></span>
                                <span class="ui-switch-label">{{ __('general.show_as_banner') }}</span>
                            </label>
                        </div>
                        @error('show_as_banner')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-actions" style="margin-top: 24px;">
                    {{ btn_update() }}
                    <span class="spacer"></span>
                    {{ btn_cancel(route('admin.contents.index')) }}
                </div>
            </form>
        </section>

        {{-- Content Details Section --}}
        <section id="content-details" class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">Related Items</span>
                    <h2 class="card-title" style="display:flex; align-items:center; gap:8px;">
                        Content Details
                        <span class="badge">{{ isset($details) ? $details->count() : 0 }}</span>
                    </h2>
                </div>
                <button type="button" id="btnAddContentDetail" class="btn btn--primary">
                    <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Detail
                </button>
            </div>

            @if(isset($details) && $details->isNotEmpty())
                <div class="table-wrap" style="overflow-x:auto;">
                    <table class="data-table" style="width:100%; border-collapse:collapse;">
                        <thead>
                            <tr>
                                <th style="width:70px; text-align:center;">Sort</th>
                                <th style="width:72px;">{{ __('label.image') }}</th>
                                <th>Title / Subtitle</th>
                                <th>Icon / Redirect</th>
                                <th style="width:140px; text-align:right;">{{ __('label.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($details as $dtl)
                                @php
                                    $dtlImgUrl = $dtl->image
                                        ? (\Illuminate\Support\Str::startsWith($dtl->image, ['http://', 'https://', '//']) ? $dtl->image : asset($dtl->image))
                                        : null;
                                    $dtlBgUrl = $dtl->background
                                        ? (\Illuminate\Support\Str::startsWith($dtl->background, ['http://', 'https://', '//']) ? $dtl->background : asset($dtl->background))
                                        : null;
                                    $dtlFileUrl = $dtl->file
                                        ? (\Illuminate\Support\Str::startsWith($dtl->file, ['http://', 'https://', '//']) ? $dtl->file : asset($dtl->file))
                                        : null;
                                    $dtlPayload = [
                                        'id'             => $dtl->id,
                                        'update_url'     => route('admin.contents.details.update', [$item->id, $dtl->id]),
                                        'title'          => $dtl->title ?? '',
                                        'subtitle'       => $dtl->subtitle ?? '',
                                        'description'    => $dtl->description ?? '',
                                        'sort_number'    => $dtl->sort_number ?? 1,
                                        'icon'           => $dtl->icon ?? '',
                                        'redirect_to'    => $dtl->redirect_to ?? '',
                                        'image'          => $dtl->image ?? '',
                                        'image_url'      => $dtlImgUrl ?? '',
                                        'background'     => $dtl->background ?? '',
                                        'background_url' => $dtlBgUrl ?? '',
                                        'file'           => $dtl->file ?? '',
                                        'file_url'       => $dtlFileUrl ?? '',
                                    ];
                                @endphp
                                <tr>
                                    <td style="text-align:center; font-weight:600;">{{ $dtl->sort_number ?? '-' }}</td>
                                    <td>
                                        @if($dtlImgUrl)
                                            <a href="{{ $dtlImgUrl }}" class="glightbox" data-gallery="content-dtl-list" data-title="{{ $dtl->title }}">
                                                <img src="{{ $dtlImgUrl }}" alt="{{ $dtl->title }}" style="width:44px; height:44px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0);">
                                            </a>
                                        @else
                                            <span style="color:var(--t-light, #94a3b8); font-size:12px;">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="font-weight:600;">{{ $dtl->title ?? '-' }}</div>
                                        @if($dtl->subtitle)
                                            <div style="font-size:12.5px; color:var(--t-muted, #64748b);">{{ $dtl->subtitle }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($dtl->icon)
                                            <div style="font-size:12.5px;"><strong>Icon:</strong> {{ $dtl->icon }}</div>
                                        @endif
                                        @if($dtl->redirect_to)
                                            <div style="font-size:12.5px; color:var(--t-muted, #64748b);">{{ $dtl->redirect_to }}</div>
                                        @endif
                                        @if(!$dtl->icon && !$dtl->redirect_to)
                                            <span style="color:var(--t-light, #94a3b8);">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="data-cell-actions" style="justify-content:flex-end; display:flex; gap:6px;">
                                            <button
                                                type="button"
                                                class="btn--icon btn-edit-content-detail"
                                                data-detail='@json($dtlPayload)'
                                                title="Edit Content Detail"
                                                aria-label="Edit Content Detail">
                                                <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </button>
                                            {!! btn_delete(route('admin.contents.details.destroy', [$item->id, $dtl->id]), null, 'Delete Content Detail', null, $dtl->title ?? 'Content Detail') !!}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div style="padding:28px 16px; text-align:center; border:1px dashed var(--border, #e2e8f0); border-radius:8px; color:var(--t-muted, #64748b);">
                    <p style="margin:0 0 10px 0;">No content details added yet.</p>
                    <button type="button" class="btn btn--primary btn-open-add-detail">
                        <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Add First Detail
                    </button>
                </div>
            @endif
        </section>
    </div>
</main>

{{-- Add / Edit Content Detail Modal --}}
<div id="contentDetailModal" style="display:none; position:fixed; inset:0; z-index:1050; background:rgba(15,23,42,0.55); align-items:center; justify-content:center; padding:16px; overflow-y:auto;">
    <div class="card" style="width:100%; max-width:760px; max-height:90vh; overflow-y:auto; margin:auto; position:relative;">
        <div class="card-head" style="margin-bottom:16px;">
            <div class="card-title-wrap">
                <span class="eyebrow">Content Detail</span>
                <h3 id="contentDetailModalTitle" class="card-title" style="margin:0;">Add Content Detail</h3>
            </div>
            <button type="button" id="btnCloseContentDetailModal" class="btn btn--ghost" style="padding:4px 10px;" aria-label="Close">&times;</button>
        </div>

        <form id="contentDetailForm" action="{{ route('admin.contents.details.store', $item->id) }}" method="POST">
            @csrf
            <input type="hidden" id="dtl_form_method" name="_method" value="POST">
            <input type="hidden" name="t_content_id" value="{{ $item->id }}">

            <div class="form-grid">
                <div class="field">
                    <label class="field-label" for="dtl_title">
                        {{ __('label.title') }} <span class="req">*</span>
                    </label>
                    <input id="dtl_title" name="title" class="input" type="text" placeholder="Enter Title" required>
                </div>
                <div class="field">
                    <label class="field-label" for="dtl_subtitle">
                        {{ __('label.subtitle') }}
                    </label>
                    <input id="dtl_subtitle" name="subtitle" class="input" type="text" placeholder="Enter Subtitle">
                </div>
                <div class="field span-2">
                    <label class="field-label" for="dtl_description">{{ __('label.description') }}</label>
                    <textarea id="dtl_description" name="description" class="textarea" rows="3" placeholder="Optional details..."></textarea>
                </div>
                <div class="field">
                    <label class="field-label" for="dtl_sort_number">
                        {{ __('label.sort_number') }} <span class="req">*</span>
                    </label>
                    <input id="dtl_sort_number" name="sort_number" class="input" type="number" min="0" value="{{ isset($details) ? $details->count() + 1 : 1 }}" required>
                </div>
                <div class="field">
                    <label class="field-label" for="dtl_icon">
                        {{ __('label.icon') }}
                    </label>
                    <input id="dtl_icon" name="icon" class="input" type="text" placeholder="Enter Icon">
                </div>
                <div class="field span-2">
                    <label class="field-label" for="dtl_redirect_to">
                        {{ __('label.redirect_to') }}
                    </label>
                    <input id="dtl_redirect_to" name="redirect_to" class="input" type="text" placeholder="Enter Redirect URL">
                </div>

                {{-- Image Upload (module: content-dtl) --}}
                <div class="field">
                    <label class="field-label" for="dtl_file_image">
                        {{ __('label.image') }}
                    </label>
                    <div id="dtl_preview_image" class="upload-preview-container"></div>
                    <div class="input-icon">
                        <span class="ico">
                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        </span>
                        <input type="file" id="dtl_file_image" class="input upload_file" accept="image/*" {!! upload_setup_attrs('content-dtl', 'image', ['preview' => '#dtl_preview_image', 'setvalue' => '#dtl_image']) !!}>
                    </div>
                    <input type="hidden" id="dtl_image" name="image" value="">
                </div>

                {{-- Background Upload (module: content-dtl) --}}
                <div class="field">
                    <label class="field-label" for="dtl_file_background">
                        {{ __('label.background') }}
                    </label>
                    <div id="dtl_preview_background" class="upload-preview-container"></div>
                    <div class="input-icon">
                        <span class="ico">
                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        </span>
                        <input type="file" id="dtl_file_background" class="input upload_file" accept="image/*" {!! upload_setup_attrs('content-dtl', 'background', ['preview' => '#dtl_preview_background', 'setvalue' => '#dtl_background']) !!}>
                    </div>
                    <input type="hidden" id="dtl_background" name="background" value="">
                </div>

                {{-- File Upload (module: content-dtl) --}}
                <div class="field span-2">
                    <label class="field-label" for="dtl_file_file">
                        {{ __('label.file') }}
                    </label>
                    <div id="dtl_preview_file" class="upload-preview-container"></div>
                    <div class="input-icon">
                        <span class="ico">
                            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                        </span>
                        <input type="file" id="dtl_file_file" class="input upload_file" accept=".pdf,.doc,.docx,.xls,.xlsx" {!! upload_setup_attrs('content-dtl', 'file', ['preview' => '#dtl_preview_file', 'setvalue' => '#dtl_file']) !!}>
                    </div>
                    <input type="hidden" id="dtl_file" name="file" value="">
                </div>
            </div>

            <div class="form-actions" style="margin-top:20px;">
                <button type="submit" id="btnSubmitContentDetail" class="btn btn--primary">{{ __('form.save_detail') }}</button>
                <span class="spacer"></span>
                <button type="button" id="btnCancelContentDetailModal" class="btn btn--ghost">{{ __('form.cancel') }}</button>
            </div>
        </form>
    </div>
</div>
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
                    const generated = (window.AppHelper && typeof window.AppHelper.createMetaDescription === 'function')
                        ? window.AppHelper.createMetaDescription(rawVal, 150)
                        : (rawVal || '').substring(0, 150);

                    ['#meta_description', '#image_description'].forEach(selector => {
                        const input = document.querySelector(selector);
                        if (input && (!input.value || input.value.trim() === '')) {
                            input.value = generated;
                            input.dispatchEvent(new Event('input', { bubbles: true }));
                            input.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    });
                }
            }
        });
    }

    if (window.AppHelper && typeof window.AppHelper.initMetaDescriptionSync === 'function') {
        window.AppHelper.initMetaDescriptionSync('#description', '#meta_description', 150, false);
    }

    // Content Details Modal Management
    const modal = document.getElementById('contentDetailModal');
    const form = document.getElementById('contentDetailForm');
    const methodInput = document.getElementById('dtl_form_method');
    const modalTitle = document.getElementById('contentDetailModalTitle');
    const submitBtn = document.getElementById('btnSubmitContentDetail');
    const storeUrl = @json(route('admin.contents.details.store', $item->id));
    const nextSortNumber = {{ isset($details) ? $details->count() + 1 : 1 }};

    function renderImagePreview(containerSelector, url, label) {
        const el = document.querySelector(containerSelector);
        if (!el) return;
        if (!url) {
            el.innerHTML = '';
            return;
        }
        el.innerHTML = `
            <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                <a href="${url}" target="_blank" style="display:inline-block; line-height:0; text-decoration:none;">
                    <img src="${url}" alt="Preview" style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0);">
                </a>
                <div style="font-size:12px; line-height:1.4;">
                    <div style="font-weight:600; color:var(--success, #10b981);">${label} Ready</div>
                    <a href="${url}" target="_blank" style="color:var(--t-body, #1e293b); text-decoration:underline;">{{ __('label.view_full_image') }}</a>
                </div>
            </div>`;
    }

    function renderFilePreview(containerSelector, url) {
        const el = document.querySelector(containerSelector);
        if (!el) return;
        if (!url) {
            el.innerHTML = '';
            return;
        }
        el.innerHTML = `
            <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                <div style="font-size:12px; line-height:1.4;">
                    <div style="font-weight:600; color:var(--success, #10b981);">{{ __('label.file_ready') }}</div>
                    <a href="${url}" target="_blank" style="color:var(--t-body, #1e293b); text-decoration:underline;">{{ __('label.download_file') }}</a>
                </div>
            </div>`;
    }

    function openAddModal() {
        form.action = storeUrl;
        methodInput.value = 'POST';
        modalTitle.textContent = 'Add Content Detail';
        submitBtn.textContent = @json(__('form.save_detail'));

        document.getElementById('dtl_title').value = '';
        document.getElementById('dtl_subtitle').value = '';
        document.getElementById('dtl_description').value = '';
        document.getElementById('dtl_sort_number').value = nextSortNumber;
        document.getElementById('dtl_icon').value = '';
        document.getElementById('dtl_redirect_to').value = '';
        document.getElementById('dtl_image').value = '';
        document.getElementById('dtl_background').value = '';
        document.getElementById('dtl_file').value = '';
        document.getElementById('dtl_file_image').value = '';
        document.getElementById('dtl_file_background').value = '';
        document.getElementById('dtl_file_file').value = '';

        renderImagePreview('#dtl_preview_image', '', 'Image');
        renderImagePreview('#dtl_preview_background', '', 'Background');
        renderFilePreview('#dtl_preview_file', '');

        modal.style.display = 'flex';
    }

    function openEditModal(data) {
        form.action = data.update_url;
        methodInput.value = 'PUT';
        modalTitle.textContent = 'Edit Content Detail';
        submitBtn.textContent = @json(__('form.update_detail'));

        document.getElementById('dtl_title').value = data.title || '';
        document.getElementById('dtl_subtitle').value = data.subtitle || '';
        document.getElementById('dtl_description').value = data.description || '';
        document.getElementById('dtl_sort_number').value = data.sort_number ?? 1;
        document.getElementById('dtl_icon').value = data.icon || '';
        document.getElementById('dtl_redirect_to').value = data.redirect_to || '';
        document.getElementById('dtl_image').value = data.image || '';
        document.getElementById('dtl_background').value = data.background || '';
        document.getElementById('dtl_file').value = data.file || '';
        document.getElementById('dtl_file_image').value = '';
        document.getElementById('dtl_file_background').value = '';
        document.getElementById('dtl_file_file').value = '';

        renderImagePreview('#dtl_preview_image', data.image_url, 'Image');
        renderImagePreview('#dtl_preview_background', data.background_url, 'Background');
        renderFilePreview('#dtl_preview_file', data.file_url);

        modal.style.display = 'flex';
    }

    function closeModal() {
        modal.style.display = 'none';
    }

    const addBtn = document.getElementById('btnAddContentDetail');
    if (addBtn) addBtn.addEventListener('click', openAddModal);

    document.querySelectorAll('.btn-open-add-detail').forEach(btn => {
        btn.addEventListener('click', openAddModal);
    });

    document.querySelectorAll('.btn-edit-content-detail').forEach(btn => {
        btn.addEventListener('click', function () {
            const raw = this.getAttribute('data-detail');
            if (!raw) return;
            try {
                openEditModal(JSON.parse(raw));
            } catch (e) {
                console.error('Failed to parse content detail payload', e);
            }
        });
    });

    const closeBtn = document.getElementById('btnCloseContentDetailModal');
    const cancelBtn = document.getElementById('btnCancelContentDetailModal');
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
    }
});
</script>
@endsection