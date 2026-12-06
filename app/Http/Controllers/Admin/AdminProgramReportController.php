<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class AdminProgramReportController extends Controller
{
    public function __invoke(): Response
    {
        $programs = Program::query()->orderBy('nama_program')->get();

        return Pdf::loadView('admin.reports.programs', compact('programs'))
            ->setPaper('a4', 'landscape')
            ->stream('laporan-program.pdf');
    }
}
