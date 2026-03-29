<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRegisteredUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(StoreRegisteredUserRequest $request): RedirectResponse
    {
        $user = User::query()->create($request->validated());
        $user->roles()->syncWithoutDetaching([Role::query()->where('name', Role::CLIENT)->value('id')]);

        Auth::login($user);

        return redirect()->route('client.conferences.index');
    }
}
