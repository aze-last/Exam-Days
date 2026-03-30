<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExamFileRequest;
use App\Http\Requests\UpdateExamFileRequest;
use App\Models\ExamFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExamFileController extends Controller
{
    public function index(): View
    {
        return view('file-management.index', [
            'examFiles' => ExamFile::query()
                ->latest('exam_date')
                ->latest()
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('file-management.create', [
            'examFile' => new ExamFile,
        ]);
    }

    public function store(StoreExamFileRequest $request): RedirectResponse
    {
        ExamFile::create($request->validated());

        return redirect()->route('file-management.index')
            ->with('status', 'File created successfully.');
    }

    public function edit(ExamFile $examFile): View
    {
        return view('file-management.edit', [
            'examFile' => $examFile,
        ]);
    }

    public function update(UpdateExamFileRequest $request, ExamFile $examFile): RedirectResponse
    {
        $examFile->update($request->validated());

        return redirect()->route('file-management.index')
            ->with('status', 'File updated successfully.');
    }

    public function destroy(ExamFile $examFile): RedirectResponse
    {
        $examFile->delete();

        return redirect()->route('file-management.index')
            ->with('status', 'File deleted successfully.');
    }
}
