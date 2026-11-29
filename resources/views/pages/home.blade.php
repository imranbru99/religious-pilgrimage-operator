@extends('layouts.app')

@section('title', 'Votivewake Pilgrimage Paths')
@section('meta_description', 'Santa Fe pilgrimage journeys with shrine boards, chaplain windows, and sanctuary holds on one chart - not a paper flyer that loses the next chapel stop.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Votivewake<br>Pilgrimage Paths</h1>
        <p>Santa Fe pilgrimage journeys with shrine boards, chaplain windows, and sanctuary holds on one chart - not a paper flyer that loses the next chapel stop.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a pilgrimage</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse sanctuary services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Votivewake provides shrine briefs, chaplain-match desks, sanctuary stacks, kit routing, lodging logistics, and journey-week support across Santa Fe pilgrimage corridors.</p>
        <div class="grid-3">
            @foreach([
                ['shrine-brief','Shrine Brief','Sites and dates captured first.','https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1600&q=80'],
                ['chaplain-match-desk','Chaplain Match Desk','Shrine notes before tickets.','https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=1600&q=80'],
                ['sanctuary-stack','Sanctuary Stack','Sanctuaries through last stop.','https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Santa Fe pilgrims choose Votivewake</h2>
        <p class="lede">A religious pilgrimage operator that treats shrine briefs, chaplain desks, and sanctuary logistics as one continuum pilgrims can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Shrine boards that stick</h3>
                <p>Stops and chaplain notes live with the journey.</p>
            </div>
            <div class="panel">
                <h3>Chaplain windows that do not drift</h3>
                <p>Sanctuary holds sit beside lodging maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run pilgrimage ops</h3>
                <p>Journeys, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Votivewake ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Pilgrimages in pipeline</div>
                    <div class="metric"><strong>$365k</strong> Booking pipeline</div>
                    <div class="metric"><strong>9</strong> Open brief slots</div>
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
