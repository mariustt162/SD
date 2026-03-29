@extends('layouts.app')

@section('content')
    <div class="conference-card p-4 mb-4">
        <h1 class="section-title fw-bold mb-2">{{ $conference->title }}</h1>
        <p class="conference-meta">{{ $conference->conference_date->format('Y-m-d') }} | {{ $conference->address }}, {{ $conference->city }}</p>
        <p class="mb-0">{{ $conference->description }}</p>
    </div>

    <div class="panel-card p-4">
        <h2 class="h4 mb-3">{{ __('messages.registered_clients') }}</h2>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>{{ __('messages.name') }}</th>
                        <th>{{ __('messages.email') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($conference->attendees as $attendee)
                        <tr>
                            <td>{{ $attendee->full_name }}</td>
                            <td>{{ $attendee->email }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2">{{ __('messages.no_registered_clients') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
