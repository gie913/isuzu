@extends('admin.layouts.theme', [
    'title' => 'Edit General Data',
    'activeMenu' => 'general_datas',
    'breadcrumbsText' => 'Workspace | General Datas | Edit General Data'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · General Datas</span>
            <h1 class="hero-title">Edit General Data</h1>
            <p class="hero-sub">{!! __('label.update_record_details_for', ['name' => e($item->name ?? __('label.record'))]) !!}</p>
        </div>
        <div class="hero-actions">
            {{ btn_update(null, 'editForm') }}
            {{ btn_cancel(route('admin.general_datas.index')) }}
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

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">{{ __('label.information') }}</span>
                    <h2 class="card-title">Edit General Data</h2>
                </div>
                <span class="badge {{ $item->is_active ? 'success dot' : 'dot' }}">
                    {{ $item->is_active ? __('label.active') : __('label.inactive') }}
                </span>
            </div>

            <form id="editForm" action="{{ route('admin.general_datas.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field">
                        <label class="field-label" for="group_">
                            {{ __('label.group') }} <span class="req">*</span>
                        </label>
                        <input id="group_" name="group_" class="input @error('group_') is-invalid @enderror" type="text" value="{{ old('group_', $item->group_) }}" required>
                        @error('group_')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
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
                        <label class="field-label" for="sort_number">
                            {{ __('label.sort_number') }} <span class="req">*</span>
                        </label>
                        <input id="sort_number" name="sort_number" class="input @error('sort_number') is-invalid @enderror" type="text" value="{{ old('sort_number', $item->sort_number) }}" required>
                        @error('sort_number')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="list_data">
                            {{ __('label.list_data') }} <span class="req">*</span>
                        </label>
                        <input id="list_data" name="list_data" class="input @error('list_data') is-invalid @enderror" type="text" value="{{ old('list_data', $item->list_data) }}" required>
                        @error('list_data')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field span-2">
                        <label class="field-label" for="description">{{ __('label.description') }}</label>
                        <textarea id="description" name="description" class="textarea @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>
                        @error('description')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-actions" style="margin-top: 24px;">
                    {{ btn_update() }}
                    <span class="spacer"></span>
                    {{ btn_cancel(route('admin.general_datas.index')) }}
                </div>
            </form>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection