@extends('layouts.app')

@section('title', 'Wake')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Wake</h1>
        <p>Wake is an alarm with a label, a time, the days it rings, and whether it is armed.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Alarms</a>
        </div>
        <ul><li><strong>Label</strong> — stored on each Alarm Clock Smart record.</li><li><strong>Time</strong> — stored on each Alarm Clock Smart record.</li><li><strong>Days</strong> — stored on each Alarm Clock Smart record.</li><li><strong>Armed</strong> — stored on each Alarm Clock Smart record.</li></ul>
    </div>
</section>
@endsection
