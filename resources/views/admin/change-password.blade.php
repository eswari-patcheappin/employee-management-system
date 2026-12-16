
@extends('layouts.app')

@section('title', 'Change Admin Password')

@section('content')

<link rel="stylesheet" href="{{ asset('css/forms.css') }}">

<style>
    .admin-password-card {
        max-width: 650px;
        margin: 30px auto;
    }

    .admin-password-field {
        position: relative;
    }

    .admin-password-field input {
        padding-right: 48px;
    }

    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #64748b;
        cursor: pointer;
        padding: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .password-toggle svg {
        width: 21px;
        height: 21px;
    }

    .password-toggle:hover {
        color: #0d6efd;
    }

    .password-toggle:focus-visible {
        outline: 2px solid #0d6efd;
        border-radius: 4px;
    }
</style>

<div class="management-form-page">

    <a href="{{ route('dashboard') }}" class="form-back-link">
        ← Back to Dashboard
    </a>

    <div class="management-form-heading">
        <h1>Change Admin Password</h1>
        <p>Update your administrator account password securely.</p>
    </div>

    <section class="management-form-card">

        <div class="management-card-header">
            <div class="management-card-icon purple">
                🔒
            </div>

            <div>
                <h2>Password Settings</h2>
                <p>Enter your current and new password.</p>
            </div>
        </div>

        <div class="management-card-body">

            @if ($errors->any())
                <div class="management-validation" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('admin.password.update') }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <!-- Current Password -->
                <div class="management-field mb-4">

                    <label for="current_password">
                        Current Password
                        <span class="required-mark">*</span>
                    </label>

                    <div class="admin-password-field">
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            class="management-input"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-target="current_password"
                            aria-label="Show current password"
                            aria-pressed="false"
                        >
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    @error('current_password')
                        <span class="management-field-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <!-- New Password -->
                <div class="management-field mb-4">

                    <label for="password">
                        New Password
                        <span class="required-mark">*</span>
                    </label>

                    <div class="admin-password-field">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="management-input"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-target="password"
                            aria-label="Show new password"
                            aria-pressed="false"
                        >
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    @error('password')
                        <span class="management-field-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <!-- Confirm Password -->
                <div class="management-field mb-4">

                    <label for="password_confirmation">
                        Confirm New Password
                        <span class="required-mark">*</span>
                    </label>

                    <div class="admin-password-field">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="management-input"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-target="password_confirmation"
                            aria-label="Show confirm password"
                            aria-pressed="false"
                        >
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                </div>

                <div class="management-form-footer">

                    <div class="management-form-actions">

                        <a href="{{ route('dashboard') }}"
                           class="management-cancel">
                            Cancel
                        </a>

                        <button type="submit"
                                class="management-submit">
                            Update Password
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </section>

</div>

<script>
document.querySelectorAll('.password-toggle').forEach(function(button) {

    button.addEventListener('click', function() {

        const input = document.getElementById(button.dataset.target);

        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';

        button.innerHTML = isHidden
            ? `<svg viewBox="0 0 24 24" fill="none"
                   stroke="currentColor" stroke-width="1.8"
                   stroke-linecap="round" stroke-linejoin="round">
                   <path d="m3 3 18 18"/>
                   <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                   <path d="M9.9 5.2A11 11 0 0 1 12 5
                            c6.5 0 10 7 10 7a17 17 0 0 1-3.1 4"/>
                   <path d="M6.2 6.2A17 17 0 0 0 2 12
                            s3.5 7 10 7a10 10 0 0 0 3.5-.7"/>
               </svg>`
            : `<svg viewBox="0 0 24 24" fill="none"
                   stroke="currentColor" stroke-width="1.8"
                   stroke-linecap="round" stroke-linejoin="round">
                   <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                   <circle cx="12" cy="12" r="3"/>
               </svg>`;

        button.setAttribute(
            'aria-label',
            isHidden ? 'Hide password' : 'Show password'
        );

        button.setAttribute('aria-pressed', String(isHidden));

    });

});
</script>

@endsection
