```php
@extends('layouts.app')

@section('title', 'Change Password')

@section('content')

<div class="container py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Change Password</h3>
            <p class="text-muted mb-0">
                Update your account password securely.
            </p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="btn btn-outline-secondary">
            Back to Dashboard
        </a>
    </div>

    {{-- Change Password Card --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="{{ route('profile.password.update') }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- Current Password --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Current Password
                    </label>

                    <input type="password"
                           name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror"
                           placeholder="Enter current password"
                           required>

                    @error('current_password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- New Password --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        New Password
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Enter new password"
                           required>

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Password must contain at least 8 characters.
                    </small>
                </div>

                {{-- Confirm New Password --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Confirm New Password
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Confirm new password"
                           required>
                </div>

                <hr>

                {{-- Buttons --}}
                <div class="d-flex gap-2">

                    <button type="submit"
                            class="btn btn-primary">
                        Update Password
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
```