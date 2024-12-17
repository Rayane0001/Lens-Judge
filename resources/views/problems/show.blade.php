@extends('layouts.layout')

@section('title', 'Problem - ' . $prob->name)

@section('content')
    <div class="container mt-4">
        <!-- Problem Title and Description -->
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <h3>{{ $prob->name }} <i class="fa fa-cogs"></i></h3>
            </div>
            <div class="card-body">
                <p>{{ $prob->description }}</p>
                <p><strong>Difficulty:</strong> {{ $difficulty }}</p>
            </div>
        </div>

        <!-- Statistics for Submissions -->
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <h3>Statistics</h3>
            </div>
            <div class="card-body">
                <ul>
                    <li><strong>Total Submissions:</strong> {{ $statistics['total'] }}</li>
                    <li><strong>Accepted Submissions:</strong> {{ $statistics['accepted'] }}</li>
                    <li><strong>Rejected Submissions:</strong> {{ $statistics['rejected'] }}</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
