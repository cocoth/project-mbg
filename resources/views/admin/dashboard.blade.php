@extends('layouts.admin')

@section('title', 'Admin Dashboard - MBG')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Menus</h6>
                        <h2 class="mb-0">{{ $totalMenus }}</h2>
                    </div>
                    <i class="bi bi-menu-button-wide fs-1"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Votes</h6>
                        <h2 class="mb-0">{{ $totalVotes }}</h2>
                    </div>
                    <i class="bi bi-graph-up fs-1"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Today's Votes</h6>
                        <h2 class="mb-0">{{ $todayVotes }}</h2>
                    </div>
                    <i class="bi bi-calendar-check fs-1"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-calendar3"></i> Upcoming Menus</h5>
    </div>
    <div class="card-body">
        @if($upcomingMenus->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Menu Name</th>
                            <th>Date</th>
                            <th>Votes</th>
                            <th>Created By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($upcomingMenus as $menu)
                            <tr>
                                <td>{{ $menu->name }}</td>
                                <td>{{ $menu->date->format('d M Y') }}</td>
                                <td><span class="badge bg-primary">{{ $menu->votes_count }} votes</span></td>
                                <td>{{ $menu->creator->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">No upcoming menus yet. <a href="{{ route('admin.menus.create') }}">Create one now!</a></p>
        @endif
    </div>
</div>
@endsection
