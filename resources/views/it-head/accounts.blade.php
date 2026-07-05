@extends('layouts.app')

@section('title', 'Manage Accounts')

@extends('it-head.sidebar')

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <div class="page-title">Manage Accounts</div>
            <div class="page-subtitle">Create and manage all user accounts.</div>
        </div>
        <div class="page-actions">
            <button class="btn btn-primary" onclick="openModal('addAccountModal')">+ Add Account</button>
        </div>
    </div>
</div>

{{-- Show errors --}}
@if($errors->any())
    <div class="alert alert-error">
        <ul style="margin:0;padding-left:1rem">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-header"><span class="card-title">All Accounts</span></div>
    <div class="card-body-sm">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts as $acc)
                    <tr>
                        <td style="font-weight:500">{{ $acc->full_name }}</td>
                        <td class="text-sm text-muted">{{ $acc->email }}</td>
                        <td>
                            @php
                                $roleClass = ['it_head'=>'badge-ithead','it_staff'=>'badge-itstaff','requestor'=>'badge-requestor'];
                            @endphp
                            <span class="badge {{ $roleClass[$acc->role] ?? '' }}">
                                {{ ucfirst(str_replace('_',' ',$acc->role)) }}
                            </span>
                        </td>
                        <td class="text-sm">{{ $acc->department->name }}</td>
                        <td>
                            <span class="badge {{ $acc->is_active ? 'badge-available' : 'badge-dayoff' }}">
                                {{ $acc->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline btn-sm"
                                    onclick="openEdit({{ $acc->id }}, '{{ $acc->full_name }}', '{{ $acc->email }}', {{ $acc->department_id }})">
                                    Edit
                                </button>
                                <button class="btn btn-warning btn-sm"
                                    onclick="openReset({{ $acc->id }}, '{{ $acc->full_name }}')">
                                    Reset PW
                                </button>
                                @if($acc->id !== auth()->id())
                                <form method="POST" action="{{ route('staff.accounts.delete', $acc->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Deactivate this account?')">
                                        Deactivate
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="empty-state">No accounts found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Add Account Modal --}}
<div class="modal-overlay" id="addAccountModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Add New Account</span>
            <button class="modal-close" onclick="closeModal('addAccountModal')">&times;</button>
        </div>
        <form method="POST" action="{{ route('staff.accounts.store') }}">
            @csrf
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control"
                        value="{{ old('full_name') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email') }}" required>
                </div>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-control" required>
                        <option value="requestor" {{ old('role') === 'requestor' ? 'selected' : '' }}>Requestor</option>
                        <option value="it_staff"  {{ old('role') === 'it_staff'  ? 'selected' : '' }}>IT Staff</option>
                        <option value="it_head"   {{ old('role') === 'it_head'   ? 'selected' : '' }}>IT Head</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-control" required>
                    <option value="">-- Select Department --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addAccountModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Account</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Account Modal --}}
<div class="modal-overlay" id="editAccountModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Edit Account</span>
            <button class="modal-close" onclick="closeModal('editAccountModal')">&times;</button>
        </div>
        <form method="POST" id="editAccountForm">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" id="editName" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="editEmail" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Department</label>
                <select name="department_id" id="editDept" class="form-control" required>
                    <option value="">-- Select Department --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('editAccountModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

{{-- Reset Password Modal --}}
<div class="modal-overlay" id="resetPwModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Reset Password — <span id="resetName"></span></span>
            <button class="modal-close" onclick="closeModal('resetPwModal')">&times;</button>
        </div>
        <form method="POST" id="resetPwForm">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control"
                    placeholder="Enter new password" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('resetPwModal')">Cancel</button>
                <button type="submit" class="btn btn-warning">Reset Password</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Reopen modal if there were validation errors
@if($errors->any())
    document.addEventListener('DOMContentLoaded', function() {
        openModal('addAccountModal');
    });
@endif

function openEdit(id, name, email, deptId) {
    document.getElementById('editAccountForm').action = '/it-staff/accounts/' + id;
    document.getElementById('editName').value  = name;
    document.getElementById('editEmail').value = email;
    document.getElementById('editDept').value  = deptId;
    openModal('editAccountModal');
}
function openReset(id, name) {
    document.getElementById('resetName').textContent = name;
    document.getElementById('resetPwForm').action = '/it-staff/accounts/' + id + '/reset-password';
    openModal('resetPwModal');
}
</script>
@endpush
