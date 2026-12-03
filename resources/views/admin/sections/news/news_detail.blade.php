@extends('admin.layouts.theme', [
    'title' => 'berita Details',
    'activeMenu' => 'news',
    'breadcrumbsText' => 'Workspace | beritas | Details'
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
            <span class="eyebrow">Workspace · beritas</span>
            <h1 class="hero-title">{{ $item->name ?? 'Record' }}</h1>
            <p class="hero-sub">Complete details and metadata overview.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.news.edit', $item->id) }}" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                Edit berita
            </a>
            <a href="{{ route('admin.news.index') }}" class="btn btn--ghost">
                {{ __('form.back') }}
            </a>
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">Identity Card</span>
                    <h2 class="card-title">berita overview</h2>
                </div>
                @if($item->is_active)
                    <span class="badge success dot">{{ __('label.active') }}</span>
                @else
                    <span class="badge dot" style="color:var(--t-light)">{{ __('label.inactive') }}</span>
                @endif
            </div>

            <div class="form-grid">
                <div class="field detail-item">
                    <div class="detail-label">Slug</div>
                    <div class="detail-value {{ empty($item->slug) ? 'detail-value--empty' : '' }}">
                        {{ $item->slug ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Meta Description</div>
                    <div class="detail-value {{ empty($item->meta_description) ? 'detail-value--empty' : '' }}">
                        {{ $item->meta_description ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Title</div>
                    <div class="detail-value {{ empty($item->title) ? 'detail-value--empty' : '' }}">
                        {{ $item->title ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Subtitle</div>
                    <div class="detail-value {{ empty($item->subtitle) ? 'detail-value--empty' : '' }}">
                        {{ $item->subtitle ?: '-' }}
                    </div>
                </div>
                <div class="field span-2 detail-item">
                    <div class="detail-label">Description</div>
                    <div class="detail-value {{ !empty($item->description) ? 'detail-value--text' : 'detail-value--empty' }}">
                        @if(!empty($item->description))
                            {!! $item->description !!}
                        @else
                            -
                        @endif
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Image Description</div>
                    @if(!empty($item->image_description))
                        @php $imgUrl = Str::startsWith($item->image_description, ['http://', 'https://', '//']) ? $item->image_description : asset($item->image_description); @endphp
                        <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                            <a href="{{ $imgUrl }}" class="glightbox" data-gallery="news-images" data-title="Image Description" style="display:inline-block; line-height:0; text-decoration:none;">
                                <img src="{{ $imgUrl }}" alt="Preview" style="width:52px; height:52px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                            </a>
                            <div style="font-size:12px; line-height:1.4;">
                                <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                <a href="{{ $imgUrl }}" class="glightbox" data-gallery="news-images" data-title="Image Description" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                            </div>
                        </div>
                    @else
                        <div class="detail-value detail-value--empty">-</div>
                    @endif
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Image Large</div>
                    @if(!empty($item->image_large))
                        @php $imgUrl = Str::startsWith($item->image_large, ['http://', 'https://', '//']) ? $item->image_large : asset($item->image_large); @endphp
                        <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                            <a href="{{ $imgUrl }}" class="glightbox" data-gallery="news-images" data-title="Image Large" style="display:inline-block; line-height:0; text-decoration:none;">
                                <img src="{{ $imgUrl }}" alt="Preview" style="width:52px; height:52px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                            </a>
                            <div style="font-size:12px; line-height:1.4;">
                                <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                <a href="{{ $imgUrl }}" class="glightbox" data-gallery="news-images" data-title="Image Large" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                            </div>
                        </div>
                    @else
                        <div class="detail-value detail-value--empty">-</div>
                    @endif
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Image Small</div>
                    @if(!empty($item->image_small))
                        @php $imgUrl = Str::startsWith($item->image_small, ['http://', 'https://', '//']) ? $item->image_small : asset($item->image_small); @endphp
                        <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                            <a href="{{ $imgUrl }}" class="glightbox" data-gallery="news-images" data-title="Image Small" style="display:inline-block; line-height:0; text-decoration:none;">
                                <img src="{{ $imgUrl }}" alt="Preview" style="width:52px; height:52px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                            </a>
                            <div style="font-size:12px; line-height:1.4;">
                                <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                <a href="{{ $imgUrl }}" class="glightbox" data-gallery="news-images" data-title="Image Small" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                            </div>
                        </div>
                    @else
                        <div class="detail-value detail-value--empty">-</div>
                    @endif
                </div>
                <div class="field detail-item">
                    <div class="detail-label">File</div>
                    @if(!empty($item->file))
                        @php $fileUrl = Str::startsWith($item->file, ['http://', 'https://', '//']) ? $item->file : asset($item->file); @endphp
                        <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                            <div style="width:40px; height:40px; border-radius:6px; background:var(--bg-hover, #f1f5f9); display:flex; align-items:center; justify-content:center; color:var(--t-muted, #64748b);">
                                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            </div>
                            <div style="font-size:12px; line-height:1.4;">
                                <div style="font-weight:600; color:var(--success, #10b981);">File Ready</div>
                                <a href="{{ $fileUrl }}" target="_blank" style="color:var(--t-body, #1e293b); text-decoration:underline;">Download file</a>
                            </div>
                        </div>
                    @else
                        <div class="detail-value detail-value--empty">-</div>
                    @endif
                </div>
                <div class="field detail-item">
                    <div class="detail-label">News Datetime</div>
                    <div class="detail-value {{ empty($item->news_datetime) ? 'detail-value--empty' : '' }}">
                        {{ $item->news_datetime ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Redirect To</div>
                    <div class="detail-value {{ empty($item->redirect_to) ? 'detail-value--empty' : '' }}">
                        {{ $item->redirect_to ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Location</div>
                    <div class="detail-value {{ empty($item->location) ? 'detail-value--empty' : '' }}">
                        {{ $item->location ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Show As Banner</div>
                    <div class="detail-value {{ empty($item->show_as_banner) ? 'detail-value--empty' : '' }}">
                        {{ $item->show_as_banner ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Total Views</div>
                    <div class="detail-value {{ empty($item->total_views) ? 'detail-value--empty' : '' }}">
                        {{ $item->total_views ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Is Published</div>
                    <div class="detail-value">
                        @if($item->is_published)
                            <span class="badge success dot">Yes / Active</span>
                        @else
                            <span class="badge dot" style="color:var(--t-muted, #94a3b8);">No / Inactive</span>
                        @endif
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Published At</div>
                    <div class="detail-value {{ empty($item->published_at) ? 'detail-value--empty' : '' }}">
                        {{ $item->published_at ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Published By</div>
                    <div class="detail-value {{ empty($item->published_by) ? 'detail-value--empty' : '' }}">
                        {{ $item->published_by ?: '-' }}
                    </div>
                </div>
                <div class="field detail-item">
                    <div class="detail-label">Published By Name</div>
                    <div class="detail-value {{ empty($item->published_by_name) ? 'detail-value--empty' : '' }}">
                        {{ $item->published_by_name ?: '-' }}
                    </div>
                </div>

                <!-- Audit & System Meta Separator -->
                <div class="field span-2" style="margin-top: 10px; padding-top: 16px; border-top: 1px dashed var(--border, #e2e8f0);">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="eyebrow" style="color: var(--t-light, #64748b);">Audit & System Information</span>
                    </div>
                </div>

                <div class="field detail-item">
                    <div class="detail-label">{{ __('label.created_at') }}</div>
                    <div class="detail-value">
                        {{ $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '-' }}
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
                        {{ $item->updated_at ? $item->updated_at->format('Y-m-d H:i:s') : '-' }}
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
                <a href="{{ route('admin.news.edit', $item->id) }}" class="btn btn--primary">Edit berita</a>
                <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" class="form-delete-swal" data-record-name="{{ $item->name ?? 'berita' }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn--ghost" style="color:var(--danger, #ef4444); border-color: rgba(239, 68, 68, 0.2);">
                        Delete berita
                    </button>
                </form>
                <span class="spacer"></span>
                <a href="{{ route('admin.news.index') }}" class="btn btn--ghost">{{ __('form.back') }}</a>
            </div>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection