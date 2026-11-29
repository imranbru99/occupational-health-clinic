@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Forgegate provides DOT physicals, pre-employment exams, workplace injury care, urine drug screens, fit-for-duty evaluations, and on-site employer clinics across Allegheny County.</p>
        <div class="grid-3">
            @foreach([
                ['dot-physical','DOT Physical','https://images.pexels.com/photos/3862130/pexels-photo-3862130.jpeg?auto=compress&cs=tinysrgb&w=1600'],
                ['pre-employment-exam','Pre-Employment Exam','https://images.pexels.com/photos/1108101/pexels-photo-1108101.jpeg?auto=compress&cs=tinysrgb&w=1600'],
                ['workplace-injury-care','Workplace Injury Care','https://images.pexels.com/photos/3862379/pexels-photo-3862379.jpeg?auto=compress&cs=tinysrgb&w=1600'],
                ['urine-drug-screen','Urine Drug Screen','https://images.pexels.com/photos/3861969/pexels-photo-3861969.jpeg?auto=compress&cs=tinysrgb&w=1600'],
                ['fit-for-duty-evaluation','Fit-for-Duty Evaluation','https://images.pexels.com/photos/2760241/pexels-photo-2760241.jpeg?auto=compress&cs=tinysrgb&w=1600'],
                ['on-site-employer-clinic','On-Site Employer Clinic','https://images.pexels.com/photos/1108572/pexels-photo-1108572.jpeg?auto=compress&cs=tinysrgb&w=1600'],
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
