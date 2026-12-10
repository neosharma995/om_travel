@extends('layouts.admin')

@section('title', 'Add Cab Vehicle')
@section('page_title', 'Add Cab Vehicle')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <h2 class="panel-title">New Fleet Vehicle</h2>
            <a href="{{ route('admin.cabs.index') }}" class="btn btn-outline btn-sm">&larr; Back</a>
        </div>

        <form action="{{ route('admin.cabs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.cabs._form')
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Cab Vehicle</button>
            </div>
        </form>
    </div>
@endsection
