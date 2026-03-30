@extends('layouts.admin')

@section('page-title', 'Create File')
@section('page-description', 'Add a new exam file record to the File Management module.')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('file-management.store') }}">
                @include('file-management._form', [
                    'submitLabel' => 'Create File',
                ])
            </form>
        </div>
    </div>
@endsection
