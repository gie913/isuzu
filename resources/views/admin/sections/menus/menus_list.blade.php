@extends('admin.layouts.theme', [
    'title' => 'Menus',
    'activeMenu' => 'menus',
    'breadcrumbsText' => 'Workspace | Menus'
])

@section('css')
<style>
.menu-tabs {
    display: flex;
    gap: 8px;
    border-bottom: 1px solid var(--border, #e2e8f0);
    margin-bottom: 18px;
    padding-bottom: 0;
}
.menu-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--t-muted, #64748b);
    background: transparent;
    border: none;
    border-bottom: 2px solid transparent;
    cursor: pointer;
    transition: all 0.15s ease;
    margin-bottom: -1px;
}
.menu-tab-btn:hover {
    color: var(--primary, #3b82f6);
}
.menu-tab-btn.is-active {
    color: var(--primary, #3b82f6);
    border-bottom-color: var(--primary, #3b82f6);
}
.menu-tab-panel {
    display: none;
}
.menu-tab-panel.is-active {
    display: block;
}

/* Treeview styling (matching Role module tree) */
.module-tree-root {
    list-style: none;
    margin: 0;
    padding: 4px 0;
}
.module-tree-children {
    list-style: none;
    margin: 0 0 0 24px;
    padding: 0 0 0 16px;
    border-left: 2px dashed var(--border, #e2e8f0);
    position: relative;
}
.module-tree-node {
    margin: 6px 0;
    position: relative;
}
.module-node-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 14px;
    background: var(--card-bg, #ffffff);
    border: 1px solid var(--border, #e2e8f0);
    border-radius: 8px;
    transition: all 0.15s ease-in-out;
    gap: 16px;
}
.module-node-row:hover {
    border-color: var(--primary, #3b82f6);
    background: var(--bg-hover, rgba(59, 130, 246, 0.02));
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
}
.module-node-main {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1;
    min-width: 0;
}
.btn-tree-toggle {
    width: 24px;
    height: 24px;
    border-radius: 6px;
    border: 1px solid var(--border, #cbd5e1);
    background: var(--card-bg, #ffffff);
    color: var(--t-muted, #475569);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    flex-shrink: 0;
    transition: all 0.2s ease;
}
.btn-tree-toggle:hover {
    background: var(--primary, #3b82f6);
    color: #ffffff;
    border-color: var(--primary, #3b82f6);
}
.tree-icon-chevron {
    width: 14px;
    height: 14px;
    stroke: currentColor;
    stroke-width: 2.2;
    fill: none;
    stroke-linecap: round;
    stroke-linejoin: round;
    transition: transform 0.2s ease;
    transform: rotate(90deg);
}
.module-tree-node.collapsed > .module-node-row .tree-icon-chevron {
    transform: rotate(0deg);
}
.module-tree-node.collapsed > .module-tree-children {
    display: none;
}
.tree-spacer-dot {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: var(--t-light, #94a3b8);
}
.tree-spacer-dot svg {
    width: 8px;
    height: 8px;
    fill: currentColor;
}
.tree-av {
    width: 30px;
    height: 30px;
    font-size: 11px;
    font-weight: 700;
    flex-shrink: 0;
}
.module-node-info {
    min-width: 0;
}
</style>
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">{{ __('label.workspace') }} · {{ __('label.management') }}</span>
            <h1 class="hero-title">Menus</h1>
            <p class="hero-sub">{{ __('label.manage_and_browse_records', ['module' => __('label.menu')]) }}</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.menus.list') }}" class="btn btn--ghost">
                Switch to Ajax List
            </a>
            @if(!empty($access->can_create))
                {{ btn_add(route('admin.menus.add', ['category' => $activeTab ?? 'menubar'])) }}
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

    @php
        $currentTab = $activeTab ?? 'menubar';
        $tabLabels = [
            'menubar' => 'Menubar',
            'sidebar' => 'Sidebar',
            'footer'  => 'Footer',
        ];
    @endphp

    <div class="grid">
        <section class="col-12 card">
            {{-- 3 Tab Bars: Menubar, Sidebar, Footer --}}
            <div class="menu-tabs" role="tablist">
                @foreach($tabLabels as $tabKey => $tabLabel)
                    <button type="button"
                            class="menu-tab-btn {{ $currentTab === $tabKey ? 'is-active' : '' }}"
                            data-tab="{{ $tabKey }}"
                            role="tab"
                            aria-selected="{{ $currentTab === $tabKey ? 'true' : 'false' }}">
                        <span>{{ $tabLabel }}</span>
                        <span class="badge {{ $currentTab === $tabKey ? 'primary' : '' }}">{{ $counts[$tabKey] ?? 0 }}</span>
                    </button>
                @endforeach
            </div>

            {{-- Toolbar --}}
            <div class="data-toolbar" style="margin-bottom: 14px;">
                <div class="data-toolbar-left">
                    <div class="input-icon" style="flex:1;max-width:320px">
                        <span class="ico">
                            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                        </span>
                        <input id="menuTreeSearch" class="input" type="search" placeholder="Search menus...">
                    </div>
                    <span class="badge primary">{{ $totalCount ?? 0 }} total</span>
                </div>
                <div class="data-toolbar-right" style="display:flex; gap:8px;">
                    <button type="button" id="btnExpandAllMenus" class="btn btn--ghost" style="padding:6px 12px; font-size:12px;">Expand All</button>
                    <button type="button" id="btnCollapseAllMenus" class="btn btn--ghost" style="padding:6px 12px; font-size:12px;">Collapse All</button>
                </div>
            </div>

            {{-- Tab Panels --}}
            @foreach($tabLabels as $tabKey => $tabLabel)
                @php $rootMenus = $trees[$tabKey] ?? collect(); @endphp
                <div class="menu-tab-panel {{ $currentTab === $tabKey ? 'is-active' : '' }}" data-panel="{{ $tabKey }}">
                    @if($rootMenus->isNotEmpty())
                        <ul class="module-tree-root">
                            @foreach($rootMenus as $menu)
                                @include('admin.sections.menus._menu_tree_item', [
                                    'menu'   => $menu,
                                    'depth'  => 0,
                                    'access' => $access ?? null,
                                ])
                            @endforeach
                        </ul>
                    @else
                        <div style="padding:36px 16px; text-align:center; border:1px dashed var(--border,#e2e8f0); border-radius:8px; color:var(--t-muted,#64748b);">
                            <p style="margin:0 0 12px 0;">No menus configured for <strong>{{ $tabLabel }}</strong> yet.</p>
                            @if(!empty($access->can_create))
                                {{ btn_add(route('admin.menus.add', ['category' => $tabKey]), 'Add ' . $tabLabel . ' Menu') }}
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </section>
    </div>
</main>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabBtns = document.querySelectorAll('.menu-tab-btn');
    const tabPanels = document.querySelectorAll('.menu-tab-panel');
    const searchInput = document.getElementById('menuTreeSearch');

    // Tab switching
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const target = this.dataset.tab;
            tabBtns.forEach(b => {
                const active = b.dataset.tab === target;
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-selected', active ? 'true' : 'false');
                const badge = b.querySelector('.badge');
                if (badge) badge.classList.toggle('primary', active);
            });
            tabPanels.forEach(p => {
                p.classList.toggle('is-active', p.dataset.panel === target);
            });
            const url = new URL(window.location.href);
            url.searchParams.set('tab', target);
            window.history.replaceState({}, '', url.toString());
        });
    });

    // Tree node collapse/expand toggle
    document.addEventListener('click', function (e) {
        const toggleBtn = e.target.closest('.btn-tree-toggle');
        if (!toggleBtn) return;
        const node = toggleBtn.closest('.module-tree-node');
        if (node) node.classList.toggle('collapsed');
    });

    // Expand / Collapse all in active tab
    const btnExpandAll = document.getElementById('btnExpandAllMenus');
    const btnCollapseAll = document.getElementById('btnCollapseAllMenus');

    if (btnExpandAll) {
        btnExpandAll.addEventListener('click', function () {
            document.querySelectorAll('.menu-tab-panel.is-active .module-tree-node.has-children').forEach(n => n.classList.remove('collapsed'));
        });
    }
    if (btnCollapseAll) {
        btnCollapseAll.addEventListener('click', function () {
            document.querySelectorAll('.menu-tab-panel.is-active .module-tree-node.has-children').forEach(n => n.classList.add('collapsed'));
        });
    }

    // Live search filter within active tab
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            const activePanel = document.querySelector('.menu-tab-panel.is-active');
            if (!activePanel) return;

            const nodes = activePanel.querySelectorAll('.module-tree-node');
            if (!q) {
                nodes.forEach(n => n.style.display = '');
                return;
            }

            nodes.forEach(n => {
                const hay = n.dataset.search || '';
                const selfMatch = hay.includes(q);
                const childMatch = Array.from(n.querySelectorAll('.module-tree-node')).some(c => (c.dataset.search || '').includes(q));
                n.style.display = (selfMatch || childMatch) ? '' : 'none';
                if (childMatch) n.classList.remove('collapsed');
            });
        });
    }
});
</script>
@endsection
