@extends('layouts.app')

@section('content')
    <div class="form-card p-4 p-lg-5">
        <h1 class="h3 mb-4">{{ __('messages.edit_conference') }}</h1>
        <form method="POST" action="{{ route('admin.conferences.update', $conference) }}">
            @csrf
            @method('PUT')
            @include('admin.conferences._form')
            <button class="btn btn-primary mt-4">{{ __('messages.save') }}</button>
        </form>
    </div>
@endsection
