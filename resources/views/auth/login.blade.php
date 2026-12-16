
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign In | PeopleHub</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

    <style>
        .login-input-wrapper {
            position: relative;
        }

        .login-input-wrapper input.password-input {
            padding-right: 55px;
        }

        .password-toggle {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 6px;
            background: transparent;
            color: #667085;
            cursor: pointer;
            z-index: 10;
        }

        .password-toggle:hover {
            color: #4f46e5;
            background: #eef2ff;
        }

        .password-toggle svg {
            width: 21px;
            height: 21px;
            display: block;
        }

        .password-toggle .eye-off-icon {
            display: none;
        }

        .password-toggle.show-password .eye-icon {
            display: none;
        }

        .password-toggle.show-password .eye-off-icon {
            display: block;
        }

        .password-toggle:focus-visible {
            outline: 2px solid #6366f1;
            outline-offset: 2px;
        }
    </style>
</head>

<body>

<main class="login-layout">

    <!-- Branding Section -->
    <section class="branding-panel">

        <div class="brand-decoration circle-one"></div>
        <div class="brand-decoration circle-two"></div>

        <div class="brand-logo">

            <div class="logo-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m12 2 10 5-10 5L2 7l10-5Z"/>
                    <path d="m2 12 10 5 10-5"/>
                    <path d="m2 17 10 5 10-5"/>
                </svg>
            </div>

            <div>
                <h2>PeopleHub</h2>
                <span>Employee Management System</span>
            </div>

        </div>

        <div class="branding-content">

            <div class="branding-label">
                SMART WORKFORCE MANAGEMENT
            </div>

            <h1>
                Great teams start with
                <span>better management.</span>
            </h1>

            <p class="branding-description">
                Manage your employees, organize departments
                and simplify your daily operations in one
                powerful workspace.
            </p>

            <div class="feature-list">

                <div class="feature-item">

                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                            <path d="M17 3a4 4 0 0 1 0 8"/>
                            <path d="M22 21v-2a7 7 0 0 0-4-6"/>
                        </svg>
                    </div>

                    <div>
                        <h3>Employee Management</h3>
                        <p>Manage your entire workforce.</p>
                    </div>

                </div>

                <div class="feature-item">

                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="4" y="3" width="16" height="18" rx="2"/>
                            <path d="M9 21v-5h6v5"/>
                            <path d="M8 7h2m4 0h2M8 11h2m4 0h2"/>
                        </svg>
                    </div>

                    <div>
                        <h3>Department Organization</h3>
                        <p>Build well-organized teams.</p>
                    </div>

                </div>

                <div class="feature-item">

                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M3 3v18h18"/>
                            <path d="M7 16v-4M12 16V7M17 16v-6"/>
                        </svg>
                    </div>

                    <div>
                        <h3>Workforce Insights</h3>
                        <p>Make informed decisions.</p>
                    </div>

                </div>

            </div>

        </div>

        <footer class="branding-footer">
            &copy; {{ date('Y') }} PeopleHub. All rights reserved.
        </footer>

    </section>

    <!-- Login Section -->
    <section class="login-panel">

        <div class="login-container">

            <!-- Mobile Branding -->
            <div class="mobile-brand">

                <div class="logo-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m12 2 10 5-10 5L2 7l10-5Z"/>
                        <path d="m2 12 10 5 10-5"/>
                        <path d="m2 17 10 5 10-5"/>
                    </svg>
                </div>

                <strong>PeopleHub</strong>

            </div>

            <div class="login-heading">

                <div class="login-heading-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>

                <span class="portal-label">
                    EMPLOYEE & ADMIN PORTAL
                </span>

                <h1>Welcome back</h1>

                <p>
                    Sign in to your PeopleHub workspace.
                </p>

            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="login-alert success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            <!-- General Errors -->
            @if ($errors->any())
                <div class="login-alert error" role="alert">
                    Please check your credentials and try again.
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('login.submit') }}"
                  method="POST"
                  class="login-form">

                @csrf

                <!-- Email -->
                <div class="login-field">

                    <label for="email">
                        Email Address
                    </label>

                    <div class="login-input-wrapper">

                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="@error('email') invalid @enderror"
                            placeholder="Enter your email address"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            maxlength="255"
                            required
                            autofocus
                        >

                    </div>

                    @error('email')
                        <span class="field-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <!-- Password -->
                <div class="login-field">

                    <label for="password">
                        Password
                    </label>

                    <div class="login-input-wrapper">

                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                            <path d="M12 14v3"/>
                        </svg>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="password-input @error('password') invalid @enderror"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            maxlength="255"
                            required
                        >

                        <button
                            type="button"
                            id="togglePassword"
                            class="password-toggle"
                            aria-label="Show password"
                            aria-controls="password"
                            aria-pressed="false"
                        >

                            <!-- Open Eye -->
                            <svg class="eye-icon"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>

                            </svg>

                            <!-- Crossed Eye -->
                            <svg class="eye-off-icon"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M3 3l18 18"/>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.1 4"/>
                                <path d="M6.2 6.2A17 17 0 0 0 2 12s3.5 7 10 7a10 10 0 0 0 3.5-.7"/>

                            </svg>

                        </button>

                    </div>

                    @error('password')
                        <span class="field-error">
                            {{ $message }}
                        </span>
                    @enderror

                    <!-- Forgot Password -->
                    <div style="display:flex;justify-content:flex-end;margin-top:10px;">

                        <a href="{{ route('password.request') }}"
                           style="color:#635bdb;font-size:14px;font-weight:600;text-decoration:none;">

                            Forgot Password?

                        </a>

                    </div>

                </div>

                <!-- Submit -->
                <button type="submit" class="login-button">

                    Sign In

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>

                </button>

            </form>

            <!-- Security -->
            <div class="security-note">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>

                <span>Secure access for authorized users</span>

            </div>

            <div class="login-footer">
                PeopleHub &middot; Employee Management System
            </div>

        </div>

    </section>

</main>

<!-- Password Visibility Script -->
<script>
(function () {

    const button = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    if (!button || !password) {
        return;
    }

    button.addEventListener('click', function () {

        const shouldShow = password.type === 'password';

        password.type = shouldShow ? 'text' : 'password';

        button.classList.toggle('show-password', shouldShow);

        button.setAttribute(
            'aria-label',
            shouldShow ? 'Hide password' : 'Show password'
        );

        button.setAttribute(
            'aria-pressed',
            shouldShow ? 'true' : 'false'
        );

    });

})();
</script>

</body>
</html>
