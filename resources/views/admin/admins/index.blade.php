@extends('layouts.admin')

@section('title', 'Admin Management - MBG')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people"></i> Admin Management</h2>
    <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Create New Admin
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($admins->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $admin)
                            <tr>
                                <td>
                                    <strong>{{ $admin->name }}</strong>
                                    @if($admin->id === Auth::id())
                                        <span class="badge bg-info">You</span>
                                    @endif
                                </td>
                                <td>{{ $admin->email }}</td>
                                <td>{{ $admin->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.admins.edit', $admin) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if($admin->id !== Auth::id())
                                        <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $admins->links() }}
            </div>
        @else
            <p class="text-muted text-center py-5">No admins found.</p>
        @endif
    </div>
</div>
@endsection
