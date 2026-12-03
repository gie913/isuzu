@extends('admin.layouts.theme', [
    'title' => 'Add Aplikasi Produk',
    'activeMenu' => 'product_applications',
    'breadcrumbsText' => 'Workspace | Aplikasi Produks | Add Aplikasi Produk'
])

@section('css')
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Aplikasi Produks</span>
            <h1 class="hero-title">Add Aplikasi Produk</h1>
            <p class="hero-sub">Create a new record in Aplikasi Produks.</p>
        </div>
        <div class="hero-actions">
            <button type="submit" form="addForm" class="btn btn--primary">
                {{ __('form.submit') }}
            </button>
            <a href="{{ route('admin.product_applications.index') }}" class="btn btn--ghost">
                {{ __('form.back') }}
            </a>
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
                    <span class="eyebrow">Information</span>
                    <h2 class="card-title">Aplikasi Produk details</h2>
                </div>
            </div>

            <form id="addForm" action="{{ route('admin.product_applications.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label class="field-label" for="m_product_id">
                            M Product Id <span class="req">*</span>
                        </label>
                        <input id="m_product_id" name="m_product_id" class="input @error('m_product_id') is-invalid @enderror" type="text" placeholder="Enter M Product Id" value="{{ old('m_product_id') }}" required>
                        @error('m_product_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="product_application_name">
                            Product Application Name <span class="req">*</span>
                        </label>
                        <input id="product_application_name" name="product_application_name" class="input @error('product_application_name') is-invalid @enderror" type="text" placeholder="Enter Product Application Name" value="{{ old('product_application_name') }}" required>
                        @error('product_application_name')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="product_application_code">
                            Product Application Code <span class="req">*</span>
                        </label>
                        <input id="product_application_code" name="product_application_code" class="input @error('product_application_code') is-invalid @enderror" type="text" placeholder="Enter Product Application Code" value="{{ old('product_application_code') }}" required>
                        @error('product_application_code')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-actions" style="margin-top: 24px;">
                    <button type="submit" class="btn btn--primary">{{ __('form.submit') }}</button>
                    <span class="spacer"></span>
                    <a href="{{ route('admin.product_applications.index') }}" class="btn btn--ghost">{{ __('form.back') }}</a>
                </div>
            </form>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection