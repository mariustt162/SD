@extends('layouts.app')

@section('content')
    <section class="hero-card p-4 p-lg-5 mb-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <div class="brand-mark mb-3">{{ __('messages.platform_tagline') }}</div>
                <h1 class="section-title fw-bold mb-3">{{ __('messages.home_title') }}</h1>
                <p class="lead mb-4">{{ __('messages.home_description') }}</p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="stat-pill">{{ __('messages.student') }}: {{ $student['first_name'] }} {{ $student['last_name'] }}</span>
                    <span class="stat-pill">{{ __('messages.group') }}: {{ $student['group'] }}</span>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="panel-card p-4">
                    <h2 class="h4 mb-3">
                        {{ auth()->check() && auth()->user()->hasRole('client') ? __('messages.client_sections') : __('messages.system_sections') }}
                    </h2>
                    <div class="d-grid gap-3">
                        <a class="btn btn-outline-primary" href="{{ route('client.conferences.index') }}">{{ __('messages.client_area') }}</a>
                        @guest
                            <a class="btn btn-outline-primary disabled" href="#">{{ __('messages.employee_area') }}</a>
                            <a class="btn btn-outline-primary disabled" href="#">{{ __('messages.admin_area') }}</a>
                        @else
                            @if(auth()->user()->hasRole('employee') || auth()->user()->hasRole('admin'))
                                <a class="btn btn-outline-primary" href="{{ route('employee.conferences.index') }}">{{ __('messages.employee_area') }}</a>
                            @endif

                            @if(auth()->user()->hasRole('admin'))
                                <a class="btn btn-outline-primary" href="{{ route('admin.dashboard') }}">{{ __('messages.admin_area') }}</a>
                            @endif
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
