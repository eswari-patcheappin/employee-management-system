
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password | Employee Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f4f7fb;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .reset-card {
            width: 100%;
            max-width: 440px;
            padding: 35px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }

        .reset-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8f0ff;
            color: #0d6efd;
            border-radius: 50%;
            font-size: 28px;
        }

        .form-control {
            padding: 12px;
        }

        .btn-primary {
            padding: 12px;
            font-weight: 600;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 48px;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            color: #64748b;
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

        [hidden] {
            display: none !important;
        }
    </style>
</head>

<body>

    <div class="reset-card">

        <div class="text-center mb-4">

            <div class="reset-icon">
                🔒
            </div>

            <h2 class="fw-bold">Reset Password</h2>

            <p class="text-muted">
                Create a new password for your account.
            </p>

        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">

            @csrf

            <input
                type="hidden"
                name="token"
                value="{{ $token }}"
            >

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email', $email) }}"
                    required
                    readonly
                >

            </div>

            <!-- New Password -->
            <div class="mb-3">

                <label for="password" class="form-label fw-semibold">
                    New Password
                </label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter new password"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        data-target="password"
                        aria-label="Show password"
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

            <!-- Confirm Password -->
            <div class="mb-4">

                <label for="password_confirmation" class="form-label fw-semibold">
                    Confirm New Password
                </label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Confirm new password"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        data-target="password_confirmation"
                        aria-label="Show password"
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

            <button type="submit" class="btn btn-primary w-100">
                Reset Password
            </button>

        </form>

    </div>

    <script>
        document.querySelectorAll('.password-toggle').forEach(function(button) {

            button.addEventListener('click', function() {

                const input = document.getElementById(
                    button.dataset.target
                );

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

                button.setAttribute(
                    'aria-pressed',
                    String(isHidden)
                );

            });

        });
    </script>

</body>
</html>
