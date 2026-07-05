@extends('layouts.app')

@section('title', 'Announcements')

@include('it-staff.sidebar')

@section('content')
<div class="page-header">
    <div class="page-title">Announcement</div>
    <div class="page-subtitle">Post notices visible to all requestors on their dashboard</div>
</div>

@if(session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

{{-- Post Form (IT Head only) --}}
@if(auth()->user()->role === 'it_head')
<div class="card mb-4">
    <div class="card-header">
        <span class="card-title">Post New Announcement</span>
    </div>
    <div class="card-body" style="padding:1.25rem">
        <form method="POST" action="{{ route('staff.announcements.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Title <span style="color:#ef4444">*</span></label>
                <input type="text" name="title" class="form-control"
                    placeholder="e.g. System Maintenance Tonight"
                    value="{{ old('title') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Body / Message <span style="color:#ef4444">*</span></label>
                <textarea name="body" class="form-control" rows="4" required
                    placeholder="Describe what's happening and what requestors should know...">{{ old('body') }}</textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Available From</label>
                    <input type="datetime-local" name="available_from" class="form-control"
                        value="{{ old('available_from') }}">
                    <div class="text-xs text-muted" style="margin-top:4px">Defaults to now if left blank</div>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Available Until</label>
                    <input type="datetime-local" name="available_until" class="form-control"
                        value="{{ old('available_until') }}">
                    <div class="text-xs text-muted" style="margin-top:4px">Defaults to 24 hours from now if left blank</div>
                </div>
            </div>
            <div style="display:flex;justify-content:flex-end;margin-top:1rem">
                <button type="submit" class="btn btn-primary">Post Announcement</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- Announcements Table --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">All Announcements</span>
        <span class="text-muted text-sm">{{ $announcements->count() }} total</span>
    </div>
    <div class="card-body" style="padding:1.25rem">
        <div style="overflow-x:auto">
            <table style="width:100%;border-collapse:collapse">
                <thead>
                    <tr style="border-bottom:1px solid var(--border);text-align:left;font-size:0.85rem">
                        <th style="padding:10px">Title</th>
                        <th style="padding:10px">Message</th>
                        <th style="padding:10px">From</th>
                        <th style="padding:10px">Until</th>
                        <th style="padding:10px">Status</th>
                        <th style="padding:10px">Posted By</th>
                        @if(auth()->user()->role === 'it_head')
                        <th style="padding:10px">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($announcements as $ann)
                    @php
                        $expired = $ann->available_until && $ann->available_until->isPast();
                        $pending = $ann->available_from && $ann->available_from->isFuture();
                        $isLive  = $ann->is_active && !$expired && !$pending;
                    @endphp
                    <tr style="border-bottom:1px solid var(--border);opacity:{{ $ann->is_active ? '1' : '0.55' }}">
                        <td style="padding:10px;font-weight:600">{{ $ann->title }}</td>
                        <td style="padding:10px;font-size:0.875rem;color:var(--text-muted);max-width:350px">{{ $ann->body }}</td>
                        <td style="padding:10px;font-size:0.85rem">
                            {{ $ann->available_from ? $ann->available_from->format('M d, Y h:i A') : 'Now' }}
                        </td>
                        <td style="padding:10px;font-size:0.85rem">
                            {{ $ann->available_until ? $ann->available_until->format('M d, Y h:i A') : '—' }}
                        </td>
                        <td style="padding:10px">
                            @if($isLive)
                                <span class="badge" style="background:#dcfce7;color:#16a34a;font-size:10px">● Live</span>
                            @elseif($pending)
                                <span class="badge" style="background:#fef9c3;color:#b45309;font-size:10px">Scheduled</span>
                            @elseif($expired)
                                <span class="badge" style="background:#f3f4f6;color:#6b7280;font-size:10px">Expired</span>
                            @else
                                <span class="badge" style="background:#fee2e2;color:#dc2626;font-size:10px">Inactive</span>
                            @endif
                        </td>
                        <td style="padding:10px;font-size:0.85rem">{{ $ann->creator->full_name }}</td>
                        @if(auth()->user()->role === 'it_head')
                        <td style="padding:10px">
                            <div style="display:flex;gap:6px">
                                <form method="POST" action="{{ route('staff.announcements.toggle', $ann->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-warning">
                                        {{ $ann->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                                <button type="button" class="btn btn-sm btn-danger"
                                    onclick="openDeleteModal({{ $ann->id }}, '{{ addslashes($ann->title) }}')">
                                    Delete
                                </button>
                                <form method="POST" id="delete-form-{{ $ann->id }}"
                                    action="{{ route('staff.announcements.destroy', $ann->id) }}"
                                    style="display:none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding:15px;text-align:center;color:var(--text-muted)">
                            No announcements yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal-overlay" id="deleteModal">
    <div class="modal" style="max-width:420px">
        <div class="modal-header">
            <span class="modal-title">Delete Announcement</span>
            <button class="modal-close" onclick="closeModal('deleteModal')">&times;</button>
        </div>
        <div class="modal-body" style="padding:1.25rem 1.5rem">
            <div style="display:flex;align-items:flex-start;gap:0.875rem">
                <div style="flex-shrink:0;width:40px;height:40px;border-radius:50%;
                            background:#fee2e2;color:#dc2626;
                            display:flex;align-items:center;justify-content:center;font-size:1.2rem">🗑</div>
                <div>
                    <p style="margin:0 0 0.25rem;font-weight:500;font-size:0.95rem">
                        Are you sure you want to delete this announcement?
                    </p>
                    <p id="deleteAnnouncementTitle"
                        style="margin:0;font-size:0.82rem;color:var(--text-muted)"></p>
                    <p style="margin:0.5rem 0 0;font-size:0.82rem;color:#ef4444">
                        This action cannot be undone.
                    </p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline"
                onclick="closeModal('deleteModal')">Cancel</button>
            <button type="button" class="btn btn-danger"
                onclick="submitDelete()">Delete</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let _deleteId = null;

function openDeleteModal(id, title) {
    _deleteId = id;
    document.getElementById('deleteAnnouncementTitle').textContent = '"' + title + '"';
    openModal('deleteModal');
}

function submitDelete() {
    if (_deleteId) {
        document.getElementById('delete-form-' + _deleteId).submit();
    }
}
</script>
@endpush