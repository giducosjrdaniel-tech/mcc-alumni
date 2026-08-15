@extends('layouts.admin')

@section('title', 'Categories')
@section('heading', 'Categories')
@section('subheading', 'Work classifications and job categories')

@section('content')
    <div class="row">
        <div class="col-md-7">
            <div class="box box-primary">
                <div class="box-body table-responsive">
                    <table class="table table-striped">
                        <thead><tr><th>Category</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr>
                                    <td>
                                        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="form-inline">
                                            @csrf @method('PUT')
                                            <input type="text" name="category_name" class="form-control input-sm"
                                                   value="{{ $category->category_name }}" required>
                                            <button class="btn btn-xs btn-primary">Save</button>
                                        </form>
                                    </td>
                                    <td class="text-right">
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                              data-confirm="Remove this category?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-muted text-center">No categories yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $categories->links() }}
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <form method="POST" action="{{ route('admin.categories.store') }}" class="box box-success">
                @csrf
                <div class="box-header with-border"><h3 class="box-title">Add Category</h3></div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Name *</label>
                        <input type="text" name="category_name" class="form-control" required>
                    </div>
                </div>
                <div class="box-footer text-right"><button class="btn btn-primary">Add</button></div>
            </form>
        </div>
    </div>
@endsection
