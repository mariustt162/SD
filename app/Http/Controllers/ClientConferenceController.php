<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClientConferenceController extends Controller
{
    public function index(): View
    {
        return view('client.conferences.index', [
            'conferences' => Conference::query()->planned()->ordered()->get(),
        ]);
    }

    public function show(Conference $conference): View
    {
        $conference->load('attendees');

        return view('client.conferences.show', [
            'conference' => $conference,
        ]);
    }

    public function register(Conference $conference): RedirectResponse
    {
        abort_if(auth()->guest(), 403);
        abort_unless(auth()->user()->hasRole('client'), 403);
        abort_if($conference->is_past, 403);

        auth()->user()->conferences()->syncWithoutDetaching([$conference->id]);

        return back()->with('status', trans('messages.registration_success'));
    }
}
