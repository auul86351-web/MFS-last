@extends('layouts.auth')

@section('title', __('ui.auth.register').' - '.config('app.name', 'MFS'))

@section('header')
    <h1 class="auth-title">{{ __('ui.auth.create_account') }}</h1>
    <p class="auth-subtitle">{{ __('ui.auth.enter_details') }}</p>
@endsection

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ route('register.submit') }}">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">{{ __('ui.auth.name') }}</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">{{ __('ui.auth.phone') }}</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
            </div>

            <div class="col-md-12">
                <label class="form-label">{{ __('ui.auth.email') }}</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="col-md-12">
                <label class="form-label">{{ __('ui.auth.company_name') }}</label>
                <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">{{ __('ui.auth.cr') }}</label>
                <input type="text" name="cr_number" class="form-control" value="{{ old('cr_number') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">{{ __('ui.auth.vat') }}</label>
                <input type="text" name="vat_number" class="form-control" value="{{ old('vat_number') }}">
            </div>

            <div class="col-md-12">
                <label class="form-label">{{ __('ui.auth.account_type') }}</label>
                <select name="account_type" class="form-select">
                    <option value="" @selected(old('account_type') === null || old('account_type') === '')>—</option>
                    <option value="merchant" @selected(old('account_type') === 'merchant')>{{ __('ui.auth.merchant') }}</option>
                    <option value="vendor" @selected(old('account_type') === 'vendor')>{{ __('ui.auth.vendor') }}</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">{{ __('ui.auth.password') }}</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">{{ __('ui.auth.confirm_password') }}</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary-mfs">{{ __('ui.auth.register') }}</button>
        </div>

        <div class="text-center mt-3">
            <span class="text-muted">{{ __('ui.auth.have_account') }}</span>
            <a class="link-accent" href="{{ route('login') }}">{{ __('ui.auth.login') }}</a>
        </div>
    </form>
@endsection

