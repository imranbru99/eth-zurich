@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ethcrest offers Alpine Skills Diagnostic, Advanced Methods Coaching, Research Brief Block, Hoenggerberg Lab Studio, Swiss Scholar Cohort, and Director Progress Review across Zurich, Winterthur, Zug, Baden & Greater Zurich.</p>
        <div class="grid-3">
            @foreach([
                ['alpine-skills-diagnostic','Alpine Skills Diagnostic','https://images.unsplash.com/photo-1539657844574-a6e5d48f8c28?auto=format&fit=crop&w=1600&q=80'],
                ['advanced-methods-coaching','Advanced Methods Coaching','https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80'],
                ['research-brief-block','Research Brief Block','https://images.unsplash.com/photo-1560523160-4ca8c7921c24?auto=format&fit=crop&w=1600&q=80'],
                ['hoenggerberg-lab-studio','Hoenggerberg Lab Studio','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['swiss-scholar-cohort','Swiss Scholar Cohort','https://images.unsplash.com/photo-1532619576448-2c9c4443d03c?auto=format&fit=crop&w=1600&q=80'],
                ['director-progress-review','Director Progress Review','https://images.unsplash.com/photo-1576678922294-8b40e3331ce7?auto=format&fit=crop&w=1600&q=80'],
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
