@extends('layouts.app')

@section('title', 'Admin Panel — StudyNest')

@section('content')
<div class="container" style="padding: 3rem 1.25rem;">
    <h1 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 0.5rem;">Admin Panel</h1>
    <p style="color: var(--muted); margin-bottom: 2rem;">Restricted administration area for {{ $user->name }}.</p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem;">
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.25rem;">
            <p style="color: var(--muted); font-size: 0.85rem;">Users</p>
            <p style="font-size: 1.75rem; font-weight: 800;">{{ $stats['users'] }}</p>
        </div>
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.25rem;">
            <p style="color: var(--muted); font-size: 0.85rem;">Courses</p>
            <p style="font-size: 1.75rem; font-weight: 800;">{{ $stats['courses'] }}</p>
        </div>
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.25rem;">
            <p style="color: var(--muted); font-size: 0.85rem;">Enrollments</p>
            <p style="font-size: 1.75rem; font-weight: 800;">{{ $stats['enrollments'] }}</p>
        </div>
    </div>
</div>
@endsection
