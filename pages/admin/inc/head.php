<?php if (!defined('HyperFlow')) {
  exit();
} ?>
<!DOCTYPE html>
<html lang="ru" data-bs-theme="light">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Панель управления — HyperFlow CMS</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Фирменные стили админ-панели HyperFlow (единый стиль с сайтом) */
    :root {
      --hf-pink: #f2277e;
      --hf-purple: #7c4dff;
      --hf-gradient: linear-gradient(135deg, #f2277e 0%, #7c4dff 100%);
      --hf-surface: #ffffff;
      --hf-bg: #f6f7fb;
      --hf-border: rgba(15, 23, 42, 0.08);
    }

    [data-bs-theme="dark"] {
      --hf-surface: #1b1f27;
      --hf-bg: #11141a;
      --hf-border: rgba(255, 255, 255, 0.08);
    }

    body {
      background-color: var(--hf-bg);
      min-height: 100vh;
      transition: background-color 0.25s ease, color 0.25s ease;
    }

    .hf-brand-pink { color: var(--hf-pink); }
    .hf-brand-purple { color: var(--hf-purple); }

    .btn-hf {
      background: var(--hf-gradient);
      border: none;
      color: #fff;
      transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .btn-hf:hover,
    .btn-hf:focus {
      color: #fff;
      opacity: 0.92;
      transform: translateY(-1px);
    }

    .hf-sidebar {
      background: var(--hf-surface);
      border-right: 1px solid var(--hf-border);
      min-height: 100vh;
    }

    .hf-sidebar .nav-link {
      color: var(--bs-body-color);
      border-radius: 0.75rem;
      padding: 0.65rem 0.95rem;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 0.65rem;
      transition: background-color 0.15s ease, color 0.15s ease;
    }

    .hf-sidebar .nav-link i {
      width: 18px;
      text-align: center;
      opacity: 0.8;
    }

    .hf-sidebar .nav-link:hover {
      background: rgba(124, 77, 255, 0.09);
      color: var(--hf-purple);
    }

    .hf-sidebar .nav-link.active {
      background: var(--hf-gradient);
      color: #fff;
    }

    .hf-sidebar .nav-link.active i {
      opacity: 1;
    }

    .hf-topbar {
      background: var(--hf-surface);
      border-bottom: 1px solid var(--hf-border);
    }

    .hf-footer {
      background: var(--hf-surface);
      border-top: 1px solid var(--hf-border);
    }

    .card {
      background: var(--hf-surface);
      border: 1px solid var(--hf-border);
      border-radius: 1rem;
    }

    .card-header {
      background: transparent;
      border-bottom: 1px solid var(--hf-border);
      font-weight: 600;
    }

    .table th,
    .table td {
      text-align: center;
      vertical-align: middle;
    }

    .table td form {
      margin: 0;
      padding: 0;
      display: inline-flex;
    }

    .form-control[type="file"] {
      display: block !important;
    }
  </style>
</head>

<body>
  <div class="container-fluid p-0">
    <div class="row g-0">
