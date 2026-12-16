
@extends('layouts.app')

@section('title', 'Application Details | AUDITGUARD')
@section('page-title', 'Application Details')
@section('page-subtitle', 'View registered application information')

@section('content')

<div class="welcome">
    <h2>Application Details</h2>
    <p>Detailed information about the selected application.</p>
</div>

<section class="panel">
    <div class="panel-header">
        <div>
            <h3 class="section-title">{{ $application->name }}</h3>
            <p class="section-desc">Application Code: {{ $application->code }}</p>
        </div>

        <a href="{{ route('applications.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;">

        <div>
            <p class="section-desc">Application Name</p>
            <strong>{{ $application->name }}</strong>
        </div>

        <div>
            <p class="section-desc">Application Code</p>
            <strong>{{ $application->code }}</strong>
        </div>

        <div>
            <p class="section-desc">Status</p>
            <span class="status {{ $application->status === 'active' ? 'status-active' : 'status-inactive' }}">
                {{ ucfirst($application->status) }}
            </span>
        </div>

        <div>
            <p class="section-desc">Application URL</p>
            @if($application->url)
                <a href="{{ $application->url }}"
                    target="_blank" rel="noopener noreferrer">
                    {{ $application->url }}
                </a>
            @else
                -
            @endif
        </div>

    </div>

    <div style="margin-top:25px;">
        <p class="section-desc">Description</p>
        <p style="font-size:13px;line-height:1.7;">
            {{ $application->description ?: 'No description available.' }}
        </p>
    </div>

    <div style="margin-top:20px;">
        <p class="section-desc">Created At</p>
        <p>{{ $application->created_at->format('d F Y, H:i') }}</p>
    </div>

    <div style="display:flex;gap:10px;margin-top:25px;">
        <a href="{{ route('applications.edit', $application) }}"
            class="btn btn-primary">
            <i class="bi bi-pencil"></i> Edit Application
        </a>

        <form action="{{ route('applications.destroy', $application) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin menghapus aplikasi ini?')">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash"></i> Delete Application
            </button>
        </form>
    </div>
</section>

@endsection
