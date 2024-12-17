@extends('layouts.layout')

@section('title', 'Edit Team')

@section('content')
    <div class="container mt-5 py-2">
        <h1 class="my-4">Edit Team: {{ $team->name }}</h1>

        <form action="{{ route('teams.update', $team->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Team Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $team->name) }}" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $team->description) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Team</button>
        </form>
    </div>
@endsection
