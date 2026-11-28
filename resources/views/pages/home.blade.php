@extends('layouts.app')

@section('title', 'Pivotlane Coaching')
@section('meta_description', 'Chicago business coaching for founders and operators — session notes, scorecards, and engagement invoices tracked in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pivotlane<br>Coaching</h1>
        <p>Chicago business coaching for founders and operators — session notes, scorecards, and engagement invoices tracked in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a discovery call</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore coaching offers</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pivotlane offers founder coaching, operator scorecards, leadership intensives, workshop facilitation, growth diagnostics, and fractional advisory blocks for Chicago SMEs.</p>
        <div class="grid-3">
            @foreach([
                ['founder-coaching','Founder Coaching','Retainers with decision logs.','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['operator-scorecard','Operator Scorecard','Weekly metric reviews.','https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80'],
                ['workshop-facilitation','Workshop Facilitation','Offsites that keep their outputs.','https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicago operators pick Pivotlane</h2>
        <p class="lede">Coaching that leaves a paper trail of decisions — not vibes that evaporate after the Zoom ends.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Scorecard-first sessions</h3>
                <p>Each engagement opens with metrics the operator already owns.</p>
            </div>
            <div class="panel">
                <h3>Decision logs</h3>
                <p>Session notes capture choices so follow-through is measurable.</p>
            </div>
            <div class="panel">
                <h3>ERP engagement tracking</h3>
                <p>Retainers, workshops, and invoices stay on one client record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pivotlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>46</strong> Active clients</div>
                    <div class="metric"><strong>$96k</strong> Retainer pipeline</div>
                    <div class="metric"><strong>9</strong> Sessions due</div>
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
