<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — IT HelpDesk</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="login-page">
    <div class="login-box">

        <div class="login-logo">
            <div class="login-logo-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:32px;height:32px"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25A2.25 2.25 0 015.25 3h13.5A2.25 2.25 0 0121 5.25z"/></svg>
            </div>
            <div class="login-title">IT HelpDesk</div>
            <div class="login-sub">Hospital IT Queue &amp; Task Tracking System</div>
        </div>

        {{-- Error --}}
        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        {{-- Tabs --}}
        <div class="login-tabs mb-3">
            <button class="login-tab active" id="tab-requestor-btn" onclick="switchTab('requestor')">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:15px;height:15px"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                Requestor
            </button>
            <button class="login-tab" id="tab-staff-btn" onclick="switchTab('staff')">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:15px;height:15px"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                IT Staff
            </button>
        </div>

        {{-- Requestor Form --}}
        <div id="tab-requestor">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <div class="font-bold" style="font-size:15px">Requestor Login</div>
                        <div class="text-muted text-sm">Submit and track your IT service requests</div>
                    </div>
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <input type="hidden" name="portal" value="requestor">
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="yourname@hospital.com" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Staff Form --}}
        <div id="tab-staff" style="display:none">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <div class="font-bold" style="font-size:15px">IT Staff Login</div>
                        <div class="text-muted text-sm">Manage tasks, queue, and system settings</div>
                    </div>
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <input type="hidden" name="portal" value="staff">
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="itstaff@hospital.com" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Sign In as IT Staff</button>
                    </form>
                </div>
            </div>
        </div>

        <div style="text-align:center;margin-top:1rem">
            <button onclick="toggleTheme()" style="background:none;border:none;cursor:pointer;font-size:12px;color:var(--text-muted)">
                Toggle Dark / Light Mode
            </button>
        </div>

        <p style="text-align:center;font-size:11px;color:var(--text-muted);margin-top:1rem">
            Hospital IT HelpDesk System v1.0
        </p>
    </div>
</div>
<script src="{{ asset('js/app.js') }}"></script>
<script>
function switchTab(tab) {
    document.getElementById('tab-requestor').style.display = tab === 'requestor' ? 'block' : 'none';
    document.getElementById('tab-staff').style.display     = tab === 'staff'     ? 'block' : 'none';
    document.getElementById('tab-requestor-btn').classList.toggle('active', tab === 'requestor');
    document.getElementById('tab-staff-btn').classList.toggle('active', tab === 'staff');
}
</script>
</body>
</html>