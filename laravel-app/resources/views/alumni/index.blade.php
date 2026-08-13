@extends('layouts.app')

@section('title', 'Alumni')

@section('content')
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3">Alumni Directory</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('alumni.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Alumni
            </a>
            <a href="{{ route('alumni.analytics') }}" class="btn btn-info">
                <i class="fas fa-chart-bar"></i> Analytics
            </a>
        </div>
    </div>

    <!-- Search Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('alumni.search') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="name" class="form-control" placeholder="Search by name" 
                           value="{{ request('name') }}">
                </div>
                <div class="col-md-3">
                    <input type="text" name="department" class="form-control" placeholder="Department" 
                           value="{{ request('department') }}">
                </div>
                <div class="col-md-3">
                    <input type="text" name="batch" class="form-control" placeholder="Batch year" 
                           value="{{ request('batch') }}">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Alumni List -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Batch</th>
                        <th>Employment Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alumni as $person)
                        <tr>
                            <td>{{ $person->name }}</td>
                            <td>{{ $person->email }}</td>
                            <td>{{ $person->department ?? 'N/A' }}</td>
                            <td>{{ $person->batch ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $person->employment_status === 'Employed' ? 'success' : 'warning' }}">
                                    {{ $person->employment_status ?? 'Not Specified' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('alumni.show', $person) }}" class="btn btn-sm btn-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('alumni.edit', $person) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('alumni.destroy', $person) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete" 
                                            onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No alumni found. <a href="{{ route('alumni.create') }}">Create one</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $alumni->links() }}
    </div>
@endsection
