@extends('layouts.app')

@section('title', 'Profile')

@include('it-staff.sidebar')

@section('content')
<div class="page-header">
    <div class="page-title">Profile</div>
    <div class="page-subtitle">Manage your staff account information.</div>
</div>

<div class="card" style="max-width:520px">
    <div class="card-header"><span class="card-title">Personal Information</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('staff.profile.update') }}">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control"
                    value="{{ $user->full_name }}" disabled>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control"
                    value="{{ $user->email }}" disabled>
            </div>
            <div class="form-group">
                <label class="form-label">Department</label>
                <input type="text" class="form-control"
                    value="{{ $user->department->name }}" disabled>
            </div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <input type="text" class="form-control"
                    value="{{ ucfirst(str_replace('_', ' ', $user->role)) }}" disabled>
            </div>
            <div class="alert alert-info" style="font-size:12px">
                Password can only be reset by the IT Head Admin.
            </div>
            
        </form>
    </div>
</div>
@endsection
