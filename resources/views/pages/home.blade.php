@extends('layouts.app')

@section('title', 'Rivermark Apothecary')
@section('meta_description', 'Neighborhood pharmacy that still knows your name — med sync packs, compounding, immunizations, and refill workflows tracked from counter to ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Rivermark<br>Apothecary</h1>
        <p>Neighborhood pharmacy that still knows your name — med sync packs, compounding, immunizations, and refill workflows tracked from counter to ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Ask the pharmacist</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse pharmacy services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rivermark offers prescription fills, medication synchronization, compounding, immunizations, MTM consults, and durable medical equipment guidance across Metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['prescription-fill','Prescription Fill','Counseling-first retail fills.','https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=1600&q=80'],
                ['medication-sync','Medication Sync','One pickup day for chronic meds.','https://images.unsplash.com/photo-1576602976047-174e57a47881?auto=format&fit=crop&w=1600&q=80'],
                ['immunizations','Immunizations','Booked vaccine clinics with stock checks.','https://images.unsplash.com/photo-1471864190281-a93a3070b6de?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland fills at Rivermark</h2>
        <p class="lede">An independent counter where counseling time, med sync calendars, and inventory alerts share one system — not a chain call queue.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Med sync calendars</h3>
                <p>Align chronic fills so pickup days stay predictable for caregivers.</p>
            </div>
            <div class="panel">
                <h3>Compounding bench</h3>
                <p>Custom capsules and topical compounds with lot notes in the job record.</p>
            </div>
            <div class="panel">
                <h3>ERP-run inventory</h3>
                <p>Fast movers, vaccines, and OTC front-end stock stay visible to managers.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Rivermark ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>412</strong> Active patients</div>
                    <div class="metric"><strong>$68k</strong> Rx pipeline</div>
                    <div class="metric"><strong>26</strong> Sync due</div>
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
