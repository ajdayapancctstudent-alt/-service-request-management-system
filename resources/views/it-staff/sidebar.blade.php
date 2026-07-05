@section('sidebar-links')
    <a href="{{ route('staff.dashboard') }}"            class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="{{ route('staff.history') }}"              class="{{ request()->routeIs('staff.history') ? 'active' : '' }}">Task History</a>
    <a href="{{ route('staff.manual') }}"               class="{{ request()->routeIs('staff.manual') ? 'active' : '' }}">Manual Request</a>
    <a href="{{ route('staff.announcements') }}"        class="{{ request()->routeIs('staff.announcements') ? 'active' : '' }}">Announcement</a>
    @if(auth()->user()->role === 'it_head')
        <a href="{{ route('staff.accounts') }}"         class="{{ request()->routeIs('staff.accounts') ? 'active' : '' }}">Manage Accounts</a>
        <a href="{{ route('staff.all-requests') }}"     class="{{ request()->routeIs('staff.all-requests') ? 'active' : '' }}">All Requests</a>
        <a href="{{ route('staff.departments') }}"      class="{{ request()->routeIs('staff.departments') ? 'active' : '' }}">Add Departments</a>
        <a href="{{ route('staff.request-types') }}"    class="{{ request()->routeIs('staff.request-types') ? 'active' : '' }}">Add Request Types</a>
        <a href="{{ route('staff.reports') }}"          class="{{ request()->routeIs('staff.reports') ? 'active' : '' }}">Reports</a>
        <a href="{{ route('display.board') }}"          target="_blank">Display Board</a>
    @endif
    <a href="{{ route('staff.profile') }}"              class="{{ request()->routeIs('staff.profile') ? 'active' : '' }}">Profile</a>
@endsection