@extends('layouts.app')

@section('content')
    <div class="form-card auth-card mx-auto p-4 p-lg-5">
        <h1 class="h3 mb-4">{{ __('messages.register') }}</h1>
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('messages.first_name') }}</label>
                    <input class="form-control" name="first_name" value="{{ old('first_name') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('messages.last_name') }}</label>
                    <input class="form-control" name="last_name" value="{{ old('last_name') }}">
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label class="form-label">{{ __('messages.email') }}</label>
                <input class="form-control" type="email" name="email" value="{{ old('email') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('messages.password') }}</label>
                <input class="form-control" type="password" name="password">
            </div>
            <div class="mb-4">
                <label class="form-label">{{ __('messages.password_confirmation') }}</label>
                <input class="form-control" type="password" name="password_confirmation">
            </div>
            <button class="btn btn-primary w-100">{{ __('messages.register') }}</button>
        </form>
    </div>
@endsection
