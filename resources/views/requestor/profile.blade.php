@extends('layouts.app')

@section('title', 'Profile')

@include('requestor.sidebar')

@section('content')
<div class="page-header">
    <div class="page-title">Profile</div>
    <div class="page-subtitle">Account information.</div>
</div>

<div class="card" style="max-width:520px">
    <div class="card-header"><span class="card-title">Department Information</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('requestor.profile.update') }}">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label class="form-label">Head of Department</label>
                <input type="text" name="full_name" class="form-control"
                    value="{{ $user->full_name }}" disabled>
            </div>
            <div class="form-group">
                <label class="form-label">Department Email Address</label>
                <input type="email" name="email" class="form-control"
                    value="{{ $user->email }}" disabled>
            </div>
            <div class="form-group">
                <label class="form-label">Department</label>
                <input type="text" class="form-control" value="{{ $user->department->name }}" disabled>
            </div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <input type="text" class="form-control" value="Requestor" disabled>
            </div>
            <div class="alert alert-info" style="font-size:12px">
                To reset your password, please contact the IT Head Admin.
            </div>
        </form>
    </div>
</div>
@endsection
