@extends('admin.layouts.theme', [
    'title' => 'Contents',
    'activeMenu' => 'contents',
    'breadcrumbsText' => 'Workspace | Contents'
])

@section('css')
<style>
    /* Fixed Table Columns (Checkbox, Primary & Actions) */
    .table-scroll-container {
        overflow-x: auto;
        margin: 0 -22px;
        position: relative;
    }

    #dataTable {
        margin: 0 22px;
        min-width: 1500px;
        border-collapse: separate;
        border-spacing: 0;
    }

    /* Fixed Checkbox column (1st column) */
    #dataTable th:nth-child(1),
    #dataTable td:nth-child(1) {
        position: sticky;
        left: 0;
        z-index: 2;
        background: var(--bg-card);
        width: 44px;
        min-width: 44px;
    }

    /* Fixed Primary column (2nd column) */
    #dataTable th:nth-child(2),
    #dataTable td:nth-child(2) {
        position: sticky;
        left: 44px;
        z-index: 2;
        background: var(--bg-card);
        min-width: 220px;
        box-shadow: 2px 0 6px -2px rgba(0, 0, 0, 0.08);
    }

    /* Fixed Actions column (last column) */
    #dataTable th:last-child,
    #dataTable td:last-child {
        position: sticky;
        right: 0;
        z-index: 2;
        background: var(--bg-card);
        min-width: 140px;
        box-shadow: -2px 0 6px -2px rgba(0, 0, 0, 0.08);
    }

    /* Keep top headers above scrolling cells */
    #dataTable thead th:nth-child(1),
    #dataTable thead th:nth-child(2),
    #dataTable thead th:last-child {
        z-index: 5;
    }

    /* Preserve hover & selected row backgrounds on sticky columns */
    #dataTable tbody tr:hover td:nth-child(1),
    #dataTable tbody tr:hover td:nth-child(2),
    #dataTable tbody tr:hover td:last-child {
        background: var(--bg-hover) !important;
    }

    #dataTable tbody tr.is-selected td:nth-child(1),
    #dataTable tbody tr.is-selected td:nth-child(2),
    #dataTable tbody tr.is-selected td:last-child {
        background: var(--primary-soft) !important;
    }
</style>
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">{{ __('label.workspace') }} · {{ __('label.management') }}</span>
            <h1 class="hero-title">Contents</h1>
            <p class="hero-sub">{{ __('label.manage_and_browse_records', ['module' => __('label.content')]) }}</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.contents.list') }}" class="btn btn--ghost">
                Switch to Ajax List
            </a>
            @if(!empty($access->can_create))
            {{ btn_add(route('admin.contents.add')) }}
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

            <div class="table-scroll-container">
                <table class="data-table" id="dataTable">
                    <thead>
                        <tr>
                            <th style="width:32px">
                                <label class="check"><input type="checkbox" id="selectAll"><span class="box"></span></label>
                            </th>
                            <th class="is-sortable" data-col="1" style="cursor:pointer;">Slug <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="2" style="cursor:pointer;">Meta Description <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="3" style="cursor:pointer;">Title <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="4" style="cursor:pointer;">Subtitle <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="5" style="cursor:pointer;">Description <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="6" style="cursor:pointer;">Image Description <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="7" style="cursor:pointer;">Image Large <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="8" style="cursor:pointer;">Image Small <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="9" style="cursor:pointer;">File <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="10" style="cursor:pointer;">Activity Datetime <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="11" style="cursor:pointer;">{{ __('general.is_published') }} <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="12" style="cursor:pointer;">Published At <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="13" style="cursor:pointer;">Published By Name <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="14" style="cursor:pointer;">Redirect To <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="15" style="cursor:pointer;">Location <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="16" style="cursor:pointer;">Show As Banner <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="17" data-type="number" style="cursor:pointer;">Total Views <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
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
                                <td>{{ $item->meta_description ?? '-' }}</td>
                                <td>{{ $item->title ?? '-' }}</td>
                                <td>{{ $item->subtitle ?? '-' }}</td>
                                <td>{{ $item->description ?? '-' }}</td>
                                <td>{{ $item->image_description ?? '-' }}</td>
                                <td>{!! show_image($item->image_large, 50, 50) !!}</td>
                                <td>{!! show_image($item->image_small, 50, 50) !!}</td>
                                <td>{{ $item->file ?? '-' }}</td>
                                <td>{{ $item->activity_datetime ?? '-' }}</td>
                                <td>
                                    @if($item->is_published)
                                        <span class="badge success dot">{{ __('general.published') ?? 'Published' }}</span>
                                    @else
                                        <span class="badge dot" style="color:var(--t-light)">{{ __('general.draft') ?? 'Draft' }}</span>
                                    @endif
                                </td>
                                <td>{{ $item->published_at ?? '-' }}</td>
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
                                        {{ btn_delete(route('admin.contents.destroy', $item->id), null, 'Delete Content', null, $item->slug ?? 'Content') }}
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="19" style="text-align:center;padding:32px;color:var(--t-light);">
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

    // Client-side column sorting (all data columns except Actions)
    const tbody = document.querySelector('#dataTable tbody');
    const sortableHeaders = document.querySelectorAll('#dataTable thead th.is-sortable');
    let currentSortCol = null;
    let currentSortDir = 'asc';

    sortableHeaders.forEach(th => {
        th.addEventListener('click', function () {
            const colIndex = parseInt(this.getAttribute('data-col'), 10);
            const sortType = this.getAttribute('data-type') || 'text';

            if (currentSortCol === colIndex) {
                currentSortDir = currentSortDir === 'asc' ? 'desc' : 'asc';
            } else {
                currentSortCol = colIndex;
                currentSortDir = 'asc';
            }

            sortableHeaders.forEach(h => h.classList.remove('sorted-asc', 'sorted-desc'));
            this.classList.add(currentSortDir === 'asc' ? 'sorted-asc' : 'sorted-desc');

            const rows = Array.from(tbody.querySelectorAll('tr.data-row'));
            rows.sort((a, b) => {
                const cellA = a.children[colIndex];
                const cellB = b.children[colIndex];
                const valA = (cellA ? cellA.textContent : '').trim();
                const valB = (cellB ? cellB.textContent : '').trim();

                let cmp = 0;
                if (sortType === 'number') {
                    const numA = parseFloat(valA.replace(/[^0-9.-]+/g, '')) || 0;
                    const numB = parseFloat(valB.replace(/[^0-9.-]+/g, '')) || 0;
                    cmp = numA - numB;
                } else {
                    cmp = valA.localeCompare(valB, undefined, { numeric: true, sensitivity: 'base' });
                }

                return currentSortDir === 'asc' ? cmp : -cmp;
            });

            rows.forEach(row => tbody.appendChild(row));
        });
    });
});
</script>
@endsection