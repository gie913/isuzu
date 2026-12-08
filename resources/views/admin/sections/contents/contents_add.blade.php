@extends('admin.layouts.theme', [
    'title' => 'Add Content',
    'activeMenu' => 'contents',
    'breadcrumbsText' => 'Workspace | Contents | Add Content'
])

@section('css')
<link href="{{ asset('plugins/summernote/summernote-lite.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Contents</span>
            <h1 class="hero-title">Add Content</h1>
            <p class="hero-sub">{{ __('label.create_new_record_in', ['module' => __('label.content')]) }}</p>
        </div>
        <div class="hero-actions">
            {{ btn_save(null, 'addForm') }}
            <button type="submit" form="addForm" name="save_and_continue" value="1" class="btn btn--ghost">
                Save &amp; Add Details
            </button>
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
                    <h2 class="card-title">Content details</h2>
                </div>
            </div>

            <form id="addForm" action="{{ route('admin.contents.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label class="field-label" for="title">
                            {{ __('label.title') }} <span class="req">*</span>
                        </label>
                        <input id="title" name="title" class="input @error('title') is-invalid @enderror" type="text" placeholder="Enter Title" value="{{ old('title') }}" required>
                        @error('title')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="subtitle">
                            {{ __('label.subtitle') }}
                        </label>
                        <input id="subtitle" name="subtitle" class="input @error('subtitle') is-invalid @enderror" type="text" placeholder="Enter Subtitle" value="{{ old('subtitle') }}">
                        @error('subtitle')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field span-2">
                        <label class="field-label" for="description">{{ __('label.description') }}</label>
                        <textarea id="description" name="description" class="textarea @error('description') is-invalid @enderror" placeholder="Optional details...">{{ old('description') }}</textarea>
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
                                    <input id="slug" name="slug" class="input @error('slug') is-invalid @enderror" type="text" placeholder="Enter Slug" value="{{ old('slug') }}" required>
                                    @error('slug')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="field">
                                    <label class="field-label" for="meta_description">
                                        {{ __('general.meta_description') }}
                                    </label>
                                    <input id="meta_description" name="meta_description" class="input @error('meta_description') is-invalid @enderror" type="text" placeholder="Enter Meta Description" value="{{ old('meta_description') }}">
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
                        <input id="image_description" name="image_description" class="input @error('image_description') is-invalid @enderror" type="text" placeholder="Enter Image Description" value="{{ old('image_description') }}">
                        @error('image_description')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="file_image_large">
                            {{ __('label.image_large') }}
                        </label>
                        <div id="preview_image_large" class="upload-preview-container">
                            @if(old('image_large'))
                                @php $currentImg = \Illuminate\Support\Str::startsWith(old('image_large'), ['http://', 'https://', '//']) ? old('image_large') : asset(old('image_large')); @endphp
                                <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                    <a href="{{ $currentImg }}" class="glightbox" data-gallery="contents-add-images" data-title="Image Large" style="display:inline-block; line-height:0; text-decoration:none;">
                                        <img src="{{ $currentImg }}" alt="Preview" style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                    </a>
                                    <div style="font-size:12px; line-height:1.4;">
                                        <div style="font-weight:600; color:var(--success, #10b981);">{{ __('label.image_ready') }}</div>
                                        <a href="{{ $currentImg }}" class="glightbox" data-gallery="contents-add-images" data-title="Image Large" style="color:var(--t-body, #1e293b); text-decoration:underline;">{{ __('label.view_full_image') }}</a>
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
                        <input type="hidden" id="image_large" name="image_large" value="{{ old('image_large') }}">
                        @error('image_large')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="file_image_small">
                            {{ __('label.image_small') }}
                        </label>
                        <div id="preview_image_small" class="upload-preview-container">
                            @if(old('image_small'))
                                @php $currentImg = \Illuminate\Support\Str::startsWith(old('image_small'), ['http://', 'https://', '//']) ? old('image_small') : asset(old('image_small')); @endphp
                                <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                    <a href="{{ $currentImg }}" class="glightbox" data-gallery="contents-add-images" data-title="Image Small" style="display:inline-block; line-height:0; text-decoration:none;">
                                        <img src="{{ $currentImg }}" alt="Preview" style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                    </a>
                                    <div style="font-size:12px; line-height:1.4;">
                                        <div style="font-weight:600; color:var(--success, #10b981);">{{ __('label.image_ready') }}</div>
                                        <a href="{{ $currentImg }}" class="glightbox" data-gallery="contents-add-images" data-title="Image Small" style="color:var(--t-body, #1e293b); text-decoration:underline;">{{ __('label.view_full_image') }}</a>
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
                        <input type="hidden" id="image_small" name="image_small" value="{{ old('image_small') }}">
                        @error('image_small')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="file_file">
                            {{ __('label.file') }}
                        </label>
                        <div id="preview_file" class="upload-preview-container">
                            @if(old('file'))
                                @php $currentFile = old('file'); @endphp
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
                        <input type="hidden" id="file" name="file" value="{{ old('file') }}">
                        @error('file')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="activity_datetime">
                            {{ __('label.activity_datetime') }}
                        </label>
                        <input id="activity_datetime" name="activity_datetime" class="input @error('activity_datetime') is-invalid @enderror" type="datetime-local" value="{{ old('activity_datetime', now()->format('Y-m-d\TH:i')) }}">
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
                                <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', '1') == '1' ? 'checked' : '' }}>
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
                        <input id="published_at" name="published_at" class="input @error('published_at') is-invalid @enderror" type="datetime-local" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}">
                        @error('published_at')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="redirect_to">
                            {{ __('label.redirect_to') }}
                        </label>
                        <input id="redirect_to" name="redirect_to" class="input @error('redirect_to') is-invalid @enderror" type="text" placeholder="Enter Redirect To" value="{{ old('redirect_to') }}">
                        @error('redirect_to')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="location">
                            {{ __('label.location') }}
                        </label>
                        <input id="location" name="location" class="input @error('location') is-invalid @enderror" type="text" placeholder="Enter Location" value="{{ old('location') }}">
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
                                <input type="checkbox" id="show_as_banner" name="show_as_banner" value="1" {{ old('show_as_banner', '0') == '1' ? 'checked' : '' }}>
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
                    {{ btn_save() }}
                    <button type="submit" name="save_and_continue" value="1" class="btn btn--ghost">
                        Save &amp; Add Details
                    </button>
                    <span class="spacer"></span>
                    {{ btn_cancel(route('admin.contents.index')) }}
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
});
</script>
@endsection