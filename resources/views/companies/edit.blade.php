@extends('layout')

@section('content')
    <h3 class="fw-bold mb-1">Edit Company</h3>
    <p class="text-muted mb-4">Fill up the information to update company details</p>

    <div class="card shadow border-0 rounded-4">
        <div class="card-body p-5">

            @if (isset($company) && !empty($company->name))
                <h4 class="text-muted mb-4 border-bottom pb-2">Company: <span class="fw-bold">{{ $company->name }}</span>
                </h4>
            @endif

            <form action="{{ route('companies.update', $company) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('companies.form')

                <input type="hidden" name="page" value="{{ request()->query('page') }}">

                <div class="mt-4 pt-3 border-top">
                    <button class="btn btn-primary text-white shadow-sm"
                        style="background-color: #1F3BB3; border-color: #1F3BB3;">
                        <i class="bi bi-save me-1"></i> Update
                    </button>
                    <a href="{{ route('companies.index', ['page' => request()->query('page')]) }}"
                        class="btn btn-light ms-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
