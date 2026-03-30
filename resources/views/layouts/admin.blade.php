<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('page-title', 'Admin Panel') | Exam days!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="admin-shell">
        <aside class="sidebar text-white">
            <div class="sidebar-brand">
                <a href="{{ route('dashboard') }}" class="text-white text-decoration-none">
                    <span class="fs-4 fw-semibold d-block">Exam days!</span>
                    <span class="small text-secondary">Bootstrap Admin Panel</span>
                </a>
            </div>

            <nav class="nav flex-column gap-1">
                <a
                    href="{{ route('dashboard') }}"
                    class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                >
                    <span>Dashboard</span>
                </a>

                <button
                    class="sidebar-link {{ request()->routeIs('file-management.*') ? 'active' : '' }}"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#fileManagementMenu"
                    aria-expanded="{{ request()->routeIs('file-management.*') ? 'true' : 'false' }}"
                    aria-controls="fileManagementMenu"
                >
                    <span>File Management</span>
                    <span class="small">Menu</span>
                </button>

                <div
                    id="fileManagementMenu"
                    class="collapse {{ request()->routeIs('file-management.*') ? 'show' : '' }}"
                >
                    <div class="ps-3">
                        <a
                            href="{{ route('file-management.index') }}"
                            class="sidebar-sublink {{ request()->routeIs('file-management.index') ? 'active' : '' }}"
                        >
                            All Files
                        </a>
                        <a
                            href="{{ route('file-management.create') }}"
                            class="sidebar-sublink {{ request()->routeIs('file-management.create') ? 'active' : '' }}"
                        >
                            Create File
                        </a>
                    </div>
                </div>
            </nav>
        </aside>

        <div class="content-area">
            <header class="topbar">
                <div>
                    <h1 class="h4 mb-1">@yield('page-title', 'Admin Panel')</h1>
                    <p class="mb-0 text-body-secondary">@yield('page-description', 'Manage exam file records from the admin panel.')</p>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end">
                        <div class="fw-semibold">{{ auth()->user()->name }}</div>
                        <div class="small text-body-secondary">{{ auth()->user()->email }}</div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                    </form>
                </div>
            </header>

            <main class="p-4">
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <span class="delete-modal-badge">Delete Record</span>
                        <h5 class="modal-title mt-3" id="deleteConfirmModalLabel">Confirm deletion</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">
                    <p class="mb-2 text-body-secondary">You are about to permanently remove this file record.</p>
                    <div class="delete-modal-record">
                        <span class="small text-uppercase text-body-secondary d-block">Selected file</span>
                        <strong id="deleteConfirmModalItem">This file record</strong>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="deleteConfirmModalButton">Delete</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
