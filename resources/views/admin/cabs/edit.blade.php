@extends('layouts.admin')

@section('title', 'Edit Cab — '.$cab->name)
@section('page_title', 'Edit Cab Vehicle')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <h2 class="panel-title">{{ $cab->name }}</h2>
            <a href="{{ route('admin.cabs.index') }}" class="btn btn-outline btn-sm">&larr; Back</a>
        </div>

        <form action="{{ route('admin.cabs.update', $cab) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.cabs._form')
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Cab Vehicle</button>
            </div>
        </form>
    </div>
@endsection
