@extends('layouts.app')

@section('content')
    <div class="conference-card p-4 p-lg-5">
        <div class="conference-meta mb-2">{{ $conference->conference_date->format('Y-m-d') }} | {{ \Illuminate\Support\Str::substr($conference->conference_time, 0, 5) }}</div>
        <h1 class="section-title fw-bold mb-3">{{ $conference->title }}</h1>
        <p class="lead">{{ $conference->description }}</p>
        <div class="row g-4 mt-2">
            <div class="col-md-6">
                <div class="panel-card p-4 h-100">
                    <h2 class="h5">{{ __('messages.conference_information') }}</h2>
                    <p><strong>{{ __('messages.speakers') }}:</strong> {{ $conference->speakers }}</p>
                    <p><strong>{{ __('messages.address') }}:</strong> {{ $conference->address }}</p>
                    <p><strong>{{ __('messages.city') }}:</strong> {{ $conference->city }}</p>
                    <p class="mb-0"><strong>{{ __('messages.capacity') }}:</strong> {{ $conference->capacity }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="panel-card p-4 h-100">
                    <h2 class="h5">{{ __('messages.registration_status') }}</h2>
                    <p>{{ __('messages.registered_count') }}: {{ $conference->attendees->count() }}</p>
                    @auth
                        @if(auth()->user()->hasRole('client'))
                            <form method="POST" action="{{ route('client.conferences.register', $conference) }}">
                                @csrf
                                <button class="btn btn-primary">{{ __('messages.register_to_conference') }}</button>
                            </form>
                        @endif
                    @else
                        <a class="btn btn-primary" href="{{ route('login') }}">{{ __('messages.login_to_register') }}</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
@endsection
