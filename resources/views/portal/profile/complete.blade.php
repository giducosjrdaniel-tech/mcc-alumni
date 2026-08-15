@extends('layouts.portal')

@section('title', 'Complete Your Profile')

@section('content')
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="alert alert-info">
                <h4 style="margin-top:0"><i class="fa fa-user-circle"></i> One more step</h4>
                Please confirm your details before using the portal. The college uses this information for
                its tracer study, and it keeps your directory entry accurate.
            </div>

            <form method="POST" action="{{ route('portal.profile.update') }}" class="panel-card">
                @csrf @method('PUT')
                <div class="head">Your Details</div>
                <div class="body">
                    @include('portal.profile._fields')
                </div>
                <div class="body" style="border-top:1px solid #eef0f3;text-align:right">
                    <button type="submit" class="btn btn-primary btn-lg">Save &amp; Continue</button>
                </div>
            </form>
        </div>
    </div>
@endsection
