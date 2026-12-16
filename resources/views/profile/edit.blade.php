
@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Edit My Profile</h3>
            <p class="text-muted mb-0">
                Update your personal information.
            </p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="btn btn-outline-secondary">
            Back to Dashboard
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="{{ route('profile.update') }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- Full Name --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Full Name
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $employee->name) }}"
                           required>

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Phone Number --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Phone Number
                    </label>

                    <input type="text"
                           name="phone"
                           class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $employee->phone) }}"
                           required>

                    @error('phone')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <hr>

                <h5 class="fw-bold mb-3">
                    Employment Information
                </h5>

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Email Address
                    </label>

                    <input type="email"
                           class="form-control"
                           value="{{ $employee->email }}"
                           readonly>
                </div>

                {{-- Department --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Department
                    </label>

                    <input type="text"
                           class="form-control"
                           value="{{ $employee->department?->name ?? 'Not assigned' }}"
                           readonly>
                </div>

                {{-- Designation --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Designation
                    </label>

                    <input type="text"
                           class="form-control"
                           value="{{ $employee->designation }}"
                           readonly>
                </div>

                {{-- Salary --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Salary
                    </label>

                    <input type="text"
                           class="form-control"
                           value="{{ number_format((float) $employee->salary, 2) }}"
                           readonly>
                </div>

                {{-- Joining Date --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Joining Date
                    </label>

                    <input type="text"
                           class="form-control"
                           value="{{ $employee->joining_date ? \Carbon\Carbon::parse($employee->joining_date)->format('d-m-Y') : 'Not available' }}"
                           readonly>
                </div>

                <div class="d-flex gap-2">

                    <button type="submit"
                            class="btn btn-primary">
                        Save Changes
                    </button>

                    <a href="{{ route('dashboard') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
