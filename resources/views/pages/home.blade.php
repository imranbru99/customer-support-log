@extends('layouts.app')

@section('title', 'Supportlog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Penang</p>
        <h1>Supportlog</h1>
        <p>Supportlog is a support contact: the channel, the issue, and the reply.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Support log</a>
        </div>
        <ul><li><strong>Customer</strong> — stored on each Customer Support Log record.</li><li><strong>Channel</strong> — stored on each Customer Support Log record.</li><li><strong>Issue</strong> — stored on each Customer Support Log record.</li><li><strong>Reply</strong> — stored on each Customer Support Log record.</li></ul>
    </div>
</section>
@endsection
