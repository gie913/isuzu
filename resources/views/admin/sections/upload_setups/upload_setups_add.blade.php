@extends('admin.layouts.theme', [
    'title' => 'Add Upload setup',
    'activeMenu' => 'upload_setups',
    'breadcrumbsText' => 'Workspace | Upload setups | Add Upload setup'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Upload setups</span>
            <h1 class="hero-title">Add Upload setup</h1>
            <p class="hero-sub">{{ __('label.create_new_record_in', ['module' => __('label.upload_setup')]) }}</p>
        </div>
        <div class="hero-actions">
            {{ btn_save(null, 'addForm') }}
            {{ btn_cancel(route('admin.upload_setups.index')) }}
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
                    <h2 class="card-title">Upload setup details</h2>
                </div>
            </div>

            <form id="addForm" action="{{ route('admin.upload_setups.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label class="field-label" for="m_module_id">
                            {{ __('label.m_module_id') }} <span class="req">*</span>
                        </label>
                        <input id="m_module_id" name="m_module_id" class="input @error('m_module_id') is-invalid @enderror" type="text" placeholder="Enter M Module Id" value="{{ old('m_module_id') }}" required>
                        @error('m_module_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="name">
                            {{ __('label.name') }} <span class="req">*</span>
                        </label>
                        <input id="name" name="name" class="input @error('name') is-invalid @enderror" type="text" placeholder="Enter Name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="path">
                            {{ __('label.path') }} <span class="req">*</span>
                        </label>
                        <input id="path" name="path" class="input @error('path') is-invalid @enderror" type="text" placeholder="Enter Path" value="{{ old('path') }}" required>
                        @error('path')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="type">
                            {{ __('label.type') }} <span class="req">*</span>
                        </label>
                        <input id="type" name="type" class="input @error('type') is-invalid @enderror" type="text" placeholder="Enter Type" value="{{ old('type') }}" required>
                        @error('type')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="allowed_files">
                            {{ __('label.allowed_files') }} <span class="req">*</span>
                        </label>
                        <input id="allowed_files" name="allowed_files" class="input @error('allowed_files') is-invalid @enderror" type="text" placeholder="Enter Allowed Files" value="{{ old('allowed_files') }}" required>
                        @error('allowed_files')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="is_resized">
                            {{ __('label.is_resized') }} <span class="req">*</span>
                        </label>
                        <input id="is_resized" name="is_resized" class="input @error('is_resized') is-invalid @enderror" type="text" placeholder="Enter Is Resized" value="{{ old('is_resized') }}" required>
                        @error('is_resized')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="pic_height">
                            {{ __('label.pic_height') }} <span class="req">*</span>
                        </label>
                        <input id="pic_height" name="pic_height" class="input @error('pic_height') is-invalid @enderror" type="text" placeholder="Enter Pic Height" value="{{ old('pic_height') }}" required>
                        @error('pic_height')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="pic_width">
                            {{ __('label.pic_width') }} <span class="req">*</span>
                        </label>
                        <input id="pic_width" name="pic_width" class="input @error('pic_width') is-invalid @enderror" type="text" placeholder="Enter Pic Width" value="{{ old('pic_width') }}" required>
                        @error('pic_width')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="is_cropped">
                            {{ __('label.is_cropped') }} <span class="req">*</span>
                        </label>
                        <input id="is_cropped" name="is_cropped" class="input @error('is_cropped') is-invalid @enderror" type="text" placeholder="Enter Is Cropped" value="{{ old('is_cropped') }}" required>
                        @error('is_cropped')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="ratio_height">
                            {{ __('label.ratio_height') }} <span class="req">*</span>
                        </label>
                        <input id="ratio_height" name="ratio_height" class="input @error('ratio_height') is-invalid @enderror" type="text" placeholder="Enter Ratio Height" value="{{ old('ratio_height') }}" required>
                        @error('ratio_height')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="ratio_width">
                            {{ __('label.ratio_width') }} <span class="req">*</span>
                        </label>
                        <input id="ratio_width" name="ratio_width" class="input @error('ratio_width') is-invalid @enderror" type="text" placeholder="Enter Ratio Width" value="{{ old('ratio_width') }}" required>
                        @error('ratio_width')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="using_thumb">
                            {{ __('label.using_thumb') }} <span class="req">*</span>
                        </label>
                        <input id="using_thumb" name="using_thumb" class="input @error('using_thumb') is-invalid @enderror" type="text" placeholder="Enter Using Thumb" value="{{ old('using_thumb') }}" required>
                        @error('using_thumb')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="thumb_height">
                            {{ __('label.thumb_height') }} <span class="req">*</span>
                        </label>
                        <input id="thumb_height" name="thumb_height" class="input @error('thumb_height') is-invalid @enderror" type="text" placeholder="Enter Thumb Height" value="{{ old('thumb_height') }}" required>
                        @error('thumb_height')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="thumb_width">
                            {{ __('label.thumb_width') }} <span class="req">*</span>
                        </label>
                        <input id="thumb_width" name="thumb_width" class="input @error('thumb_width') is-invalid @enderror" type="text" placeholder="Enter Thumb Width" value="{{ old('thumb_width') }}" required>
                        @error('thumb_width')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="max_size">
                            {{ __('label.max_size') }} <span class="req">*</span>
                        </label>
                        <input id="max_size" name="max_size" class="input @error('max_size') is-invalid @enderror" type="text" placeholder="Enter Max Size" value="{{ old('max_size') }}" required>
                        @error('max_size')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="is_external_storage">
                            {{ __('label.is_external_storage') }} <span class="req">*</span>
                        </label>
                        <input id="is_external_storage" name="is_external_storage" class="input @error('is_external_storage') is-invalid @enderror" type="text" placeholder="Enter Is External Storage" value="{{ old('is_external_storage') }}" required>
                        @error('is_external_storage')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-actions" style="margin-top: 24px;">
                    {{ btn_save() }}
                    <span class="spacer"></span>
                    {{ btn_cancel(route('admin.upload_setups.index')) }}
                </div>
            </form>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection