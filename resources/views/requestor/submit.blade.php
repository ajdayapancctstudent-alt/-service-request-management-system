@extends('layouts.app')

@section('title', 'Submit Request')

@include('requestor.sidebar')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Submit a Request</div>
        <div class="page-subtitle">Fill in the form below to submit a new IT service request.</div>
    </div>
    @if($active)
        <button class="btn btn-primary" onclick="document.getElementById('requestForm').scrollIntoView({behavior:'smooth'})">
            + Add Request
        </button>
    @endif
</div>

@if($active)
    <div class="alert alert-warning">
        You already have an active request in queue.
        <a href="{{ route('requestor.queue') }}" style="font-weight:600;margin-left:6px">View Queue Status →</a>
    </div>
@endif

<div class="card" style="max-width:640px" id="requestForm">
    <div class="card-header"><span class="card-title">New IT Request</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('requestor.submit.post') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Your Name <span style="color:red">*</span></label>
                <input type="text" name="requester_name" class="form-control"
                    placeholder="Enter your full name (e.g. Juan dela Cruz)"
                    value="{{ old('requester_name') }}" required>
                <div class="text-xs text-muted" style="margin-top:4px">
                    Since this account is shared by your department, please enter your name so IT staff knows who to assist.
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Request Type <span style="color:red">*</span></label>
                <select name="request_type_id" class="form-control" required>
                    <option value="">Select request type</option>
                    @foreach($types as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Urgency Level <span style="color:red">*</span></label>
                <select name="urgency" class="form-control" required>
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                    <option value="urgent">Urgent</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Description <span style="color:red">*</span></label>
                <textarea name="description" class="form-control" rows="4" placeholder="Describe your IT issue in detail..." required></textarea>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Department</label>
                    <input type="text" class="form-control" value="{{ auth()->user()->department->name }}" disabled>
                </div>
                <div class="form-group">
                    <label class="form-label">Date &amp; Time</label>
                    <input type="text" class="form-control"
                        value="{{ now()->format('M d, Y h:i A') }}" disabled>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Submit Request</button>
        </form>
    </div>
</div>
@endsection