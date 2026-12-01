<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ substr(hash_file('sha256', public_path('favicon.ico')), 0, 16) }}">
<link rel="stylesheet" href="{{ asset('assets/v2/editorial.css') }}?v={{ substr(hash_file('sha256', public_path('assets/v2/editorial.css')), 0, 16) }}">
@vite('resources/css/app.css')
