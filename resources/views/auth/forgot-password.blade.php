
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | Employee Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .forgot-card {
            width: 100%;
            max-width: 440px;
            padding: 35px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }

        .forgot-icon {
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

        .forgot-card h2 {
            font-weight: 700;
            color: #212529;
        }

        .forgot-card p {
            color: #6c757d;
            font-size: 14px;
            line-height: 1.6;
        }

        .form-control {
            padding: 12px;
        }

        .btn-primary {
            padding: 12px;
            font-weight: 600;
        }

        .back-link {
            text-decoration: none;
            color: #0d6efd;
            font-weight: 500;
        }
    </style>
</head>

<body>

    <div class="forgot-card">

        <div class="text-center">

            <div class="forgot-icon">
                🔐
            </div>

            <h2>Forgot Password?</h2>

            <p class="mt-2 mb-4">
                Don't worry! Enter your registered email address
                and we'll send you a password reset link.
            </p>

        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">

            @csrf

            <div class="mb-3">

                <label for="email" class="form-label fw-semibold">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    placeholder="Enter your registered email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >

            </div>

            <button type="submit" class="btn btn-primary w-100">
                Send Password Reset Link
            </button>

        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="back-link">
                ← Back to Login
            </a>
        </div>

    </div>

</body>
</html>
