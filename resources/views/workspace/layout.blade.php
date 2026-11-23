<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}"><title>@yield('title', 'Content workspace') · The Band Lab</title>
<link rel="stylesheet" href="{{ asset('assets/workspace/workspace.css') }}"></head>
<body>
<header class="mast"><a href="{{ url('/admin') }}">← Admin</a><strong>The Band Lab</strong></header>
<main class="workspace">@yield('content')</main>
<script src="{{ asset('assets/workspace/workspace.js') }}" defer></script>
</body></html>
