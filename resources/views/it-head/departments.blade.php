@extends('layouts.app')

@section('title', 'Departments')

@include('it-head.sidebar')

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <div class="page-title">Departments</div>
            <div class="page-subtitle">Manage hospital departments.</div>
        </div>
        <div class="page-actions">
            <button class="btn btn-primary" onclick="openModal('addDeptModal')">+ Add Department</button>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">All Departments</span></div>
    <div class="card-body-sm">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Department Name</th>
                        <th>Location</th>
                        <th>Contact Number</th>
                        <th>Total Users</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $dept)
                    <tr>
                        <td class="text-muted text-sm">{{ $loop->iteration }}</td>
                        <td style="font-weight:500">{{ $dept->name }}</td>
                        <td class="text-sm text-muted">{{ $dept->location ?? '—' }}</td>
                        <td class="text-sm text-muted">{{ $dept->contact_number ?? '—' }}</td>
                        <td>
                            <span class="badge badge-secondary">{{ $dept->users_count }} user(s)</span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline btn-sm"
                                    onclick="openEdit(
                                        {{ $dept->id }},
                                        '{{ addslashes($dept->name) }}',
                                        '{{ addslashes($dept->location ?? '') }}',
                                        '{{ addslashes($dept->contact_number ?? '') }}'
                                    )">
                                    Edit
                                </button>
                                @if($dept->users_count === 0)
                                <form method="POST" action="{{ route('staff.departments.delete', $dept->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this department?')">
                                        Delete
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="empty-state">No departments yet. Add one to get started!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Add Department Modal --}}
<div class="modal-overlay" id="addDeptModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Add Department</span>
            <button class="modal-close" onclick="closeModal('addDeptModal')">&times;</button>
        </div>
        <form method="POST" action="{{ route('staff.departments.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Department Name <span style="color:red">*</span></label>
                <input type="text" name="name" class="form-control"
                    placeholder="e.g. Radiology" required>
            </div>
            <div class="form-group">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control"
                    placeholder="e.g. Main Building - 2nd Floor">
            </div>
            <div class="form-group">
                <label class="form-label">Contact Number</label>
                <input type="text" name="contact_number" class="form-control"
                    placeholder="e.g. 102">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addDeptModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Department</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Department Modal --}}
<div class="modal-overlay" id="editDeptModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Edit Department</span>
            <button class="modal-close" onclick="closeModal('editDeptModal')">&times;</button>
        </div>
        <form method="POST" id="editDeptForm">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label class="form-label">Department Name <span style="color:red">*</span></label>
                <input type="text" name="name" id="editDeptName" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Location</label>
                <input type="text" name="location" id="editDeptLocation" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Contact Number</label>
                <input type="text" name="contact_number" id="editDeptContact" class="form-control">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('editDeptModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openEdit(id, name, location, contact) {
    document.getElementById('editDeptForm').action = '/it-staff/departments/' + id;
    document.getElementById('editDeptName').value     = name;
    document.getElementById('editDeptLocation').value = location;
    document.getElementById('editDeptContact').value  = contact;
    openModal('editDeptModal');
}
</script>
@endpush