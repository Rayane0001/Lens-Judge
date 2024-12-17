<!-- Discussion thread page displaying messages in a thread -->
@extends('layouts.layout')

@section('title', 'Fil de discussion : ' . $thread->title)

@section('content')
    <div class="container my-5 pt-4">
        <h1 class="my-4">Date de création : {{ $thread->creation_date }}</h1>
        <table class="table table-striped">
            <thead>
            <tr>
                <th>User</th>
                <th>Message</th>
                <th>Date</th>
            </tr>
            </thead>
            <tbody>
            @foreach($thread->messages as $message)
                <tr>
                    <td>{{ \App\Models\User::query()->find($message->id_user)->name }}</td>
                    <td>{{ $message->content }}</td>
                    <td>{{ \Carbon\Carbon::parse($message->date)->format('d F Y, H:i') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
