@extends('layouts.app')

@section('title', 'Forgegate Occupational Health')
@section('meta_description', 'Pittsburgh occupational health for DOT physicals, workplace injuries, and employer screens — with return-to-work notes employers can actually use.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Forgegate<br>Occupational Health</h1>
        <p>Pittsburgh occupational health for DOT physicals, workplace injuries, and employer screens — with return-to-work notes employers can actually use.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an employer clinic</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View occupational services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Forgegate provides DOT physicals, pre-employment exams, workplace injury care, urine drug screens, fit-for-duty evaluations, and on-site employer clinics across Allegheny County.</p>
        <div class="grid-3">
            @foreach([
                ['dot-physical','DOT Physical','Card dates that do not get lost.','https://images.pexels.com/photos/3862130/pexels-photo-3862130.jpeg?auto=compress&cs=tinysrgb&w=1600'],
                ['workplace-injury-care','Workplace Injury Care','RTW notes HR can use.','https://images.pexels.com/photos/1108101/pexels-photo-1108101.jpeg?auto=compress&cs=tinysrgb&w=1600'],
                ['urine-drug-screen','Urine Drug Screen','Chain-of-custody tracked.','https://images.pexels.com/photos/3862379/pexels-photo-3862379.jpeg?auto=compress&cs=tinysrgb&w=1600'],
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
        <h2>Why Pittsburgh chooses Forgegate</h2>
        <p class="lede">An occ-health clinic that treats DOT cards, drug screens, and injury follow-ups as one employer board — not three faxes.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>DOT without the scramble</h3>
                <p>Physicals and card expirations live on the job.</p>
            </div>
            <div class="panel">
                <h3>Injury notes that clear HR</h3>
                <p>Return-to-work status attaches to the visit.</p>
            </div>
            <div class="panel">
                <h3>ERP-run employer blocks</h3>
                <p>Screens, invoices, and clinics share one system.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Forgegate ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>47</strong> Visits today</div>
                    <div class="metric"><strong>$186k</strong> Pipeline</div>
                    <div class="metric"><strong>11</strong> Employer accounts</div>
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
