@extends('layouts.admin')

@section('title', 'Menu Management - MBG')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-menu-button-wide"></i> Menu Management</h2>
    <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Create New Menu
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($menus->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Date</th>
                            <th>Votes</th>
                            <th>Created By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($menus as $menu)
                            <tr>
                                <td>
                                    @if($menu->image_path)
                                        <img src="{{ asset('storage/' . $menu->image_path) }}" alt="{{ $menu->name }}" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                    @else
                                        <div class="bg-secondary d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                            <i class="bi bi-image text-white"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $menu->name }}</strong><br>
                                    <small class="text-muted">{{ Str::limit($menu->description, 50) }}</small>
                                </td>
                                <td>{{ $menu->date->format('d M Y') }}</td>
                                <td><span class="badge bg-primary">{{ $menu->votes_count }}</span></td>
                                <td>{{ $menu->creator->name }}</td>
                                <td>
                                    <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $menus->links() }}
            </div>
        @else
            <p class="text-muted text-center py-5">No menus found. <a href="{{ route('admin.menus.create') }}">Create one now!</a></p>
        @endif
    </div>
</div>
@endsection
