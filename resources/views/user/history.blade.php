@extends('layouts.user')

@section('title', 'My Votes History - MBG')

@section('content')
<div class="mb-4">
    <h2><i class="bi bi-clock-history"></i> My Votes History</h2>
    <p class="text-muted">View all your previous votes</p>
</div>

<div class="card">
    <div class="card-body">
        @if($votes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Vote Date</th>
                            <th>Menu Name</th>
                            <th>Menu Date</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($votes as $vote)
                            <tr>
                                <td>{{ $vote->created_at->format('d M Y, H:i') }}</td>
                                <td><strong>{{ $vote->menu->name }}</strong></td>
                                <td>{{ $vote->menu->date->format('d M Y') }}</td>
                                <td>{{ Str::limit($vote->menu->description, 50) ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $votes->links() }}
            </div>
        @else
            <p class="text-muted text-center py-5">
                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                You haven't voted yet. <a href="{{ route('user.dashboard') }}">Start voting now!</a>
            </p>
        @endif
    </div>
</div>
@endsection
