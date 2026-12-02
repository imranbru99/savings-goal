@extends('layouts.app')

@section('title', 'Jarsave')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lagos</p>
        <h1>Jarsave</h1>
        <p>Jarsave names a jar, the target, what is already in it, and the date you want it full.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Jars</a>
        </div>
        <ul><li><strong>Jar</strong> — stored on each Savings Goal record.</li><li><strong>Target</strong> — stored on each Savings Goal record.</li><li><strong>Saved</strong> — stored on each Savings Goal record.</li><li><strong>Full by</strong> — stored on each Savings Goal record.</li><li><strong>Note</strong> — stored on each Savings Goal record.</li></ul>
    </div>
</section>
@endsection
