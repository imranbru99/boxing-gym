@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hooklane runs bagwork classes, pad sessions, beginner pathways, sparring clinics, memberships, and private coaching across Chicago\'s North Side.</p>
        <div class="grid-3">
            @foreach([
                ['bagwork-class','Bagwork Class','https://images.unsplash.com/photo-1549719386-91ced36ddc6e?auto=format&fit=crop&w=1600&q=80'],
                ['pad-session','Pad Session','https://images.unsplash.com/photo-1552072092-7f9b1d441c9b?auto=format&fit=crop&w=1600&q=80'],
                ['beginner-pathway','Beginner Pathway','https://images.unsplash.com/photo-1517438328217-8e998e5e6f2b?auto=format&fit=crop&w=1600&q=80'],
                ['sparring-clinic','Sparring Clinic','https://images.unsplash.com/photo-1517438476312-10d79c077509?auto=format&fit=crop&w=1600&q=80'],
                ['gym-membership','Gym Membership','https://images.unsplash.com/photo-1599058945522-28d584b6f14f?auto=format&fit=crop&w=1600&q=80'],
                ['private-coaching','Private Coaching','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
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
