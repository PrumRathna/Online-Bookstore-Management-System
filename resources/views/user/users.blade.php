@extends('shared.layout_dashboard')

@section('content')
<main class="app-main management-page">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <span class="eyebrow">Workspace</span>
                    <h1 class="mb-1 page-title">User accounts</h1>
                    <p class="text-secondary mb-0">Manage user accounts and their status from one place.</p>
                </div>
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="bi bi-person-plus me-1"></i>Add user
                </button>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="row g-3 mb-4">
                <div class="col-md-4"><div class="metric-card"><i class="bi bi-people"></i><div><span>Total users</span><strong>{{ $users->count() }}</strong></div></div></div>
                <div class="col-md-4"><div class="metric-card"><i class="bi bi-shield-check"></i><div><span>Verified accounts</span><strong>{{ $users->whereNotNull('email_verified_at')->count() }}</strong></div></div></div>
                <div class="col-md-4"><div class="metric-card"><i class="bi bi-calendar3"></i><div><span>New this month</span><strong>{{ $users->where('created_at', '>=', now()->startOfMonth())->count() }}</strong></div></div></div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
                    <h2 class="h5 mb-0">All users</h2>
                    <div class="input-group input-group-sm search-box">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                        <input class="form-control bg-light border-start-0" type="search" placeholder="Search users" aria-label="Search users" data-table-filter="#usersTable">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0" id="usersTable">
                        <thead class="table-light"><tr><th class="ps-4">User</th><th>Email</th><th>Joined</th><th>Status</th><th class="text-end pe-4">Action</th></tr></thead>
                        <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="ps-4"><div class="user-cell"><span class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span><strong>{{ $user->name }}</strong></div></td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->created_at ? \Carbon\Carbon::parse($user->created_at)->format('M d, Y') : '—' }}</td>
                                <td><span class="badge rounded-pill {{ $user->email_verified_at ? 'text-bg-success' : 'text-bg-warning' }}">{{ $user->email_verified_at ? 'Verified' : 'Pending' }}</span></td>
                                <td class="text-end pe-4"><button class="btn btn-sm btn-light"><i class="bi bi-three-dots"></i><span class="visually-hidden">Actions for {{ $user->name }}</span></button></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-5 text-secondary">No user accounts found.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow">
        <div class="modal-header"><h2 class="modal-title h5" id="addUserModalLabel">Add user</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label" for="userName">Full name</label>
                    <input class="form-control" id="userName" name="name" type="text" value="{{ old('name') }}" placeholder="e.g. Jordan Lee" maxlength="255" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="userEmail">Email address</label>
                    <input class="form-control" id="userEmail" name="email" type="email" value="{{ old('email') }}" placeholder="name@example.com" maxlength="255" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="userPassword">Password</label>
                    <input class="form-control" id="userPassword" name="password" type="password" minlength="8" autocomplete="new-password" required>
                    <div class="form-text">Use at least 8 characters.</div>
                </div>
                <div>
                    <label class="form-label" for="userPasswordConfirmation">Confirm password</label>
                    <input class="form-control" id="userPasswordConfirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Add user</button></div>
        </form>
    </div></div>
</div>
@endsection

@push('styles')
<style>
    .management-page { background: #f5f8fb; min-height: calc(100vh - 56px); }
    .app-content-header { padding: 2rem 0 1.25rem; }
    .eyebrow { color: #0d6efd; font-size: .75rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .page-title { font-size: 1.85rem; font-weight: 700; }
    .metric-card { align-items: center; background: #fff; border: 1px solid #e9eef5; border-radius: .8rem; display: flex; gap: 1rem; padding: 1.1rem 1.25rem; }
    .metric-card > i { background: #e9f2ff; border-radius: .7rem; color: #0d6efd; font-size: 1.35rem; padding: .75rem; }
    .metric-card span { color: #6c757d; display: block; font-size: .8rem; }
    .metric-card strong { display: block; font-size: 1.4rem; }
    .search-box { max-width: 230px; }
    .user-cell { align-items: center; display: flex; gap: .7rem; }
    .avatar { align-items: center; background: #dcecff; border-radius: 50%; color: #0d6efd; display: inline-flex; font-weight: 700; height: 2.2rem; justify-content: center; width: 2.2rem; }
    @media (max-width: 575px) { .search-box { max-width: 100%; width: 100%; } }
</style>
@endpush

@push('scripts')
<script>
    document.querySelector('[data-table-filter]')?.addEventListener('input', function () {
        const query = this.value.toLowerCase();
        document.querySelectorAll(`${this.dataset.tableFilter} tbody tr`).forEach((row) => {
            row.hidden = !row.textContent.toLowerCase().includes(query);
        });
    });
    @if ($errors->any())
        bootstrap.Modal.getOrCreateInstance(document.getElementById('addUserModal')).show();
    @endif
</script>
@endpush