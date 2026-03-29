@extends('layouts.app')

@section('content')
    <div class="form-card auth-card mx-auto p-4 p-lg-5">
        <h1 class="h3 mb-4">{{ __('messages.edit_user') }}</h1>
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">{{ __('messages.first_name') }}</label>
                <input class="form-control" name="first_name" value="{{ old('first_name', $user->first_name) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('messages.last_name') }}</label>
                <input class="form-control" name="last_name" value="{{ old('last_name', $user->last_name) }}">
            </div>
            <div class="mb-4">
                <label class="form-label">{{ __('messages.email') }}</label>
                <input class="form-control" name="email" value="{{ old('email', $user->email) }}">
            </div>
            <button class="btn btn-primary">{{ __('messages.save') }}</button>
        </form>
    </div>
@endsection
