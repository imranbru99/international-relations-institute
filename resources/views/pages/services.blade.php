@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Irspan offers IR Skills Diagnostic, Geopolitical Data Coaching, Treaty Literacy Block, Place des Nations Brief Lab, International Affairs Cohort, and Ambassador Mentor Progress Review across Geneva, Carouge, Vernier, Lausanne & Greater Geneva.</p>
        <div class="grid-3">
            @foreach([
                ['ir-skills-diagnostic','IR Skills Diagnostic','https://images.unsplash.com/photo-1573497013231-00c7dfda49ee?auto=format&fit=crop&w=1600&q=80'],
                ['geopolitical-data-coaching','Geopolitical Data Coaching','https://images.unsplash.com/photo-1559027615-cd071f6e638c?auto=format&fit=crop&w=1600&q=80'],
                ['treaty-literacy-block','Treaty Literacy Block','https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1600&q=80'],
                ['place-des-nations-brief-lab','Place des Nations Brief Lab','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['international-affairs-cohort','International Affairs Cohort','https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80'],
                ['ambassador-mentor-progress-review','Ambassador Mentor Progress Review','https://images.unsplash.com/photo-1542744173-05336fcc7ed4?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
