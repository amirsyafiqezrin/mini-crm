@extends('layout')

@section('content')

<h3 class="fw-bold mb-1">Add Company</h3>
<p class="text-muted mb-4">Fill up the information to create new company organizations</p>

<div class="card shadow border-0 rounded-4">
    <div class="card-body p-5">
        
        <form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data">
            @csrf 

            @include('companies.form')

            <input type="hidden" name="page" value="{{ request()->query('page') }}">

            <div class="mt-4 pt-3 border-top">
                <button class="btn btn-primary text-white shadow-sm" style="background-color: #1F3BB3; border-color: #1F3BB3;">
                    <i class="bi bi-save me-1"></i> Save
                </button>
                <a href="{{ route('companies.index', ['page' => request()->query('page')]) }}" class="btn btn-light ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
