@extends('layouts.app')

@section('title', 'Torahquiz')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Judaism</p>
        <h1>Torahquiz</h1>
        <p>Torahquiz writes one question from the parasha or a holiday, the answer, and the age of the class.</p>
        <p>Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Quiz</a></div>
        <ul><li><strong>Question</strong> — recorded on each quiz row.</li><li><strong>Answer</strong> — recorded on each quiz row.</li><li><strong>Parasha source</strong> — recorded on each quiz row.</li><li><strong>Age</strong> — recorded on each quiz row.</li><li><strong>Points</strong> — recorded on each quiz row.</li><li><strong>Checked</strong> — recorded on each quiz row.</li><li><strong>Explanation</strong> — recorded on each quiz row.</li></ul>
    </div>
</section>
@endsection
