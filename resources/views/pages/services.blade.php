@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Decodewise provides dyslexia literacy assessments, OG-informed intervention, fluency labs, spelling pattern work, family coaching, and school report packets across Metro Oregon.</p>
        <div class="grid-3">
            @foreach([
                ['literacy-assessment','Literacy Assessment','https://images.unsplash.com/photo-1456513087100-4dae35bfdb9d?auto=format&fit=crop&w=1600&q=80'],
                ['og-intervention','OG-Informed Intervention','https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=1600&q=80'],
                ['fluency-lab','Fluency Lab','https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1600&q=80'],
                ['spelling-patterns','Spelling Patterns','https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1600&q=80'],
                ['family-coaching','Family Coaching','https://images.unsplash.com/photo-1471107340929-a87cd0f5b5f3?auto=format&fit=crop&w=1600&q=80'],
                ['school-report-packet','School Report Packet','https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=1600&q=80'],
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
