<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@19.2.16/build/css/intlTelInput.min.css">
  
    <style>
        :root {
            --primary-blue: #1F3BB3;
            --secondary-gray: #6C7383;
            --bg-light: #F4F5F7;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Manrope', sans-serif;
            background-color: var(--bg-light);
            color: #2c2e33;
        }

        .navbar {
            background: white;
            box-shadow: 0px 5px 21px -5px rgba(0, 0, 0, 0.05);
            padding: 1rem 1.5rem;
        }
        .navbar-brand {
            font-weight: 800;
            color: var(--primary-blue);
            font-size: 1.5rem;
        }
        .search-bar .form-control {
            border: none;
            background: transparent;
            font-size: 0.9rem;
        }

        .sidebar {
            width: var(--sidebar-width);
            background: white;
            position: fixed;
            top: 70px;
            bottom: 0;
            left: 0;
            padding-top: 20px;
            overflow-y: auto;
            border-right: none;
            z-index: 100;
        }

        .sidebar .nav-link {
            color: var(--secondary-gray);
            font-weight: 500;
            padding: 14px 25px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }

        .sidebar .nav-link i {
            font-size: 1.1rem;
            margin-right: 12px;
            color: #aeb2b9;
        }

        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            color: var(--primary-blue);
            background: #f8f9fa;
            border-left: 3px solid var(--primary-blue);
        }
        
        .sidebar .nav-link.active i, .sidebar .nav-link:hover i {
            color: var(--primary-blue);
        }

        .sidebar-category {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: #b8b8b8;
            padding: 20px 25px 10px;
            font-weight: 700;
        }

        .main-panel {
            margin-left: var(--sidebar-width);
            padding: 2.5rem;
            padding-top: 6rem;
            min-height: 100vh;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 0 0 0 rgba(0,0,0,0), 0 0 0 0 rgba(0,0,0,0), 0 10px 20px -5px rgba(0,0,0,0.04);
            margin-bottom: 20px;
        }
        .card-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 1.2rem;
        }

        @media (max-width: 991px) {
            .sidebar { left: -100%; transition: 0.3s; }
            .sidebar.show { left: 0; box-shadow: 5px 0 15px rgba(0,0,0,0.1); }
            .main-panel { margin-left: 0; padding: 1.5rem; padding-top: 6rem; }
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid d-flex justify-content-between">
            <div class="d-flex align-items-center">
                <button class="btn d-lg-none me-2 p-0" onclick="document.querySelector('.sidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-3"></i>
                </button>
                <a class="navbar-brand me-5" href="#">FNXPERTS</a>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark fw-bold" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name=User&background=1F3BB3&color=fff" class="rounded-circle me-2" width="35" height="35">
                        <span class="d-none d-sm-inline">{{ Auth::user()->name ?? 'John Doe' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3">
                        {{-- <li><a class="dropdown-item rounded-2" href="{{ route('profile.edit') }}">Profile</a></li> --}}
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item rounded-2 text-danger" type="submit">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    {{-- Sidebar --}}
    <nav class="sidebar">
        <div class="nav flex-column">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i> Dashboard
            </a>
            
            <div class="sidebar-category">Management</div>
            
            <a href="{{ route('companies.index') }}" class="nav-link {{ request()->is('companies*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Companies
            </a>
            <a href="{{ route('employees.index') }}" class="nav-link {{ request()->is('employees*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Employees
            </a>
        </div>
    </nav>

    {{-- Main Panel --}}
    <div class="main-panel">
        @yield('content')
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content rounded-4 shadow-lg border-0">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="deleteConfirmModalLabel">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0 text-center">
                    <i class="bi bi-exclamation-triangle-fill text-danger display-4 mb-3"></i>
                    <p class="mb-0 fw-medium">Are you sure you want to delete this item? This action cannot be undone.</p>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteButton">
                        Yes, Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let formToSubmit = null;

        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                
                formToSubmit = this;
                
                const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
                modal.show();
            });
        });

        document.getElementById('confirmDeleteButton').addEventListener('click', function() {
            if (formToSubmit) {
                const modalElement = document.getElementById('deleteConfirmModal');
                const modalInstance = bootstrap.Modal.getInstance(modalElement);
                modalInstance.hide();
                
                formToSubmit.submit();
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@19.2.16/build/js/intlTelInput.min.js"></script>
  
</body>
</html>