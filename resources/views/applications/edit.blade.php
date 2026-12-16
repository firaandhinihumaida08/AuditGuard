
@extends('layouts.app')

@section('title', 'Edit Application | AUDITGUARD')
@section('page-title', 'Edit Application')
@section('page-subtitle', 'Update registered application information')

@section('content')

<div class="welcome">
    <h2>Edit Application</h2>
    <p>Update information for {{ $application->name }}.</p>
</div>

<section class="panel">
    <div class="panel-header">
        <div>
            <h3 class="section-title">Application Information</h3>
            <p class="section-desc">Modify application details below</p>
        </div>

        <a href="{{ route('applications.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please check your input:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('applications.update', $application) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Application Name *</label>
            <input type="text" name="name" class="form-control"
                value="{{ old('name', $application->name) }}" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Application Code *</label>
            <input type="text" name="code" class="form-control"
                value="{{ old('code', $application->code) }}" required>
            @error('code') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Application URL</label>
            <input type="url" name="url" class="form-control"
                value="{{ old('url', $application->url) }}"
                placeholder="https://example.com">
            @error('url') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control"
                    rows="4">{{ old('description', $application->description) }}</textarea>
            @error('description') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Status *</label>
            <select name="status" class="form-control" required>
                <option value="active"
                    {{ old('status', $application->status) === 'active' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="inactive"
                    {{ old('status', $application->status) === 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
            @error('status') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div style="display:flex;gap:10px;margin-top:25px;">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Application
            </button>

            <a href="{{ route('applications.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</section>

@endsection
