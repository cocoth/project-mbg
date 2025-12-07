@extends('layouts.user')

@section('title', 'Dashboard - MBG')

@section('content')
<div class="mb-4">
    <h2><i class="bi bi-heart-fill text-danger"></i> Vote for Tomorrow's Menu</h2>
    <p class="text-muted">Choose your favorite menu for {{ \Carbon\Carbon::tomorrow()->format('l, d F Y') }}</p>
</div>

@if($userVote)
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> You have already voted for <strong>{{ $userVote->menu->name }}</strong>.
        You can change your vote by selecting another menu below.
    </div>
@endif

@if($menus->count() > 0)
    <div class="row">
        @foreach($menus as $menu)
            <div class="col-md-6 mb-4">
                <div class="card h-100 {{ $userVote && $userVote->menu_id == $menu->id ? 'border-primary' : '' }}">
                    @if($menu->image_path)
                        <img src="{{ asset('storage/' . $menu->image_path) }}" class="card-img-top" alt="{{ $menu->name }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-image fs-1 text-white"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $menu->name }}</h5>
                        <p class="card-text">{{ $menu->description ?? 'No description available.' }}</p>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary">{{ $menu->votes_count }} votes</span>

                            <form action="{{ route('user.vote') }}" method="POST">
                                @csrf
                                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                <button type="submit" class="btn {{ $userVote && $userVote->menu_id == $menu->id ? 'btn-success' : 'btn-outline-primary' }}">
                                    <i class="bi bi-hand-thumbs-up"></i>
                                    {{ $userVote && $userVote->menu_id == $menu->id ? 'Your Vote' : 'Vote' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="alert alert-warning text-center py-5">
        <i class="bi bi-exclamation-triangle fs-1"></i>
        <p class="mt-3 mb-0">No menus available for tomorrow yet. Please check back later!</p>
    </div>
@endif
@endsection
