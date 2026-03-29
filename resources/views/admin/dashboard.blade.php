@extends('layouts.app')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="panel-card p-4">
                <div class="stat-pill mb-3">{{ __('messages.conferences') }}</div>
                <div class="display-5 fw-bold">{{ $conferenceCount }}</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel-card p-4">
                <div class="stat-pill mb-3">{{ __('messages.users') }}</div>
                <div class="display-5 fw-bold">{{ $userCount }}</div>
            </div>
        </div>
    </div>

    <div class="panel-card p-4">
        <h1 class="h3 mb-4">{{ __('messages.admin_actions') }}</h1>
        <div class="d-flex flex-wrap gap-3">
            <a class="btn btn-outline-primary" href="{{ route('admin.users.index') }}">{{ __('messages.manage_users') }}</a>
            <a class="btn btn-outline-primary" href="{{ route('admin.conferences.index') }}">{{ __('messages.manage_conferences') }}</a>
        </div>
    </div>
@endsection
