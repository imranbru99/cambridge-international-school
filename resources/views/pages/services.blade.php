@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cambridgelane offers IGCSE Placement Diagnostic, IGCSE Math Coaching, English Literature Block, Hills Road Homework Lab, Cambridge Learner Cohort, and Head of Department Review across Cambridge, Ely, Newmarket, Huntingdon & Cambridgeshire.</p>
        <div class="grid-3">
            @foreach([
                ['igcse-placement-diagnostic','IGCSE Placement Diagnostic','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['igcse-math-coaching','IGCSE Math Coaching','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['english-literature-block','English Literature Block','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['hills-road-homework-lab','Hills Road Homework Lab','https://images.unsplash.com/photo-1560523160-4ca8c7921c24?auto=format&fit=crop&w=1600&q=80'],
                ['cambridge-learner-cohort','Cambridge Learner Cohort','https://images.unsplash.com/photo-1579093763862-4a40a7082247?auto=format&fit=crop&w=1600&q=80'],
                ['head-of-department-review','Head of Department Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
