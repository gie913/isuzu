@extends('admin.layouts.theme', [
    'title' => 'Edit Menu',
    'activeMenu' => 'menus',
    'breadcrumbsText' => 'Workspace | Menus | Edit Menu'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Menus</span>
            <h1 class="hero-title">Edit Menu</h1>
            <p class="hero-sub">{!! __('label.update_record_details_for', ['name' => e($item->name ?? __('label.record'))]) !!}</p>
        </div>
        <div class="hero-actions">
            {{ btn_update(null, 'editForm') }}
            {{ btn_cancel(route('admin.menus.index')) }}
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

    @php
        $fallbackCat = !empty($item->is_footer) ? 'footer' : 'menubar';
        $selectedCategory = strtolower(trim((string) old('category', $item->category ?: $fallbackCat)));
        if (!in_array($selectedCategory, ['menubar', 'sidebar', 'footer'], true)) {
            $selectedCategory = 'menubar';
        }
        $selectedType = old('type', in_array($item->type, ['_self', '_blank'], true) ? $item->type : '_self');
        $selectedParentId = (string) old('submenu_from_id', $item->submenu_from_id ?? '');
    @endphp

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">{{ __('label.information') }}</span>
                    <h2 class="card-title">Edit Menu</h2>
                </div>
                <span class="badge {{ $item->is_active ? 'success dot' : 'dot' }}">
                    {{ $item->is_active ? __('label.active') : __('label.inactive') }}
                </span>
            </div>

            <form id="editForm" action="{{ route('admin.menus.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" id="is_submenu" name="is_submenu" value="{{ $selectedParentId !== '' ? '1' : '0' }}">
                <div class="form-grid">
                    <div class="field">
                        <label class="field-label" for="code">
                            {{ __('label.code') }} <span class="req">*</span>
                        </label>
                        <input id="code" name="code" class="input @error('code') is-invalid @enderror" type="text" value="{{ old('code', $item->code) }}" required>
                        @error('code')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field-label" for="name">
                            {{ __('label.name') }} <span class="req">*</span>
                        </label>
                        <input id="name" name="name" class="input @error('name') is-invalid @enderror" type="text" value="{{ old('name', $item->name) }}" required>
                        @error('name')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field-label" for="text">
                            {{ __('label.text') }} <span class="req">*</span>
                        </label>
                        <input id="text" name="text" class="input @error('text') is-invalid @enderror" type="text" value="{{ old('text', $item->text) }}" required>
                        @error('text')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field-label" for="redirect_to">
                            {{ __('label.redirect_to') }} <span class="req">*</span>
                        </label>
                        <input id="redirect_to" name="redirect_to" class="input @error('redirect_to') is-invalid @enderror" type="text" value="{{ old('redirect_to', $item->redirect_to) }}" required>
                        @error('redirect_to')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field-label" for="category">
                            {{ __('label.category') }} <span class="req">*</span>
                        </label>
                        <select id="category" name="category" class="input @error('category') is-invalid @enderror" required>
                            <option value="menubar" {{ $selectedCategory === 'menubar' ? 'selected' : '' }}>Menubar</option>
                            <option value="sidebar" {{ $selectedCategory === 'sidebar' ? 'selected' : '' }}>Sidebar</option>
                            <option value="footer" {{ $selectedCategory === 'footer' ? 'selected' : '' }}>Footer</option>
                        </select>
                        @error('category')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field-label" for="type">
                            {{ __('label.type') }} <span class="req">*</span>
                        </label>
                        <select id="type" name="type" class="input @error('type') is-invalid @enderror" required>
                            <option value="_self" {{ $selectedType === '_self' ? 'selected' : '' }}>_self (Same Tab)</option>
                            <option value="_blank" {{ $selectedType === '_blank' ? 'selected' : '' }}>_blank (New Tab)</option>
                        </select>
                        @error('type')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field-label" for="submenu_from_id">
                            {{ __('label.submenu_from_id') }}
                        </label>
                        <select id="submenu_from_id" name="submenu_from_id" class="input @error('submenu_from_id') is-invalid @enderror">
                            <option value="" data-level="-1">— Root Menu (Level 0) —</option>
                            @foreach(($parentMenus ?? collect()) as $parent)
                                @php
                                    $pCat = strtolower(trim((string) ($parent->category ?? ($parent->is_footer ? 'footer' : 'menubar'))));
                                    $pLevel = (int) ($parent->submenu_level ?? 0);
                                @endphp
                                <option value="{{ $parent->id }}"
                                        data-category="{{ $pCat }}"
                                        data-level="{{ $pLevel }}"
                                        {{ $selectedParentId === (string) $parent->id ? 'selected' : '' }}>
                                    {{ str_repeat('— ', $pLevel) }}[L{{ $pLevel }}] {{ $parent->text ?: $parent->name }}
                                </option>
                            @endforeach
                        </select>
                        <small style="color:var(--t-muted,#64748b); font-size:11.5px;">Max depth is 2 levels (Root → Level 1 → Level 2).</small>
                        @error('submenu_from_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field-label" for="submenu_level">
                            {{ __('label.submenu_level') }}
                        </label>
                        <input id="submenu_level" name="submenu_level" class="input" type="number" min="0" max="2" value="{{ old('submenu_level', (int) ($item->submenu_level ?? 0)) }}" readonly style="background:var(--bg-sub,#f8fafc); cursor:not-allowed;">
                    </div>

                    <div class="field">
                        <label class="field-label" for="sort_number">
                            {{ __('label.sort_number') }} <span class="req">*</span>
                        </label>
                        <input id="sort_number" name="sort_number" class="input @error('sort_number') is-invalid @enderror" type="number" min="0" value="{{ old('sort_number', $item->sort_number ?? 1) }}" required>
                        @error('sort_number')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field-label" for="icon">
                            {{ __('label.icon') }}
                        </label>
                        <input id="icon" name="icon" class="input @error('icon') is-invalid @enderror" type="text" value="{{ old('icon', $item->icon) }}">
                        @error('icon')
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
                </div>

                <div class="form-actions" style="margin-top: 24px;">
                    {{ btn_update() }}
                    <span class="spacer"></span>
                    {{ btn_cancel(route('admin.menus.index')) }}
                </div>
            </form>
        </section>
    </div>
</main>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categoryEl = document.getElementById('category');
    const parentEl = document.getElementById('submenu_from_id');
    const levelEl = document.getElementById('submenu_level');
    const isSubmenuEl = document.getElementById('is_submenu');

    function syncParentOptionsAndLevel() {
        const selectedCat = (categoryEl.value || 'menubar').toLowerCase();
        Array.from(parentEl.options).forEach(opt => {
            if (!opt.value) {
                opt.hidden = false;
                opt.disabled = false;
                return;
            }
            const optCat = (opt.dataset.category || 'menubar').toLowerCase();
            const match = optCat === selectedCat;
            opt.hidden = !match;
            opt.disabled = !match;
        });

        const currentOpt = parentEl.options[parentEl.selectedIndex];
        if (currentOpt && currentOpt.value && currentOpt.disabled) {
            parentEl.value = '';
        }

        const activeOpt = parentEl.options[parentEl.selectedIndex];
        if (!activeOpt || !activeOpt.value) {
            levelEl.value = 0;
            isSubmenuEl.value = '0';
        } else {
            const parentLevel = parseInt(activeOpt.dataset.level || '0', 10);
            levelEl.value = Math.min(2, parentLevel + 1);
            isSubmenuEl.value = '1';
        }
    }

    categoryEl.addEventListener('change', syncParentOptionsAndLevel);
    parentEl.addEventListener('change', syncParentOptionsAndLevel);
    syncParentOptionsAndLevel();
});
</script>
@endsection
