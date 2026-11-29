@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Votivewake provides shrine briefs, chaplain-match desks, sanctuary stacks, kit routing, lodging logistics, and journey-week support across Santa Fe pilgrimage corridors.</p>
        <div class="grid-3">
            @foreach([
                ['shrine-brief','Shrine Brief','https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1600&q=80'],
                ['chaplain-match-desk','Chaplain Match Desk','https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=1600&q=80'],
                ['sanctuary-stack','Sanctuary Stack','https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=1600&q=80'],
                ['kit-routing','Kit Routing','https://images.unsplash.com/photo-1484101403633-562f8917211b?auto=format&fit=crop&w=1600&q=80'],
                ['lodging-logistics','Lodging Logistics','https://images.unsplash.com/photo-1502904550040-753459742ad4?auto=format&fit=crop&w=1600&q=80'],
                ['journey-week-support','Journey-Week Support','https://images.unsplash.com/photo-1482514194978-15c8c9594585?auto=format&fit=crop&w=1600&q=80'],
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
