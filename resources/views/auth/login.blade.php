<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow border-0 p-4">
                <div class="card-body">
                    <h3 class="card-title text-center mb-4">Web Sign In</h3>

                    {{-- Success Alert --}}
                    @if(session('success'))
                        <div class="alert alert-success text-center py-2">
                            {{ session('success') }}
                        </div>
                    @endif

   <!-- Put this right above your <form> tag -->
@if ($errors->any())
    <div style="color: red; margin-bottom: 15px;">
        <ul style="list-style-type: none; padding: 0;">
            @foreach ($errors->all() as $error)
                <li>⚠ {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                    <!-- Login Form -->
                    <form action="{{ route('web.login.submit') }}" method="POST">
                        @csrf

                        {{-- Email field with inline validation feedback --}}
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                required
                                autofocus
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Password field with inline validation feedback --}}
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                required
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2 mb-3">Login</button>
                    </form>

                    <div class="text-center">
                        <small class="text-muted">
                            Don't have an account?
                            <a href="{{ route('web.register.form') }}">Register here</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
