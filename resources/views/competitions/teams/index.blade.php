@extends('layouts.layout')

@section('title', 'Teams List')

@section('content')
    <div class="container mt-5 py-5">
        <h1 class="my-4">Teams List</h1>

        <a href="{{ route('teams.create', $teams[0]->id_competition) }}" class="btn btn-primary mb-4">Create New Team</a>

        <table class="table table-striped">
            <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($teams as $team)
                <tr>
                    <td>{{ $team->name }}</td>
                    <td>{{ $team->description }}</td>
                    <td>
                        <a href="{{ route('teams.show', $team->id) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('teams.edit', $team->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('teams.destroy', $team->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
