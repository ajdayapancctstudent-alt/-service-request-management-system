@extends('layouts.app')

@section('title', 'Request Types')

@include('it-head.sidebar')

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <div class="page-title">Request Types</div>
            <div class="page-subtitle">Manage the categories available for IT service requests.</div>
        </div>
        <div class="page-actions">
            <button class="btn btn-primary" onclick="openModal('addTypeModal')">+ Add Type</button>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">All Request Types</span></div>
    <div class="card-body-sm">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Priority Level</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($types as $type)
                    <tr>
                        <td style="font-weight:500">{{ $type->name }}</td>
                        <td class="text-sm text-muted">{{ $type->description ?? '—' }}</td>
                        <td>
                            @php
                                $levels = [1=>'Low', 2=>'Medium', 3=>'High', 4=>'Urgent'];
                                $lvlClass = [1=>'badge-low', 2=>'badge-medium', 3=>'badge-high', 4=>'badge-urgent'];
                            @endphp
                            <span class="badge {{ $lvlClass[$type->priority_level] ?? '' }}">
                                {{ $levels[$type->priority_level] ?? $type->priority_level }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $type->is_active ? 'badge-available' : 'badge-dayoff' }}">
                                {{ $type->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-outline btn-sm"
                                onclick="openEditType(
                                    {{ $type->id }},
                                    '{{ addslashes($type->name) }}',
                                    '{{ addslashes($type->description ?? '') }}',
                                    {{ $type->priority_level }},
                                    {{ $type->is_active ? 1 : 0 }}
                                )">
                                Edit
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="empty-state">No request types yet. Add one!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Add Type Modal --}}
<div class="modal-overlay" id="addTypeModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Add Request Type</span>
            <button class="modal-close" onclick="closeModal('addTypeModal')">&times;</button>
        </div>
        <form method="POST" action="{{ route('staff.request-types.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control"
                    placeholder="e.g. Network Issue" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2"
                    placeholder="Brief description (optional)"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Priority Level</label>
                <select name="priority_level" class="form-control" required>
                    <option value="1">1 — Low</option>
                    <option value="2" selected>2 — Medium</option>
                    <option value="3">3 — High</option>
                    <option value="4">4 — Urgent</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addTypeModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Type</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Type Modal --}}
<div class="modal-overlay" id="editTypeModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Edit Request Type</span>
            <button class="modal-close" onclick="closeModal('editTypeModal')">&times;</button>
        </div>
        <form method="POST" id="editTypeForm">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label class="form-label">Name</label>
                <input type="text" name="name" id="editTypeName" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" id="editTypeDesc" class="form-control" rows="2"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Priority Level</label>
                <select name="priority_level" id="editTypePriority" class="form-control" required>
                    <option value="1">1 — Low</option>
                    <option value="2">2 — Medium</option>
                    <option value="3">3 — High</option>
                    <option value="4">4 — Urgent</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="is_active" id="editTypeActive" class="form-control">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('editTypeModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openEditType(id, name, desc, priority, active) {
    document.getElementById('editTypeForm').action = '/it-staff/request-types/' + id;
    document.getElementById('editTypeName').value     = name;
    document.getElementById('editTypeDesc').value     = desc;
    document.getElementById('editTypePriority').value = priority;
    document.getElementById('editTypeActive').value   = active;
    openModal('editTypeModal');
}
</script>
@endpush