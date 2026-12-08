@php
    $depth = $depth ?? 0;
    $hasChildren = $menu->children && $menu->children->count() > 0;
    $displayTitle = $menu->text ?: ($menu->name ?: 'Menu');
    $initials = strtoupper(substr($displayTitle, 0, 2));
    $colorIndex = (abs(crc32($menu->code ?? $displayTitle)) % 6) + 1;
    $avatarClass = 'ma-' . $colorIndex;
    $cat = strtolower(trim((string) ($menu->category ?: (!empty($menu->is_footer) ? 'footer' : 'menubar'))));
    $menuLevel = (int) ($menu->submenu_level ?? $depth);
@endphp

<li class="module-tree-node {{ $hasChildren ? 'has-children' : 'is-leaf' }}"
    data-node-id="{{ $menu->id }}"
    data-parent-id="{{ $menu->submenu_from_id ?? '' }}"
    data-search="{{ strtolower(($menu->name ?? '') . ' ' . ($menu->text ?? '') . ' ' . ($menu->code ?? '') . ' ' . ($menu->redirect_to ?? '')) }}">
    <div class="module-node-row">
        <div class="module-node-main">
            @if($hasChildren)
                <button type="button" class="btn-tree-toggle" aria-label="Toggle submenu" title="Toggle submenu">
                    <svg class="tree-icon-chevron" viewBox="0 0 24 24">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </button>
            @else
                <span class="tree-spacer-dot">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"></circle></svg>
                </span>
            @endif

            <div class="av {{ $avatarClass }} tree-av">{{ $initials }}</div>

            <div class="module-node-info">
                <div class="module-node-title" style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                    <span class="module-node-name" style="font-weight:600;">{{ $displayTitle }}</span>
                    @if(!empty($menu->code))
                        <span class="module-code-badge" style="font-size:11px; padding:1px 6px; border-radius:4px; background:var(--bg-sub,#f1f5f9); color:var(--t-muted,#64748b);">{{ $menu->code }}</span>
                    @endif
                    <span class="badge" style="font-size:10.5px;">L{{ $menuLevel }}</span>
                    <span class="badge" style="font-size:10.5px;">#{{ $menu->sort_number ?? 0 }}</span>
                    @if($hasChildren)
                        <span class="badge primary count-badge">{{ $menu->children->count() }} sub</span>
                    @endif
                    @if($menu->is_published)
                        <span class="badge success dot" style="font-size:11px;">{{ __('general.published') ?? 'Published' }}</span>
                    @else
                        <span class="badge dot" style="font-size:11px; color:var(--t-light);">{{ __('general.draft') ?? 'Draft' }}</span>
                    @endif
                </div>
                <div class="module-node-submeta" style="display:flex; align-items:center; gap:10px; font-size:12px; color:var(--t-muted,#64748b); margin-top:2px;">
                    @if(!empty($menu->redirect_to))
                        <span class="meta-tag path-tag" style="display:inline-flex; align-items:center; gap:4px;">
                            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                            {{ $menu->redirect_to }}
                        </span>
                    @endif
                    <span style="font-size:11px; opacity:0.85;">{{ $menu->type ?: '_self' }}</span>
                </div>
            </div>
        </div>

        <div class="data-cell-actions" style="display:flex; align-items:center; gap:6px; flex-shrink:0;">
            @if(!empty($access->can_create) && $menuLevel < 2)
                <a href="{{ route('admin.menus.add', ['category' => $cat, 'parent_id' => $menu->id]) }}"
                   class="btn btn--ghost"
                   style="padding:4px 8px; font-size:11.5px;"
                   title="Add Submenu">
                    + Sub
                </a>
            @endif
            @if(!empty($access->can_read))
                {{ btn_detail(route('admin.menus.show', $menu->id), __('label.view_details')) }}
            @endif
            @if(!empty($access->can_update))
                {{ btn_edit(route('admin.menus.edit', $menu->id), 'Edit Menu') }}
            @endif
            @if(!empty($access->can_delete))
                {{ btn_delete(route('admin.menus.destroy', $menu->id), null, 'Delete Menu', null, $displayTitle) }}
            @endif
        </div>
    </div>

    @if($hasChildren && $depth < 2)
        <ul class="module-tree-children">
            @foreach($menu->children as $child)
                @include('admin.sections.menus._menu_tree_item', [
                    'menu'   => $child,
                    'depth'  => $depth + 1,
                    'access' => $access ?? null,
                ])
            @endforeach
        </ul>
    @endif
</li>
