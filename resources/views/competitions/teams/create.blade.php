@extends('layouts.layout')

@section('title', 'Create New Team')

@section('content')
    <div class="container py-2">
        <h1 class="my-4">Create New Team</h1>

        <form action="{{ route('teams.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Team Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Create Team</button>
        </form>
    </div>
@endsection
