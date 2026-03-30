@extends('layouts.admin')

@section('page-title', 'File Management')
@section('page-description', 'Create, update, and delete exam file records with a Bootstrap DataTable.')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <div>
                <h3 class="h5 mb-1">Exam File Records</h3>
                <p class="mb-0 text-body-secondary">Manage all records from this index page.</p>
            </div>
            <a href="{{ route('file-management.create') }}" class="btn btn-primary">Create File</a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0" data-datatable>
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Subject</th>
                            <th>Exam Date</th>
                            <th>Description</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($examFiles as $examFile)
                            <tr>
                                <td class="fw-semibold">{{ $examFile->file_name }}</td>
                                <td>{{ $examFile->subject }}</td>
                                <td>{{ $examFile->exam_date->format('M d, Y') }}</td>
                                <td>{{ $examFile->description ?: 'No description provided.' }}</td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('file-management.edit', $examFile) }}" class="btn btn-outline-primary btn-sm">Update</a>

                                        <form
                                            method="POST"
                                            action="{{ route('file-management.destroy', $examFile) }}"
                                            data-confirm-delete
                                            data-item-name="{{ $examFile->file_name }}"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
