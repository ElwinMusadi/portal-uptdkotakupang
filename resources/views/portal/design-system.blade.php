<!doctype html>
<html lang="id" class="no-js">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Design System — PINTU UPTD Pendapatan Daerah Wilayah Kota Kupang</title>
  <meta name="description" content="Panduan hidup design system PINTU: prinsip, token warna, tipografi, spasi, komponen, gerak, dan aksesibilitas.">
  <meta name="theme-color" content="#F7F6F2">
  <link rel="icon" href="assets/img/pintu-b1/favicon-16.png" type="image/png" sizes="16x16">
  <link rel="icon" href="assets/img/pintu-b1/favicon-32.png" type="image/png" sizes="32x32">
  <link rel="icon" href="assets/img/pintu-b1/ikon-192.png" type="image/png" sizes="192x192">
  <link rel="icon" href="assets/img/pintu-b1/favicon.svg" type="image/svg+xml">
  <link rel="apple-touch-icon" href="assets/img/pintu-b1/apple-touch-icon.png">
  <link rel="stylesheet" href="assets/css/tokens.css">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/css/pages.css">
  <link rel="stylesheet" href="assets/vendor/lenis-1.3.27/lenis.css">
  <link rel="stylesheet" href="tema-portal.css">
  <script>document.documentElement.classList.replace("no-js", "js");</script>
</head>
<body id="top" data-page="design-system">
<!-- @icons -->
<svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
  <symbol id="i-arrow-left" viewBox="0 0 24 24"><path d="M19 12H5M11 6l-6 6 6 6"/></symbol>
  <symbol id="i-arrow-up" viewBox="0 0 24 24"><path d="M12 19V5M6 11l6-6 6 6"/></symbol>
  <symbol id="i-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17 17 7M8 7h9v9"/></symbol>
  <symbol id="i-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
  <symbol id="i-chevron-left" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></symbol>
  <symbol id="i-chevron-right" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></symbol>
  <symbol id="i-lock" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></symbol>
  <symbol id="i-list-check" viewBox="0 0 24 24"><path d="M11 6h10M11 12h10M11 18h10M3 6l1.5 1.5L7 5M3 12l1.5 1.5L7 11M3 18l1.5 1.5L7 17"/></symbol>
  <symbol id="i-calendar" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5"/><path d="M12 7v5l3.5 2"/></symbol>
  <symbol id="i-map-pin" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></symbol>
  <symbol id="i-file" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></symbol>
  <symbol id="i-download" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></symbol>
  <symbol id="i-printer" viewBox="0 0 24 24"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7.5"/><path d="m21 21-4.3-4.3"/></symbol>
  <symbol id="i-phone" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.6 2.8.7a2 2 0 0 1 1.7 2Z"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></symbol>
  <symbol id="i-message" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/></symbol>
  <symbol id="i-car" viewBox="0 0 24 24"><path d="M5 17H3v-4l2.4-5.2A2 2 0 0 1 7.2 6.6h9.6a2 2 0 0 1 1.8 1.2L21 13v4h-2M9 17h6M3 13h18"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></symbol>
  <symbol id="i-motor" viewBox="0 0 24 24"><circle cx="5.5" cy="16.5" r="3.5"/><circle cx="18.5" cy="16.5" r="3.5"/><path d="M5.5 16.5 9 10h5l4.5 6.5M14 10l1.5-4H18M9 10 7.5 7H5"/></symbol>
  <symbol id="i-folder" viewBox="0 0 24 24"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.7-.9l-.8-1.2A2 2 0 0 0 7.9 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></symbol>
  <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1"/></symbol>
  <symbol id="i-building" viewBox="0 0 24 24"><path d="M3 22h18M6 18v-7M10 18v-7M14 18v-7M18 18v-7M12 2l9 6H3l9-6Z"/></symbol>
  <symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5"/><circle cx="12" cy="12" r="5.5"/><circle cx="12" cy="12" r="1.5"/></symbol>
  <symbol id="i-sitemap" viewBox="0 0 24 24"><rect x="9" y="2" width="6" height="5" rx="1"/><rect x="2" y="17" width="6" height="5" rx="1"/><rect x="16" y="17" width="6" height="5" rx="1"/><path d="M5 17v-3h14v3M12 7v7"/></symbol>
  <symbol id="i-image" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/></symbol>
  <symbol id="i-news" viewBox="0 0 24 24"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9a2 2 0 0 1 2-2h2M18 14h-8M15 18h-5M10 6h8v4h-8Z"/></symbol>
  <symbol id="i-megaphone" viewBox="0 0 24 24"><path d="m3 11 18-5v12L3 14v-3ZM11.6 16.8a3 3 0 1 1-5.8-1.6"/></symbol>
  <symbol id="i-calculator" viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M16 14v4M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M8 18h.01M12 18h.01"/></symbol>
  <symbol id="i-card" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></symbol>
  <symbol id="i-qr" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4M20 17v3"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
  <symbol id="i-check-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5"/><path d="m8.5 12 2.5 2.5 4.5-5"/></symbol>
  <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
  <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
  <symbol id="i-minus" viewBox="0 0 24 24"><path d="M5 12h14"/></symbol>
  <symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5"/><path d="M12 16v-4M12 8h.01"/></symbol>
  <symbol id="i-alert" viewBox="0 0 24 24"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0ZM12 9v4M12 17h.01"/></symbol>
  <symbol id="i-eye" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></symbol>
  <symbol id="i-eye-off" viewBox="0 0 24 24"><path d="M9.9 9.9a3 3 0 1 0 4.2 4.2M10.7 5.1A10.4 10.4 0 0 1 12 5c6.5 0 10 7 10 7a13.2 13.2 0 0 1-1.7 2.7M6.6 6.6A13.5 13.5 0 0 0 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.4-1.6M2 2l20 20"/></symbol>
  <symbol id="i-log-in" viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></symbol>
  <symbol id="i-log-out" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></symbol>
  <symbol id="i-home" viewBox="0 0 24 24"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1Z"/></symbol>
  <symbol id="i-layers" viewBox="0 0 24 24"><path d="m12 2 10 5-10 5L2 7l10-5ZM2 17l10 5 10-5M2 12l10 5 10-5"/></symbol>
  <symbol id="i-camera" viewBox="0 0 24 24"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3Z"/><circle cx="12" cy="13" r="3.5"/></symbol>
  <symbol id="i-sliders" viewBox="0 0 24 24"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/></symbol>
  <symbol id="i-bell" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a2 2 0 0 0 3.4 0"/></symbol>
  <symbol id="i-refresh" viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-3-6.7L21 8M21 3v5h-5"/></symbol>
  <symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></symbol>
  <symbol id="i-trend-up" viewBox="0 0 24 24"><path d="M22 7 13.5 15.5l-5-5L2 17M16 7h6v6"/></symbol>
  <symbol id="i-trend-down" viewBox="0 0 24 24"><path d="m22 17-8.5-8.5-5 5L2 7M16 17h6v-6"/></symbol>
  <symbol id="i-share" viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"/></symbol>
  <symbol id="i-link" viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></symbol>
  <symbol id="i-external" viewBox="0 0 24 24"><path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></symbol>
  <symbol id="i-play" viewBox="0 0 24 24"><path d="M7 4.5v15l12.5-7.5L7 4.5Z"/></symbol>
  <symbol id="i-ticket" viewBox="0 0 24 24"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2ZM13 5v2M13 17v2M13 11v2"/></symbol>
  <symbol id="i-truck" viewBox="0 0 24 24"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2M15 18H9M19 18h2a1 1 0 0 0 1-1v-3.6a1 1 0 0 0-.2-.6l-3.5-4.4a1 1 0 0 0-.8-.4H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></symbol>
  <symbol id="i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5"/><path d="M2.5 12h19M12 2.5a14.5 14.5 0 0 1 0 19 14.5 14.5 0 0 1 0-19Z"/></symbol>
  <symbol id="i-instagram" viewBox="0 0 24 24"><rect x="2.5" y="2.5" width="19" height="19" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/></symbol>
  <symbol id="i-facebook" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3Z"/></symbol>
  <symbol id="i-youtube" viewBox="0 0 24 24"><path d="M2.5 17a24 24 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.6 49.6 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24 24 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.6 49.6 0 0 1-16.2 0A2 2 0 0 1 2.5 17Z"/><path d="m10 15 5-3-5-3Z"/></symbol>
  <symbol id="i-key" viewBox="0 0 24 24"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6M15.5 7.5l3 3L22 7l-3-3"/></symbol>
  <symbol id="i-history" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 9-9 9.8 9.8 0 0 0-6.7 2.7L3 8M3 3v5h5M12 7v5l4 2"/></symbol>
  <symbol id="i-kanban" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 7v7M12 7v4M16 7v9"/></symbol>
  <symbol id="i-inbox" viewBox="0 0 24 24"><path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.5 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.8 4H7.2a2 2 0 0 0-1.7 1.1Z"/></symbol>
  <symbol id="i-crosshair" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5"/><path d="M22 12h-4M6 12H2M12 6V2M12 22v-4"/></symbol>
  <symbol id="i-edit" viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></symbol>
  <symbol id="i-flag" viewBox="0 0 24 24"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1zM4 22v-7"/></symbol>
  <symbol id="i-heart-hand" viewBox="0 0 24 24"><path d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7Z"/></symbol>
  <symbol id="i-award" viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.5 13 17 22l-5-3-5 3 1.5-9"/></symbol>
  <symbol id="i-scale" viewBox="0 0 24 24"><path d="m16 16 3-8 3 8c-.9.7-1.9 1-3 1s-2.1-.3-3-1ZM2 16l3-8 3 8c-.9.7-1.9 1-3 1s-2.1-.3-3-1ZM7 21h10M12 3v18M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/></symbol>
  <!-- Ilustrasi garis untuk placeholder foto -->
  <symbol id="ill-building" viewBox="0 0 400 200"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M30 200V112h340v88M14 112h372L200 36 14 112Z"/><path d="M70 200v-72M110 200v-72M150 200v-72M250 200v-72M290 200v-72M330 200v-72M182 200v-52h36v52M0 200h400"/><circle cx="200" cy="84" r="12"/></g></symbol>
  <symbol id="ill-car" viewBox="0 0 400 200"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M40 168h-14v-40l34-12 40-46h170l52 46 46 12v40h-16M96 168h176M0 196h400"/><circle cx="76" cy="168" r="22"/><circle cx="294" cy="168" r="22"/><path d="M112 76 92 116h86V76ZM196 76v40h104l-38-40Z"/></g></symbol>
  <symbol id="ill-crowd" viewBox="0 0 400 200"><g fill="none" stroke="currentColor" stroke-width="2"><circle cx="80" cy="96" r="20"/><path d="M40 200v-36a40 40 0 0 1 80 0v36"/><circle cx="200" cy="80" r="24"/><path d="M150 200v-40a50 50 0 0 1 100 0v40"/><circle cx="320" cy="96" r="20"/><path d="M280 200v-36a40 40 0 0 1 80 0v36"/></g></symbol>
  <symbol id="ill-desk" viewBox="0 0 400 200"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M20 120h360v80M20 120v80M60 120V40h120v80M220 120V40h120v80M80 60h80M80 80h56M240 60h80M240 80h56M0 200h400"/></g></symbol>
  <symbol id="ill-tent" viewBox="0 0 400 200"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M40 200V100L200 40l160 60v100M40 100h320M120 200v-60h160v60M0 200h400"/><path d="M200 40V20l24 8-24 8"/></g></symbol>
  <symbol id="i-sparkle" viewBox="0 0 24 24"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M6 18l2.5-2.5M15.5 8.5 18 6"/></symbol>
</svg>
<!-- /@icons -->
<!-- @header -->
<a class="skip-link" href="#main">Lewati ke konten utama</a>
<header class="nav-wrap">
  <nav class="nav" aria-label="Navigasi utama">
    <a class="nav__brand" href="index.html" aria-label="PINTU, beranda">
      <img class="nav__logo" src="assets/img/pintu-b1/ringkas-putih.svg" alt="" width="388" height="100">
    </a>
    <ul class="nav__links">
      <li class="nav__item has-menu" data-group="profil">
        <button class="nav__link" type="button" aria-expanded="false" aria-controls="menu-profil">Profil<svg class="i" aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
        <div class="nav__menu" id="menu-profil">
          <a class="nav__menu-link" data-nav="profil" href="profil.html"><span class="nav__menu-icon"><svg class="i i--sm" aria-hidden="true"><use href="#i-building"/></svg></span><strong>Tentang UPTD</strong><span>Kedudukan, tugas, dan wilayah kerja.</span></a>
          <a class="nav__menu-link" data-nav="visi-misi" href="visi-misi.html"><span class="nav__menu-icon"><svg class="i i--sm" aria-hidden="true"><use href="#i-target"/></svg></span><strong>Visi &amp; Misi</strong><span>Arah, nilai, dan maklumat pelayanan.</span></a>
          <a class="nav__menu-link" data-nav="struktur" href="struktur-organisasi.html"><span class="nav__menu-icon"><svg class="i i--sm" aria-hidden="true"><use href="#i-sitemap"/></svg></span><strong>Struktur Organisasi</strong><span>Susunan unit dan uraian tugas.</span></a>
        </div>
      </li>
      <li class="nav__item has-menu" data-group="layanan">
        <button class="nav__link" type="button" aria-expanded="false" aria-controls="menu-layanan">Layanan<svg class="i" aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
        <div class="nav__menu" id="menu-layanan">
          <a class="nav__menu-link" data-nav="layanan" href="layanan.html"><span class="nav__menu-icon"><svg class="i i--sm" aria-hidden="true"><use href="#i-list-check"/></svg></span><strong>Persyaratan Layanan</strong><span>Berkas untuk setiap jenis layanan.</span></a>
          <a class="nav__menu-link" href="layanan.html#alur"><span class="nav__menu-icon"><svg class="i i--sm" aria-hidden="true"><use href="#i-qr"/></svg></span><strong>Alur Non-Tunai</strong><span>Bayar pajak online lewat aplikasi PRO NTT.</span></a>
          <a class="nav__menu-link" href="layanan.html#simulasi"><span class="nav__menu-icon"><svg class="i i--sm" aria-hidden="true"><use href="#i-calculator"/></svg></span><strong>Simulasi Pajak</strong><span>Perkiraan total sebelum datang.</span></a>
          <a class="nav__menu-link" data-nav="aplikasi" href="aplikasi.html"><span class="nav__menu-icon"><svg class="i i--sm" aria-hidden="true"><use href="#i-grid"/></svg></span><strong>Aplikasi &amp; Situs</strong><span>Aplikasi resmi BPAD dan UPTD.</span></a>
        </div>
      </li>
      <li class="nav__item has-menu" data-group="jadwal">
        <button class="nav__link" type="button" aria-expanded="false" aria-controls="menu-jadwal">Jadwal<svg class="i" aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
        <div class="nav__menu" id="menu-jadwal">
          <a class="nav__menu-link" data-nav="jadwal" href="jadwal.html"><span class="nav__menu-icon"><svg class="i i--sm" aria-hidden="true"><use href="#i-clock"/></svg></span><strong>Jam Pelayanan</strong><span>Jam loket dan status hari ini.</span></a>
          <a class="nav__menu-link" href="jadwal.html#keliling"><span class="nav__menu-icon"><svg class="i i--sm" aria-hidden="true"><use href="#i-truck"/></svg></span><strong>Samsat Keliling</strong><span>Lokasi dan waktu minggu ini.</span></a>
        </div>
      </li>
      <li class="nav__item has-menu" data-group="informasi">
        <button class="nav__link" type="button" aria-expanded="false" aria-controls="menu-informasi">Informasi<svg class="i" aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
        <div class="nav__menu" id="menu-informasi">
          <a class="nav__menu-link" data-nav="informasi" href="informasi.html"><span class="nav__menu-icon"><svg class="i i--sm" aria-hidden="true"><use href="#i-news"/></svg></span><strong>Berita &amp; Pengumuman</strong><span>Kabar resmi dari UPTD.</span></a>
          <a class="nav__menu-link" data-nav="dokumentasi" href="dokumentasi.html"><span class="nav__menu-icon"><svg class="i i--sm" aria-hidden="true"><use href="#i-image"/></svg></span><strong>Dokumentasi Kegiatan</strong><span>Galeri foto kegiatan lapangan.</span></a>
          <a class="nav__menu-link" data-nav="unduhan" href="unduhan.html"><span class="nav__menu-icon"><svg class="i i--sm" aria-hidden="true"><use href="#i-file"/></svg></span><strong>Regulasi &amp; Unduhan</strong><span>Dasar hukum, SOP, dan formulir.</span></a>
          <a class="nav__menu-link" data-nav="penerimaan" href="penerimaan.html"><span class="nav__menu-icon"><svg class="i i--sm" aria-hidden="true"><use href="#i-trend-up"/></svg></span><strong>Laporan Penerimaan</strong><span>Penerimaan pajak per hari dan bulan.</span></a>
          <a class="nav__menu-link" data-nav="pemetaan" href="pemetaan.html"><span class="nav__menu-icon"><svg class="i i--sm" aria-hidden="true"><use href="#i-map-pin"/></svg></span><strong>Pemetaan PKB</strong><span>Potensi dan kepatuhan pajak per wilayah.</span></a>
        </div>
      </li>
      <li class="nav__item" data-group="kontak">
        <a class="nav__link" data-nav="kontak" href="kontak.html">Kontak &amp; Pengaduan</a>
      </li>
    </ul>
    <!-- Pencarian (D-060): main.js (initCari) mencari layanan, tanya jawab, berita, unduhan, aplikasi, dan halaman di peramban -->
    <div class="nav__cari" role="search">
      <svg class="i" aria-hidden="true"><use href="#i-search"/></svg>
      <input class="nav__cari-input" type="search" placeholder="Cari…" aria-label="Cari di PINTU" autocomplete="off" spellcheck="false" enterkeyhint="search" role="combobox" aria-expanded="false" aria-controls="cari-hasil" aria-autocomplete="list" data-cari-input>
    </div>
    <button class="nav__icon-btn nav__cari-buka" type="button" aria-label="Cari di PINTU" title="Cari di PINTU" aria-expanded="false" aria-controls="cari-panel" data-cari-buka><svg class="i" aria-hidden="true"><use href="#i-search"/></svg></button>
    <a class="nav__icon-btn" href="login.html" aria-label="Login Pegawai" title="Login Pegawai"><svg class="i" aria-hidden="true"><use href="#i-log-in"/></svg></a>
    <a class="btn btn--light btn--sm nav__cta" href="layanan.html">Cek Persyaratan</a>
    <button class="nav__toggle" type="button" aria-expanded="false" aria-controls="mobile-menu"><span class="bars" aria-hidden="true"></span>Menu</button>
  </nav>

  <div class="cari-panel" id="cari-panel" hidden data-cari-panel>
    <div class="cari-panel__kotak">
      <svg class="i" aria-hidden="true"><use href="#i-search"/></svg>
      <input class="cari-panel__input" type="search" placeholder="Cari layanan, tanya jawab, berita…" aria-label="Cari di PINTU" autocomplete="off" spellcheck="false" enterkeyhint="search" role="combobox" aria-expanded="true" aria-controls="cari-hasil" aria-autocomplete="list" data-cari-input>
    </div>
    <div class="cari-hasil" id="cari-hasil" role="listbox" aria-label="Hasil pencarian" data-cari-hasil></div>
    <p class="cari-panel__status" role="status" data-cari-status></p>
  </div>

  <div class="mobile-menu" id="mobile-menu" hidden>
    <div class="mobile-menu__group">
      <p class="mobile-menu__label">Profil</p>
      <a data-nav="profil" href="profil.html">Tentang UPTD</a>
      <a data-nav="visi-misi" href="visi-misi.html">Visi &amp; Misi</a>
      <a data-nav="struktur" href="struktur-organisasi.html">Struktur Organisasi</a>
    </div>
    <div class="mobile-menu__group">
      <p class="mobile-menu__label">Layanan &amp; Jadwal</p>
      <a data-nav="layanan" href="layanan.html">Persyaratan Layanan</a>
      <a href="layanan.html#simulasi">Simulasi Pajak</a>
      <a data-nav="aplikasi" href="aplikasi.html">Aplikasi &amp; Situs</a>
      <a data-nav="jadwal" href="jadwal.html">Jam Pelayanan</a>
      <a href="jadwal.html#keliling">Samsat Keliling</a>
    </div>
    <div class="mobile-menu__group">
      <p class="mobile-menu__label">Informasi</p>
      <a data-nav="informasi" href="informasi.html">Berita &amp; Pengumuman</a>
      <a data-nav="dokumentasi" href="dokumentasi.html">Dokumentasi Kegiatan</a>
      <a data-nav="unduhan" href="unduhan.html">Regulasi &amp; Unduhan</a>
      <a data-nav="penerimaan" href="penerimaan.html">Laporan Penerimaan</a>
      <a data-nav="pemetaan" href="pemetaan.html">Pemetaan PKB</a>
      <a data-nav="kontak" href="kontak.html">Kontak &amp; Pengaduan</a>
    </div>
    <div class="mobile-menu__cta">
      <a class="btn btn--light btn--sm" href="layanan.html">Cek Persyaratan</a>
      <a class="btn btn--night btn--sm" href="login.html"><svg class="i i--sm" aria-hidden="true"><use href="#i-log-in"/></svg>Login Pegawai</a>
    </div>
  </div>
</header>
<!-- /@header -->

<main id="main">
  <section class="container page-hero">
    <ol class="crumbs" role="list"><li><a href="index.html">Beranda</a></li><li aria-current="page">Design System</li></ol>
    <div class="page-hero--split">
      <div>
        <p class="eyebrow">Design system PINTU · v1.1 · Januari 2027</p>
        <h1 class="h-display">Tenang di permukaan. <span class="tone">Tegas di aturan.</span></h1>
      </div>
      <p class="lead">Bahasa desain editorial yang hangat: SF Pro Display semibold untuk headline dan angka besar, SF Pro Text untuk teks dan UI, dan satu warna aksen untuk aksi.</p>
    </div>
    <nav class="ds-nav" aria-label="Isi panduan" style="margin-top:40px">
      <a class="chip" href="#prinsip">Prinsip</a><a class="chip" href="#logo">Logo</a><a class="chip" href="#warna">Warna</a><a class="chip" href="#tipografi">Tipografi</a><a class="chip" href="#ruang">Spasi &amp; sudut</a><a class="chip" href="#komponen">Komponen</a><a class="chip" href="#pola">Pola halaman</a><a class="chip" href="#gerak">Gerak</a><a class="chip" href="#aksesibilitas">Aksesibilitas</a>
    </nav>
  </section>

  <!-- Prinsip -->
  <section class="ds-section" id="prinsip">
    <div class="container">
      <div class="ds-head"><div><p class="eyebrow">01 · Prinsip</p><h2 class="h2" style="margin-top:16px">Empat aturan. <span class="tone">Dipakai di setiap layar.</span></h2></div></div>
      <ol class="numlist" role="list">
        <li><span class="numlist__n">01</span><p class="numlist__t">Satu seksi, satu ide, satu visual.<small>Jika butuh dua visual, pecah menjadi dua seksi.</small></p><span class="numlist__k">Fokus</span></li>
        <li><span class="numlist__n">02</span><p class="numlist__t">Headline besar dan lengkap sebagai kalimat. Sisanya kecil dan tenang.<small>Headline selalu diakhiri titik. Angka metrik adalah elemen terkeras setelah headline.</small></p><span class="numlist__k">Hierarki</span></li>
        <li><span class="numlist__n">03</span><p class="numlist__t">Biru hanya untuk tautan, status aktif, dan garis bawah.<small>Tidak untuk latar, ilustrasi, atau dekorasi.</small></p><span class="numlist__k">Aksen</span></li>
        <li><span class="numlist__n">04</span><p class="numlist__t">Informasi resmi selalu bertanggal dan bersumber.<small>Setiap halaman konten menampilkan tanggal pemutakhiran dan pemeriksa.</small></p><span class="numlist__k">Percaya</span></li>
      </ol>
    </div>
  </section>

  <!-- Logo & lambang -->
  <section class="ds-section" id="logo">
    <div class="container">
      <div class="ds-head"><div><p class="eyebrow">02 · Logo &amp; lambang</p><h2 class="h2" style="margin-top:16px">Pintu yang terbentuk dari ruang. <span class="tone">Titik kecil menjadi gagangnya.</span></h2></div><p class="body">Logo PINTU bernama B1 Ruang. Dua busur membingkai ruang kosong yang terbuka sampai ke bawah, lalu satu titik membuat ruang itu terbaca sebagai pintu. Warga yang mencari informasi tahu tempat untuk memulai dan langkah sesudahnya.</p></div>

      <div class="logo-utama">
        <div class="logo-latar logo-latar--terang">
          <img src="assets/img/pintu-b1/lengkap-utama.svg" alt="Logo lengkap PINTU: simbol pintu, tulisan PINTU, Portal Informasi dan Pelayanan, UPTD Pendapatan Daerah Wilayah Kota Kupang" width="327" height="100">
        </div>
        <ol class="logo-makna" role="list">
          <li><strong>Busur luar</strong><span>Bingkai biru menyatukan informasi dan pelayanan dalam satu tempat yang mudah dikenali.</span></li>
          <li><strong>Ruang pintu</strong><span>Bagian tengah terbuka sampai ke bawah: akses warga dari mencari informasi menuju layanan.</span></li>
          <li><strong>Titik gagang</strong><span>Petunjuk untuk bertindak. Setelah membaca, warga tahu cara memeriksa syarat atau memilih lokasi.</span></li>
        </ol>
      </div>

      <p class="smallcaps" style="margin:40px 0 12px">Susunan</p>
      <div class="logo-grid">
        <figure><div class="logo-latar logo-latar--terang"><img src="assets/img/pintu-b1/ringkas-utama.svg" alt="Logo ringkas PINTU" width="388" height="100" style="width:194px"></div><figcaption><strong>Ringkas</strong><span>Navigasi dan ruang mendatar. Nama instansi ditulis sebagai teks halaman.</span></figcaption></figure>
        <figure><div class="logo-latar logo-latar--terang"><img src="assets/img/pintu-b1/vertikal-utama.svg" alt="Logo vertikal PINTU" width="178" height="163" style="width:116px"></div><figcaption><strong>Vertikal</strong><span>Bidang sempit atau hampir persegi.</span></figcaption></figure>
        <figure><div class="logo-latar logo-latar--terang"><img src="assets/img/pintu-b1/simbol-utama.svg" alt="Simbol PINTU" width="100" height="100" style="width:96px"></div><figcaption><strong>Simbol</strong><span>Ikon dan avatar yang punya label.</span></figcaption></figure>
        <figure><div class="logo-latar logo-latar--terang"><img src="assets/img/pintu-b1/wordmark-utama.svg" alt="Tulisan PINTU" width="426" height="102" style="width:160px"></div><figcaption><strong>Tulisan PINTU</strong><span>Saat simbol sudah tampil terpisah.</span></figcaption></figure>
      </div>

      <p class="smallcaps" style="margin:40px 0 12px">Warna menurut latar</p>
      <div class="logo-grid">
        <figure><div class="logo-latar logo-latar--terang"><img src="assets/img/pintu-b1/ringkas-utama.svg" alt="" width="388" height="100" style="width:155px"></div><figcaption><strong>Utama</strong><span>Latar putih dan kertas terang.</span></figcaption></figure>
        <figure><div class="logo-latar" style="background:#131D30"><img src="assets/img/pintu-b1/ringkas-putih.svg" alt="" width="388" height="100" style="width:155px"></div><figcaption><strong>Putih</strong><span>Latar biru tua, navbar, dan mode gelap.</span></figcaption></figure>
        <figure><div class="logo-latar" style="background:#2561F5"><img src="assets/img/pintu-b1/ringkas-putih.svg" alt="" width="388" height="100" style="width:155px"></div><figcaption><strong>Putih</strong><span>Latar biru PINTU, termasuk ikon aplikasi.</span></figcaption></figure>
        <figure><div class="logo-latar logo-latar--terang"><img src="assets/img/pintu-b1/ringkas-hitam.svg" alt="" width="388" height="100" style="width:155px"></div><figcaption><strong>Hitam</strong><span>Cetak satu warna di kertas putih.</span></figcaption></figure>
      </div>

      <div class="specimen-grid" style="margin-top:40px">
        <div class="specimen specimen--paper">
          <p class="specimen__label">Ruang aman</p>
          <div class="logo-aman"><div class="logo-aman__batas"><img src="assets/img/pintu-b1/ringkas-utama.svg" alt="Logo ringkas PINTU dengan batas ruang aman" width="388" height="100"></div></div>
          <p class="micro muted">Sisakan sedikitnya ¼ lebar simbol di tiap sisi. Simbol 40px berarti 10px. Untuk tulisan PINTU saja, sisakan setengah tinggi huruf I.</p>
        </div>
        <div class="specimen specimen--paper">
          <p class="specimen__label">Ikon</p>
          <div class="emblem-sizes">
            <figure><img src="assets/img/pintu-b1/ikon-aplikasi.svg" alt="" width="88" height="88"><figcaption>Aplikasi · 180–512</figcaption></figure>
            <figure><span class="logo-tab"><img src="assets/img/pintu-b1/favicon-32.png" alt="" width="32" height="32"></span><figcaption>Tab · 32</figcaption></figure>
            <figure><span class="logo-tab"><img src="assets/img/pintu-b1/favicon-16.png" alt="" width="16" height="16"></span><figcaption>Tab · 16</figcaption></figure>
          </div>
          <p class="micro muted">Tab peramban memakai <code class="ds-code">favicon.svg</code>, yang menjadi putih di peramban bertema gelap. Pada 16 dan 24px titik gagang dibesarkan dari 8 ke 10 unit agar tetap terlihat.</p>
        </div>
      </div>

      <div class="table-wrap" style="margin-top:16px">
        <table class="table">
          <thead><tr><th scope="col">Susunan</th><th scope="col">Layar, paling kecil</th><th scope="col">Cetak, paling kecil</th><th scope="col">Dipakai di PINTU</th><th scope="col">Berkas</th></tr></thead>
          <tbody>
            <tr><td>Lengkap</td><td class="num">600px</td><td class="num">120 mm</td><td>Sampul dan dokumen pengenalan</td><td><code class="ds-code">lengkap-utama.svg</code></td></tr>
            <tr><td>Ringkas</td><td class="num">112px</td><td class="num">25 mm</td><td>Navbar, kaki halaman, Login Pegawai, dashboard, Ikhtisar</td><td><code class="ds-code">ringkas-utama.svg</code> <code class="ds-code">ringkas-putih.svg</code> <code class="ds-code">ringkas-hitam.svg</code></td></tr>
            <tr><td>Vertikal</td><td class="num">80px</td><td class="num">18 mm</td><td>Materi sosialisasi</td><td><code class="ds-code">vertikal-utama.svg</code></td></tr>
            <tr><td>Simbol</td><td class="num">32px</td><td class="num">8 mm</td><td>Ikon aplikasi, Aplikasi &amp; Situs</td><td><code class="ds-code">simbol-utama.svg</code> <code class="ds-code">simbol-putih.svg</code></td></tr>
            <tr><td>Tulisan PINTU</td><td class="num">84px</td><td class="num">18 mm</td><td>Materi sosialisasi</td><td><code class="ds-code">wordmark-utama.svg</code></td></tr>
            <tr><td>Ikon tab</td><td class="num">16px</td><td>Khusus layar</td><td>Tab peramban di semua halaman</td><td><code class="ds-code">favicon.svg</code> <code class="ds-code">favicon-16.png</code> <code class="ds-code">favicon-32.png</code></td></tr>
          </tbody>
        </table>
      </div>
      <p class="micro muted" style="margin-top:12px">Semua berkas ada di folder <code class="ds-code">assets/img/pintu-b1</code>. Ukuran adalah lebar logo tanpa ruang aman.</p>

      <div class="do-dont" style="margin-top:24px">
        <div class="is-do"><h3><svg class="i" aria-hidden="true"><use href="#i-check-circle"/></svg>Lakukan</h3><ul><li>Pakai berkas asli dari folder <code class="ds-code">assets/img/pintu-b1</code>.</li><li>Atur satu sisi saja; sisi lainnya mengikuti proporsi asli.</li><li>Pilih versi utama di latar terang dan versi putih di latar gelap.</li><li>Ganti ke logo ringkas bila logo lengkap lebih sempit dari 600px, lalu tulis nama instansi sebagai teks.</li><li>Beri nama akses “PINTU, beranda” bila logo menjadi tautan ke beranda.</li></ul></div>
        <div class="is-dont"><h3><svg class="i" aria-hidden="true"><use href="#i-x"/></svg>Jangan</h3><ul><li>Meregangkan, memutar, atau mengganti warna logo. Warna tema situs tidak mengubah logo.</li><li>Menghilangkan titik gagang atau menutup ruang pintu.</li><li>Menaruhnya di latar berkontras rendah, foto, atau pola ramai.</li><li>Mengulang simbol di dekat logo yang sudah memuatnya.</li><li>Mengetik ulang tulisan PINTU dengan huruf lain.</li></ul></div>
      </div>

      <div class="lambang-daerah">
        <div class="specimen specimen--paper center">
          <p class="specimen__label">Lambang daerah</p>
          <img class="emblem" src="assets/img/lambang-ntt-360.webp" alt="Lambang Provinsi Nusa Tenggara Timur" width="151" height="160" style="height:160px;margin:8px auto">
          <p class="micro muted">Lambang Provinsi NTT · PNG transparan 1020×1081<br><code class="ds-code">assets/img/lambang-ntt.png</code></p>
        </div>
        <div class="specimen specimen--paper">
          <h3 class="h3">Lambang Provinsi NTT. <span class="tone">Mendampingi, tidak dilebur.</span></h3>
          <p class="small muted">Lambang daerah tampil di pembuka Beranda sebagai tanda instansi. Logo PINTU adalah nama portalnya. Keduanya berdiri sendiri dengan ruang aman masing-masing.</p>
          <div class="emblem-sizes">
            <figure><img class="emblem" src="assets/img/lambang-ntt-360.webp" alt="" width="109" height="116" style="height:116px"><figcaption>Hero · 92–116</figcaption></figure>
            <figure><img class="emblem" src="assets/img/lambang-ntt-96.webp" alt="" width="23" height="24" style="height:24px"><figcaption>Minimum · 24</figcaption></figure>
          </div>
          <ul class="lambang-daerah__aturan"><li>Pakai berkas asli <code class="ds-code">lambang-ntt*.webp/png</code>; atur tinggi, lebar mengikuti.</li><li>Sisakan ruang kosong minimal ¼ lebar lambang di sekelilingnya.</li><li>Jangan mengubah warna, memotong, memutar, atau menambah bayangan dan efek.</li><li>Jangan menaruhnya di foto ramai atau menyatukannya dengan logo lain menjadi satu gambar.</li></ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Warna -->
  <section class="ds-section" id="warna">
    <div class="container">
      <div class="ds-head"><div><p class="eyebrow">03 · Warna</p><h2 class="h2" style="margin-top:16px">Kertas hangat. <span class="tone">Tinta biru-hitam.</span></h2></div><p class="body">Chrome halaman selalu terang. Blok gelap hanya muncul di dalam mockup produk dan papan informasi.</p></div>
      <p class="smallcaps" style="margin-bottom:12px">Warna logo</p>
      <div class="swatches">
        <div class="swatch"><div class="swatch__chip" style="background:#2561F5;color:#fff">Aa</div><div class="swatch__body"><strong>Biru PINTU</strong><code>#2561F5 · 37 97 245</code><span>Busur luar, ikon aplikasi · 5,11:1 di atas putih</span></div></div>
        <div class="swatch"><div class="swatch__chip" style="background:#131D30;color:#fff">Aa</div><div class="swatch__body"><strong>Biru tua</strong><code>#131D30 · 19 29 48</code><span>Kusen, gagang, tulisan · 16,85:1 di atas putih</span></div></div>
      </div>
      <p class="micro muted" style="margin-top:12px">Hanya untuk logo dan materinya. Warna halaman memakai token di bawah, yang bisa diganti tema; logo tetap.</p>
      <p class="smallcaps" style="margin:28px 0 12px">Kertas &amp; tinta</p>
      <div class="swatches">
        <div class="swatch"><div class="swatch__chip" style="background:#F7F6F2">Aa</div><div class="swatch__body"><strong>Paper</strong><code>--paper · #F7F6F2</code><span>Latar halaman</span></div></div>
        <div class="swatch"><div class="swatch__chip" style="background:#EFEDE6">Aa</div><div class="swatch__body"><strong>Paper 2</strong><code>--paper-2 · #EFEDE6</code><span>Kartu media, kanvas</span></div></div>
        <div class="swatch"><div class="swatch__chip" style="background:#fff">Aa</div><div class="swatch__body"><strong>Surface</strong><code>--surface · #FFFFFF</code><span>Kartu putih, formulir</span></div></div>
        <div class="swatch"><div class="swatch__chip" style="background:#0F1319;color:#fff">Aa</div><div class="swatch__body"><strong>Ink</strong><code>--ink · #0F1319</code><span>17,2:1 di atas paper</span></div></div>
        <div class="swatch"><div class="swatch__chip" style="background:#646A72;color:#fff">Aa</div><div class="swatch__body"><strong>Text 2</strong><code>--text-2 · #646A72</code><span>Teks pendukung · 5,05:1</span></div></div>
        <div class="swatch"><div class="swatch__chip" style="background:#82878E;color:#0F1319">Aa</div><div class="swatch__body"><strong>Gray</strong><code>--gray · #82878E</code><span>Nada kedua headline ≥ 24px · 3,35:1</span></div></div>
        <div class="swatch"><div class="swatch__chip" style="background:#E7E4DC">Aa</div><div class="swatch__body"><strong>Line</strong><code>--line · #E7E4DC</code><span>Garis rambut</span></div></div>
      </div>
      <p class="smallcaps" style="margin:28px 0 12px">Aksen &amp; status</p>
      <div class="swatches">
        <div class="swatch"><div class="swatch__chip" style="background:#2B63F6;color:#fff">Aa</div><div class="swatch__body"><strong>Accent</strong><code>--accent · #2B63F6</code><span>Tautan &amp; aktif · 4,6:1</span></div></div>
        <div class="swatch"><div class="swatch__chip" style="background:#E8EEFE">Aa</div><div class="swatch__body"><strong>Accent soft</strong><code>--accent-soft · #E8EEFE</code><span>Cincin fokus input</span></div></div>
        <div class="swatch"><div class="swatch__chip" style="background:#E3F2EA;color:#1A7349">Aa</div><div class="swatch__body"><strong>OK</strong><code>--ok · #1A7349</code><span>Selalu dengan ikon</span></div></div>
        <div class="swatch"><div class="swatch__chip" style="background:#F8EED9;color:#8C5900">Aa</div><div class="swatch__body"><strong>Warn</strong><code>--warn · #8C5900</code><span>Jatuh tempo, cek fisik</span></div></div>
        <div class="swatch"><div class="swatch__chip" style="background:#F9E4DF;color:#B93A28">Aa</div><div class="swatch__body"><strong>Danger</strong><code>--danger · #B93A28</code><span>Galat, tertunda</span></div></div>
      </div>
      <p class="smallcaps" style="margin:28px 0 12px">Mockup gelap</p>
      <div class="swatches">
        <div class="swatch"><div class="swatch__chip" style="background:#0A0A0C;color:#fff">Aa</div><div class="swatch__body"><strong>Night</strong><code>--night · #0A0A0C</code><span>Panel mockup</span></div></div>
        <div class="swatch"><div class="swatch__chip" style="background:#17181B;color:#fff">Aa</div><div class="swatch__body"><strong>Night 2</strong><code>--night-2 · #17181B</code><span>Tile</span></div></div>
        <div class="swatch"><div class="swatch__chip" style="background:#17181B;color:#9BA0A8">Aa</div><div class="swatch__body"><strong>Night muted</strong><code>--night-muted · #9BA0A8</code><span>Label · 6,75:1</span></div></div>
        <div class="swatch"><div class="swatch__chip" style="background:#17181B;color:#7FA4FF">Aa</div><div class="swatch__body"><strong>Night accent</strong><code>--night-accent · #7FA4FF</code><span>Aksen di gelap · 7,3:1</span></div></div>
      </div>
    </div>
  </section>

  <!-- Tipografi -->
  <section class="ds-section" id="tipografi">
    <div class="container">
      <div class="ds-head"><div><p class="eyebrow">04 · Tipografi</p><h2 class="h2" style="margin-top:16px">Display untuk suara. <span class="tone">Text untuk isi.</span></h2></div><p class="body">SF Pro Display untuk teks 20px ke atas, SF Pro Text untuk teks di bawahnya. Keduanya font sistem Apple dan tidak di-host di situs. Perangkat non-Apple otomatis memakai font sistemnya: Segoe UI di Windows, Roboto di Android.</p></div>
      <div>
        <div class="type-row"><p class="type-row__meta"><strong>Hero</strong>SF Pro Display 600 · 36–80px (4.6vw + 22px) · 1.05 · −0.022em</p><p class="h-hero">Semua informasi. <span class="tone">Satu pintu.</span></p></div>
        <div class="type-row"><p class="type-row__meta"><strong>Display / H1</strong>SF Pro Display 600 · clamp(36–64px) · 1.05</p><p class="h-display">Kabar dari loket.</p></div>
        <div class="type-row"><p class="type-row__meta"><strong>H2 seksi</strong>SF Pro Display 600 · clamp(30–48px) · 1.08</p><p class="h2">Biaya jelas. <span class="tone">Tanpa kejutan.</span></p></div>
        <div class="type-row"><p class="type-row__meta"><strong>H3</strong>SF Pro Display 600 · clamp(24–28px) · 1.15</p><p class="h3">Perpanjangan STNK 5&nbsp;tahun.</p></div>
        <div class="type-row"><p class="type-row__meta"><strong>Title</strong>SF Pro Text 600 · 17px</p><p class="title">Persyaratan jelas.</p></div>
        <div class="type-row"><p class="type-row__meta"><strong>Body</strong>SF Pro Text 400 · 16/1.6 · maks. 38ch</p><p class="body">Daftar berkas setiap layanan, lengkap dengan jumlah lembar fotokopi yang perlu dibawa.</p></div>
        <div class="type-row"><p class="type-row__meta"><strong>Eyebrow</strong>SF Pro Text 500 · 11px · uppercase · 0.12em</p><p class="eyebrow">Layanan utama</p></div>
        <div class="type-row"><p class="type-row__meta"><strong>Metrik</strong>SF Pro Display 600 · clamp(28–40px) · angka proporsional</p><p style="font-family:var(--font-display);font-size:var(--fs-metric);font-weight:600;letter-spacing:-0.03em">12.480</p></div>
        <div class="type-row"><p class="type-row__meta"><strong>Angka tabular</strong>tnum · SF Pro Text untuk nomor tab dan jam (&lt; 20px); hitung mundur besar memakai SF Pro Display</p><p class="mono">01 · 08.00–15.00 · 04:12:36</p></div>
      </div>
      <div class="card--sunken" style="padding:28px;margin-top:32px">
        <p class="smallcaps">Aturan dua nada</p>
        <p class="h3" style="margin-top:14px">Kalimat pertama berwarna tinta. <span class="tone">Lanjutannya abu-abu.</span></p>
        <p class="small muted" style="margin-top:10px">Berlaku untuk setiap headline utama, termasuk penutup. Gunakan <code class="ds-code">&lt;span class="tone"&gt;</code>.</p>
      </div>
    </div>
  </section>

  <!-- Spasi & sudut -->
  <section class="ds-section" id="ruang">
    <div class="container">
      <div class="ds-head"><div><p class="eyebrow">05 · Spasi, sudut, garis</p><h2 class="h2" style="margin-top:16px">Banyak ruang. <span class="tone">Sedikit bayangan.</span></h2></div><p class="body">Basis 4px. Jarak antar-seksi 96–160px, di dalam seksi 64px. Pisahkan dengan garis rambut, bukan bayangan.</p></div>
      <div class="specimen-grid">
        <div class="specimen specimen--paper">
          <p class="specimen__label">Skala spasi</p>
          <div class="spacing">
            <div>s-2 · 8<i style="width:8px"></i></div><div>s-4 · 16<i style="width:16px"></i></div><div>s-6 · 24<i style="width:24px"></i></div><div>s-8 · 32<i style="width:32px"></i></div><div>s-12 · 48<i style="width:48px"></i></div><div>s-16 · 64<i style="width:64px"></i></div><div>s-24 · 96<i style="width:96px"></i></div><div>section · 160<i style="width:160px"></i></div>
          </div>
        </div>
        <div class="specimen specimen--paper">
          <p class="specimen__label">Radius</p>
          <div class="radii">
            <div style="border-radius:999px">pill<br>999</div><div style="border-radius:32px">xl · 32<br>media</div><div style="border-radius:24px">lg · 24<br>kartu</div><div style="border-radius:16px">md · 16<br>tile</div><div style="border-radius:12px">sm · 12<br>input</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Komponen -->
  <section class="ds-section" id="komponen">
    <div class="container">
      <div class="ds-head"><div><p class="eyebrow">06 · Komponen</p><h2 class="h2" style="margin-top:16px">Sedikit bagian. <span class="tone">Banyak kombinasi.</span></h2></div><p class="body">Semua komponen di bawah adalah kode produksi dari <code class="ds-code">components.css</code>, bukan gambar.</p></div>

      <div class="specimen specimen--sunken" style="margin-bottom:16px">
        <p class="specimen__label">Navbar pil mengambang</p>
        <nav class="nav nav--static" aria-label="Contoh navbar">
          <span class="nav__brand"><img class="nav__logo" src="assets/img/pintu-b1/ringkas-putih.svg" alt="" width="388" height="100"></span>
          <ul class="nav__links"><li><span class="nav__link">Profil</span></li><li><span class="nav__link">Layanan</span></li><li><span class="nav__link">Jadwal</span></li><li><span class="nav__link">Informasi</span></li><li><span class="nav__link">Kontak &amp; Pengaduan</span></li></ul>
          <span class="nav__icon-btn" title="Login Pegawai"><svg class="i" aria-hidden="true"><use href="#i-log-in"/></svg></span><span class="btn btn--light btn--sm nav__cta">Cek Persyaratan</span>
        </nav>
      </div>

      <div class="specimen-grid">
        <div class="specimen">
          <p class="specimen__label">Tombol</p>
          <div class="row"><button class="btn btn--dark" type="button">Cek Persyaratan<svg class="i" aria-hidden="true"><use href="#i-arrow-right"/></svg></button><button class="btn btn--ghost" type="button">Sekunder</button></div>
          <div class="row"><button class="btn btn--dark btn--sm" type="button">Kecil</button><button class="btn btn--ghost btn--sm" type="button">Kecil</button><button class="btn btn--ghost btn--xs" type="button"><svg class="i i--sm" aria-hidden="true"><use href="#i-refresh"/></svg>Reset</button></div>
          <div class="row" style="background:var(--chrome, #0F1319);padding:12px;border-radius:999px;justify-self:start"><button class="btn btn--light btn--sm" type="button">Terang di gelap</button><button class="btn btn--night btn--sm" type="button">Night</button></div>
        </div>
        <div class="specimen">
          <p class="specimen__label">Tautan, lencana, chip, tag</p>
          <div class="row"><a class="link" href="#komponen">Tautan teks</a><a class="link-arrow" href="#komponen">Tautan panah<svg class="i" aria-hidden="true"><use href="#i-arrow-right"/></svg></a></div>
          <div class="row"><span class="badge"><span class="badge__dot">BN</span>Bank NTT</span><span class="badge"><span class="badge__dot">QR</span>QRIS</span></div>
          <div class="row"><button class="chip" type="button" aria-pressed="true">Semua</button><button class="chip" type="button" aria-pressed="false">Berita</button><button class="chip" type="button" aria-pressed="false">Edukasi</button></div>
          <div class="row"><span class="tag tag--ok"><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Terkini</span><span class="tag tag--warn"><svg class="i" aria-hidden="true"><use href="#i-alert"/></svg>Jatuh tempo</span><span class="tag tag--danger"><svg class="i" aria-hidden="true"><use href="#i-x"/></svg>Tertunda</span><span class="tag tag--accent">Baru</span><span class="tag tag--line">Loket 1</span></div>
        </div>
        <div class="specimen">
          <p class="specimen__label">Tab bernomor</p>
          <div class="numtabs" role="tablist" aria-label="Contoh tab" data-tabs>
            <button class="numtab" role="tab" aria-selected="true" aria-controls="ds-p1" id="ds-t1"><span class="numtab__num">01</span><span class="numtab__label">Aktif</span></button>
            <button class="numtab" role="tab" aria-selected="false" aria-controls="ds-p2" id="ds-t2" tabindex="-1"><span class="numtab__num">02</span><span class="numtab__label">Tidak aktif</span></button>
          </div>
          <p class="micro muted" id="ds-p1" role="tabpanel" aria-labelledby="ds-t1">Aktif: tinta + garis biru 36px.</p>
          <p class="micro muted" id="ds-p2" role="tabpanel" aria-labelledby="ds-t2" hidden>Tidak aktif: abu-abu.</p>
        </div>
        <div class="specimen">
          <p class="specimen__label">Daftar kategori</p>
          <div class="catlist" role="tablist" aria-label="Contoh kategori">
            <button role="tab" aria-selected="true"><span class="catlist__txt">Aktif berwarna biru</span><svg class="i" aria-hidden="true"><use href="#i-arrow-right"/></svg></button>
            <button role="tab" aria-selected="false"><span class="catlist__txt">Tidak aktif</span><svg class="i" aria-hidden="true"><use href="#i-arrow-right"/></svg></button>
          </div>
        </div>
        <div class="specimen">
          <p class="specimen__label">Formulir</p>
          <div class="field"><label class="label" for="ds-a">Normal</label><input class="input" id="ds-a" placeholder="Placeholder"></div>
          <div class="field"><label class="label" for="ds-b">Galat</label><input class="input" id="ds-b" aria-invalid="true" value="12345"><p class="error-msg"><svg class="i i--sm" aria-hidden="true"><use href="#i-alert"/></svg>NIP harus 18 digit angka.</p></div>
          <label class="check"><input type="checkbox" checked> Kotak centang</label>
        </div>
        <div class="specimen specimen--night">
          <p class="specimen__label">Tile metrik (mockup gelap)</p>
          <div class="tile"><p class="tile__label">Total transaksi</p><p class="tile__value">12.480</p><p class="tile__meta"><span class="delta delta--up"><svg class="i" aria-hidden="true"><use href="#i-trend-up"/></svg>+4,2%</span><span>vs periode lalu</span></p></div>
          <div class="filter-row" role="group" aria-label="Contoh filter"><button type="button" aria-pressed="true">Tahun ini</button><button type="button" aria-pressed="false">12 bln</button><button type="button" aria-pressed="false">30 hari</button></div>
        </div>
      </div>

      <div class="specimen" style="margin-top:16px">
        <p class="specimen__label">Akordeon</p>
        <div class="accordion">
          <details class="acc"><summary>Pertanyaan 16px tebal, tanda + di kanan.<span class="acc__plus" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span></summary><div class="acc__body"><div><p>Jawaban abu-abu, maksimal 64 karakter per baris.</p></div></div></details>
        </div>
      </div>

      <div class="specimen-grid" style="margin-top:16px">
        <div class="specimen specimen--paper center">
          <p class="specimen__label">Pil notch</p>
          <div class="notch" style="margin:0 auto"><div class="notch__item"><span class="live-dot notch__dot" aria-hidden="true"></span><span><small>Loket kantor</small><strong>Buka · s.d. 15.00</strong></span></div><span class="notch__sep" aria-hidden="true"></span><div class="notch__item"><svg class="i" aria-hidden="true"><use href="#i-truck"/></svg><span><small>Samsat Keliling</small><strong>2 titik</strong></span></div></div>
        </div>
        <div class="specimen specimen--paper">
          <p class="specimen__label">Baris keterangan media</p>
          <div class="caption-row" style="margin-top:0"><p>Teks singkat di kiri.</p><p>Meta lebih kecil di kanan</p></div>
          <p class="trust"><svg class="i" aria-hidden="true"><use href="#i-lock"/></svg>Mikrokopi kepercayaan dengan ikon gembok.</p>
          <p class="proto-note">Penanda data contoh (wajib dihapus saat terbit).</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Pola halaman -->
  <section class="ds-section" id="pola">
    <div class="container">
      <div class="ds-head"><div><p class="eyebrow">07 · Pola halaman</p><h2 class="h2" style="margin-top:16px">Ritme bergantian. <span class="tone">Tengah, lalu terbelah.</span></h2></div><p class="body">Pernyataan terpusat (hero, integritas, FAQ, kanal) bergantian dengan seksi editorial terbelah 40/60.</p></div>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th scope="col">Pola referensi</th><th scope="col">Adaptasi PINTU</th><th scope="col">Halaman</th></tr></thead>
          <tbody>
            <tr><td>Navbar pil mengambang</td><td>Logo ringkas PINTU, 5 menu, ikon Login Pegawai, CTA “Cek Persyaratan”; lebar mengikuti isi</td><td>Semua</td></tr>
            <tr><td>Hero maskot + 2 baris headline</td><td>Lambang Provinsi NTT di tengah, headline dua nada, mikrokopi “tanpa perantara”</td><td>Beranda</td></tr>
            <tr><td>Media produk besar + caption</td><td>Papan layanan hari ini: antrean, Samsat Keliling, status loket langsung</td><td>Beranda</td></tr>
            <tr><td>Tab bernomor + kartu tangkapan layar</td><td>Layanan utama dengan checklist berkas interaktif</td><td>Beranda</td></tr>
            <tr><td>Dasbor gelap + daftar kategori</td><td>Transparansi kinerja layanan dengan rentang waktu</td><td>Beranda</td></tr>
            <tr><td>Peta integrasi + pil notch</td><td>Kanal layanan: kantor, keliling, digital, informasi, pengaduan</td><td>Beranda</td></tr>
            <tr><td>Kanvas bento</td><td>Cek biaya pajak: nomor polisi, nomor rangka, rincian PKB</td><td>Beranda, Layanan, Pegawai</td></tr>
            <tr><td>Pernyataan privasi</td><td>Pernyataan integritas anti-pungli</td><td>Beranda</td></tr>
            <tr><td>Kartu harga + hitung mundur</td><td>Biaya cek fisik Rp0 + hitung mundur jam loket</td><td>Beranda, Jadwal</td></tr>
            <tr><td>Penutup jenaka</td><td>“Map apa saja boleh.” dengan kontrol “Cek lagi”</td><td>Beranda</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- Gerak -->
  <section class="ds-section" id="gerak">
    <div class="container split">
      <div><p class="eyebrow">08 · Gerak</p><h2 class="h2" style="margin-top:16px">Tenang. <span class="tone">Hanya bila berguna.</span></h2><p class="body" style="margin-top:16px">Tidak ada paralaks atau animasi dekoratif. Semua gerak dimatikan bila pengguna memilih <code class="ds-code">prefers-reduced-motion</code>.</p></div>
      <div class="table-wrap"><table class="table">
        <thead><tr><th scope="col">Token</th><th scope="col">Nilai</th><th scope="col">Dipakai untuk</th></tr></thead>
        <tbody>
          <tr><td class="mono">--dur-1</td><td>160ms</td><td>Hover warna, tombol</td></tr>
          <tr><td class="mono">--dur-2</td><td>240ms</td><td>Dropdown, akordeon, sakelar</td></tr>
          <tr><td class="mono">--dur-3</td><td>600ms</td><td>Fade-up saat scroll, garis bawah tab</td></tr>
          <tr><td class="mono">--ease</td><td>cubic-bezier(.2,.7,.2,1)</td><td>Semua transisi</td></tr>
        </tbody>
      </table></div>
    </div>
  </section>

  <!-- Aksesibilitas -->
  <section class="ds-section" id="aksesibilitas">
    <div class="container">
      <div class="ds-head"><div><p class="eyebrow">09 · Aksesibilitas &amp; larangan</p><h2 class="h2" style="margin-top:16px">Bisa dibaca semua orang. <span class="tone">Di layar apa pun.</span></h2></div><p class="body">Target WCAG 2.2 AA. Teks pendukung memakai <code class="ds-code">--text-2</code>, bukan abu-abu referensi, agar lolos kontras 4,5:1.</p></div>
      <div class="do-dont">
        <div class="is-do"><h3><svg class="i" aria-hidden="true"><use href="#i-check-circle"/></svg>Lakukan</h3><ul><li>Gunakan bahasa Indonesia baku yang singkat; satu kalimat, satu gagasan.</li><li>Sertakan ikon + label pada setiap status.</li><li>Pastikan semua kontrol bisa dipakai dengan papan ketik dan terlihat fokusnya.</li><li>Cantumkan tanggal pemutakhiran dan sumber informasi.</li><li>Uji di lebar 360px tanpa gulir horizontal.</li></ul></div>
        <div class="is-dont"><h3><svg class="i" aria-hidden="true"><use href="#i-x"/></svg>Jangan</h3><ul><li>Memakai biru untuk latar atau dekorasi.</li><li>Menaruh blok gelap besar di chrome halaman di luar mockup.</li><li>Memakai abu-abu <code class="ds-code">--gray</code> untuk teks di bawah 24px.</li><li>Mengubah atau menempelkan efek pada logo PINTU dan lambang daerah.</li><li>Menerbitkan data contoh tanpa verifikasi petugas.</li></ul></div>
      </div>
    </div>
  </section>
</main>

<!-- @footer -->
<footer class="footer">
  <div class="container">
    <div class="footer__info">
      <div>
        <a class="footer__brand" href="index.html">
          <img class="footer__logo" src="assets/img/pintu-b1/ringkas-utama.svg" alt="PINTU, Portal Informasi dan Pelayanan UPTD Pendapatan Daerah Wilayah Kota Kupang" width="388" height="100">
        </a>
        <p class="micro muted" style="margin-top:16px;max-width:34ch" data-situs-deskripsi>Unit Pelaksana Teknis Daerah pada Badan Pendapatan dan Aset Daerah Provinsi Nusa Tenggara Timur. Kantor bersama Samsat Kota Kupang.</p>
      </div>
      <div>
        <h3>Alamat</h3>
        <p data-kontak-alamat>Memuat alamat…</p>
      </div>
      <div>
        <h3>Jam loket</h3>
        <ul role="list" data-jam-ringkas>
          <li><a href="jadwal.html">Lihat jam loket</a></li>
        </ul>
      </div>
      <div>
        <h3>Hubungi</h3>
        <ul role="list" data-kontak-hubungi>
          <li><a href="kontak.html#pengaduan">Kanal pengaduan</a></li>
        </ul>
      </div>
    </div>

    <div class="footer__nav">
      <ul class="footer__links" role="list">
        <li><a href="profil.html">Profil</a></li>
        <li><a href="layanan.html">Layanan</a></li>
        <li><a href="jadwal.html">Jadwal</a></li>
        <li><a href="informasi.html">Informasi</a></li>
        <li><a href="kontak.html">Kontak &amp; Pengaduan</a></li>
      </ul>
      <a class="footer__top" href="#top">Kembali ke atas <svg class="i i--sm" aria-hidden="true"><use href="#i-arrow-up"/></svg></a>
    </div>

    <div class="footer__bottom">
      <p data-situs-hak-cipta>© 2026 UPTD Pendapatan Daerah Wilayah Kota Kupang · BPAD Provinsi NTT</p>
      <ul role="list">
        <li><a href="login.html">Login Pegawai</a></li>
        <li><a href="kebijakan-privasi.html">Kebijakan Privasi</a></li>
        <li><a href="syarat-ketentuan.html">Syarat &amp; Ketentuan</a></li>
        <li><a href="design-system.html">Design System</a></li>
      </ul>
    </div>
    <p class="footer__dev" lang="en">Development by <a href="https://elwinlabs.dev" target="_blank" rel="noopener"><img class="footer__dev-logo" src="assets/img/elwinlabs/wordmark-latar-terang.svg" alt="ELWINLABS" width="95" height="10"></a></p>
  </div>
</footer>
<div class="toast" role="status" aria-live="polite" id="toast"></div>
<!-- /@footer -->
<script src="assets/vendor/lenis-1.3.27/lenis.min.js" defer></script>
<script src="assets/js/main.js" defer></script>
</body>
</html>
