@extends('layouts.app')

@section('title', 'Login — StudyNest')

@push('styles')
<style>
    .auth-wrapper {
        max-width: 440px;
        margin: 3.5rem auto;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 2rem;
        box-shadow: var(--shadow);
    }

    .auth-wrapper h1 {
        font-size: 1.6rem;
        font-weight: 800;
        margin-bottom: 0.4rem;
    }

    .auth-subtitle {
        color: var(--muted);
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
    }

    .form-group {
        margin-bottom: 1.15rem;
    }

    .form-group label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 0.4rem;
        color: var(--text);
    }

    .password-field {
        position: relative;
        display: flex;
        align-items: center;
    }

    .form-control {
        width: 100%;
        padding: 0.7rem 0.9rem;
        border: 1px solid var(--border);
        border-radius: 9px;
        font-size: 0.95rem;
        font-family: inherit;
        background: #fff;
        color: var(--text);
    }

    .password-field .form-control {
        padding-right: 4.5rem;
    }

    .toggle-password {
        position: absolute;
        right: 0.65rem;
        background: #f1f5f9;
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 0.25rem 0.55rem;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--muted);
        cursor: pointer;
    }

    .form-control:focus {
        outline: 2px solid var(--primary-soft);
        border-color: var(--primary);
    }

    .field-error {
        color: var(--danger-text);
        font-size: 0.85rem;
        margin-top: 0.4rem;
        font-weight: 500;
    }

    .btn-submit {
        width: 100%;
        background: var(--primary);
        color: #fff;
        border: none;
        padding: 0.8rem 1.2rem;
        border-radius: 10px;
        font-size: 0.98rem;
        font-weight: 600;
        cursor: pointer;
        margin-top: 0.5rem;
    }

    .btn-submit:hover {
        background: var(--primary-dark);
    }

    .auth-footer {
        margin-top: 1.25rem;
        text-align: center;
        font-size: 0.9rem;
        color: var(--muted);
    }

    .auth-footer a {
        color: var(--primary);
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="auth-wrapper">
        <h1>Welcome back</h1>
        <p class="auth-subtitle">Sign in to access your StudyNest dashboard.</p>

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                @error('email')
                    <p class="field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-field">
                    <input id="password" type="password" name="password" class="form-control" required>
                    <button type="button" class="toggle-password" id="togglePasswordBtn" aria-label="Show password">
                        Show
                    </button>
                </div>
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-submit">Sign In</button>
        </form>

        <p class="auth-footer">
            New to StudyNest? <a href="{{ route('register') }}">Create an account</a>
        </p>
    </div>
</div>

<script>
    (function () {
        var btn = document.getElementById('togglePasswordBtn');
        var input = document.getElementById('password');
        if (!btn || !input) return;

        btn.addEventListener('click', function () {
            var isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.textContent = isHidden ? 'Hide' : 'Show';
            btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        });
    })();
</script>
@endsection
