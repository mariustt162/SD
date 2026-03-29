@extends('layouts.app')

@section('content')
    <h1 class="section-title fw-bold mb-4">{{ __('messages.employee_conferences_title') }}</h1>

    <div class="row g-4">
        @foreach ($conferences as $conference)
            <div class="col-lg-6">
                <div class="conference-card p-4 h-100">
                    <h2 class="h4">{{ $conference->title }}</h2>
                    <p class="conference-meta">{{ $conference->conference_date->format('Y-m-d') }} | {{ $conference->city }}</p>
                    <p>{{ $conference->description }}</p>
                    <a class="btn btn-outline-primary" href="{{ route('employee.conferences.show', $conference) }}">{{ __('messages.view_registered_users') }}</a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
