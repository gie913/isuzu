@extends('admin.layouts.theme', [
    'title' => __('general.edit_product'),
    'activeMenu' => 'products',
    'breadcrumbsText' => 'Workspace | ' . __('general.product') . ' | ' . __('general.edit_product')
])

@section('css')
<link href="{{ asset('plugins/summernote/summernote-lite.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · {{ __('general.product') }}</span>
            <h1 class="hero-title">{{ __('general.edit_product') }}</h1>
            <p class="hero-sub">Update record details for <strong>{{ $item->name ?? 'Record' }}</strong>.</p>
        </div>
        <div class="hero-actions">
            <button type="submit" form="editForm" class="btn btn--primary">
                {{ __('form.submit') }}
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn--ghost">
                {{ __('form.back') }}
            </a>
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
                    <span class="eyebrow">{{ __('general.information') }}</span>
                    <h2 class="card-title">{{ __('general.edit_product') }}</h2>
                </div>
                <span class="badge {{ $item->is_active ? 'success dot' : 'dot' }}">
                    {{ $item->is_active ? __('general.active') : __('general.inactive') }}
                </span>
            </div>

            <form id="editForm" action="{{ route('admin.products.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field span-2">
                        <label class="field-label" for="name">
                            {{ __('general.product_name') }} <span class="req">*</span>
                        </label>
                        <input id="name" name="name" class="input @error('name') is-invalid @enderror" type="text" value="{{ old('name', $item->name) }}" required>
                        @error('name')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="m_product_type_id">
                            {{ __('general.product_type') }} <span class="req">*</span>
                        </label>
                        <select id="m_product_type_id" name="m_product_type_id" class="select @error('m_product_type_id') is-invalid @enderror" required>
                            <option value="">-- {{ __('general.select') }} {{ __('general.product_type') }} --</option>
                            @foreach($productTypes ?? [] as $opt)
                                <option value="{{ $opt->id }}" {{ (old('m_product_type_id', $item->m_product_type_id ?? $item->product_type) == $opt->id || old('product_type', $item->product_type) == $opt->id) ? 'selected' : '' }}>
                                    {{ $opt->list_data }}
                                </option>
                            @endforeach
                        </select>
                        @error('m_product_type_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="product_category_id">
                            {{ __('general.product_category') }} <span class="req">*</span>
                        </label>
                        <select id="product_category_id" name="product_category_id" class="select @error('product_category_id') is-invalid @enderror" required>
                            <option value="">-- {{ __('general.select') }} {{ __('general.product_category') }} --</option>
                            @foreach($productCategories ?? [] as $opt)
                                <option value="{{ $opt->id }}" {{ (old('product_category_id', $item->product_category_id ?? $item->m_product_category_id ?? $item->product_category) == $opt->id || old('m_product_category_id', $item->product_category) == $opt->id || old('product_category', $item->product_category) == $opt->id) ? 'selected' : '' }}>
                                    {{ $opt->list_data }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_category_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="wheel_configuration_id">
                            {{ __('general.wheel_configuration') }} <span class="req">*</span>
                        </label>
                        <select id="wheel_configuration_id" name="wheel_configuration_id" class="select @error('wheel_configuration_id') is-invalid @enderror" required>
                            <option value="">-- {{ __('general.select') }} {{ __('general.wheel_configuration') }} --</option>
                            @foreach($wheelConfigurations ?? [] as $opt)
                                <option value="{{ $opt->id }}" {{ old('wheel_configuration_id', $item->wheel_configuration_id) == $opt->id ? 'selected' : '' }}>
                                    {{ $opt->list_data }}
                                </option>
                            @endforeach
                        </select>
                        @error('wheel_configuration_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="load_capacity_id">
                            {{ __('general.load_capacity') }} <span class="req">*</span>
                        </label>
                        <select id="load_capacity_id" name="load_capacity_id" class="select @error('load_capacity_id') is-invalid @enderror" required>
                            <option value="">-- {{ __('general.select') }} {{ __('general.load_capacity') }} --</option>
                            @foreach($loadCapacities ?? [] as $opt)
                                <option value="{{ $opt->id }}" {{ old('load_capacity_id', $item->load_capacity_id) == $opt->id ? 'selected' : '' }}>
                                    {{ $opt->list_data }}
                                </option>
                            @endforeach
                        </select>
                        @error('load_capacity_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="wheelbase_id">
                            {{ __('general.wheelbase') }} <span class="req">*</span>
                        </label>
                        <select id="wheelbase_id" name="wheelbase_id" class="select @error('wheelbase_id') is-invalid @enderror" required>
                            <option value="">-- {{ __('general.select') }} {{ __('general.wheelbase') }} --</option>
                            @foreach($wheelbases ?? [] as $opt)
                                <option value="{{ $opt->id }}" {{ old('wheelbase_id', $item->wheelbase_id) == $opt->id ? 'selected' : '' }}>
                                    {{ $opt->list_data }}
                                </option>
                            @endforeach
                        </select>
                        @error('wheelbase_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="horse_power_id">
                            {{ __('general.horse_power') }} <span class="req">*</span>
                        </label>
                        <select id="horse_power_id" name="horse_power_id" class="select @error('horse_power_id') is-invalid @enderror" required>
                            <option value="">-- {{ __('general.select') }} {{ __('general.horse_power') }} --</option>
                            @foreach($horsePowers ?? [] as $opt)
                                <option value="{{ $opt->id }}" {{ old('horse_power_id', $item->horse_power_id) == $opt->id ? 'selected' : '' }}>
                                    {{ $opt->list_data }}
                                </option>
                            @endforeach
                        </select>
                        @error('horse_power_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="seating_capacity_id">
                            {{ __('general.seating_capacity') }} <span class="req">*</span>
                        </label>
                        <select id="seating_capacity_id" name="seating_capacity_id" class="select @error('seating_capacity_id') is-invalid @enderror" required>
                            <option value="">-- {{ __('general.select') }} {{ __('general.seating_capacity') }} --</option>
                            @foreach($seatingCapacities ?? [] as $opt)
                                <option value="{{ $opt->id }}" {{ old('seating_capacity_id', $item->seating_capacity_id) == $opt->id ? 'selected' : '' }}>
                                    {{ $opt->list_data }}
                                </option>
                            @endforeach
                        </select>
                        @error('seating_capacity_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="production_year">
                            {{ __('general.production_year') }} <span class="req">*</span>
                        </label>
                        <input id="production_year" name="production_year" class="input @error('production_year') is-invalid @enderror" type="text" inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="{{ old('production_year', $item->production_year) }}" required maxlength="4">
                        @error('production_year')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="price">
                            {{ __('general.price') }} <span class="req">*</span>
                        </label>
                        <input id="price" name="price" class="input money-input @error('price') is-invalid @enderror" type="text" value="{{ old('price', $item->price ? number_format($item->price, 0, ',', '.') : '') }}" required autocomplete="off">
                        @error('price')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field span-2">
                        <label class="field-label">
                            {{ __('general.product_application') }}
                        </label>
                        @php
                            $selectedApps = old('product_applications', $item->productApplications ? $item->productApplications->pluck('product_application_name')->toArray() : []);
                        @endphp
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 12px; padding: 14px; background: var(--bg-card); border: 1px solid var(--border); border-radius: 8px;">
                            @foreach($productApplications ?? [] as $app)
                                @php
                                    $isChecked = in_array($app->id, (array) old('product_applications', [])) 
                                        || in_array($app->list_data, (array) $selectedApps) 
                                        || in_array($app->code, (array) $selectedApps);
                                @endphp
                                <label class="check">
                                    <input type="checkbox" name="product_applications[]" value="{{ $app->id }}" {{ $isChecked ? 'checked' : '' }}>
                                    <span class="box"></span>
                                    <span>{{ $app->list_data }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('product_applications')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field span-2">
                        <label class="field-label" for="description">{{ __('general.description') }}</label>
                        <textarea id="description" name="description" class="textarea @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>
                        @error('description')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Media & Documents Card Section -->
                    <div class="field span-2">
                        <div class="card" style="border: 1px solid var(--border); padding: 18px; border-radius: 8px; background: var(--bg-card);">
                            <div class="card-head" style="margin-bottom: 14px; padding-bottom: 8px; border-bottom: 1px solid var(--border-soft);">
                                <div class="card-title-wrap">
                                    <span class="eyebrow">{{ __('general.media') ?? 'Media & Documents' }}</span>
                                    <h3 class="card-title" style="font-size: 15px; margin: 0;">{{ __('general.files_and_media') ?? 'Images & Document' }}</h3>
                                </div>
                            </div>
                            <div class="form-grid">
                                <!-- Image 1 -->
                                <div class="field">
                                    <label class="field-label" for="file_image1_src">
                                        {{ __('general.image1_src') }}
                                    </label>
                                    <div id="preview_image1_src" class="upload-preview-container">
                                        @if(old('image1_src', $item->image1_src))
                                            @php $rawImg1 = old('image1_src', $item->image1_src); $img1 = Str::startsWith($rawImg1, ['http://', 'https://', '//']) ? $rawImg1 : asset($rawImg1); @endphp
                                            <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                                <a href="{{ $img1 }}" class="glightbox" data-gallery="product-edit-images" data-title="{{ __('general.image1_src') }}" style="display:inline-block; line-height:0; text-decoration:none;">
                                                    <img src="{{ $img1 }}" alt="Preview" style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                                </a>
                                                <div style="font-size:12px; line-height:1.4;">
                                                    <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                                    <a href="{{ $img1 }}" class="glightbox" data-gallery="product-edit-images" data-title="{{ __('general.image1_src') }}" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="input-icon">
                                        <span class="ico">
                                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                        </span>
                                        <input type="file" id="file_image1_src" class="input upload_file @error('image1_src') is-invalid @enderror" accept="image/*" {!! upload_setup_attrs('product', 'image', ['preview' => '#preview_image1_src', 'setvalue' => '#image1_src']) !!}>
                                    </div>
                                    <input type="hidden" id="image1_src" name="image1_src" value="{{ old('image1_src', $item->image1_src) }}">
                                    @error('image1_src')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Image 2 -->
                                <div class="field">
                                    <label class="field-label" for="file_image2_src">
                                        {{ __('general.image2_src') }}
                                    </label>
                                    <div id="preview_image2_src" class="upload-preview-container">
                                        @if(old('image2_src', $item->image2_src))
                                            @php $rawImg2 = old('image2_src', $item->image2_src); $img2 = Str::startsWith($rawImg2, ['http://', 'https://', '//']) ? $rawImg2 : asset($rawImg2); @endphp
                                            <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                                <a href="{{ $img2 }}" class="glightbox" data-gallery="product-edit-images" data-title="{{ __('general.image2_src') }}" style="display:inline-block; line-height:0; text-decoration:none;">
                                                    <img src="{{ $img2 }}" alt="Preview" style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                                </a>
                                                <div style="font-size:12px; line-height:1.4;">
                                                    <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                                    <a href="{{ $img2 }}" class="glightbox" data-gallery="product-edit-images" data-title="{{ __('general.image2_src') }}" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="input-icon">
                                        <span class="ico">
                                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                        </span>
                                        <input type="file" id="file_image2_src" class="input upload_file @error('image2_src') is-invalid @enderror" accept="image/*" {!! upload_setup_attrs('product', 'image', ['preview' => '#preview_image2_src', 'setvalue' => '#image2_src']) !!}>
                                    </div>
                                    <input type="hidden" id="image2_src" name="image2_src" value="{{ old('image2_src', $item->image2_src) }}">
                                    @error('image2_src')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Image 3 -->
                                <div class="field">
                                    <label class="field-label" for="file_image3_src">
                                        {{ __('general.image3_src') }}
                                    </label>
                                    <div id="preview_image3_src" class="upload-preview-container">
                                        @if(old('image3_src', $item->image3_src))
                                            @php $rawImg3 = old('image3_src', $item->image3_src); $img3 = Str::startsWith($rawImg3, ['http://', 'https://', '//']) ? $rawImg3 : asset($rawImg3); @endphp
                                            <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                                <a href="{{ $img3 }}" class="glightbox" data-gallery="product-edit-images" data-title="{{ __('general.image3_src') }}" style="display:inline-block; line-height:0; text-decoration:none;">
                                                    <img src="{{ $img3 }}" alt="Preview" style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                                </a>
                                                <div style="font-size:12px; line-height:1.4;">
                                                    <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                                    <a href="{{ $img3 }}" class="glightbox" data-gallery="product-edit-images" data-title="{{ __('general.image3_src') }}" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="input-icon">
                                        <span class="ico">
                                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                        </span>
                                        <input type="file" id="file_image3_src" class="input upload_file @error('image3_src') is-invalid @enderror" accept="image/*" {!! upload_setup_attrs('product', 'image', ['preview' => '#preview_image3_src', 'setvalue' => '#image3_src']) !!}>
                                    </div>
                                    <input type="hidden" id="image3_src" name="image3_src" value="{{ old('image3_src', $item->image3_src) }}">
                                    @error('image3_src')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Image 4 -->
                                <div class="field">
                                    <label class="field-label" for="file_image4_src">
                                        {{ __('general.image4_src') }}
                                    </label>
                                    <div id="preview_image4_src" class="upload-preview-container">
                                        @if(old('image4_src', $item->image4_src))
                                            @php $rawImg4 = old('image4_src', $item->image4_src); $img4 = Str::startsWith($rawImg4, ['http://', 'https://', '//']) ? $rawImg4 : asset($rawImg4); @endphp
                                            <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                                <a href="{{ $img4 }}" class="glightbox" data-gallery="product-edit-images" data-title="{{ __('general.image4_src') }}" style="display:inline-block; line-height:0; text-decoration:none;">
                                                    <img src="{{ $img4 }}" alt="Preview" style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                                </a>
                                                <div style="font-size:12px; line-height:1.4;">
                                                    <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                                    <a href="{{ $img4 }}" class="glightbox" data-gallery="product-edit-images" data-title="{{ __('general.image4_src') }}" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="input-icon">
                                        <span class="ico">
                                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                        </span>
                                        <input type="file" id="file_image4_src" class="input upload_file @error('image4_src') is-invalid @enderror" accept="image/*" {!! upload_setup_attrs('product', 'image', ['preview' => '#preview_image4_src', 'setvalue' => '#image4_src']) !!}>
                                    </div>
                                    <input type="hidden" id="image4_src" name="image4_src" value="{{ old('image4_src', $item->image4_src) }}">
                                    @error('image4_src')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Image 5 -->
                                <div class="field">
                                    <label class="field-label" for="file_image5_src">
                                        {{ __('general.image5_src') }}
                                    </label>
                                    <div id="preview_image5_src" class="upload-preview-container">
                                        @if(old('image5_src', $item->image5_src))
                                            @php $rawImg5 = old('image5_src', $item->image5_src); $img5 = Str::startsWith($rawImg5, ['http://', 'https://', '//']) ? $rawImg5 : asset($rawImg5); @endphp
                                            <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                                <a href="{{ $img5 }}" class="glightbox" data-gallery="product-edit-images" data-title="{{ __('general.image5_src') }}" style="display:inline-block; line-height:0; text-decoration:none;">
                                                    <img src="{{ $img5 }}" alt="Preview" style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                                </a>
                                                <div style="font-size:12px; line-height:1.4;">
                                                    <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                                    <a href="{{ $img5 }}" class="glightbox" data-gallery="product-edit-images" data-title="{{ __('general.image5_src') }}" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="input-icon">
                                        <span class="ico">
                                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                        </span>
                                        <input type="file" id="file_image5_src" class="input upload_file @error('image5_src') is-invalid @enderror" accept="image/*" {!! upload_setup_attrs('product', 'image', ['preview' => '#preview_image5_src', 'setvalue' => '#image5_src']) !!}>
                                    </div>
                                    <input type="hidden" id="image5_src" name="image5_src" value="{{ old('image5_src', $item->image5_src) }}">
                                    @error('image5_src')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Document / File -->
                                <div class="field">
                                    <label class="field-label" for="file_file">
                                        {{ __('general.file') }}
                                    </label>
                                    <div id="preview_file" class="upload-preview-container">
                                        @if(old('file', $item->file))
                                            @php $currentFile = old('file', $item->file); @endphp
                                            <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                                <div style="width:40px; height:40px; border-radius:6px; background:var(--bg-hover, #f1f5f9); display:flex; align-items:center; justify-content:center; color:var(--t-muted, #64748b);">
                                                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                                </div>
                                                <div style="font-size:12px; line-height:1.4;">
                                                    <div style="font-weight:600; color:var(--success, #10b981);">File Ready</div>
                                                    <a href="{{ Str::startsWith($currentFile, 'http') ? $currentFile : asset($currentFile) }}" target="_blank" style="color:var(--t-body, #1e293b); text-decoration:underline;">Download file</a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="input-icon">
                                        <span class="ico">
                                            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                        </span>
                                        <input type="file" id="file_file" class="input upload_file @error('file') is-invalid @enderror" accept=".pdf,.doc,.docx,.xls,.xlsx" {!! upload_setup_attrs('product', 'file', ['preview' => '#preview_file', 'setvalue' => '#file']) !!}>
                                    </div>
                                    <input type="hidden" id="file" name="file" value="{{ old('file', $item->file) }}">
                                    @error('file')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- SEO Section (Moved below general.media) -->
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
                        <label class="field-label" for="tag">
                            {{ __('general.tag') }}
                        </label>
                        <select id="tag" name="tag" class="select @error('tag') is-invalid @enderror">
                            <option value="">-- {{ __('general.select') }} {{ __('general.tag') }} --</option>
                            @foreach($tags ?? [] as $opt)
                                @php
                                    $tagVal = $opt->list_data ?? $opt->key ?? $opt->id;
                                @endphp
                                <option value="{{ $tagVal }}" {{ old('tag', $item->tag) == $tagVal ? 'selected' : '' }}>
                                    {{ $opt->list_data }}
                                </option>
                            @endforeach
                            @if(!empty($item->tag) && !($tags ?? collect())->pluck('list_data')->contains($item->tag))
                                <option value="{{ $item->tag }}" selected>{{ $item->tag }}</option>
                            @endif
                        </select>
                        @error('tag')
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
                    <button type="submit" class="btn btn--primary">{{ __('form.submit') }}</button>
                    <span class="spacer"></span>
                    <a href="{{ route('admin.products.index') }}" class="btn btn--ghost">{{ __('form.back') }}</a>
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
        window.AppHelper.initSluggable('#name', '#slug', false);
    }

    if (window.jQuery && typeof window.jQuery.fn.summernote === 'function') {
        $('#description').summernote({
            placeholder: 'Enter product description...',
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
});
</script>
@endsection