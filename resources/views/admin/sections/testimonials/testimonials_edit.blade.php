@extends('admin.layouts.theme', [
    'title' => 'Edit Testimonial',
    'activeMenu' => 'testimonials',
    'breadcrumbsText' => 'Workspace | Testimonials | Edit Testimonial'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Testimonials</span>
            <h1 class="hero-title">Edit Testimonial</h1>
            <p class="hero-sub">{!! __('label.update_record_details_for', ['name' => e($item->name ?? __('label.record'))]) !!}</p>
        </div>
        <div class="hero-actions">
            {{ btn_update(null, 'editForm') }}
            {{ btn_cancel(route('admin.testimonials.index')) }}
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
                    <h2 class="card-title">Edit Testimonial</h2>
                </div>
                <span class="badge {{ $item->is_active ? 'success dot' : 'dot' }}">
                    {{ $item->is_active ? __('label.active') : __('label.inactive') }}
                </span>
            </div>

            <form id="editForm" action="{{ route('admin.testimonials.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field">
                        <label class="field-label" for="name">
                            {{ __('label.name') }} <span class="req">*</span>
                        </label>
                        <input id="name" name="name" class="input @error('name') is-invalid @enderror" type="text" value="{{ old('name', $item->name) }}" required>
                        @error('name')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="occupation">
                            {{ __('label.occupation') }} <span class="req">*</span>
                        </label>
                        <input id="occupation" name="occupation" class="input @error('occupation') is-invalid @enderror" type="text" value="{{ old('occupation', $item->occupation) }}" required>
                        @error('occupation')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="sort_number">
                            {{ __('label.sort_number') }} <span class="req">*</span>
                        </label>
                        <input id="sort_number" name="sort_number" class="input @error('sort_number') is-invalid @enderror" type="text" value="{{ old('sort_number', $item->sort_number) }}" required>
                        @error('sort_number')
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
                    <div class="field">
                        <label class="field-label" for="file_image">
                            {{ __('label.image') }}
                        </label>
                        <div id="preview_image" class="upload-preview-container">
                            @if(old('image', $item->image))
                                @php $currentImgRaw = old('image', $item->image); $currentImg = \Illuminate\Support\Str::startsWith($currentImgRaw, ['http://', 'https://', '//']) ? $currentImgRaw : asset($currentImgRaw); @endphp
                                <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                    <a href="{{ $currentImg }}" class="glightbox" data-gallery="testimonials-edit-images" data-title="Image" style="display:inline-block; line-height:0; text-decoration:none;">
                                        <img src="{{ $currentImg }}" alt="Preview" style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                    </a>
                                    <div style="font-size:12px; line-height:1.4;">
                                        <div style="font-weight:600; color:var(--success, #10b981);">{{ __('label.image_ready') }}</div>
                                        <a href="{{ $currentImg }}" class="glightbox" data-gallery="testimonials-edit-images" data-title="Image" style="color:var(--t-body, #1e293b); text-decoration:underline;">{{ __('label.view_full_image') }}</a>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="input-icon">
                            <span class="ico">
                                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            </span>
                            <input type="file" id="file_image" class="input upload_file @error('image') is-invalid @enderror" accept="image/*" {!! upload_setup_attrs('testimonial', 'image', ['preview' => '#preview_image', 'setvalue' => '#image']) !!}>
                        </div>
                        <input type="hidden" id="image" name="image" value="{{ old('image', $item->image) }}">
                        @error('image')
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

                <div class="form-actions" style="margin-top: 24px;">
                    {{ btn_update() }}
                    <span class="spacer"></span>
                    {{ btn_cancel(route('admin.testimonials.index')) }}
                </div>
            </form>
        </section>
    </div>
</main>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.AppHelper && typeof window.AppHelper.initPublishedToggle === 'function') {
        window.AppHelper.initPublishedToggle('#is_published', '#published_at', '#field_published_at');
    }
});
</script>
@endsection