<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Helpdesk Ticketing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0ece4;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-card {
            background: #fff;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        .register-card h4 {
            color: #5a4a3a;
            margin-bottom: 0.25rem;
        }

        .register-card p {
            color: #888;
            font-size: 0.9rem;
        }

        .btn-register {
            background-color: #7b6b5a;
            border: none;
            color: #fff;
            width: 100%;
            padding: 0.6rem;
            border-radius: 6px;
        }

        .btn-register:hover {
            background-color: #5a4a3a;
            color: #fff;
        }

        .brand-icon {
            width: 50px;
            height: 50px;
            background-color: #7b6b5a;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.3rem;
            margin: 0 auto 1rem;
        }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="text-center mb-3">
            <div class="brand-icon">
                <i class="fas fa-headset"></i>
            </div>
            <h4>Create Account</h4>
            <p>Register for a helpdesk account</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2" style="font-size: 0.85rem;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ url('/register') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your name" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Create a password" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm your password" required>
            </div>

            <button type="submit" class="btn btn-register mt-2">
                <i class="fas fa-user-plus me-1"></i> Register
            </button>
        </form>

        <div class="text-center mt-3" style="font-size: 0.9rem;">
            Already have an account? <a href="{{ route('login') }}" style="color: #7b6b5a; font-weight: 600;">Sign in</a>
        </div>
    </div>
</body>
</html>
