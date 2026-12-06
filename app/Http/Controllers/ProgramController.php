<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Contracts\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        $programs = Program::query()->latest()->get();

        return view('program.index', compact('programs'));
    }

    public function show(Program $program): View
    {
        return view('program.show', compact('program'));
    }
}
