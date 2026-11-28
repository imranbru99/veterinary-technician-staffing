@extends('layouts.app')

@section('title', 'Scrubtrail Vet Staffing')
@section('meta_description', 'Credentialed veterinary technicians for relief shifts and temp-to-hire — skills matrices, credential checks, and invoices stay on one ERP placement record.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Scrubtrail<br>Vet Staffing</h1>
        <p>Credentialed veterinary technicians for relief shifts and temp-to-hire — skills matrices, credential checks, and invoices stay on one ERP placement record.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request clinic coverage</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View staffing services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Scrubtrail places relief veterinary technicians, temp-to-hire candidates, weekend surge coverage, skills assessments, credential audits, and workforce planning across the Phoenix Valley.</p>
        <div class="grid-3">
            @foreach([
                ['relief-shift-fill','Relief Shift Fill','Skills-matched techs for PTO and sick-call gaps.','https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def?auto=format&fit=crop&w=1600&q=80'],
                ['temp-to-hire-placement','Temp-to-Hire Placement','Trial placements with clear conversion terms.','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80'],
                ['weekend-surge-coverage','Weekend Surge Coverage','Saturday/Sunday surge support for busy hospitals.','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why clinics call Scrubtrail</h2>
        <p class="lede">Staffing that respects anesthesia skills and soft-tissue experience — not a random name on a whiteboard.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Skills-first matching</h3>
                <p>We map anesthesia, dentistry, and ER experience before proposing a tech.</p>
            </div>
            <div class="panel">
                <h3>Credential tracking</h3>
                <p>Licenses and vaccine records stay current on the talent file.</p>
            </div>
            <div class="panel">
                <h3>ERP-run fills</h3>
                <p>Shifts, rates, and invoices sync so practice managers stop chasing texts.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Scrubtrail ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Open shifts</div>
                    <div class="metric"><strong>$164k</strong> Pipeline</div>
                    <div class="metric"><strong>76</strong> Active techs</div>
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
