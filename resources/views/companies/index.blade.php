@extends('layout')

@section('content')

<div class="row">
    <div class="col-md-12">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Companies</h3>
                <p class="text-muted mb-0">Manage your partner organizations</p>
            </div>
            <a href="{{ route('companies.create') }}" class="btn btn-primary text-white shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Add Company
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
                                <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7 ps-4">Company Name</th>
                                <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7">Contact Info</th>
                                <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7">Website</th>
                                <th class="text-secondary text-uppercase text-xs font-weight-bolder opacity-7 text-end pe-4">Actions</th>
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
                                                $logoExists = $logoPath && Illuminate\Support\Facades\Storage::disk('public')->exists($logoPath);
                                            @endphp

                                            @if($logoExists)
                                                <img src="{{ asset('storage/' . $logoPath) }}" class="rounded-3 shadow-sm" width="45" height="45" style="object-fit: cover;">
                                            @else
                                                <div class="rounded-3 bg-light d-flex align-items-center justify-content-center text-primary fw-bold" style="width: 45px; height: 45px; font-size: 1.2rem;">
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
                                    <p class="text-sm font-weight-bold text-secondary mb-0">{{ $company->email ?? 'N/A' }}</p>
                                </td>

                                {{-- Website --}}
                                <td>
                                    @if($company->website)
                                        <a href="{{ $company->website }}" target="_blank" class="text-primary text-decoration-none fw-bold text-sm">
                                            {{ $company->website }} <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                                        </a>
                                    @else
                                        <span class="text-muted text-sm">-</span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <a href="{{ route('companies.edit', $company) }}?page={{ request()->query('page') }}" class="btn btn-light text-warning btn-sm rounded-2 me-2" title="Edit">
                                            <i class="bi bi-pencil-square fs-6"></i>
                                        </a>
                                        
                                        <form action="{{ route('companies.destroy', $company) }}" method="POST" class="d-inline delete-form">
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
                                        <i class="bi bi-building-slash display-4"></i>
                                        <p class="mt-3">No companies found.</p>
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
                        <li class="page-item {{ $companies->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $companies->previousPageUrl() }}" aria-label="Previous">
                                <i class="bi bi-chevron-left me-1"></i> Previous
                            </a>
                        </li>

                        {{-- Page Numbers --}}
                        @for ($i = 1; $i <= $companies->lastPage(); $i++)
                            <li class="page-item {{ ($i == $companies->currentPage()) ? 'active' : '' }}">
                                <a class="page-link" href="{{ $companies->url($i) }}">
                                    {{ $i }}
                                </a>
                            </li>
                        @endfor

                        {{-- Next Page --}}
                        <li class="page-item {{ $companies->hasMorePages() ? '' : 'disabled' }}">
                            <a class="page-link" href="{{ $companies->nextPageUrl() }}" aria-label="Next">
                                Next <i class="bi bi-chevron-right ms-1"></i>
                            </a>
                        </li>

                    </ul>
                </nav>

                <div class="text-end mt-2 small text-muted">
                    Page {{ $companies->currentPage()  }} out of {{ $companies->lastPage() }}
                </div>

            </div>
        </div>
    </div>
</div>

@endsection