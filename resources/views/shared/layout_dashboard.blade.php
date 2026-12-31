<!doctype html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Dashboard') | MBOOK Admin</title>

    <!-- Theme Init -->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;
        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }
        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {}
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#0b1026" />
    <meta name="title" content="MBOOK Admin | Online Bookstore Management" />
    <meta name="description" content="MBOOK Online Bookstore Management System — manage books, categories, slideshow banners, and customer accounts." />
    <link rel="preload" href="{{ asset('assets/dashboard/css/adminlte.css') }}" as="style" />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="{{ asset('assets/dashboard/css/adminlte.css') }}" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
      integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
      crossorigin="anonymous"
    />

    <style>
      .app-sidebar[data-bs-theme='dark'] {
        --bs-body-bg: #0b1026;
        --lte-sidebar-bg: #0b1026;
        background-color: #0b1026 !important;
      }
      .app-sidebar .sidebar-brand {
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      }
      .app-sidebar .brand-link {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        text-decoration: none;
      }
      .app-sidebar .brand-logo-wrap {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #fff;
        padding: 3px;
        flex: 0 0 auto;
      }
      .app-sidebar .brand-logo-wrap img {
        width: 100%;
        height: 100%;
        object-fit: contain;
      }
      .app-sidebar .nav-link.active {
        background: linear-gradient(135deg, #2f4be0, #4f6bff) !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(47, 75, 224, 0.35);
      }
      .app-header .nav-link {
        font-weight: 500;
      }
      .admin-avatar-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2f4be0, #0d9488);
        color: #fff;
        font-size: 0.85rem;
        font-weight: 700;
      }
    </style>
    @stack('styles')
  </head>

  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body border-bottom">
        <div class="container-fluid">
          <ul class="navbar-nav align-items-center">
            <li class="nav-item">
              <a
                class="nav-link"
                data-lte-toggle="sidebar"
                href="#"
                role="button"
                aria-label="Toggle sidebar"
              >
                <i class="bi bi-list fs-5"></i>
              </a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="{{ route('book') }}" class="nav-link" target="_blank" rel="noopener">
                <i class="bi bi-shop me-1" aria-hidden="true"></i>
                Storefront
              </a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="{{ route('products') }}" class="nav-link {{ request()->routeIs('products', 'product.*') ? 'text-primary fw-semibold' : '' }}">
                <i class="bi bi-book me-1" aria-hidden="true"></i>
                Books
              </a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="{{ route('category') }}" class="nav-link {{ request()->routeIs('category*') ? 'text-primary fw-semibold' : '' }}">
                <i class="bi bi-tags me-1" aria-hidden="true"></i>
                Categories
              </a>
            </li>
          </ul>

          <!-- Working Inventory Search -->
          <form
            class="navbar-search d-none d-md-block ms-3"
            role="search"
            action="{{ route('products') }}"
            method="GET"
          >
            <label for="navbar-search-input" class="visually-hidden">Search inventory</label>
            <div class="input-group input-group-sm">
              <input
                type="search"
                id="navbar-search-input"
                name="q"
                value="{{ request('q') }}"
                class="form-control"
                placeholder="Search books, author, ISBN..."
                autocomplete="off"
                style="min-width: 240px;"
              />
              <button class="btn btn-outline-secondary" type="submit" aria-label="Search books">
                <i class="bi bi-search" aria-hidden="true"></i>
              </button>
            </div>
          </form>

          <ul class="navbar-nav ms-auto align-items-center">
            <!-- Mobile search shortcut -->
            <li class="nav-item d-md-none">
              <a class="nav-link" href="{{ route('products') }}" aria-label="Search books">
                <i class="bi bi-search" aria-hidden="true"></i>
              </a>
            </li>

            <!-- Live Low-Stock Alerts -->
            <li class="nav-item dropdown">
              <a
                class="nav-link"
                data-bs-toggle="dropdown"
                href="#"
                aria-label="Low stock alerts: {{ $navLowStockCount ?? 0 }}"
              >
                <i class="bi bi-bell-fill"></i>
                @if (($navLowStockCount ?? 0) > 0)
                  <span class="navbar-badge badge text-bg-danger">{{ $navLowStockCount }}</span>
                @endif
              </a>
              <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end shadow">
                <span class="dropdown-item dropdown-header fw-semibold">
                  {{ ($navLowStockCount ?? 0) > 0 ? "{$navLowStockCount} Low / Out-of-Stock Alert(s)" : 'Inventory Looks Healthy' }}
                </span>
                <div class="dropdown-divider"></div>
                @forelse ($navLowStockBooks ?? [] as $alertBook)
                  <a href="{{ route('product.edit', $alertBook) }}" class="dropdown-item d-flex align-items-center justify-content-between gap-2">
                    <div class="text-truncate" style="max-width: 200px;">
                      <i class="bi bi-exclamation-triangle-fill {{ $alertBook->qty <= 0 ? 'text-danger' : 'text-warning' }} me-2"></i>
                      <span>{{ $alertBook->proname }}</span>
                    </div>
                    <span class="badge {{ $alertBook->qty <= 0 ? 'text-bg-danger' : 'text-bg-warning' }}">
                      {{ $alertBook->qty <= 0 ? 'Out' : "{$alertBook->qty} left" }}
                    </span>
                  </a>
                @empty
                  <span class="dropdown-item text-secondary small">All books have more than 5 copies in stock.</span>
                @endforelse
                <div class="dropdown-divider"></div>
                <a href="{{ route('products') }}" class="dropdown-item dropdown-footer text-primary fw-semibold">
                  Manage Book Inventory
                </a>
              </div>
            </li>

            <!-- Fullscreen Toggle -->
            <li class="nav-item">
              <a
                class="nav-link"
                href="#"
                data-lte-toggle="fullscreen"
                aria-label="Toggle fullscreen"
              >
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
              </a>
            </li>

            <!-- Color Mode Toggle -->
            <li class="nav-item dropdown">
              <a
                class="nav-link"
                href="#"
                id="bd-theme"
                aria-label="Toggle color scheme"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
                <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
                <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme" style="--bs-dropdown-min-width: 8rem">
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light">
                    <i class="bi bi-sun-fill me-2"></i> Light
                  </button>
                </li>
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark">
                    <i class="bi bi-moon-fill me-2"></i> Dark
                  </button>
                </li>
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="auto">
                    <i class="bi bi-circle-half me-2"></i> Auto
                  </button>
                </li>
              </ul>
            </li>

            <!-- Real Authenticated Admin User Menu -->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                <span class="admin-avatar-pill">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                <span class="d-none d-md-inline fw-semibold">{{ auth()->user()->name ?? 'Admin' }}</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end shadow">
                <li class="user-header text-white text-center py-3" style="background: linear-gradient(135deg, #0b1026, #2f4be0);">
                  <div class="admin-avatar-pill mx-auto mb-2" style="width: 52px; height: 52px; font-size: 1.25rem; border: 2px solid rgba(255,255,255,.45);">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                  </div>
                  <p class="mb-0 fw-bold">{{ auth()->user()->name ?? 'Admin' }}</p>
                  <small class="opacity-75 d-block">{{ auth()->user()->email ?? '' }}</small>
                  <span class="badge bg-light text-dark mt-2">Administrator</span>
                </li>
                <li class="user-footer d-flex justify-content-between align-items-center gap-2 p-2">
                  <a href="{{ route('users') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-people me-1"></i> Accounts
                  </a>
                  <form method="POST" action="{{ route('logout') }}" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                      <i class="bi bi-box-arrow-right me-1"></i> Sign out
                    </button>
                  </form>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>
      <!--end::Header-->

      <!--begin::Sidebar-->
      <aside class="app-sidebar shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="{{ route('dashboard') }}" class="brand-link">
            <span class="brand-logo-wrap">
              <img src="{{ asset('assets/book/images/mbook-logo.png') }}" alt="MBOOK" />
            </span>
            <span class="brand-text fw-bold text-white">MBOOK Admin</span>
          </a>
        </div>

        <div class="sidebar-search" role="search">
          <label for="sidebar-search-input" class="visually-hidden">Filter menu</label>
          <input
            type="search"
            id="sidebar-search-input"
            class="form-control form-control-sm"
            placeholder="Filter menu…"
            autocomplete="off"
            data-lte-toggle="sidebar-search"
            data-lte-target="#navigation"
          />
          <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
            No matching pages.
          </p>
        </div>

        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
              <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-speedometer2"></i>
                  <p>Dashboard</p>
                </a>
              </li>

              <li class="nav-header text-uppercase small opacity-75">Catalog</li>
              <li class="nav-item">
                <a href="{{ route('products') }}" class="nav-link {{ request()->routeIs('products', 'product.*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-book"></i>
                  <p>Books Inventory</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('category') }}" class="nav-link {{ request()->routeIs('category*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-tags"></i>
                  <p>Categories</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('slides.index') }}" class="nav-link {{ request()->routeIs('slides.*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-images"></i>
                  <p>Homepage Slides</p>
                </a>
              </li>

              <li class="nav-header text-uppercase small opacity-75">Administration</li>
              <li class="nav-item">
                <a href="{{ route('users') }}" class="nav-link {{ request()->routeIs('users') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-people"></i>
                  <p>User Accounts</p>
                </a>
              </li>
            </ul>

            <div class="p-3 mt-3 border-top border-secondary border-opacity-25">
              <a
                href="{{ route('book') }}"
                target="_blank"
                rel="noopener"
                class="btn btn-sm btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2"
              >
                <i class="bi bi-shop" aria-hidden="true"></i>
                Open Bookstore
              </a>
            </div>
          </nav>
        </div>
      </aside>
      <!--end::Sidebar-->

      @yield('content')

      <!--begin::Footer-->
      <footer class="app-footer small">
        <div class="float-end d-none d-sm-inline text-secondary">Developed by <strong>Prum Rathna</strong></div>
        <strong>Copyright &copy; {{ date('Y') }} MBOOK Online Bookstore Management.</strong> All rights reserved.
      </footer>
      <!--end::Footer-->
    </div>

    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <script src="{{ asset('assets/dashboard/js/adminlte.js') }}"></script>
    <script
      src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
      integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8="
      crossorigin="anonymous"
    ></script>

    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector('.sidebar-wrapper');
        if (sidebarWrapper && OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined && window.innerWidth > 992) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: 'os-theme-light',
              autoHide: 'leave',
              clickScroll: true,
            },
          });
        }
      });

      (() => {
        'use strict';
        const mode = () => document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
        globalThis.Apex ||= {};
        const apex = globalThis.Apex;
        apex.theme = { mode: mode() };
        apex.chart = Object.assign(apex.chart || {}, { background: 'transparent' });
        new MutationObserver(() => {
          const next = mode();
          apex.theme = { mode: next };
          for (const { chart } of (apex._chartInstances || [])) {
            chart.updateOptions({ theme: { mode: next } }, false, false);
          }
        }).observe(document.documentElement, {
          attributes: true,
          attributeFilter: ['data-bs-theme'],
        });
      })();
    </script>
    @stack('scripts')
  </body>
</html>
