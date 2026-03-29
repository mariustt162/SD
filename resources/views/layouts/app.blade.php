<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="app-shell">
        <nav class="navbar navbar-expand-lg navbar-dark py-3">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ route('home') }}">{{ config('app.name') }}</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="{{ route('client.conferences.index') }}">{{ __('messages.client_area') }}</a></li>
                        @auth
                            @if(auth()->user()->hasRole('employee'))
                                <li class="nav-item"><a class="nav-link" href="{{ route('employee.conferences.index') }}">{{ __('messages.employee_area') }}</a></li>
                            @endif
                            @if(auth()->user()->hasRole('admin'))
                                <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">{{ __('messages.admin_area') }}</a></li>
                            @endif
                        @endauth
                    </ul>
                    <div class="d-flex align-items-center gap-3">
                        @auth
                            <span class="navbar-text">{{ auth()->user()->full_name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn btn-sm btn-outline-light">{{ __('messages.logout') }}</button>
                            </form>
                        @else
                            <span class="navbar-text">{{ __('messages.guest_user') }}</span>
                            <a class="btn btn-sm btn-light" href="{{ route('login') }}">{{ __('messages.login') }}</a>
                            <a class="btn btn-sm btn-primary" href="{{ route('register') }}">{{ __('messages.register') }}</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <main class="py-5">
            <div class="container">
                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <div class="fw-bold mb-2">{{ __('messages.validation_errors') }}</div>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
