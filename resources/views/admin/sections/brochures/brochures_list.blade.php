@extends('admin.layouts.theme', [
    'title' => 'Brosurs',
    'activeMenu' => 'brochures',
    'breadcrumbsText' => 'Workspace | Brosurs'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Management</span>
            <h1 class="hero-title">Brosurs</h1>
            <p class="hero-sub">Manage and browse Brosurs records.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.brochures.list') }}" class="btn btn--ghost">
                Switch to Ajax List
            </a>
            @if(!empty($access->can_create))
            <a href="{{ route('admin.brochures.add') }}" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                Add Brosur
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
                        <input id="searchInput" class="input" type="search" placeholder="Search Brosurs...">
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
                            <th>Title</th>
                            <th>Description</th>
                            <th>File</th>
                            <th>Brochure Date</th>
                            <th>Total Downloads</th>
                            <th>Is Published</th>
                            <th style="text-align:right">{{ __('label.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $index => $item)
                            @php
                                $initials = strtoupper(substr($item->title ?? 'I', 0, 2));
                                $avatarClass = 'ma-' . (($index % 6) + 1);
                            @endphp
                            <tr class="data-row" data-name="{{ strtolower($item->title ?? '') }}">
                                <td>
                                    <label class="check"><input type="checkbox" class="row-checkbox"><span class="box"></span></label>
                                </td>
                                <td>
                                    <div class="data-cell-user">
                                        <div class="av {{ $avatarClass }}">{{ $initials }}</div>
                                        <div class="data-cell-user-meta">
                                            <div class="data-cell-user-name">
                                                <a href="{{ route('admin.brochures.show', $item->id) }}" style="color:inherit;text-decoration:none;font-weight:600;">
                                                    {{ $item->title ?? '-' }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $item->description ?? '-' }}</td>
                                <td>
                                    @if(!empty($item->file))
                                        @php
                                            $fileUrl = \Illuminate\Support\Str::startsWith($item->file, ['http://', 'https://', '//']) ? $item->file : asset($item->file);
                                        @endphp
                                        <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer" title="Preview PDF"
                                           style="display:inline-flex;align-items:center;gap:6px;padding:4px 8px;border-radius:6px;background:rgba(239,68,68,0.08);color:#dc2626;text-decoration:none;font-size:12px;font-weight:600;border:1px solid rgba(239,68,68,0.2);">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                <polyline points="14 2 14 8 20 8"></polyline>
                                                <path d="M9 15v-2h1.5a1 1 0 0 1 0 2H9z"></path>
                                                <path d="M13 13h1.5"></path>
                                                <path d="M13 15h1.5"></path>
                                            </svg>
                                            <span>PDF</span>
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $item->brochure_date ?? '-' }}</td>
                                <td>{{ $item->total_downloads ?? '-' }}</td>
                                <td>
                                    <label class="ui-switch">
                                        <input type="checkbox"
                                               class="toggle-publish-switch"
                                               data-url="{{ route('admin.brochures.toggle_publish', $item->id) }}"
                                               {{ $item->is_published ? 'checked' : '' }}
                                               {{ empty($access->can_update) ? 'disabled' : '' }}>
                                        <span class="ui-switch-track"></span>
                                    </label>
                                </td>
                                <td>
                                    <div class="data-cell-actions" style="justify-content: flex-end;">
                                        @if(!empty($access->can_read))
                                        {{ btn_detail(route('admin.brochures.show', $item->id), 'View details') }}
                                        @endif
                                        @if(!empty($access->can_update))
                                        {{ btn_edit(route('admin.brochures.edit', $item->id), 'Edit Brosur') }}
                                        @endif
                                        @if(!empty($access->can_delete))
                                        {{ btn_delete(route('admin.brochures.destroy', $item->id), null, 'Delete Brosur', null, $item->title ?? 'Brosur') }}
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align:center;padding:32px;color:var(--t-light);">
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

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    document.querySelectorAll('.toggle-publish-switch').forEach(sw => {
        sw.addEventListener('change', function () {
            const url = this.getAttribute('data-url');
            const isPublished = this.checked ? 1 : 0;
            const row = this.closest('tr');
            this.disabled = true;

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ is_published: isPublished })
            })
            .then(res => res.json().then(data => ({ ok: res.ok, data })))
            .then(({ ok, data }) => {
                if (!ok || !data.success) {
                    this.checked = !this.checked;
                    return;
                }
                if (row) {
                    const pubAt = row.querySelector('.col-published-at');
                    const pubBy = row.querySelector('.col-published-by');
                    const pubByName = row.querySelector('.col-published-by-name');
                    if (pubAt) pubAt.textContent = data.published_at ?? '-';
                    if (pubBy) pubBy.textContent = data.published_by ?? '-';
                    if (pubByName) pubByName.textContent = data.published_by_name ?? '-';
                }
            })
            .catch(() => {
                this.checked = !this.checked;
            })
            .finally(() => {
                this.disabled = false;
            });
        });
    });
});
</script>
@endsection