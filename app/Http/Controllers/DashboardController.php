<?php

namespace App\Http\Controllers;

use App\Models\ExamFile;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'fileCount' => ExamFile::count(),
            'latestFiles' => ExamFile::query()
                ->latest('exam_date')
                ->take(5)
                ->get(),
        ]);
    }
}
