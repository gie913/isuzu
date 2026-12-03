@extends('admin.layouts.theme', [
    'title' => 'Contents',
    'activeMenu' => 'contents',
    'breadcrumbsText' => 'Workspace | Contents'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Management</span>
            <h1 class="hero-title">Contents</h1>
            <p class="hero-sub">Manage and browse Contents records.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.contents.list') }}" class="btn btn--ghost">
                Switch to Ajax List
            </a>
            @if(!empty($access->can_create))
            <a href="{{ route('admin.contents.add') }}" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                Add Content
            </a>
            @endif
        </div>
    </section>

    @if(session('success'))
        <div class="alert success" style="margin-bottom: 20px;">
            <span class="ico"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
            <div class="body">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert danger" style="margin-bottom: 20px;">
            <span class="ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
            <div class="body">{{ session('error') }}</div>
        </div>
    @endif

    <div class="grid">
        <section class="col-12 card">
            <div class="data-toolbar">
                <div class="data-toolbar-left">
                    <div class="input-icon" style="flex:1;max-width:320px">
                        <span class="ico">
                            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                        </span>
                        <input id="searchInput" class="input" type="search" placeholder="Search Contents...">
                    </div>
                    <span class="badge primary">{{ count($items) }} items</span>
                </div>
                <div class="data-toolbar-right">
                    <span class="badge success dot" style="font-size:12px;padding:6px 12px;">Active Records Only</span>
                </div>
            </div>

            <div style="overflow-x:auto;margin:0 -22px">
                <table class="data-table" id="dataTable" style="margin:0 22px;min-width:900px">
                    <thead>
                        <tr>
                            <th style="width:32px">
                                <label class="check"><input type="checkbox" id="selectAll"><span class="box"></span></label>
                            </th>
                            <th>Slug</th>
                            <th>T Page Id</th>
                            <th>Meta Description</th>
                            <th>Title</th>
                            <th>Subtitle</th>
                            <th>Description</th>
                            <th>Image Description</th>
                            <th>Image Large</th>
                            <th>Image Small</th>
                            <th>File</th>
                            <th>Activity Datetime</th>
                            <th>Is Published</th>
                            <th>Published At</th>
                            <th>Published By</th>
                            <th>Published By Name</th>
                            <th>Redirect To</th>
                            <th>Location</th>
                            <th>Show As Banner</th>
                            <th>Total Views</th>
                            <th style="text-align:right">{{ __('label.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $index => $item)
                            @php
                                $initials = strtoupper(substr($item->slug ?? 'I', 0, 2));
                                $avatarClass = 'ma-' . (($index % 6) + 1);
                            @endphp
                            <tr class="data-row" data-name="{{ strtolower($item->slug ?? '') }}">
                                <td>
                                    <label class="check"><input type="checkbox" class="row-checkbox"><span class="box"></span></label>
                                </td>
                                <td>
                                    <div class="data-cell-user">
                                        <div class="av {{ $avatarClass }}">{{ $initials }}</div>
                                        <div class="data-cell-user-meta">
                                            <div class="data-cell-user-name">
                                                <a href="{{ route('admin.contents.show', $item->id) }}" style="color:inherit;text-decoration:none;font-weight:600;">
                                                    {{ $item->slug ?? '-' }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $item->t_page_id ?? '-' }}</td>
                                <td>{{ $item->meta_description ?? '-' }}</td>
                                <td>{{ $item->title ?? '-' }}</td>
                                <td>{{ $item->subtitle ?? '-' }}</td>
                                <td>{{ $item->description ?? '-' }}</td>
                                <td>{{ $item->image_description ?? '-' }}</td>
                                <td>{{ $item->image_large ?? '-' }}</td>
                                <td>{{ $item->image_small ?? '-' }}</td>
                                <td>{{ $item->file ?? '-' }}</td>
                                <td>{{ $item->activity_datetime ?? '-' }}</td>
                                <td>{{ $item->is_published ?? '-' }}</td>
                                <td>{{ $item->published_at ?? '-' }}</td>
                                <td>{{ $item->published_by ?? '-' }}</td>
                                <td>{{ $item->published_by_name ?? '-' }}</td>
                                <td>{{ $item->redirect_to ?? '-' }}</td>
                                <td>{{ $item->location ?? '-' }}</td>
                                <td>{{ $item->show_as_banner ?? '-' }}</td>
                                <td>{{ $item->total_views ?? '-' }}</td>
                                <td>
                                    <div class="data-cell-actions" style="justify-content: flex-end;">
                                        @if(!empty($access->can_read))
                                        {{ btn_detail(route('admin.contents.show', $item->id), 'View details') }}
                                        @endif
                                        @if(!empty($access->can_update))
                                        {{ btn_edit(route('admin.contents.edit', $item->id), 'Edit Content') }}
                                        @endif
                                        @if(!empty($access->can_delete))
                                        {{ btn_delete(route('admin.contents.destroy', $item->id), null, 'Delete Content', null, $item->title ?? 'Content') }}
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="21" style="text-align:center;padding:32px;color:var(--t-light);">
                                    {{ __('message.not_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="data-foot">
                <div class="data-foot-info">
                    <span>Showing <strong style="color:var(--t-base)">{{ count($items) }}</strong> entries</span>
                </div>
            </div>
        </section>
    </div>
</main>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('#dataTable tbody tr.data-row');
    const selectAllCheckbox = document.getElementById('selectAll');
    const rowCheckboxes = document.querySelectorAll('.row-checkbox');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = (this.value || '').toLowerCase().trim();
            tableRows.forEach(row => {
                const name = row.getAttribute('data-name') || '';
                row.style.display = (!query || name.includes(query)) ? '' : 'none';
            });
        });
    }

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function () {
            rowCheckboxes.forEach(cb => {
                cb.checked = selectAllCheckbox.checked;
                const row = cb.closest('tr');
                if (row) row.classList.toggle('is-selected', selectAllCheckbox.checked);
            });
        });
    }

    rowCheckboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            const row = cb.closest('tr');
            if (row) row.classList.toggle('is-selected', cb.checked);
        });
    });
});
</script>
@endsection