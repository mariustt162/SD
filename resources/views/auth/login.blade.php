@extends('layouts.app')

@section('content')
    <div class="form-card auth-card mx-auto p-4 p-lg-5">
        <h1 class="h3 mb-4">{{ __('messages.login') }}</h1>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">{{ __('messages.email') }}</label>
                <input class="form-control" type="email" name="email" value="{{ old('email') }}">
            </div>
            <div class="mb-4">
                <label class="form-label">{{ __('messages.password') }}</label>
                <input class="form-control" type="password" name="password">
            </div>
            <button class="btn btn-primary w-100">{{ __('messages.login') }}</button>
        </form>
    </div>
@endsection
