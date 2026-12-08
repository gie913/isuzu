@extends('admin.layouts.theme', [
    'title' => 'Add Page Content',
    'activeMenu' => 'page_contents',
    'breadcrumbsText' => 'Workspace | Page Contents | Add Page Content'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Page Contents</span>
            <h1 class="hero-title">Add Page Content</h1>
            <p class="hero-sub">{{ __('label.create_new_record_in', ['module' => __('label.page_content')]) }}</p>
        </div>
        <div class="hero-actions">
            {{ btn_save(null, 'addForm') }}
            {{ btn_cancel(route('admin.page_contents.index')) }}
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
                    <h2 class="card-title">Page Content details</h2>
                </div>
            </div>

            <form id="addForm" action="{{ route('admin.page_contents.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label class="field-label" for="t_content_id">
                            {{ __('label.t_content_id') }} <span class="req">*</span>
                        </label>
                        <input id="t_content_id" name="t_content_id" class="input @error('t_content_id') is-invalid @enderror" type="text" placeholder="Enter T Content Id" value="{{ old('t_content_id') }}" required>
                        @error('t_content_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="t_page_id">
                            {{ __('label.t_page_id') }} <span class="req">*</span>
                        </label>
                        <input id="t_page_id" name="t_page_id" class="input @error('t_page_id') is-invalid @enderror" type="text" placeholder="Enter T Page Id" value="{{ old('t_page_id') }}" required>
                        @error('t_page_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="sort_number">
                            {{ __('label.sort_number') }} <span class="req">*</span>
                        </label>
                        <input id="sort_number" name="sort_number" class="input @error('sort_number') is-invalid @enderror" type="text" placeholder="Enter Sort Number" value="{{ old('sort_number') }}" required>
                        @error('sort_number')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-actions" style="margin-top: 24px;">
                    {{ btn_save() }}
                    <span class="spacer"></span>
                    {{ btn_cancel(route('admin.page_contents.index')) }}
                </div>
            </form>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection