@extends('layouts.admin')

@section('title', 'Batch Years')
@section('heading', 'Batch Years')

@section('content')
    <div class="row">
        <div class="col-md-7">
            <div class="box box-primary">
                <div class="box-body table-responsive">
                    <table class="table table-striped">
                        <thead><tr><th>Batch Year</th><th>Alumni</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($batches as $batch)
                                <tr>
                                    <td><strong>{{ $batch->batch_yrs }}</strong></td>
                                    <td>{{ $batch->alumni_count }}</td>
                                    <td class="text-right">
                                        <form method="POST" action="{{ route('admin.batches.destroy', $batch) }}"
                                              data-confirm="Remove this batch year?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-muted text-center">No batch years yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $batches->links() }}
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <form method="POST" action="{{ route('admin.batches.store') }}" class="box box-success">
                @csrf
                <div class="box-header with-border"><h3 class="box-title">Add Batch Year</h3></div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Year *</label>
                        <input type="text" name="batch_yrs" class="form-control" placeholder="2024" required>
                    </div>
                </div>
                <div class="box-footer text-right"><button class="btn btn-primary">Add</button></div>
            </form>
        </div>
    </div>
@endsection
