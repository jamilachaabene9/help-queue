@extends('layouts.app')

@section('title', 'Ticket details')

@section('content')
    <h1>Ticket details</h1>

    <article class="ticket">
        <h2>{{ $ticket->name }}</h2>
        <p><strong>Topic:</strong> {{ $ticket->topic }}</p>
        <p><strong>Description:</strong> {{ $ticket->description ?? 'No description' }}</p>
        <p><strong>Status:</strong> {{ $ticket->status }}</p>
    </article>

    <a href="/tickets">Back to queue</a>
@endsection