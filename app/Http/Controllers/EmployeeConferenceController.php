<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\View\View;

class EmployeeConferenceController extends Controller
{
    public function index(): View
    {
        return view('employee.conferences.index', [
            'conferences' => Conference::query()->ordered()->get(),
        ]);
    }

    public function show(Conference $conference): View
    {
        $conference->load('attendees.roles');

        return view('employee.conferences.show', [
            'conference' => $conference,
        ]);
    }
}
