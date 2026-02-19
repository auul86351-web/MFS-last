@extends('layouts.dashboard')

@section('content')
<div class="welcome-card">
    <div class="welcome-text">
        <h1 class="welcome-title">{{ __('ui.dashboard.welcome', ['name' => auth()->user()->name]) }}</h1>
        <h2 class="welcome-subtitle">{{ __('ui.dashboard.prod_month') }}</h2>
        
        <div class="welcome-description">
            {{ __('ui.dashboard.welcome_desc') }}
            <br><br>
            {{ __('ui.dashboard.welcome_cta_desc') }}
        </div>

        <a href="#" class="get-started-btn">{{ __('ui.dashboard.get_started') }}</a>
    </div>

    <div class="welcome-image-box">
        <!-- Placeholder for the illustration in the screenshot -->
    </div>
</div>
@endsection
