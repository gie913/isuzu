@extends('admin.layouts.theme', [
    'title' => __('general.product_details') ?? 'Products Details',
    'activeMenu' => 'products',
    'breadcrumbsText' => 'Workspace | ' . __('general.product') . ' | ' . __('general.product_details')
])

@section('css')
<style>
.detail-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.detail-label {
    font-size: 11.5px;
    font-weight: 500;
    color: var(--t-muted, #64748b);
    letter-spacing: 0.02em;
    text-transform: uppercase;
}
.detail-value {
    font-size: 14.5px;
    font-weight: 500;
    color: var(--t-base, #1e293b);
    line-height: 1.5;
    word-break: break-word;
}
.detail-value--empty {
    color: var(--t-light, #94a3b8);
    font-style: italic;
    font-weight: 400;
}
.detail-value--text {
    line-height: 1.6;
    white-space: pre-wrap;
    background: var(--bg-hover, #f8fafc);
    border: 1px solid var(--border-soft, #eef1f5);
    padding: 12px 14px;
    border-radius: 8px;
    font-weight: 400;
}
</style>
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · {{ __('general.product') }}</span>
            <h1 class="hero-title">{{ $item->name ?? 'Record' }}</h1>
            <p class="hero-sub">Complete details and metadata overview.</p>
        </div>
        <div class="hero-actions">
            @if(!empty($access->can_update))
            <a href="{{ route('admin.products.edit', $item->id) }}" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                {{ __('general.edit_product') }}
            </a>
            @endif
            <a href="{{ route('admin.products.index') }}" class="btn btn--ghost">
                {{ __('form.back') }}
            </a>
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">{{ __('general.information') }}</span>
                    <h2 class="card-title">{{ __('general.product_details') }}</h2>
                </div>
                <span class="badge {{ $item->is_active ? 'success dot' : 'dot' }}">
                    {{ $item->is_active ? __('general.active') : __('general.inactive') }}
                </span>
            </div>

            <div class="form-grid">
                <!-- Product Name -->
                <div class="field span-2 detail-item">
                    <div class="detail-label">{{ __('general.product_name') }}</div>
                    <div class="detail-value" style="font-size: 16px; font-weight: 600;">
                        {{ $item->name ?: '-' }}
                    </div>
                </div>

                <!-- Product Type -->
                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.product_type') }}</div>
                    @php
                        $typeName = $item->productTypeRelation ? $item->productTypeRelation->list_data : null;
                        if (!$typeName && isset($productTypes)) {
                            $match = $productTypes->firstWhere('id', $item->product_type);
                            $typeName = $match ? $match->list_data : null;
                        }
                    @endphp
                    <div class="detail-value {{ !$typeName && !$item->product_type ? 'detail-value--empty' : '' }}">
                        {{ $typeName ?: ($item->product_type ?: '-') }}
                    </div>
                </div>

                <!-- Product Category -->
                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.product_category') }}</div>
                    @php
                        $catName = $item->productCategoryRelation ? $item->productCategoryRelation->list_data : null;
                        if (!$catName && isset($productCategories)) {
                            $match = $productCategories->firstWhere('id', $item->product_category);
                            $catName = $match ? $match->list_data : null;
                        }
                    @endphp
                    <div class="detail-value {{ !$catName && !$item->product_category ? 'detail-value--empty' : '' }}">
                        {{ $catName ?: ($item->product_category ?: '-') }}
                    </div>
                </div>

                <!-- Wheel Configuration -->
                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.wheel_configuration') }}</div>
                    @php
                        $wheelName = $item->wheelConfigurationRelation ? $item->wheelConfigurationRelation->list_data : null;
                        if (!$wheelName && isset($wheelConfigurations)) {
                            $match = $wheelConfigurations->firstWhere('id', $item->wheel_configuration_id);
                            $wheelName = $match ? $match->list_data : null;
                        }
                    @endphp
                    <div class="detail-value {{ !$wheelName && !$item->wheel_configuration_id ? 'detail-value--empty' : '' }}">
                        {{ $wheelName ?: ($item->wheel_configuration_id ?: '-') }}
                    </div>
                </div>

                <!-- Load Capacity -->
                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.load_capacity') }}</div>
                    @php
                        $loadName = $item->loadCapacityRelation ? $item->loadCapacityRelation->list_data : null;
                        if (!$loadName && isset($loadCapacities)) {
                            $match = $loadCapacities->firstWhere('id', $item->load_capacity_id);
                            $loadName = $match ? $match->list_data : null;
                        }
                    @endphp
                    <div class="detail-value {{ !$loadName && !$item->load_capacity_id ? 'detail-value--empty' : '' }}">
                        {{ $loadName ?: ($item->load_capacity_id ?: '-') }}
                    </div>
                </div>

                <!-- Wheelbase -->
                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.wheelbase') }}</div>
                    @php
                        $wheelbaseName = $item->wheelbaseRelation ? $item->wheelbaseRelation->list_data : null;
                        if (!$wheelbaseName && isset($wheelbases)) {
                            $match = $wheelbases->firstWhere('id', $item->wheelbase_id);
                            $wheelbaseName = $match ? $match->list_data : null;
                        }
                    @endphp
                    <div class="detail-value {{ !$wheelbaseName && !$item->wheelbase_id ? 'detail-value--empty' : '' }}">
                        {{ $wheelbaseName ?: ($item->wheelbase_id ?: '-') }}
                    </div>
                </div>

                <!-- Horse Power -->
                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.horse_power') }}</div>
                    @php
                        $hpName = $item->horsePowerRelation ? $item->horsePowerRelation->list_data : null;
                        if (!$hpName && isset($horsePowers)) {
                            $match = $horsePowers->firstWhere('id', $item->horse_power_id);
                            $hpName = $match ? $match->list_data : null;
                        }
                    @endphp
                    <div class="detail-value {{ !$hpName && !$item->horse_power_id ? 'detail-value--empty' : '' }}">
                        {{ $hpName ?: ($item->horse_power_id ?: '-') }}
                    </div>
                </div>

                <!-- Seating Capacity -->
                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.seating_capacity') }}</div>
                    @php
                        $seatName = $item->seatingCapacityRelation ? $item->seatingCapacityRelation->list_data : null;
                        if (!$seatName && isset($seatingCapacities)) {
                            $match = $seatingCapacities->firstWhere('id', $item->seating_capacity_id);
                            $seatName = $match ? $match->list_data : null;
                        }
                    @endphp
                    <div class="detail-value {{ !$seatName && !$item->seating_capacity_id ? 'detail-value--empty' : '' }}">
                        {{ $seatName ?: ($item->seating_capacity_id ?: '-') }}
                    </div>
                </div>

                <!-- Production Year -->
                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.production_year') }}</div>
                    <div class="detail-value {{ !$item->production_year ? 'detail-value--empty' : '' }}">
                        {{ $item->production_year ?: '-' }}
                    </div>
                </div>

                <!-- Price -->
                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.price') }}</div>
                    <div class="detail-value {{ !$item->price ? 'detail-value--empty' : '' }}" style="font-weight: 600; color: var(--primary, #2563eb);">
                        {{ $item->price ? 'Rp ' . number_format($item->price, 0, ',', '.') : '-' }}
                    </div>
                </div>

                <!-- Product Application -->
                <div class="field span-2 detail-item">
                    <div class="detail-label">{{ __('general.product_application') }}</div>
                    @php
                        $activeApps = $item->productApplications ?? collect();
                    @endphp
                    @if($activeApps->count() > 0)
                        <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 2px;">
                            @foreach($activeApps as $app)
                                <span class="badge primary" style="font-size: 13px; padding: 5px 12px; border-radius: 6px;">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-right: 4px;"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    {{ $app->product_application_name }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <div class="detail-value detail-value--empty">-</div>
                    @endif
                </div>

                <!-- Description -->
                <div class="field span-2 detail-item">
                    <div class="detail-label">{{ __('general.description') }}</div>
                    <div class="detail-value {{ !empty($item->description) ? 'detail-value--text' : 'detail-value--empty' }}">
                        @if(!empty($item->description))
                            {!! $item->description !!}
                        @else
                            -
                        @endif
                    </div>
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
                            <div class="field detail-item">
                                <div class="detail-label">{{ __('general.image1_src') }}</div>
                                @if(!empty($item->image1_src))
                                    @php $img1 = Str::startsWith($item->image1_src, ['http://', 'https://', '//']) ? $item->image1_src : asset($item->image1_src); @endphp
                                    <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                                        <a href="{{ $img1 }}" class="glightbox" data-gallery="product-images" data-title="{{ __('general.image1_src') }}" style="display:inline-block; line-height:0; text-decoration:none;">
                                            <img src="{{ $img1 }}" alt="Preview" style="width:52px; height:52px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                        </a>
                                        <div style="font-size:12px; line-height:1.4;">
                                            <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                            <a href="{{ $img1 }}" class="glightbox" data-gallery="product-images" data-title="{{ __('general.image1_src') }}" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                                        </div>
                                    </div>
                                @else
                                    <div class="detail-value detail-value--empty">-</div>
                                @endif
                            </div>

                            <!-- Image 2 -->
                            <div class="field detail-item">
                                <div class="detail-label">{{ __('general.image2_src') }}</div>
                                @if(!empty($item->image2_src))
                                    @php $img2 = Str::startsWith($item->image2_src, ['http://', 'https://', '//']) ? $item->image2_src : asset($item->image2_src); @endphp
                                    <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                                        <a href="{{ $img2 }}" class="glightbox" data-gallery="product-images" data-title="{{ __('general.image2_src') }}" style="display:inline-block; line-height:0; text-decoration:none;">
                                            <img src="{{ $img2 }}" alt="Preview" style="width:52px; height:52px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                        </a>
                                        <div style="font-size:12px; line-height:1.4;">
                                            <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                            <a href="{{ $img2 }}" class="glightbox" data-gallery="product-images" data-title="{{ __('general.image2_src') }}" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                                        </div>
                                    </div>
                                @else
                                    <div class="detail-value detail-value--empty">-</div>
                                @endif
                            </div>

                            <!-- Image 3 -->
                            <div class="field detail-item">
                                <div class="detail-label">{{ __('general.image3_src') }}</div>
                                @if(!empty($item->image3_src))
                                    @php $img3 = Str::startsWith($item->image3_src, ['http://', 'https://', '//']) ? $item->image3_src : asset($item->image3_src); @endphp
                                    <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                                        <a href="{{ $img3 }}" class="glightbox" data-gallery="product-images" data-title="{{ __('general.image3_src') }}" style="display:inline-block; line-height:0; text-decoration:none;">
                                            <img src="{{ $img3 }}" alt="Preview" style="width:52px; height:52px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                        </a>
                                        <div style="font-size:12px; line-height:1.4;">
                                            <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                            <a href="{{ $img3 }}" class="glightbox" data-gallery="product-images" data-title="{{ __('general.image3_src') }}" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                                        </div>
                                    </div>
                                @else
                                    <div class="detail-value detail-value--empty">-</div>
                                @endif
                            </div>

                            <!-- Image 4 -->
                            <div class="field detail-item">
                                <div class="detail-label">{{ __('general.image4_src') }}</div>
                                @if(!empty($item->image4_src))
                                    @php $img4 = Str::startsWith($item->image4_src, ['http://', 'https://', '//']) ? $item->image4_src : asset($item->image4_src); @endphp
                                    <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                                        <a href="{{ $img4 }}" class="glightbox" data-gallery="product-images" data-title="{{ __('general.image4_src') }}" style="display:inline-block; line-height:0; text-decoration:none;">
                                            <img src="{{ $img4 }}" alt="Preview" style="width:52px; height:52px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                        </a>
                                        <div style="font-size:12px; line-height:1.4;">
                                            <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                            <a href="{{ $img4 }}" class="glightbox" data-gallery="product-images" data-title="{{ __('general.image4_src') }}" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                                        </div>
                                    </div>
                                @else
                                    <div class="detail-value detail-value--empty">-</div>
                                @endif
                            </div>

                            <!-- Image 5 -->
                            <div class="field detail-item">
                                <div class="detail-label">{{ __('general.image5_src') }}</div>
                                @if(!empty($item->image5_src))
                                    @php $img5 = Str::startsWith($item->image5_src, ['http://', 'https://', '//']) ? $item->image5_src : asset($item->image5_src); @endphp
                                    <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                                        <a href="{{ $img5 }}" class="glightbox" data-gallery="product-images" data-title="{{ __('general.image5_src') }}" style="display:inline-block; line-height:0; text-decoration:none;">
                                            <img src="{{ $img5 }}" alt="Preview" style="width:52px; height:52px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                        </a>
                                        <div style="font-size:12px; line-height:1.4;">
                                            <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                            <a href="{{ $img5 }}" class="glightbox" data-gallery="product-images" data-title="{{ __('general.image5_src') }}" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                                        </div>
                                    </div>
                                @else
                                    <div class="detail-value detail-value--empty">-</div>
                                @endif
                            </div>

                            <!-- Document / File -->
                            <div class="field detail-item">
                                <div class="detail-label">{{ __('general.file') }}</div>
                                @if(!empty($item->file))
                                    @php $currentFile = $item->file; @endphp
                                    <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                                        <div style="width:40px; height:40px; border-radius:6px; background:var(--bg-hover, #f1f5f9); display:flex; align-items:center; justify-content:center; color:var(--t-muted, #64748b);">
                                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                        </div>
                                        <div style="font-size:12px; line-height:1.4;">
                                            <div style="font-weight:600; color:var(--success, #10b981);">File Ready</div>
                                            <a href="{{ Str::startsWith($currentFile, 'http') ? $currentFile : asset($currentFile) }}" target="_blank" style="color:var(--t-body, #1e293b); text-decoration:underline;">Download file</a>
                                        </div>
                                    </div>
                                @else
                                    <div class="detail-value detail-value--empty">-</div>
                                @endif
                            </div>
                        </div>
                    </div>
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
                            <div class="field detail-item">
                                <div class="detail-label">{{ __('general.slug') }}</div>
                                <div class="detail-value {{ !$item->slug ? 'detail-value--empty' : '' }}" style="font-family: var(--font-mono, monospace); font-size: 13.5px;">
                                    {{ $item->slug ?: '-' }}
                                </div>
                            </div>
                            <div class="field detail-item">
                                <div class="detail-label">{{ __('general.meta_description') }}</div>
                                <div class="detail-value {{ !$item->meta_description ? 'detail-value--empty' : '' }}">
                                    {{ $item->meta_description ?: '-' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tag -->
                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.tag') }}</div>
                    <div class="detail-value {{ !$item->tag ? 'detail-value--empty' : '' }}">
                        {{ $item->tag ?: '-' }}
                    </div>
                </div>

                <!-- Published Status -->
                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.is_published') }}</div>
                    <div class="detail-value">
                        @if($item->is_published)
                            <span class="badge success dot">{{ __('general.published') ?? 'Published' }}</span>
                        @else
                            <span class="badge dot" style="color: var(--t-muted, #94a3b8);">Draft / Unpublished</span>
                        @endif
                    </div>
                </div>

                <!-- Published At -->
                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.published_at') }}</div>
                    <div class="detail-value {{ !$item->published_at ? 'detail-value--empty' : '' }}">
                        {{ $item->published_at ? \Illuminate\Support\Carbon::parse($item->published_at)->format('d M Y, H:i') : '-' }}
                    </div>
                </div>

                <!-- Published By Name -->
                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.published_by_name') }}</div>
                    <div class="detail-value {{ empty($item->published_by_name) ? 'detail-value--empty' : '' }}">
                        {{ $item->published_by_name ?: '-' }}
                    </div>
                </div>

                <!-- Show As Banner -->
                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.show_as_banner') }}</div>
                    <div class="detail-value">
                        @if($item->show_as_banner)
                            <span class="badge primary dot">Yes</span>
                        @else
                            <span class="badge dot" style="color: var(--t-muted, #94a3b8);">No</span>
                        @endif
                    </div>
                </div>

                <!-- Audit & System Meta Separator -->
                <div class="field span-2" style="margin-top: 10px; padding-top: 16px; border-top: 1px dashed var(--border, #e2e8f0);">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="eyebrow" style="color: var(--t-light, #64748b);">Audit & System Information</span>
                    </div>
                </div>

                <div class="field detail-item">
                    <div class="detail-label">{{ __('general.created_at') ?? 'Created At' }}</div>
                    <div class="detail-value">
                        {{ $item->created_at ? $item->created_at->format('d M Y, H:i:s') : '-' }}
                    </div>
                </div>

                <div class="field detail-item">
                    <div class="detail-label">Created By</div>
                    <div class="detail-value">
                        {{ $item->creator ? ($item->creator->name . ($item->creator->username ? ' (@' . $item->creator->username . ')' : '')) : ($item->created_by ?? '-') }}
                    </div>
                </div>

                <div class="field detail-item">
                    <div class="detail-label">Updated At</div>
                    <div class="detail-value">
                        {{ $item->updated_at ? $item->updated_at->format('d M Y, H:i:s') : '-' }}
                    </div>
                </div>

                <div class="field detail-item">
                    <div class="detail-label">Updated By</div>
                    <div class="detail-value">
                        {{ $item->updater ? ($item->updater->name . ($item->updater->username ? ' (@' . $item->updater->username . ')' : '')) : ($item->updated_by ?? '-') }}
                    </div>
                </div>
            </div>

            <div class="form-actions" style="margin-top: 24px;">
                @if(!empty($access->can_update))
                <a href="{{ route('admin.products.edit', $item->id) }}" class="btn btn--primary">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 4px;"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                    {{ __('general.edit_product') }}
                </a>
                @endif
                @if(!empty($access->can_delete))
                <form action="{{ route('admin.products.destroy', $item->id) }}" method="POST" class="form-delete-swal" data-record-name="{{ $item->name ?? 'Product' }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn--ghost" style="color:var(--danger, #ef4444); border-color: rgba(239, 68, 68, 0.2);">
                        Delete Product
                    </button>
                </form>
                @endif
                <span class="spacer"></span>
                <a href="{{ route('admin.products.index') }}" class="btn btn--ghost">{{ __('form.back') }}</a>
            </div>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection
