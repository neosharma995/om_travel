@extends('layouts.admin')

@section('title', 'Edit Placement Job')
@section('page_title', 'Edit Placement Job')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <h2 class="panel-title">{{ $job->title }}</h2>
            <div style="display: flex; gap: 8px;">
                <a href="{{ route('admin.placement-jobs.show', $job) }}" class="btn btn-view btn-sm">View Details</a>
                <a href="{{ route('admin.placement-jobs.index') }}" class="btn btn-outline btn-sm">&larr; Back</a>
            </div>
        </div>

        <form action="{{ route('admin.placement-jobs.update', $job) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.placement-jobs._form')
        </form>
    </div>
@endsection
