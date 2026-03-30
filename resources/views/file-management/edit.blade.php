@extends('layouts.admin')

@section('page-title', 'Update File')
@section('page-description', 'Modify the selected exam file record.')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('file-management.update', $examFile) }}">
                @method('PUT')
                @include('file-management._form', [
                    'submitLabel' => 'Update File',
                ])
            </form>
        </div>
    </div>
@endsection
