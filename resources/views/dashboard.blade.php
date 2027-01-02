<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <meta name="description" content="Dashboard pengelolaan konten PINTU — UPTD Pendapatan Daerah Wilayah Kota Kupang." />
    <meta name="theme-color" content="#F7F6F2" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#0A0A0C" media="(prefers-color-scheme: dark)" />
    <link rel="icon" href="{{ asset('assets/img/pintu-b1/favicon-16.png') }}" type="image/png" sizes="16x16" />
    <link rel="icon" href="{{ asset('assets/img/pintu-b1/favicon-32.png') }}" type="image/png" sizes="32x32" />
    <link rel="icon" href="{{ asset('assets/img/pintu-b1/favicon.svg') }}" type="image/svg+xml" />
    <link rel="apple-touch-icon" href="{{ asset('assets/img/pintu-b1/apple-touch-icon.png') }}" />
    <title>Dashboard PINTU — UPTD Pendapatan Daerah Wilayah Kota Kupang</title>
    <script>
      // Terapkan tema sebelum aplikasi dimuat agar tidak berkedip; bawaannya Terang
      try {
        var t = localStorage.getItem("pintu.tema") || "light"
        var dark = t === "dark" || (t === "system" && matchMedia("(prefers-color-scheme: dark)").matches)
        if (dark) document.documentElement.classList.add("dark")
      } catch (e) {}
    </script>
    @viteReactRefresh
    @vite('resources/js/dashboard/main.tsx')
    <link rel="stylesheet" href="{{ route('tema.dashboard') }}" />
  </head>
  <body>
    <noscript>Dashboard PINTU memerlukan JavaScript.</noscript>
    <div id="root"></div>
  </body>
</html>
