@extends('layouts.app')

@section('content')
    <section class="mb-4">
        <h1 class="section-title fw-bold mb-2">{{ __('messages.client_conferences_title') }}</h1>
        <p class="text-muted">{{ __('messages.client_conferences_description') }}</p>
    </section>

    <div class="row g-4">
        @foreach ($conferences as $conference)
            <div class="col-lg-4">
                <div class="conference-card p-4 h-100">
                    <div class="conference-meta mb-2">{{ $conference->conference_date->format('Y-m-d') }} | {{ \Illuminate\Support\Str::substr($conference->conference_time, 0, 5) }}</div>
                    <h2 class="h4">{{ $conference->title }}</h2>
                    <p>{{ $conference->description }}</p>
                    <p class="conference-meta mb-4">{{ $conference->city }}, {{ $conference->address }}</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-outline-primary" href="{{ route('client.conferences.show', $conference) }}">{{ __('messages.view_conference') }}</a>
                        @auth
                            @if(auth()->user()->hasRole('client'))
                                <form method="POST" action="{{ route('client.conferences.register', $conference) }}">
                                    @csrf
                                    <button class="btn btn-primary">{{ __('messages.register_to_conference') }}</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
