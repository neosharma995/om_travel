@extends('layouts.admin')

@section('title', 'Edit Hotel — '.$hotel->name)
@section('page_title', 'Edit Hotel Property')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <h2 class="panel-title">{{ $hotel->name }}</h2>
            <a href="{{ route('admin.hotels.index') }}" class="btn btn-outline btn-sm">&larr; Back</a>
        </div>

        <form action="{{ route('admin.hotels.update', $hotel) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.hotels._form')
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Hotel Property</button>
            </div>
        </form>
    </div>
@endsection
