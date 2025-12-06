<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | {{ config('app.name') }}</title>

    {{-- Fonts: Manrope --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Manrope', sans-serif;
            background-color: #F4F5F7;
        }
        
        /* Center the card vertically and horizontally */
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .auth-card {
            background: #ffffff;
            width: 100%;
            max-width: 500px; /* Limits width on large screens */
            border-radius: 16px; /* Smooth corners */
            box-shadow: 0px 5px 21px -5px rgba(0, 0, 0, 0.05);
            padding: 3rem;
        }

        .brand-logo {
            font-weight: 800;
            color: #1F3BB3;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .auth-subtitle {
            font-size: 1rem;
            color: #6C7383; /* Muted text color */
            margin-bottom: 2rem;
        }

        .form-control {
            border-radius: 8px;
            padding: 0.8rem 1.2rem;
            border: 1px solid #dee2e6;
            font-size: 0.95rem;
        }

        /* Input focus state matching the theme color */
        .form-control:focus {
            box-shadow: none;
            border-color: #1F3BB3;
        }

        .btn-primary {
            background-color: #1F3BB3;
            border-color: #1F3BB3;
            border-radius: 8px;
            padding: 0.8rem;
            font-weight: 600;
            font-size: 1rem;
        }

        .btn-primary:hover {
            background-color: #182d8b;
            border-color: #182d8b;
        }

        .form-check-input:checked {
            background-color: #1F3BB3;
            border-color: #1F3BB3;
        }

        .auth-link {
            color: #1F3BB3;
            font-weight: 500;
            text-decoration: none;
        }
        
        .auth-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="auth-wrapper">
        <div class="auth-card">
            
            <div class="text-center text-md-center">
                <h3 class="brand-logo">{{ config('app.name') }}</h3>
                <h6 class="auth-subtitle">Web Developer Assessment - Admin Portal</h6>
            </div>

            @if (session('status'))
                <div class="alert alert-success mb-4" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-4">
                    <input type="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           placeholder="Email address"
                           value="{{ old('email') }}" 
                           required autofocus autocomplete="username">
                    
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           placeholder="Password"
                           required autocomplete="current-password">

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                        <label class="form-check-label text-muted" for="remember_me">
                            Keep me signed in
                        </label>
                    </div>
                    
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="auth-link text-sm">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                        SIGN IN
                    </button>
                </div>

                {{-- Optional: Register Link --}}
                {{-- 
                <div class="text-center mt-4 fw-light">
                    Don't have an account? <a href="{{ route('register') }}" class="auth-link">Create</a>
                </div> 
                --}}

            </form>
        </div>
    </div>

</body>
</html>