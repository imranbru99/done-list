@extends('layouts.app')

@section('title', 'Donelog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Porto</p>
        <h1>Donelog</h1>
        <p>Donelog is a record of work already finished, kept so a week does not disappear.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Done</a>
        </div>
        <ul><li><strong>Finished work</strong> — stored on each Done List record.</li><li><strong>Finished</strong> — stored on each Done List record.</li><li><strong>Effort</strong> — stored on each Done List record.</li><li><strong>Worth keeping</strong> — stored on each Done List record.</li><li><strong>Lesson</strong> — stored on each Done List record.</li></ul>
    </div>
</section>
@endsection
