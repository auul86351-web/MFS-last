@extends('layouts.auth')

@section('title', __('ui.auth.login').' - '.config('app.name', 'MFS'))

@section('header')
    <h1 class="auth-title">{{ __('ui.auth.login') }}</h1>
    <p class="auth-subtitle">{{ __('ui.auth.welcome_back') }} {{ __('ui.auth.enter_details') }}</p>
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

    <form method="post" action="{{ route('login.submit') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">{{ __('ui.auth.email') }}</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('ui.auth.password') }}</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                <label class="form-check-label" for="remember">{{ __('ui.auth.remember_me') }}</label>
            </div>
            <a class="link-accent small" href="#" onclick="return false;" aria-disabled="true">
                {{ __('ui.auth.forgot_password') }}
            </a>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary-mfs">{{ __('ui.auth.login') }}</button>
        </div>

        <div class="text-center mt-3">
            <span class="text-muted">{{ __('ui.auth.no_account') }}</span>
            <a class="link-accent" href="{{ route('register') }}">{{ __('ui.auth.register') }}</a>
        </div>
    </form>
@endsection

