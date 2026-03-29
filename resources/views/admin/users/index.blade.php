@extends('layouts.app')

@section('content')
    <div class="panel-card p-4">
        <h1 class="h3 mb-3">{{ __('messages.users_management') }}</h1>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>{{ __('messages.name') }}</th>
                        <th>{{ __('messages.email') }}</th>
                        <th>{{ __('messages.role') }}</th>
                        <th>{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->full_name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->roles->map(fn ($role) => __('messages.role_'.$role->name))->join(', ') }}</td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.edit', $user) }}">{{ __('messages.edit') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
