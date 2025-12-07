@extends('layouts.admin')

@section('title', 'Votes Result - MBG')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-bar-chart"></i> Votes Result</h2>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.votes.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="date" class="form-label">Filter by Date</label>
                <input type="date" class="form-control" id="date" name="date" value="{{ request('date') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search"></i> Filter
                </button>
                <a href="{{ route('admin.votes.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($menus->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Menu Name</th>
                            <th>Date</th>
                            <th>Total Votes</th>
                            <th>Created By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($menus as $menu)
                            <tr>
                                <td>
                                    <strong>{{ $menu->name }}</strong><br>
                                    <small class="text-muted">{{ Str::limit($menu->description, 50) }}</small>
                                </td>
                                <td>{{ $menu->date->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-primary fs-6">{{ $menu->votes_count }} votes</span>
                                </td>
                                <td>{{ $menu->creator->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $menus->links() }}
            </div>
        @else
            <p class="text-muted text-center py-5">No menus found.</p>
        @endif
    </div>
</div>
@endsection
