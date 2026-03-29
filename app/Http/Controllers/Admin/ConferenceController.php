<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreConferenceRequest;
use App\Http\Requests\UpdateConferenceRequest;
use App\Models\Conference;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConferenceController extends Controller
{
    public function index(): View
    {
        return view('admin.conferences.index', [
            'conferences' => Conference::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.conferences.create', [
            'conference' => new Conference(),
        ]);
    }

    public function store(StoreConferenceRequest $request): RedirectResponse
    {
        Conference::query()->create($request->validated());

        return redirect()->route('admin.conferences.index')
            ->with('status', trans('messages.conference_created'));
    }

    public function edit(Conference $conference): View
    {
        return view('admin.conferences.edit', [
            'conference' => $conference,
        ]);
    }

    public function update(UpdateConferenceRequest $request, Conference $conference): RedirectResponse
    {
        $conference->update($request->validated());

        return redirect()->route('admin.conferences.index')
            ->with('status', trans('messages.conference_updated'));
    }

    public function destroy(Conference $conference): RedirectResponse
    {
        if ($conference->is_past) {
            return back()->withErrors([
                'conference' => trans('messages.delete_past_conference_error'),
            ]);
        }

        $conference->delete();

        return redirect()->route('admin.conferences.index')
            ->with('status', trans('messages.conference_deleted'));
    }
}
