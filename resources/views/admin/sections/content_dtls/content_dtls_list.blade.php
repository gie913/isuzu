@extends('admin.layouts.theme', [
    'title' => 'Content details',
    'activeMenu' => 'content_dtls',
    'breadcrumbsText' => 'Workspace | Content details'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">{{ __('label.workspace') }} · {{ __('label.management') }}</span>
            <h1 class="hero-title">Content details</h1>
            <p class="hero-sub">{{ __('label.manage_and_browse_records', ['module' => __('label.content_dtl')]) }}</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.content_dtls.list') }}" class="btn btn--ghost">
                Switch to Ajax List
            </a>
            @if(!empty($access->can_create))
            {{ btn_add(route('admin.content_dtls.add')) }}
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
                        <input id="searchInput" class="input" type="search" placeholder="Search Content details...">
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
                            <th class="is-sortable" data-col="1" style="cursor:pointer;">T Content Id <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="2" style="cursor:pointer;">Title <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="3" style="cursor:pointer;">Subtitle <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="4" style="cursor:pointer;">Description <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="5" data-type="number" style="cursor:pointer;">Sort Number <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="6" style="cursor:pointer;">Image <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="7" style="cursor:pointer;">Background <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="8" style="cursor:pointer;">Icon <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="9" style="cursor:pointer;">Redirect To <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="10" style="cursor:pointer;">File <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th class="is-sortable" data-col="11" style="cursor:pointer;">Activity Datetime <span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span></th>
                            <th style="text-align:right">{{ __('label.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $index => $item)
                            @php
                                $initials = strtoupper(substr($item->t_content_id ?? 'I', 0, 2));
                                $avatarClass = 'ma-' . (($index % 6) + 1);
                            @endphp
                            <tr class="data-row" data-name="{{ strtolower($item->t_content_id ?? '') }}">
                                <td>
                                    <label class="check"><input type="checkbox" class="row-checkbox"><span class="box"></span></label>
                                </td>
                                <td>
                                    <div class="data-cell-user">
                                        <div class="av {{ $avatarClass }}">{{ $initials }}</div>
                                        <div class="data-cell-user-meta">
                                            <div class="data-cell-user-name">
                                                <a href="{{ route('admin.content_dtls.show', $item->id) }}" style="color:inherit;text-decoration:none;font-weight:600;">
                                                    {{ $item->t_content_id ?? '-' }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $item->title ?? '-' }}</td>
                                <td>{{ $item->subtitle ?? '-' }}</td>
                                <td>{{ $item->description ?? '-' }}</td>
                                <td>{{ $item->sort_number ?? '-' }}</td>
                                <td>{!! show_image($item->image, 50, 50) !!}</td>
                                <td>{!! show_image($item->background, 50, 50) !!}</td>
                                <td>{{ $item->icon ?? '-' }}</td>
                                <td>{{ $item->redirect_to ?? '-' }}</td>
                                <td>{{ $item->file ?? '-' }}</td>
                                <td>{{ $item->activity_datetime ?? '-' }}</td>
                                <td>
                                    <div class="data-cell-actions" style="justify-content: flex-end;">
                                        @if(!empty($access->can_read))
                                        {{ btn_detail(route('admin.content_dtls.show', $item->id), 'View details') }}
                                        @endif
                                        @if(!empty($access->can_update))
                                        {{ btn_edit(route('admin.content_dtls.edit', $item->id), 'Edit Content detail') }}
                                        @endif
                                        @if(!empty($access->can_delete))
                                        {{ btn_delete(route('admin.content_dtls.destroy', $item->id), null, 'Delete Content detail', null, $item->t_content_id ?? 'Content detail') }}
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" style="text-align:center;padding:32px;color:var(--t-light);">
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