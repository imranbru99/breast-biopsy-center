@extends('layouts.app')

@section('title', 'Clearglen Breast Biopsy')
@section('meta_description', 'Portland breast biopsy pathways with stereotactic boards, clip inventory, and same-week pathology — so every sampling visit has a clear next step.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clearglen<br>Breast Biopsy</h1>
        <p>Portland breast biopsy pathways with stereotactic boards, clip inventory, and same-week pathology — so every sampling visit has a clear next step.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a biopsy consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse biopsy services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearglen provides stereotactic core biopsy, ultrasound-guided biopsy, MRI-guided biopsy, clip placement & localization, cyst aspiration visits, and pathology result reviews across Greater Portland.</p>
        <div class="grid-3">
            @foreach([
                ['stereotactic-core-biopsy','Stereotactic Core Biopsy','Compression boards with clip tracking.','https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=1600&q=80'],
                ['ultrasound-guided-biopsy','Ultrasound-Guided Biopsy','Specimen tracking with pathology ETAs.','https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80'],
                ['clip-placement-localization','Clip Placement & Localization','Marker clips before surgery consults.','https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland refers to Clearglen</h2>
        <p class="lede">A breast biopsy center that treats localization, clip placement, and pathology ETAs as one board — not scattered portal messages.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Stereotactic boards that stick</h3>
                <p>Compression notes and clip lots live on the procedure job.</p>
            </div>
            <div class="panel">
                <h3>Pathology windows patients see</h3>
                <p>Same-week ETAs publish beside the visit file.</p>
            </div>
            <div class="panel">
                <h3>ERP-run biopsy ops</h3>
                <p>Referrals, kits, invoices, and callbacks stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clearglen ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>24</strong> Procedures this week</div>
                    <div class="metric"><strong>$142k</strong> Pipeline</div>
                    <div class="metric"><strong>9</strong> Open pathology callbacks</div>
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
