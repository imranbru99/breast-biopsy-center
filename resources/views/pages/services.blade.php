@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearglen provides stereotactic core biopsy, ultrasound-guided biopsy, MRI-guided biopsy, clip placement & localization, cyst aspiration visits, and pathology result reviews across Greater Portland.</p>
        <div class="grid-3">
            @foreach([
                ['stereotactic-core-biopsy','Stereotactic Core Biopsy','https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=1600&q=80'],
                ['ultrasound-guided-biopsy','Ultrasound-Guided Biopsy','https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80'],
                ['mri-guided-biopsy','MRI-Guided Biopsy','https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1600&q=80'],
                ['clip-placement-localization','Clip Placement & Localization','https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80'],
                ['cyst-aspiration-visit','Cyst Aspiration Visit','https://images.unsplash.com/photo-1581595220892-b0739db3b8c5?auto=format&fit=crop&w=1600&q=80'],
                ['pathology-result-review','Pathology Result Review','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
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
