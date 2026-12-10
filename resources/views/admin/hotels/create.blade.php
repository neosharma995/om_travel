@extends('layouts.admin')

@section('title', 'Add Hotel Property')
@section('page_title', 'Add Hotel Property')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <h2 class="panel-title">New Stay Property</h2>
            <a href="{{ route('admin.hotels.index') }}" class="btn btn-outline btn-sm">&larr; Back</a>
        </div>

        <form action="{{ route('admin.hotels.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.hotels._form')
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Hotel Property</button>
            </div>
        </form>
    </div>
@endsection
