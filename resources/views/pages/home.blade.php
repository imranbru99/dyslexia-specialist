@extends('layouts.app')

@section('title', 'Decodewise Literacy Lab')
@section('meta_description', 'Orton-Gillingham-informed structured literacy for dyslexia — assessments, intervention blocks, and family routines tracked from first decode to fluent reading confidence.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Decodewise<br>Literacy Lab</h1>
        <p>Orton-Gillingham-informed structured literacy for dyslexia — assessments, intervention blocks, and family routines tracked from first decode to fluent reading confidence.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a literacy intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore literacy services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Decodewise provides dyslexia literacy assessments, OG-informed intervention, fluency labs, spelling pattern work, family coaching, and school report packets across Metro Oregon.</p>
        <div class="grid-3">
            @foreach([
                ['literacy-assessment','Literacy Assessment','Clear baselines and next-step maps.','https://images.unsplash.com/photo-1456513087100-4dae35bfdb9d?auto=format&fit=crop&w=1600&q=80'],
                ['og-intervention','OG-Informed Intervention','Cumulative structured literacy.','https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=1600&q=80'],
                ['fluency-lab','Fluency Lab','Automaticity without pressure theater.','https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why families choose Decodewise</h2>
        <p class="lede">Dyslexia support that is explicit, cumulative, and kind — measurable decoding goals and home practice that fits real evenings.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Structured literacy first</h3>
                <p>We teach sound-symbol mapping systematically — not guessing strategies.</p>
            </div>
            <div class="panel">
                <h3>Family practice loops</h3>
                <p>Short home drills keep gains moving between lab sessions.</p>
            </div>
            <div class="panel">
                <h3>ERP-run intervention</h3>
                <p>Assessments, blocks, kits, and invoices stay visible for specialists and parents.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Decodewise ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>31</strong> Active readers</div>
                    <div class="metric"><strong>$112k</strong> Pipeline</div>
                    <div class="metric"><strong>9</strong> Assessments</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
