@extends('layouts.app')

@section('title', 'Register — StudyNest')

@push('styles')
<style>
    .auth-wrapper {
        max-width: 460px;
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

    .form-control:focus {
        outline: 2px solid var(--primary-soft);
        border-color: var(--primary);
    }

    .field-error {
        color: var(--danger-text);
        font-size: 0.82rem;
        margin-top: 0.35rem;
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
        <h1>Create your account</h1>
        <p class="auth-subtitle">Join StudyNest as a student or instructor.</p>

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control" required autofocus>
                @error('name')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                @error('email')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="role">Account Role</label>
                <select id="role" name="role" class="form-control" required>
                    <option value="student" {{ old('role', 'student') === 'student' ? 'selected' : '' }}>Student</option>
                    <option value="instructor" {{ old('role') === 'instructor' ? 'selected' : '' }}>Instructor</option>
                </select>
                @error('role')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password (minimum 8 characters)</label>
                <input id="password" type="password" name="password" class="form-control" required>
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn-submit">Create Account</button>
        </form>

        <p class="auth-footer">
            Already have an account? <a href="{{ route('login') }}">Sign in</a>
        </p>
    </div>
</div>
@endsection
