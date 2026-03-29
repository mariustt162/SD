@extends('layouts.app')

@section('content')
    <div class="panel-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">{{ __('messages.conferences_management') }}</h1>
            <a class="btn btn-primary" href="{{ route('admin.conferences.create') }}">{{ __('messages.create_conference') }}</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>{{ __('messages.title') }}</th>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.city') }}</th>
                        <th>{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($conferences as $conference)
                        <tr>
                            <td>{{ $conference->title }}</td>
                            <td>{{ $conference->conference_date->format('Y-m-d') }}</td>
                            <td>{{ $conference->city }}</td>
                            <td class="d-flex gap-2">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.conferences.edit', $conference) }}">{{ __('messages.edit') }}</a>
                                <form method="POST" action="{{ route('admin.conferences.destroy', $conference) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" @disabled($conference->is_past)>{{ __('messages.delete') }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
