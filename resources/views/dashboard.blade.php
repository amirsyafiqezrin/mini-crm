@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h3 class="fw-bold mb-1">Good Morning, {{ Auth::user()->name ?? 'User' }}</h3>
            <p class="text-muted mb-0">Your system performance summary</p>
        </div>
        {{-- <div class="d-none d-md-flex gap-2">
            <button class="btn btn-light bg-white border-0 shadow-sm"><i class="bi bi-share me-1"></i> Share</button>
            <button class="btn btn-light bg-white border-0 shadow-sm"><i class="bi bi-printer me-1"></i> Print</button>
            <button class="btn btn-primary" style="background-color: #1F3BB3; border:none;"><i class="bi bi-download me-1"></i> Export</button>
        </div> --}}
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row text-center text-md-start">
                <div class="col-md-6 border-end">
                    <p class="text-muted small mb-1">Total Companies</p>
                    <h3 class="fw-bold mb-0">{{ $totalCompanies ?? '124' }}</h3>
                    {{-- <small class="text-success fw-bold"><i class="bi bi-arrow-up"></i> +2.5%</small> --}}
                </div>
                <div class="col-md-6 border-end">
                    <p class="text-muted small mb-1">Total Employees</p>
                    <h3 class="fw-bold mb-0">{{ $totalEmployees ?? '8,432' }}</h3>
                    {{-- <small class="text-success fw-bold"><i class="bi bi-arrow-up"></i> +0.1%</small> --}}
                </div>
                {{-- <div class="col-md-3 border-end">
                <p class="text-muted small mb-1">New Hires</p>
                <h3 class="fw-bold mb-0">45</h3>
                <small class="text-danger fw-bold"><i class="bi bi-arrow-down"></i> -0.5%</small>
            </div>
            <div class="col-md-3">
                <p class="text-muted small mb-1">Avg. Tenure</p>
                <h3 class="fw-bold mb-0">2y 5m</h3>
                <small class="text-success fw-bold"><i class="bi bi-arrow-up"></i> +0.8%</small>
            </div> --}}
            </div>
        </div>
    </div>
    
    {{-- Companies --}}
    <div class="card shadow border-0 rounded-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1">List of Companies</h5>
                    <p class="text-muted mb-3">Preview companies registered</p>
                </div>
                <a href="{{ route('companies.index') }}" class="btn btn-outline-primary shadow-sm rounded-pill">
                    See more
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7 ps-4">Company Name
                            </th>
                            <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7">Contact Info</th>
                            <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7">Website</th>
                            <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7 text-end pe-4">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($companies as $company)
                            <tr>
                                {{-- Name & Logo --}}
                                <td class="ps-4">
                                    <div class="d-flex px-2 py-1 align-items-center">
                                        <div class="me-3">
                                            @php
                                                $logoPath = $company->logo;
                                                $logoExists =
                                                    $logoPath &&
                                                    Illuminate\Support\Facades\Storage::disk('public')->exists(
                                                        $logoPath,
                                                    );
                                            @endphp

                                            @if ($logoExists)
                                                <img src="{{ asset('storage/' . $logoPath) }}" class="rounded-3 shadow-sm"
                                                    width="45" height="45" style="object-fit: cover;">
                                            @else
                                                <div class="rounded-3 bg-light d-flex align-items-center justify-content-center text-primary fw-bold"
                                                    style="width: 45px; height: 45px; font-size: 1.2rem;">
                                                    {{ substr($company->name, 0, 1) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="mb-0 text-sm fw-bold">{{ $company->name }}</h6>
                                        </div>
                                    </div>
                                </td>

                                {{-- Email --}}
                                <td>
                                    <p class="text-sm font-weight-bold text-secondary mb-0">{{ $company->email ?? 'N/A' }}
                                    </p>
                                </td>

                                {{-- Website --}}
                                <td>
                                    @if ($company->website)
                                        <a href="{{ $company->website }}" target="_blank"
                                            class="text-primary text-decoration-none fw-bold text-sm">
                                            {{ $company->website }} <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                                        </a>
                                    @else
                                        <span class="text-muted text-sm">-</span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <a href="{{ route('companies.edit', $company) }}?page={{ request()->query('page') }}"
                                            class="btn btn-light text-warning btn-sm rounded-2 me-2" title="Edit">
                                            <i class="bi bi-pencil-square fs-6"></i>
                                        </a>

                                        <form action="{{ route('companies.destroy', $company) }}" method="POST"
                                            class="d-inline delete-form">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-light text-danger btn-sm rounded-2"
                                                title="Delete">
                                                <i class="bi bi-trash3 fs-6"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-building-slash display-4"></i>
                                        <p class="mt-3">No companies found.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Employees --}}
    <div class="card shadow border-0 rounded-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1">List of Employees</h5>
                    <p class="text-muted mb-3">Preview employees registered</p>
                </div>
                <a href="{{ route('employees.index') }}" class="btn btn-outline-primary shadow-sm rounded-pill">
                    See more
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7 ps-4">Employee
                            </th>
                            <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7">Company</th>
                            <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7">Contact Details
                            </th>
                            <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7 text-end pe-4">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($employees as $employee)
                            <tr>
                                {{-- Name + Avatar --}}
                                <td class="ps-4">
                                    <div class="d-flex px-2 py-1 align-items-center">
                                        <div class="me-3">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($employee->first_name . ' ' . $employee->last_name) }}&background=random&color=fff&size=128"
                                                class="rounded-circle shadow-sm" width="40" height="40"
                                                alt="Avatar">
                                        </div>
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="mb-0 text-sm fw-bold">{{ $employee->first_name }}
                                                {{ $employee->last_name }}</h6>
                                        </div>
                                    </div>
                                </td>

                                {{-- Company Badge --}}
                                <td>
                                    <span
                                        class="badge bg-light text-primary border border-primary-subtle rounded-pill px-3 py-2 fw-normal">
                                        <i class="bi bi-building me-1"></i> {{ $employee->company->name ?? 'Unassigned' }}
                                    </span>
                                </td>

                                {{-- Contact Stacked --}}
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="text-sm fw-bold mb-1 text-dark">
                                            <i class="bi bi-envelope text-muted me-1"></i> {{ $employee->email }}
                                        </span>
                                        @if ($employee->phone)
                                            <span class="text-xs text-secondary">
                                                <i class="bi bi-telephone me-1"></i> {{ $employee->phone }}
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Actions --}}
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <a href="{{ route('employees.edit', $employee) }}?page={{ request()->query('page') }}"
                                            class="btn btn-light text-warning btn-sm rounded-2 me-2" title="Edit">
                                            <i class="bi bi-pencil-square fs-6"></i>
                                        </a>

                                        <form action="{{ route('employees.destroy', $employee) }}" method="POST"
                                            class="d-inline delete-form">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-light text-danger btn-sm rounded-2"
                                                title="Delete">
                                                <i class="bi bi-trash3 fs-6"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-people-fill display-4"></i>
                                        <p class="mt-3">No employees found.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- 3. Left Column (Charts) --}}
        <div class="col-lg-8 d-flex flex-column">

            {{-- Line Chart Card --}}
            <div class="card flex-fill">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="card-title">Performance Line Chart</h5>
                            <p class="text-muted small">Lorem Ipsum is simply dummy text of the printing</p>
                        </div>
                        <span class="badge bg-warning text-dark rounded-pill">Premium</span>
                    </div>

                    {{-- Chart Placeholder (This would be a <canvas> in real life) --}}
                    <div class="mt-4" style="height: 300px; position: relative;">
                        {{-- CSS Only decorative chart to look good immediately --}}
                        <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 1px; background: #eee;">
                        </div>
                        <div style="position: absolute; bottom: 0; left: 0; width: 1px; height: 100%; background: #eee;">
                        </div>

                        {{-- Fake wavy line using SVG --}}
                        <svg viewBox="0 0 500 150" preserveAspectRatio="none" style="width: 100%; height: 100%;">
                            <path d="M0,100 C150,200 350,0 500,100" stroke="#1F3BB3" stroke-width="3" fill="none" />
                            <path d="M0,100 C150,200 350,0 500,100 L500,150 L0,150 Z" fill="url(#grad1)" opacity="0.1" />
                            <defs>
                                <linearGradient id="grad1" x1="0%" y1="0%" x2="0%"
                                    y2="100%">
                                    <stop offset="0%" style="stop-color:#1F3BB3;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#ffffff;stop-opacity:0" />
                                </linearGradient>
                            </defs>
                        </svg>

                        <div class="d-flex justify-content-between text-muted small mt-2">
                            <span>SUN</span><span>MON</span><span>TUE</span><span>WED</span><span>THU</span><span>FRI</span><span>SAT</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Market Overview (Bar Chart) --}}
            {{-- <div class="card flex-fill">
            <div class="card-body">
                <h5 class="card-title">Market Overview</h5>
                <h3 class="fw-bold mb-3">$36,2531.00 <span class="text-success fs-6 fw-normal">(+1.37%)</span></h3>
                
                <div class="d-flex justify-content-between align-items-end mt-4" style="height: 200px;">
                    @foreach ([40, 70, 50, 60, 80, 55, 75, 50, 60] as $h)
                        <div style="width: 8%; background: #1F3BB3; height: {{ $h }}%; border-radius: 4px 4px 0 0; opacity: 0.8;"></div>
                    @endforeach
                </div>
            </div>
        </div> --}}
        </div>

        {{-- 4. Right Column (Widgets) --}}
        <div class="col-lg-4 d-flex flex-column">

            {{-- Status Summary (Blue Card) --}}
            <div class="card text-white mb-4" style="background-color: #1F3BB3;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title text-white">Status Summary</h5>
                        <i class="bi bi-three-dots"></i>
                    </div>
                    <div class="mt-3">
                        <p class="mb-1 opacity-75">Closed Value</p>
                        <h2 class="fw-bold">357</h2>
                    </div>
                    {{-- Decorative curve line --}}
                    <div class="mt-2">
                        <svg viewBox="0 0 200 40" style="width: 100%;">
                            <path d="M0,20 Q50,40 100,20 T200,20" stroke="#00d25b" stroke-width="3" fill="none" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Total Visitors (Donut) --}}
            <div class="card mb-4">
                <div class="card-body text-center">
                    <div class="position-relative d-inline-block">
                        {{-- CSS Circle as fake chart --}}
                        <div
                            style="width: 120px; height: 120px; border-radius: 50%; border: 10px solid #f2f2f2; border-top: 10px solid #1F3BB3; border-right: 10px solid #1F3BB3;">
                        </div>
                        <div class="position-absolute top-50 start-50 translate-middle">
                            <h4 class="fw-bold mb-0">26.8%</h4>
                        </div>
                    </div>
                    <div class="d-flex justify-content-around mt-4">
                        <div>
                            <p class="text-muted small mb-0">Total Visitors</p>
                            <h5 class="fw-bold">26.80%</h5>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">Visits per day</p>
                            <h5 class="fw-bold">9,065</h5>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Todo List --}}
            {{-- <div class="card flex-fill">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Todo List</h5>
                    <button class="btn btn-sm btn-primary rounded-circle"><i class="bi bi-plus"></i></button>
                </div>
                
                <ul class="list-unstyled">
                    <li class="d-flex gap-3 mb-3">
                        <input class="form-check-input flex-shrink-0" type="checkbox">
                        <div>
                            <p class="mb-1 text-dark fw-bold" style="font-size: 0.9rem;">Review updated contracts</p>
                            <span class="badge bg-warning text-dark" style="font-size: 0.7rem;">Due tomorrow</span>
                        </div>
                    </li>
                    <li class="d-flex gap-3 mb-3">
                        <input class="form-check-input flex-shrink-0" type="checkbox" checked>
                        <div>
                            <p class="mb-1 text-decoration-line-through text-muted" style="font-size: 0.9rem;">Prepare monthly report</p>
                            <span class="badge bg-success" style="font-size: 0.7rem;">Done</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div> --}}

        </div>
    </div>
@endsection
