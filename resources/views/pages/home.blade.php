@extends('layouts.app')

@section('title', 'Hooklane Boxing Gym')
@section('meta_description', 'Bagwork, pads, and sparring pathways with glove inventory and membership windows Chicago members can keep — classes and private coaching tracked like a real gym desk.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Hooklane<br>Boxing Gym</h1>
        <p>Bagwork, pads, and sparring pathways with glove inventory and membership windows Chicago members can keep — classes and private coaching tracked like a real gym desk.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a membership</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See class pathways</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hooklane runs bagwork classes, pad sessions, beginner pathways, sparring clinics, memberships, and private coaching across Chicago\'s North Side.</p>
        <div class="grid-3">
            @foreach([
                ['bagwork-class','Bagwork Class','Coach-led bag intervals and finishers.','https://images.unsplash.com/photo-1549719386-91ced36ddc6e?auto=format&fit=crop&w=1600&q=80'],
                ['beginner-pathway','Beginner Pathway','Four weeks to bag etiquette and defense.','https://images.unsplash.com/photo-1552072092-7f9b1d441c9b?auto=format&fit=crop&w=1600&q=80'],
                ['gym-membership','Gym Membership','Class credits plus open bag hours.','https://images.unsplash.com/photo-1517438328217-8e998e5e6f2b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicago trains at Hooklane</h2>
        <p class="lede">Coaches who publish pathways and glove sizes before the first bell.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Pathway clarity</h3>
                <p>Fitness boxer to sparring notes live on the member file.</p>
            </div>
            <div class="panel">
                <h3>Glove inventory</h3>
                <p>Loaner pairs and wraps scan against class size.</p>
            </div>
            <div class="panel">
                <h3>ERP-run memberships</h3>
                <p>Dues, privates, and invoices sit next to the schedule.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Hooklane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>210</strong> Active members</div>
                    <div class="metric"><strong>$156k</strong> Pipeline</div>
                    <div class="metric"><strong>64</strong> Glove pairs</div>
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
