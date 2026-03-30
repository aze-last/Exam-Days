@extends('layouts.admin')

@section('page-title', 'Dashboard')
@section('page-description', 'Overview of the Bootstrap admin panel and recent exam file records.')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-body-secondary text-uppercase small mb-2">Total Files</p>
                    <h2 class="display-6 fw-semibold mb-0">{{ $fileCount }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-body-secondary text-uppercase small mb-2">Module</p>
                    <h2 class="h4 fw-semibold mb-2">File Management</h2>
                    <p class="text-body-secondary mb-0">Create, update, delete, and browse records with DataTables.</p>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-body-secondary text-uppercase small mb-2">Quick Action</p>
                    <a href="{{ route('file-management.create') }}" class="btn btn-primary">Create New File</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="h5 mb-1">Latest Files</h3>
                <p class="mb-0 text-body-secondary">Recently scheduled exam file records.</p>
            </div>
            <a href="{{ route('file-management.index') }}" class="btn btn-outline-primary btn-sm">Open File Management</a>
        </div>
        <div class="card-body">
            @if ($latestFiles->isEmpty())
                <p class="mb-0 text-body-secondary">No records found yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>File Name</th>
                                <th>Subject</th>
                                <th>Exam Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($latestFiles as $examFile)
                                <tr>
                                    <td>{{ $examFile->file_name }}</td>
                                    <td>{{ $examFile->subject }}</td>
                                    <td>{{ $examFile->exam_date->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
