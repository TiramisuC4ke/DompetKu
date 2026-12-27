<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#1455b8">
<title>{{ isset($title) ? "{$title} · DompetKu" : 'DompetKu' }}</title>
<script>
    // Dijalankan sebelum halaman digambar supaya mode gelap tidak berkedip putih.
    window.theme = {
        get: () => { try { return localStorage.getItem('dompetku-theme') || 'light' } catch { return 'light' } },
        apply() {
            const choice = this.get()
            const dark = choice === 'dark' || (choice === 'system' && matchMedia('(prefers-color-scheme: dark)').matches)
            document.documentElement.dataset.theme = dark ? 'dark' : 'light'
            document.querySelector('meta[name=theme-color]').content = dark ? '#0b1424' : '#1455b8'
        },
        set(choice) {
            try { localStorage.setItem('dompetku-theme', choice) } catch {}
            this.apply()
            dispatchEvent(new CustomEvent('theme-changed', { detail: choice }))
        },
    }
    theme.apply()
</script>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
@vite(['resources/css/app.css', 'resources/js/app.js'])
