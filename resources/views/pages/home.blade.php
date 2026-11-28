@extends('layouts.app')

@section('title', 'Latchline Handyman')
@section('meta_description', 'Door hardware, drywall patches, fixture swaps, and punch lists with before/after photos — Austin owners and property managers get clear scopes, not mystery invoices.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Latchline<br>Handyman</h1>
        <p>Door hardware, drywall patches, fixture swaps, and punch lists with before/after photos — Austin owners and property managers get clear scopes, not mystery invoices.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a repair visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse handyman services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Latchline covers fixture installs, drywall patches, door and lock work, caulk and paint touch-ups, TV mounts, and general punch-list closeouts across Greater Austin.</p>
        <div class="grid-3">
            @foreach([
                ['fixture-install','Fixture Install','Lights and faucets swapped cleanly.','https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1600&q=80'],
                ['drywall-patch','Drywall Patch','Holes blended before turnover photos.','https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1600&q=80'],
                ['punch-list-closeout','Punch-List Closeout','PM lists closed in one sequenced visit.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin calls Latchline</h2>
        <p class="lede">Crews who write scopes, photo every room, and close punch lists without ghosting the property manager.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Photo scopes</h3>
                <p>Before/after shots live on the job so owners approve without a second walkthrough.</p>
            </div>
            <div class="panel">
                <h3>Punch-list ready</h3>
                <p>Turnover lists from PMs become sequenced tickets with parts on the van.</p>
            </div>
            <div class="panel">
                <h3>ERP-run jobs</h3>
                <p>Inventory, invoices, and appointments sit next to each repair ticket.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Latchline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open tickets</div>
                    <div class="metric"><strong>$48k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Vans stocked</div>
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
