@extends('layout')

@section('content')

<div class="row">
    <div class="col-md-12">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Employees</h3>
                <p class="text-muted mb-0">Team members and contact details</p>
            </div>
            <a href="{{ route('employees.create') }}" class="btn btn-primary text-white shadow-sm">
                <i class="bi bi-person-plus-fill me-1"></i> Add Employee
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7 ps-4">Employee</th>
                                <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7">Company</th>
                                <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7">Contact Details</th>
                                <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7 text-end pe-4">Actions</th>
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
                                                 class="rounded-circle shadow-sm" width="40" height="40" alt="Avatar">
                                        </div>
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="mb-0 text-sm fw-bold">{{ $employee->first_name }} {{ $employee->last_name }}</h6>
                                        </div>
                                    </div>
                                </td>

                                {{-- Company Badge --}}
                                <td>
                                    <span class="badge bg-light text-primary border border-primary-subtle rounded-pill px-3 py-2 fw-normal">
                                        <i class="bi bi-building me-1"></i> {{ $employee->company->name ?? 'Unassigned' }}
                                    </span>
                                </td>

                                {{-- Contact Stacked --}}
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="text-sm fw-bold mb-1 text-dark">
                                            <i class="bi bi-envelope text-muted me-1"></i> {{ $employee->email }}
                                        </span>
                                        @if($employee->phone)
                                        <span class="text-xs text-secondary">
                                            <i class="bi bi-telephone me-1"></i> {{ $employee->phone }}
                                        </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Actions --}}
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <a href="{{ route('employees.edit', $employee) }}?page={{ request()->query('page') }}" class="btn btn-light text-warning btn-sm rounded-2 me-2" title="Edit">
                                            <i class="bi bi-pencil-square fs-6"></i>
                                        </a>

                                        <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline delete-form">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-light text-danger btn-sm rounded-2" title="Delete">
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

                {{-- Pagination --}}
                <nav aria-label="Company Pagination">
                    <ul class="pagination justify-content-end mb-0">

                        {{-- Previous Page --}}
                        <li class="page-item {{ $employees->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $employees->previousPageUrl() }}" aria-label="Previous">
                                <i class="bi bi-chevron-left me-1"></i> Previous
                            </a>
                        </li>

                        {{-- Page Numbers --}}
                        @for ($i = 1; $i <= $employees->lastPage(); $i++)
                            <li class="page-item {{ ($i == $employees->currentPage()) ? 'active' : '' }}">
                                <a class="page-link" href="{{ $employees->url($i) }}">
                                    {{ $i }}
                                </a>
                            </li>
                        @endfor

                        {{-- Next Page --}}
                        <li class="page-item {{ $employees->hasMorePages() ? '' : 'disabled' }}">
                            <a class="page-link" href="{{ $employees->nextPageUrl() }}" aria-label="Next">
                                Next <i class="bi bi-chevron-right ms-1"></i>
                            </a>
                        </li>

                    </ul>
                </nav>
                
                <div class="text-end mt-2 small text-muted">
                    Page {{ $employees->currentPage()  }} out of {{ $employees->lastPage() }}
                </div>

            </div>
        </div>
    </div>
</div>

@endsection