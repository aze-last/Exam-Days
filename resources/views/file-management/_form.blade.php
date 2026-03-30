@csrf

@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-2">Please fix the following errors:</div>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label for="file_name" class="form-label">File Name</label>
        <input
            type="text"
            id="file_name"
            name="file_name"
            value="{{ old('file_name', $examFile->file_name) }}"
            class="form-control @error('file_name') is-invalid @enderror"
            required
        >
        @error('file_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="subject" class="form-label">Subject</label>
        <input
            type="text"
            id="subject"
            name="subject"
            value="{{ old('subject', $examFile->subject) }}"
            class="form-control @error('subject') is-invalid @enderror"
            required
        >
        @error('subject')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="exam_date" class="form-label">Exam Date</label>
        <input
            type="date"
            id="exam_date"
            name="exam_date"
            value="{{ old('exam_date', optional($examFile->exam_date)->format('Y-m-d')) }}"
            class="form-control @error('exam_date') is-invalid @enderror"
            required
        >
        @error('exam_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea
            id="description"
            name="description"
            rows="4"
            class="form-control @error('description') is-invalid @enderror"
        >{{ old('description', $examFile->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('file-management.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
</div>
