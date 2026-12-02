@extends('layouts.app')

@section('title', 'Ticketdesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Nairobi</p>
        <h1>Ticketdesk</h1>
        <p>Ticketdesk is a ticket with a subject, a priority, an owner, and an open flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Tickets</a>
        </div>
        <ul><li><strong>Subject</strong> — stored on each Ticket System record.</li><li><strong>Priority</strong> — stored on each Ticket System record.</li><li><strong>Owner</strong> — stored on each Ticket System record.</li><li><strong>Open</strong> — stored on each Ticket System record.</li></ul>
    </div>
</section>
@endsection
