@extends('layouts.app')

@section('title', 'Add Application | AUDITGUARD')
@section('page-title', 'Add Application')
@section('page-subtitle', 'Register a new application')

@section('content')

<div class="welcome">
    <h2>Add New Application</h2>
    <p>Enter application information below to register it in AUDITGUARD.</p>
</div>

<section class="panel">
    <div class="panel-header">
        <div>
            <h3 class="section-title">Application Information</h3>
            <p class="section-desc">Complete all required fields</p>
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

    <form action="{{ route('applications.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Application Name *</label>
            <input type="text" name="name" class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Example: E-Learning System" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Application Code *</label>
            <input type="text" name="code" class="form-control"
                    value="{{ old('code') }}"
                    placeholder="Example: APP-001" required>
            @error('code') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Application URL</label>
            <input type="url" name="url" class="form-control"
                    value="{{ old('url') }}"
                    placeholder="https://example.com">
            @error('url') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control"
                    rows="4" placeholder="Application description...">{{ old('description') }}</textarea>
            @error('description') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Status *</label>
            <select name="status" class="form-control" required>
                <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', 'inactive') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div style="display:flex;gap:10px;margin-top:25px;">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Save Application
            </button>

            <a href="{{ route('applications.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</section>

@endsection
