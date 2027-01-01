<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light dark">
<title>@yield('title', config('app.name')) · Qi-start</title>

{{-- Terapkan tema tersimpan sebelum render agar tidak berkedip --}}
<script>
    (function() {
        var root = document.documentElement,
            preference = 'light';
        try {
            var saved = localStorage.getItem('admin-panel-theme');
            if (saved === 'dark' || saved === 'system') preference = saved;
        } catch (error) {}

        var theme = preference === 'system' ?
            (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') :
            preference;

        root.setAttribute('data-theme', theme);
        root.setAttribute('data-bs-theme', theme);
    })();
</script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">