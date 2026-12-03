@extends('admin.layouts.theme', [
    'title' => 'Menus',
    'activeMenu' => 'menus',
    'breadcrumbsText' => 'Workspace | Menus'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Management</span>
            <h1 class="hero-title">Menus</h1>
            <p class="hero-sub">Manage and browse Menus records.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.menus.list') }}" class="btn btn--ghost">
                Switch to Ajax List
            </a>
            @if(!empty($access->can_create))
            <a href="{{ route('admin.menus.add') }}" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                Add Menu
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
                        <input id="searchInput" class="input" type="search" placeholder="Search Menus...">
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
                            <th>Code</th>
                            <th>Name</th>
                            <th>Redirect To</th>
                            <th>Type</th>
                            <th>Category</th>
                            <th>T Page Id</th>
                            <th>Sort Number</th>
                            <th>Is Devider</th>
                            <th>Is Submenu</th>
                            <th>Submenu From Id</th>
                            <th>Icon</th>
                            <th>Submenu Level</th>
                            <th>Text</th>
                            <th>Text Lang Eng</th>
                            <th>Text Lang Ina</th>
                            <th>Slug</th>
                            <th>Is Published</th>
                            <th>Is Footer</th>
                            <th style="text-align:right">{{ __('label.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $index => $item)
                            @php
                                $initials = strtoupper(substr($item->code ?? 'I', 0, 2));
                                $avatarClass = 'ma-' . (($index % 6) + 1);
                            @endphp
                            <tr class="data-row" data-name="{{ strtolower($item->code ?? '') }}">
                                <td>
                                    <label class="check"><input type="checkbox" class="row-checkbox"><span class="box"></span></label>
                                </td>
                                <td>
                                    <div class="data-cell-user">
                                        <div class="av {{ $avatarClass }}">{{ $initials }}</div>
                                        <div class="data-cell-user-meta">
                                            <div class="data-cell-user-name">
                                                <a href="{{ route('admin.menus.show', $item->id) }}" style="color:inherit;text-decoration:none;font-weight:600;">
                                                    {{ $item->code ?? '-' }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $item->name ?? '-' }}</td>
                                <td>{{ $item->redirect_to ?? '-' }}</td>
                                <td>{{ $item->type ?? '-' }}</td>
                                <td>{{ $item->category ?? '-' }}</td>
                                <td>{{ $item->t_page_id ?? '-' }}</td>
                                <td>{{ $item->sort_number ?? '-' }}</td>
                                <td>{{ $item->is_devider ?? '-' }}</td>
                                <td>{{ $item->is_submenu ?? '-' }}</td>
                                <td>{{ $item->submenu_from_id ?? '-' }}</td>
                                <td>{{ $item->icon ?? '-' }}</td>
                                <td>{{ $item->submenu_level ?? '-' }}</td>
                                <td>{{ $item->text ?? '-' }}</td>
                                <td>{{ $item->text_lang_eng ?? '-' }}</td>
                                <td>{{ $item->text_lang_ina ?? '-' }}</td>
                                <td>{{ $item->slug ?? '-' }}</td>
                                <td>{{ $item->is_published ?? '-' }}</td>
                                <td>{{ $item->is_footer ?? '-' }}</td>
                                <td>
                                    <div class="data-cell-actions" style="justify-content: flex-end;">
                                        @if(!empty($access->can_read))
                                        {{ btn_detail(route('admin.menus.show', $item->id), 'View details') }}
                                        @endif
                                        @if(!empty($access->can_update))
                                        {{ btn_edit(route('admin.menus.edit', $item->id), 'Edit Menu') }}
                                        @endif
                                        @if(!empty($access->can_delete))
                                        {{ btn_delete(route('admin.menus.destroy', $item->id), null, 'Delete Menu', null, $item->title ?? 'Menu') }}
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="20" style="text-align:center;padding:32px;color:var(--t-light);">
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