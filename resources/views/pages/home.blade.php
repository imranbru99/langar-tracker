@extends('layouts.app')

@section('title', 'Langarlog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Sikhism</p>
        <h1>Langarlog</h1>
        <p>Langarlog records one langar service: the menu, how many plates, who led the seva, and what ran short.</p>
        <p>Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Langar</a></div>
        <ul><li><strong>Service</strong> — recorded on each langar row.</li><li><strong>Served</strong> — recorded on each langar row.</li><li><strong>Menu</strong> — recorded on each langar row.</li><li><strong>Plates</strong> — recorded on each langar row.</li><li><strong>Seva lead</strong> — recorded on each langar row.</li><li><strong>Ran short</strong> — recorded on each langar row.</li><li><strong>Note</strong> — recorded on each langar row.</li></ul>
    </div>
</section>
@endsection
