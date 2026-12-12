<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'Content workspace') · The Band Lab</title>
    <link rel="stylesheet" href="{{ asset('assets/workspace/workspace.css') }}?v={{ substr(hash_file('sha256', public_path('assets/workspace/workspace.css')), 0, 16) }}">
</head>
<body>
<header class="mast">
    <div class="mast-inner">
        <a href="{{ route('filament.admin.pages.dashboard') }}" class="mast-brand">
            <svg width="24" height="20" viewBox="0 0 38 34" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" aria-hidden="true">
                <path d="M3 14v6m6-12v18m6-23v28m6-20v12m6-17v22m6-15v8"/>
            </svg>
            <span>The Band Lab</span>
        </a>
        <nav class="mast-nav" aria-label="Admin sections">
            <a href="{{ route('filament.admin.pages.dashboard') }}">Dashboard</a>
            <a href="{{ route('filament.admin.workspace.index') }}" aria-current="page">Content workspace</a>
            <a href="{{ route('filament.admin.resources.applications.index') }}">Applications</a>
            <a href="{{ route('filament.admin.resources.contact-submissions.index') }}">Enquiries</a>
            <a href="{{ route('filament.admin.resources.donations.index') }}">Donations</a>
            <a href="{{ route('filament.admin.resources.labs.index') }}">Labs</a>
            <a href="{{ route('filament.admin.resources.redirects.index') }}">Redirects</a>
        </nav>
        <div class="mast-end">
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="mast-site-link">View website ↗</a>
        </div>
    </div>
</header>
<main class="workspace">@yield('content')</main>
<script src="{{ asset('assets/workspace/workspace.js') }}?v={{ substr(hash_file('sha256', public_path('assets/workspace/workspace.js')), 0, 16) }}" defer></script>
</body>
</html>
