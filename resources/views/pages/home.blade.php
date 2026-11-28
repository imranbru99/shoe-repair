@extends('layouts.app')

@section('title', 'Lastmend Cobblers')
@section('meta_description', 'Providence shoe repair with photographed soles, leather notes, and ERP-tracked turnarounds — rebuilds you can schedule, not guess.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lastmend<br>Cobblers</h1>
        <p>Providence shoe repair with photographed soles, leather notes, and ERP-tracked turnarounds — rebuilds you can schedule, not guess.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Drop off for repair</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See cobbler services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lastmend handles full sole rebuilds, heel replacement, stitching, stretch and widen, zipper repair, and leather conditioning across Providence and the East Bay.</p>
        <div class="grid-3">
            @foreach([
                ['sole-rebuild','Sole Rebuild','Compound-matched rebuilds with photos.','https://images.unsplash.com/photo-1449505278894-297fdb3edbc1?auto=format&fit=crop&w=1600&q=80'],
                ['heel-replacement','Heel Work','Height-matched tips and leather heels.','https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=1600&q=80'],
                ['stitching-repair','Stitching','Seam repairs with before/after notes.','https://images.pexels.com/photos/267301/pexels-photo-267301.jpeg?auto=compress&cs=tinysrgb&w=1600'],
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
        <h2>Why East Bay walks into Lastmend</h2>
        <p class="lede">Cobbler work that logs sole compound and stitch type before the last hits the bench.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Sole photos first</h3>
                <p>Wear patterns land on the ticket at drop-off.</p>
            </div>
            <div class="panel">
                <h3>Honest turnarounds</h3>
                <p>Rebuild windows update when supplies arrive.</p>
            </div>
            <div class="panel">
                <h3>Leather matched</h3>
                <p>Heels, tips, and dyes are SKU-tracked.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lastmend ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>41</strong> Pairs in shop</div>
                    <div class="metric"><strong>$29k</strong> Pipeline</div>
                    <div class="metric"><strong>95</strong> Supply SKUs</div>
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
