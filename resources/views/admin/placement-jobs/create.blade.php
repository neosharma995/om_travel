@extends('layouts.admin')

@section('title', 'Create Placement Job')
@section('page_title', 'Post Placement Job')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <h2 class="panel-title">New Placement Opening</h2>
            <a href="{{ route('admin.placement-jobs.index') }}" class="btn btn-outline btn-sm">&larr; Back</a>
        </div>

        <form action="{{ route('admin.placement-jobs.store') }}" method="POST">
            @csrf
            @include('admin.placement-jobs._form')
        </form>
    </div>
@endsection
