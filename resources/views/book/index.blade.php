<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>MBOOK — Online Bookstore</title>
    <meta name="description" content="MBOOK — Curated online bookstore for quality books, fast discovery, and easy ordering.">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/book/images/icons/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/book/images/icons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/book/images/icons/favicon-16x16.png') }}">
    <link rel="shortcut icon" href="{{ asset('assets/book/images/icons/favicon.ico') }}">
    <meta name="theme-color" content="#0b1026">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/vendor/line-awesome/line-awesome/line-awesome/css/line-awesome.min.css') }}">
    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="{{ asset('assets/book/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/book/css/plugins/owl-carousel/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/book/css/plugins/magnific-popup/magnific-popup.css') }}">
    <!-- Main CSS File -->
    <link rel="stylesheet" href="{{ asset('assets/book/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/book/css/plugins/nouislider/nouislider.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/book/css/demos/demo-11.css') }}">
    <style>
        :root {
            --mbook-navy: #0b1026;
            --mbook-indigo: #2f4be0;
            --mbook-indigo-soft: #eef2ff;
            --mbook-teal: #0d9488;
            --mbook-ink: #1a1d26;
            --mbook-slate: #5c606c;
            --mbook-paper: #f6f4ef;
            --mbook-rule: #e6e3dc;
            --mbook-serif: 'Playfair Display', Georgia, 'Times New Roman', serif;
        }

        body {
            background: #fff;
            color: var(--mbook-ink);
        }

        /* Header & Bookstore Navbar */
        .header-7 .header-middle {
            border-bottom: 1px solid #e6eaf5;
            background: #fff;
        }

        .main-nav .menu > li > a {
            color: var(--mbook-navy);
            font-weight: 600;
            letter-spacing: .01em;
        }

        .main-nav .menu > li:hover > a,
        .main-nav .menu > li.active > a {
            color: var(--mbook-indigo) !important;
        }

        .main-nav .menu ul li a:hover {
            color: var(--mbook-indigo);
        }

        .menu-category-list {
            min-width: 24rem;
            max-height: 36rem;
            overflow-y: auto;
        }

        .menu-category-link {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            gap: 1.2rem;
        }

        .menu-cat-count {
            display: inline-flex;
            min-width: 2.2rem;
            height: 2rem;
            align-items: center;
            justify-content: center;
            padding: 0 .6rem;
            border-radius: 999px;
            background: var(--mbook-indigo-soft);
            color: var(--mbook-indigo);
            font-size: 1.1rem;
            font-weight: 700;
        }

        .book-auth-actions {
            display: flex;
            align-items: center;
            gap: .6rem;
            margin-right: 1.2rem;
        }

        .book-auth-actions .btn {
            padding: .75rem 1.4rem;
            border-radius: 999px;
            font-size: 1.25rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .book-auth-actions .btn-primary,
        .book-btn-navy {
            border-color: var(--mbook-navy) !important;
            background: var(--mbook-navy) !important;
            color: #fff !important;
        }

        .book-auth-actions .btn-primary:hover,
        .book-btn-navy:hover {
            border-color: var(--mbook-indigo) !important;
            background: var(--mbook-indigo) !important;
            color: #fff !important;
        }

        .book-auth-actions .btn-outline-primary-2 {
            border-color: var(--mbook-indigo) !important;
            color: var(--mbook-indigo) !important;
            background: transparent !important;
        }

        .book-auth-actions .btn-outline-primary-2:hover {
            background: var(--mbook-indigo) !important;
            color: #fff !important;
        }

        .header-search .search-toggle:hover,
        .header-search .search-toggle.active,
        .cart-dropdown:hover .dropdown-toggle,
        .cart-dropdown.show .dropdown-toggle {
            color: var(--mbook-indigo) !important;
        }

        .cart-dropdown .cart-count {
            background: var(--mbook-indigo) !important;
            transition: transform .2s ease;
        }

        @keyframes cartPop {
            0% { transform: scale(1); }
            45% { transform: scale(1.42); }
            100% { transform: scale(1); }
        }

        .cart-count.is-popping {
            animation: cartPop .38s cubic-bezier(.22, 1, .36, 1);
        }

        .book-cart-remove {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .2rem .55rem;
            border: 0;
            border-radius: 999px;
            background: transparent;
            color: #9ca3af;
            cursor: pointer;
            font-size: 1.2rem;
            line-height: 1;
        }

        .book-cart-remove:hover {
            background: #fee2e2;
            color: #b91c1c;
        }

        .book-cart-clear {
            padding: .75rem 1.2rem;
            border: 1px solid #d5dcf5;
            border-radius: 999px;
            background: #fff;
            color: var(--mbook-slate);
            font-size: 1.2rem;
            font-weight: 600;
            cursor: pointer;
        }

        .book-cart-clear:hover {
            border-color: #ef4444;
            color: #b91c1c;
        }

        .book-cart-empty {
            margin: 0;
            padding: 1.5rem;
            color: var(--mbook-slate);
            text-align: center;
        }

        /* Hero Slider */
        .intro-slider-container,
        .intro-slide {
            height: clamp(290px, 31vw, 450px);
        }

        .intro-slide {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #0b1026 0%, #1c2d6e 58%, #2f4be0 100%);
            background-image: none !important;
        }

        .intro-slide-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            transition: transform 6s ease-out;
        }

        .owl-item.active .intro-slide-image {
            transform: scale(1.03);
        }

        .intro-slide::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(11, 16, 38, .72) 0%, rgba(11, 16, 38, .35) 55%, rgba(11, 16, 38, .12) 100%);
            pointer-events: none;
        }

        .intro-slide .intro-content {
            position: relative;
            z-index: 2;
        }

        .intro-slide .intro-subtitle {
            color: #93c5fd !important;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .intro-slide .intro-title {
            font-family: var(--mbook-serif);
            color: #fff;
            text-shadow: 0 .4rem 1.8rem rgba(0, 0, 0, .28);
        }

        .intro-slide .btn-outline-primary-2 {
            border-color: #fff;
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
            color: #fff;
            backdrop-filter: blur(6px);
        }

        .intro-slide .btn-outline-primary-2:hover {
            border-color: #fff;
            background: #fff;
            color: var(--mbook-navy);
        }

        /* Editorial Bookstore Filter Bar (Restored Isotope + Slide Drawer) */
        .bookstore-catalog {
            padding-top: 2.8rem;
            padding-bottom: 4.5rem;
        }

        .toolbox-filter {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1.6rem 2.4rem;
            padding: 1.6rem 0 1.4rem;
            margin-bottom: 2.6rem;
            border-top: 1px solid var(--mbook-rule);
            border-bottom: 1px solid var(--mbook-rule);
        }

        .toolbox-filter .toolbox-left {
            display: flex;
            align-items: center;
            gap: 2.4rem;
            flex-wrap: wrap;
        }

        .toolbox-filter .filter-toggler {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: .7rem;
            color: var(--mbook-ink);
            font-size: 1.3rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            text-decoration: none;
            transition: color .2s ease;
        }

        .toolbox-filter .filter-toggler:hover,
        .toolbox-filter .filter-toggler.active {
            color: var(--mbook-indigo);
        }

        .toolbox-filter .filter-toggler::before {
            transition: transform .3s cubic-bezier(.22, 1, .36, 1);
        }

        .editorial-search-form {
            position: relative;
            display: inline-flex;
            align-items: center;
            border-bottom: 1px solid #cfcac0;
            transition: border-color .25s ease;
        }

        .editorial-search-form:focus-within {
            border-color: var(--mbook-navy);
        }

        .editorial-search-input {
            width: 21rem;
            padding: .45rem .6rem .45rem 0;
            border: 0;
            background: transparent;
            color: var(--mbook-ink);
            font-size: 1.35rem;
            outline: none;
        }

        .editorial-search-input::placeholder {
            color: #938e83;
            font-style: italic;
        }

        .editorial-search-btn {
            padding: .3rem .2rem .3rem .6rem;
            border: 0;
            background: transparent;
            color: var(--mbook-slate);
            font-size: 1.55rem;
            line-height: 1;
            cursor: pointer;
            transition: color .2s ease, transform .2s ease;
        }

        .editorial-search-btn:hover {
            color: var(--mbook-navy);
            transform: scale(1.1);
        }

        /* Animated Editorial Underline Category Tabs */
        .toolbox-filter .nav-filter {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .4rem 2.2rem;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .toolbox-filter .nav-filter li {
            margin: 0;
        }

        .toolbox-filter .nav-filter a {
            position: relative;
            display: inline-flex;
            align-items: baseline;
            gap: .35rem;
            padding: .45rem 0;
            border: 0;
            background: transparent;
            color: var(--mbook-slate);
            font-size: 1.38rem;
            font-weight: 500;
            letter-spacing: .01em;
            text-decoration: none;
            transition: color .22s ease;
        }

        .toolbox-filter .nav-filter a::after {
            content: "";
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            height: 2px;
            background: var(--mbook-navy);
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform .32s cubic-bezier(.22, 1, .36, 1);
        }

        .toolbox-filter .nav-filter a:hover,
        .toolbox-filter .nav-filter li.active a {
            color: var(--mbook-navy);
        }

        .toolbox-filter .nav-filter li.active a {
            font-weight: 700;
        }

        .toolbox-filter .nav-filter a:hover::after,
        .toolbox-filter .nav-filter li.active a::after {
            transform: scaleX(1);
        }

        .tab-count {
            color: #969084;
            font-size: 1.08rem;
            font-weight: 400;
            vertical-align: super;
        }

        .toolbox-filter .nav-filter li.active a .tab-count {
            color: var(--mbook-indigo);
            font-weight: 600;
        }

        /* Active Filter Info Row */
        .editorial-filter-note {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            margin: -1.4rem 0 2.4rem;
            color: var(--mbook-slate);
            font-size: 1.32rem;
            font-style: italic;
        }

        .editorial-filter-note a {
            color: var(--mbook-indigo);
            font-style: normal;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        /* Slide-down Filter Drawer (powered by demo-11.js) */
        .widget-filter-area {
            display: none;
            margin: -.8rem 0 3.2rem;
            padding: 2.6rem 2.8rem 2.2rem;
            border: 1px solid var(--mbook-rule);
            border-radius: 4px;
            background: #fbfaf7;
        }

        .widget-filter-area .widget-filter-clear {
            float: right;
            color: var(--mbook-indigo);
            font-size: 1.25rem;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .widget-filter-area .widget-title {
            margin-bottom: 1.4rem;
            color: var(--mbook-ink);
            font-family: var(--mbook-serif);
            font-size: 1.65rem;
            font-weight: 600;
        }

        .widget-filter-area .custom-control-label {
            color: var(--mbook-slate);
            font-size: 1.35rem;
            cursor: pointer;
        }

        .widget-filter-area .item-count {
            color: #938e83;
            font-size: 1.2rem;
        }

        .widget-filter-area .noUi-connect {
            background: var(--mbook-indigo);
        }

        .widget-filter-area .noUi-handle {
            border-color: var(--mbook-indigo);
        }

        /* Isotope Grid + Editorial Book Cards with Realistic 3D Hardcover Hover */
        .products-container {
            margin-left: -1.3rem;
            margin-right: -1.3rem;
            min-height: 24rem;
        }

        .products-container .product-item {
            padding-left: 1.3rem;
            padding-right: 1.3rem;
            margin-bottom: 3.6rem;
        }

        .editorial-book-card {
            display: flex;
            flex-direction: column;
            height: 100%;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity .55s cubic-bezier(.22, 1, .36, 1), transform .55s cubic-bezier(.22, 1, .36, 1);
        }

        .editorial-book-card.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .book-stage {
            position: relative;
            display: flex;
            aspect-ratio: 3 / 4;
            align-items: center;
            justify-content: center;
            padding: 2.2rem 2rem 2.4rem;
            background: var(--mbook-paper);
            overflow: hidden;
            perspective: 950px;
            transition: background-color .35s ease;
        }

        .editorial-book-card:hover .book-stage {
            background: #efece4;
        }

        .book-cover-link {
            position: relative;
            display: flex;
            width: 82%;
            height: 92%;
            align-items: center;
            justify-content: center;
            transform-style: preserve-3d;
            transform: translateY(0) rotateY(0deg) rotateZ(0deg);
            transition: transform .5s cubic-bezier(.22, 1, .36, 1), box-shadow .5s cubic-bezier(.22, 1, .36, 1);
            box-shadow:
                -4px 8px 18px rgba(11, 16, 38, .14),
                -1px 2px 4px rgba(11, 16, 38, .12);
            border-radius: 2px 4px 4px 2px;
            overflow: hidden;
            background: #fff;
        }

        /* Realistic book spine crease & page sheen */
        .book-cover-link::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 14px;
            z-index: 2;
            pointer-events: none;
            background: linear-gradient(
                90deg,
                rgba(0, 0, 0, .22) 0%,
                rgba(255, 255, 255, .28) 28%,
                rgba(0, 0, 0, .08) 52%,
                rgba(255, 255, 255, 0) 100%
            );
        }

        .book-cover-link::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 3;
            pointer-events: none;
            background: linear-gradient(115deg, rgba(255, 255, 255, .24) 0%, rgba(255, 255, 255, 0) 42%);
            opacity: 0;
            transition: opacity .45s ease;
        }

        .editorial-book-card:hover .book-cover-link {
            transform: translateY(-8px) rotateY(-9deg) rotateZ(-.6deg);
            box-shadow:
                10px 22px 32px rgba(11, 16, 38, .22),
                2px 6px 10px rgba(11, 16, 38, .14);
        }

        .editorial-book-card:hover .book-cover-link::after {
            opacity: 1;
        }

        .book-cover-img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-corner-flag {
            position: absolute;
            top: 1.1rem;
            left: 1.1rem;
            z-index: 4;
            padding: .25rem .75rem;
            font-size: 1.05rem;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            border-radius: 2px;
        }

        .book-corner-flag.out-stock {
            background: #1f2433;
            color: #fff;
        }

        .book-corner-flag.low-stock {
            background: #fff;
            color: #9a3412;
            border: 1px solid #fed7aa;
        }

        /* Slide-up quick add action inside book stage */
        .book-quick-bar {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            z-index: 5;
            display: grid;
            grid-template-columns: 1fr auto;
            transform: translateY(100%);
            opacity: 0;
            transition: transform .36s cubic-bezier(.22, 1, .36, 1), opacity .3s ease;
        }

        .editorial-book-card:hover .book-quick-bar,
        .editorial-book-card:focus-within .book-quick-bar {
            transform: translateY(0);
            opacity: 1;
        }

        .book-add-to-cart {
            height: 4.1rem;
            padding: 0 1.4rem;
            border: 0;
            background: var(--mbook-navy);
            color: #fff;
            font-size: 1.2rem;
            font-weight: 600;
            letter-spacing: .07em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s ease;
        }

        .book-add-to-cart:hover:not(:disabled) {
            background: var(--mbook-indigo);
        }

        .book-add-to-cart:disabled {
            background: #6b7280;
            color: #f3f4f6;
            cursor: not-allowed;
        }

        .book-quick-view {
            display: inline-flex;
            height: 4.1rem;
            align-items: center;
            justify-content: center;
            padding: 0 1.35rem;
            border-left: 1px solid rgba(255, 255, 255, .18);
            background: #141a35;
            color: #fff;
            font-size: 1.2rem;
            font-weight: 500;
            text-decoration: none;
            transition: background .2s ease;
        }

        .book-quick-view:hover {
            background: var(--mbook-indigo);
            color: #fff;
            text-decoration: none;
        }

        .editorial-book-meta {
            display: flex;
            flex: 1 1 auto;
            flex-direction: column;
            padding: 1.35rem .2rem 0;
        }

        .editorial-book-cat {
            margin-bottom: .35rem;
            color: #8b8579;
            font-size: 1.12rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            font-weight: 600;
        }

        .editorial-book-title {
            margin: 0 0 .25rem;
            font-family: var(--mbook-serif);
            font-size: 1.7rem;
            font-weight: 600;
            line-height: 1.3;
            color: var(--mbook-ink);
        }

        .editorial-book-title a {
            color: inherit;
            text-decoration: none;
            transition: color .2s ease;
        }

        .editorial-book-title a:hover {
            color: var(--mbook-indigo);
        }

        .editorial-book-author {
            margin: 0 0 .65rem;
            color: var(--mbook-slate);
            font-size: 1.32rem;
            font-style: italic;
        }

        .editorial-book-bottom {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: .8rem;
            margin-top: auto;
            padding-top: .5rem;
            border-top: 1px solid #f0ede7;
        }

        .editorial-book-price {
            color: var(--mbook-ink);
            font-size: 1.55rem;
            font-weight: 700;
        }

        .editorial-stock-text {
            color: #0f766e;
            font-size: 1.15rem;
            font-weight: 500;
        }

        .editorial-stock-text.is-low {
            color: #b45309;
        }

        .editorial-stock-text.is-out {
            color: #b91c1c;
        }

        .book-cart-feedback {
            display: block;
            min-height: 1.6rem;
            margin-top: .35rem;
            color: var(--mbook-teal);
            font-size: 1.15rem;
            font-weight: 600;
        }

        .book-cart-feedback.is-error {
            color: #b91c1c;
        }

        .book-empty-state {
            padding: 5.5rem 2rem;
            margin-bottom: 4.5rem;
            border-top: 1px solid var(--mbook-rule);
            border-bottom: 1px solid var(--mbook-rule);
            text-align: center;
        }

        .book-empty-state h3 {
            margin-bottom: .6rem;
            font-family: var(--mbook-serif);
            color: var(--mbook-navy);
            font-size: 2.3rem;
        }

        .book-empty-state p {
            margin-bottom: 1.8rem;
            color: var(--mbook-slate);
            font-size: 1.45rem;
        }

        /* Footer */
        .book-footer .footer-newsletter {
            padding: 6rem 0 6.5rem;
            color: #4f5875;
            background: linear-gradient(135deg, #f2f4ff 0%, #e7ecff 55%, #edf0ff 100%);
            border-top: 1px solid #dfe5fa;
            text-align: center;
        }

        .book-footer .footer-newsletter .newsletter-icon {
            display: inline-grid;
            width: 5.4rem;
            height: 5.4rem;
            place-items: center;
            margin-bottom: 1.4rem;
            border-radius: 50%;
            color: #2f4be0;
            background: #fff;
            box-shadow: 0 .8rem 2.2rem rgba(47, 75, 224, .12);
            font-size: 2.6rem;
        }

        .book-footer .footer-newsletter .title {
            margin-bottom: .4rem;
            font-family: var(--mbook-serif);
            color: #0f1324;
            font-size: 2.6rem;
            font-weight: 600;
        }

        .book-footer .footer-newsletter .title-desc {
            margin: .2rem 0 2.6rem;
            color: #5a6380;
            font-size: 1.45rem;
        }

        .book-footer .newsletter-form {
            display: flex;
            max-width: 54rem;
            margin: 0 auto;
            gap: .8rem;
            align-items: center;
        }

        .book-footer .newsletter-form .form-control {
            min-width: 0;
            height: 4.8rem;
            padding: 0 2.2rem;
            border: 1px solid #d5dcf5;
            border-radius: 999px;
            color: #0f1324;
            background: #fff;
            font-size: 1.4rem;
        }

        .book-footer .newsletter-form .btn {
            flex: 0 0 auto;
            height: 4.8rem;
            padding: 0 2.6rem;
            border: 0;
            border-radius: 999px;
            background: #0b1026;
            color: #fff;
            font-size: 1.25rem;
            font-weight: 600;
            letter-spacing: .06em;
            transition: background .18s ease, transform .18s ease;
        }

        .book-footer .newsletter-form .btn:hover {
            background: #2f4be0;
            color: #fff;
            transform: translateY(-1px);
        }

        .book-footer .footer-middle {
            padding: 5.5rem 0 3.2rem;
            background: #fff;
            border-top: 1px solid #e6eaf5;
            color: #5a6380;
        }

        .book-footer .footer-logo img {
            width: auto;
            height: 7.4rem;
            object-fit: contain;
        }

        .book-footer .widget-title {
            color: #0f1324;
            font-weight: 700;
        }

        .book-footer .widget-list a {
            color: #5a6380;
            transition: color .15s ease;
        }

        .book-footer .widget-list a:hover {
            color: #2f4be0;
        }

        .book-footer .widget-about p {
            max-width: none;
            color: #5a6380;
        }

        .book-footer .widget-about p a {
            color: #2f4be0;
            font-weight: 500;
        }

        .book-footer .widget-about-info {
            display: flex;
            gap: 2.5rem;
        }

        .book-footer .footer-contact,
        .book-footer .footer-payment {
            flex: 1 1 0;
            min-width: 0;
        }

        .book-footer .widget-about-title {
            color: #0f1324;
            font-weight: 600;
        }

        .book-footer .footer-contact > a {
            color: #2f4be0;
            font-weight: 600;
        }

        .book-footer .footer-payments {
            display: block;
            width: 27rem;
            max-width: 100%;
            height: auto;
        }

        .book-footer .footer-bottom {
            background: #0b1026;
            color: #c8d0eb;
        }

        .book-footer .footer-bottom .container {
            border-top: 0;
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        .book-footer .footer-bottom .footer-copyright,
        .book-footer .footer-bottom .footer-copyright strong {
            color: #f1f4ff;
        }

        .book-footer .footer-bottom .footer-menu a {
            color: #b7c2e6;
        }

        .book-footer .footer-bottom .footer-menu a:hover {
            color: #fff;
        }

        .book-footer .footer-bottom .social-media-label {
            margin-right: .8rem;
            color: #b7c2e6;
        }

        .book-footer .footer-bottom .social-icon {
            color: #d6dcf5;
        }

        .book-footer .footer-bottom .social-icon:hover {
            color: #7c90ff;
        }

        @media (max-width: 991.98px) {
            .book-quick-bar {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @media (max-width: 767.98px) {
            .toolbox-filter {
                gap: 1.2rem;
            }

            .editorial-search-input {
                width: 17rem;
            }

            .products-container .product-item {
                margin-bottom: 2.6rem;
            }

            .book-footer .footer-newsletter {
                padding: 4rem 0 5rem;
            }

            .book-footer .footer-links-column {
                margin-top: 2.5rem;
            }

            .book-footer .widget-about-info {
                flex-direction: column;
                gap: 1.5rem;
            }
        }

        @media (max-width: 575.98px) {
            .intro-slider-container,
            .intro-slide {
                height: 270px;
            }

            .book-stage {
                padding: 1.4rem 1.2rem 1.6rem;
            }

            .book-quick-view {
                display: none;
            }

            .book-quick-bar {
                grid-template-columns: 1fr;
            }

            .book-auth-actions {
                gap: .35rem;
                margin-right: .6rem;
            }

            .book-auth-actions .btn {
                padding: .55rem .9rem;
                font-size: 1.1rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .editorial-book-card,
            .book-cover-link,
            .book-quick-bar,
            .intro-slide-image,
            .cart-count.is-popping {
                transition: none !important;
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="page-wrapper">
        <header class="header header-7">
            <div class="header-middle sticky-header">
                <div class="container">
                    <div class="header-left">
                        <button class="mobile-menu-toggler" type="button" aria-label="Toggle mobile menu">
                            <span class="sr-only">Toggle mobile menu</span>
                            <i class="icon-bars"></i>
                        </button>

                        <a href="{{ route('book') }}" class="logo" style="display:inline-flex;align-items:center;">
                            <img src="{{ asset('assets/book/images/mbook-logo.png') }}" alt="MBOOK Logo"
                                style="height:52px;width:auto;object-fit:contain;">
                        </a>
                    </div>

                    <div class="header-right">
                        <nav class="main-nav" aria-label="Bookstore navigation">
                            <ul class="menu sf-arrows">
                                <li class="{{ ! $selectedCategoryId && ! $searchQuery && ! $inStockOnly ? 'active' : '' }}">
                                    <a href="{{ route('book') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('book') }}#catalog" class="sf-with-ul">Books</a>
                                    <ul>
                                        <li><a href="{{ route('book') }}#catalog">All Books ({{ $totalBooksCount }})</a></li>
                                        <li><a href="{{ route('book', ['sort' => 'newest']) }}#catalog">New Arrivals</a></li>
                                        <li><a href="{{ route('book', ['in_stock' => 1]) }}#catalog">In Stock Now</a></li>
                                        <li><a href="{{ route('book', ['sort' => 'price_asc']) }}#catalog">Best Value</a></li>
                                        <li><a href="{{ route('book', ['sort' => 'title']) }}#catalog">Browse A–Z</a></li>
                                    </ul>
                                </li>
                                <li class="{{ $selectedCategoryId ? 'active' : '' }}">
                                    <a href="{{ route('book') }}#catalog" class="sf-with-ul">Categories</a>
                                    <ul class="menu-category-list">
                                        @forelse ($categories as $category)
                                            <li>
                                                <a class="menu-category-link"
                                                    href="{{ route('book', ['category' => $category->cateid]) }}#catalog">
                                                    <span>{{ $category->catetitle }}</span>
                                                    <span class="menu-cat-count">{{ $category->products_count }}</span>
                                                </a>
                                            </li>
                                        @empty
                                            <li><a href="{{ route('book') }}#catalog">No categories yet</a></li>
                                        @endforelse
                                    </ul>
                                </li>
                                <li>
                                    <a href="#featured-slider">Featured</a>
                                </li>
                                <li>
                                    <a href="#store-footer">Contact</a>
                                </li>
                            </ul>
                        </nav>

                        @guest
                            <div class="book-auth-actions">
                                <a href="{{ route('login') }}" class="btn btn-outline-primary-2">Sign in</a>
                                <a href="{{ route('register') }}" class="btn btn-primary">Sign up</a>
                            </div>
                        @endguest

                        @auth
                            <div class="book-auth-actions">
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary-2">Dashboard</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" class="mb-0">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">Sign out</button>
                                </form>
                            </div>
                        @endauth

                        <div class="header-search">
                            <a href="#" class="search-toggle" role="button" aria-label="Search books">
                                <i class="icon-search"></i>
                            </a>
                            <form action="{{ route('book') }}#catalog" method="GET">
                                <div class="header-search-wrapper">
                                    <label for="q" class="sr-only">Search books</label>
                                    <input type="search" class="form-control" name="q" id="q"
                                        value="{{ $searchQuery }}"
                                        placeholder="Search books, authors, ISBN..." autocomplete="off">
                                </div>
                            </form>
                        </div>

                        <div class="dropdown cart-dropdown">
                            <a href="#" class="dropdown-toggle" role="button" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false" data-display="static">
                                <i class="icon-shopping-cart"></i>
                                <span class="cart-count" id="book-cart-count">{{ $cartCount }}</span>
                                <span class="cart-txt" id="book-cart-header-total">${{ number_format($cartTotal, 2) }}</span>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right">
                                <div class="dropdown-cart-products" id="book-cart-products">
                                    @forelse ($cartItems as $item)
                                        <div class="product">
                                            <div class="product-cart-details">
                                                <h4 class="product-title">
                                                    <a href="{{ $item['url'] }}">{{ $item['name'] }}</a>
                                                </h4>
                                                <span class="cart-product-info">
                                                    <span class="cart-product-qty">{{ $item['quantity'] }}</span>
                                                    x ${{ number_format($item['price'], 2) }}
                                                </span>
                                            </div>
                                            <figure class="product-image-container">
                                                <a href="{{ $item['url'] }}" class="product-image">
                                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                                                </a>
                                            </figure>
                                            <button type="button" class="book-cart-remove"
                                                data-remove-url="{{ $item['removeUrl'] }}"
                                                aria-label="Remove {{ $item['name'] }}">×</button>
                                        </div>
                                    @empty
                                        <p class="book-cart-empty">Your cart is empty.</p>
                                    @endforelse
                                </div>

                                <div class="dropdown-cart-total">
                                    <span>Total</span>
                                    <span class="cart-total-price" id="book-cart-total">${{ number_format($cartTotal, 2) }}</span>
                                </div>

                                <div class="dropdown-cart-action d-flex" style="gap:.8rem;">
                                    <button type="button" class="book-cart-clear flex-fill" id="book-cart-clear-btn"
                                        data-clear-url="{{ route('book.cart.clear') }}">
                                        Clear Cart
                                    </button>
                                    <a href="mailto:prumrathana701@gmail.com?subject=MBOOK%20Order%20Inquiry"
                                        class="btn book-btn-navy flex-fill" style="border-radius:999px;">
                                        Order Inquiry
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="main">
            @if (session('status') === 'email-verified')
                <div class="container mt-3">
                    <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
                        <strong>Email verified!</strong> Your account is ready — you can now browse and order books.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            @endif

            <div class="intro-slider-container mb-2" id="featured-slider">
                <div class="intro-slider owl-carousel owl-simple owl-nav-inside" data-toggle="owl" data-owl-options='{
                        "nav": false,
                        "dots": true,
                        "autoplay": true,
                        "autoplayTimeout": 6000,
                        "responsive": {
                            "992": {
                                "nav": true,
                                "dots": false
                            }
                        }
                    }'>
                    @forelse ($slides as $slide)
                        <div class="intro-slide">
                            <img class="intro-slide-image" src="{{ asset($slide->image_path) }}"
                                alt="" aria-hidden="true">
                            <div class="container intro-content">
                                @if ($slide->subtitle)
                                    <h3 class="intro-subtitle">{{ $slide->subtitle }}</h3>
                                @endif
                                <h1 class="intro-title">{{ $slide->title }}</h1>
                                @if ($slide->button_label)
                                    <a href="{{ $slide->button_url ?: '#catalog' }}"
                                        class="btn btn-outline-primary-2">
                                        <span>{{ $slide->button_label }}</span>
                                        <i class="icon-long-arrow-right"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="intro-slide">
                            <img class="intro-slide-image"
                                src="{{ asset('assets/book/images/demos/demo-11/slider/slide-1.jpg') }}"
                                alt="" aria-hidden="true">
                            <div class="container intro-content">
                                <h3 class="intro-subtitle">CURATED FOR EVERY READER</h3>
                                <h1 class="intro-title">Discover Your Next Favorite Book</h1>
                                <a href="#catalog" class="btn btn-outline-primary-2">
                                    <span>BROWSE BOOKS</span>
                                    <i class="icon-long-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>
                <span class="slider-loader"></span>
            </div>

            <div class="container bookstore-catalog">
                <!-- Restored Original Isotope Filter Bar + Slide Drawer -->
                <div class="toolbox toolbox-filter" id="catalog">
                    <div class="toolbox-left">
                        <a href="#" class="filter-toggler">Filters</a>

                        <form action="{{ route('book') }}#catalog" method="GET" class="editorial-search-form" role="search">
                            @if ($selectedCategoryId)
                                <input type="hidden" name="category" value="{{ $selectedCategoryId }}">
                            @endif
                            @if ($inStockOnly)
                                <input type="hidden" name="in_stock" value="1">
                            @endif
                            <label for="catalogSearch" class="sr-only">Search books</label>
                            <input type="search" id="catalogSearch" name="q" value="{{ $searchQuery }}"
                                class="editorial-search-input" placeholder="Search title, author, ISBN..." autocomplete="off">
                            <button type="submit" class="editorial-search-btn" aria-label="Search books">
                                <i class="icon-search"></i>
                            </button>
                        </form>
                    </div>

                    <div class="toolbox-right">
                        <ul class="nav-filter product-filter">
                            <li class="{{ ! $selectedCategoryId ? 'active' : '' }}">
                                <a href="#" data-filter="*">All <span class="tab-count">{{ $totalBooksCount }}</span></a>
                            </li>
                            @foreach ($categories as $category)
                                <li class="{{ $selectedCategoryId === (int) $category->cateid ? 'active' : '' }}">
                                    <a href="#" data-filter=".category-{{ $category->cateid }}">
                                        {{ $category->catetitle }} <span class="tab-count">{{ $category->products_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                @if ($searchQuery !== '' || $selectedCategoryId || $inStockOnly)
                    <div class="editorial-filter-note">
                        <span>
                            Showing {{ $products->count() }} {{ Str::plural('book', $products->count()) }}
                            @if ($searchQuery !== '') for “{{ $searchQuery }}” @endif
                            @if ($selectedCategoryId) in {{ $categories->firstWhere('cateid', $selectedCategoryId)?->catetitle }} @endif
                            @if ($inStockOnly) · in stock @endif
                        </span>
                        <a href="{{ route('book') }}#catalog">Reset</a>
                    </div>
                @endif

                <!-- Slide-down Filter Drawer (toggled via demo-11.js) -->
                <div class="widget-filter-area" id="product-filter-area">
                    <a href="#" class="widget-filter-clear">Clean All</a>

                    <div class="filter-area-wrapper">
                        <div class="row">
                            <div class="col-sm-6 col-lg-4 mb-3 mb-lg-0">
                                <div class="widget mb-0">
                                    <h3 class="widget-title">Categories</h3>
                                    <div class="filter-items filter-items-count">
                                        @foreach ($categories as $category)
                                            <div class="filter-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input js-cat-filter"
                                                        id="drawer-cat-{{ $category->cateid }}"
                                                        value=".category-{{ $category->cateid }}">
                                                    <label class="custom-control-label" for="drawer-cat-{{ $category->cateid }}">
                                                        {{ $category->catetitle }}
                                                    </label>
                                                </div>
                                                <span class="item-count">{{ $category->products_count }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-lg-4 mb-3 mb-lg-0">
                                <div class="widget mb-0">
                                    <h3 class="widget-title">Sort by</h3>
                                    <div class="filter-items">
                                        <div class="filter-item">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input js-sort-radio" checked
                                                    id="sort-newest" name="sortby" value="newest">
                                                <label class="custom-control-label" for="sort-newest">Newest arrivals</label>
                                            </div>
                                        </div>
                                        <div class="filter-item">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input js-sort-radio"
                                                    id="sort-price-asc" name="sortby" value="price_asc">
                                                <label class="custom-control-label" for="sort-price-asc">Price: Low to High</label>
                                            </div>
                                        </div>
                                        <div class="filter-item">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input js-sort-radio"
                                                    id="sort-price-desc" name="sortby" value="price_desc">
                                                <label class="custom-control-label" for="sort-price-desc">Price: High to Low</label>
                                            </div>
                                        </div>
                                        <div class="filter-item">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input js-sort-radio"
                                                    id="sort-title" name="sortby" value="title">
                                                <label class="custom-control-label" for="sort-title">Title: A–Z</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-lg-4">
                                <div class="widget mb-0">
                                    <h3 class="widget-title">Availability &amp; Price</h3>
                                    <div class="custom-control custom-checkbox mb-3">
                                        <input type="checkbox" class="custom-control-input" id="filter-in-stock"
                                            @checked($inStockOnly)>
                                        <label class="custom-control-label" for="filter-in-stock">In stock only</label>
                                    </div>
                                    <div class="filter-price">
                                        <div class="filter-price-text mb-2">
                                            Price Range:
                                            <span id="filter-price-range"></span>
                                        </div>
                                        <div id="price-slider"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($products->isEmpty())
                    <div class="book-empty-state">
                        <h3>No books matched your search</h3>
                        <p>Try a different keyword or browse our full shelf of available titles.</p>
                        <a href="{{ route('book') }}#catalog" class="btn book-btn-navy" style="border-radius:999px;padding:1rem 2.4rem;">
                            View All Books
                        </a>
                    </div>
                @else
                    <div class="products-container row" data-layout="fitRows">
                        @foreach ($products as $product)
                            <div class="product-item category-{{ $product->cateid }} col-6 col-md-4 col-lg-3"
                                data-price="{{ (float) $product->price }}"
                                data-title="{{ strtolower($product->proname) }}"
                                data-id="{{ $product->proid }}"
                                data-stock="{{ $product->qty }}">
                                <article class="editorial-book-card">
                                    <div class="book-stage">
                                        @if ($product->qty <= 0)
                                            <span class="book-corner-flag out-stock">Sold out</span>
                                        @elseif ($product->qty <= 5)
                                            <span class="book-corner-flag low-stock">Only {{ $product->qty }} left</span>
                                        @endif

                                        <a href="{{ route('book.product.show', $product) }}" class="book-cover-link"
                                            aria-label="View {{ $product->proname }}">
                                            <img src="{{ $product->img1 ? asset($product->img1) : asset('assets/book/images/demos/demo-11/products/product-1.jpg') }}"
                                                alt="{{ $product->proname }}" class="book-cover-img">
                                        </a>

                                        <div class="book-quick-bar">
                                            <button type="button" class="book-add-to-cart"
                                                data-url="{{ route('book.cart.add', $product) }}"
                                                @disabled($product->qty <= 0)>
                                                {{ $product->qty > 0 ? 'Add to Cart' : 'Out of Stock' }}
                                            </button>
                                            <a href="{{ route('book.product.show', $product) }}" class="book-quick-view">Details</a>
                                        </div>
                                    </div>

                                    <div class="editorial-book-meta">
                                        @if ($product->category)
                                            <span class="editorial-book-cat">{{ $product->category->catetitle }}</span>
                                        @endif
                                        <h3 class="editorial-book-title">
                                            <a href="{{ route('book.product.show', $product) }}">{{ $product->proname }}</a>
                                        </h3>
                                        @if ($product->author)
                                            <p class="editorial-book-author">by {{ $product->author }}</p>
                                        @endif
                                        <div class="editorial-book-bottom">
                                            <span class="editorial-book-price">${{ number_format((float) $product->price, 2) }}</span>
                                            @if ($product->qty <= 0)
                                                <span class="editorial-stock-text is-out">Out of stock</span>
                                            @elseif ($product->qty <= 5)
                                                <span class="editorial-stock-text is-low">Low stock</span>
                                            @else
                                                <span class="editorial-stock-text">In stock</span>
                                            @endif
                                        </div>
                                        <span class="book-cart-feedback" aria-live="polite"></span>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </main>

        <footer class="footer footer-2 book-footer" id="store-footer">
            <div class="footer-newsletter">
                <div class="container">
                    <i class="la la-envelope newsletter-icon" aria-hidden="true"></i>
                    <h3 class="title">Subscribe for Our Newsletter</h3>
                    <p class="title-desc">Learn about new book releases, special offers, and curated reading lists.</p>
                    <form action="#" method="get" class="newsletter-form">
                        <label for="footer-email" class="sr-only">Email address</label>
                        <input type="email" class="form-control" id="footer-email" name="email"
                            placeholder="Enter your Email Address" required>
                        <button type="submit" class="btn">SUBSCRIBE <i class="la la-long-arrow-right"
                                aria-hidden="true"></i></button>
                    </form>
                </div>
            </div>

            <div class="footer-middle">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5 col-md-6">
                            <div class="widget widget-about">
                                <a href="{{ route('book') }}" class="footer-logo" style="display:inline-block;margin-bottom:1.2rem;">
                                    <img src="{{ asset('assets/book/images/mbook-logo.png') }}" alt="MBOOK"
                                        style="height:7.4rem;width:auto;object-fit:contain;">
                                </a>
                                <p>Welcome to MBOOK — your trusted online bookshop offering quality reads,
                                    curated collections, and easy ordering. Have a question about a book or an order?
                                    Email us at <a href="mailto:prumrathana701@gmail.com">prumrathana701@gmail.com</a>.</p>
                                <div class="widget-about-info">
                                    <div class="footer-contact">
                                        <span class="widget-about-title">Got a Question? Call us</span>
                                        <a href="tel:+85500000000">+855 00 000 000</a>
                                    </div>
                                    <div class="footer-payment">
                                        <span class="widget-about-title">Payment Method</span>
                                        <img class="footer-payments"
                                            src="{{ asset('assets/book/images/payments.png') }}"
                                            alt="Accepted payment methods">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-4 col-6 footer-links-column">
                            <div class="widget">
                                <h4 class="widget-title">Explore</h4>
                                <ul class="widget-list">
                                    <li><a href="{{ route('book') }}">Home</a></li>
                                    <li><a href="{{ route('book') }}#catalog">All Books</a></li>
                                    <li><a href="{{ route('book', ['sort' => 'newest']) }}#catalog">New Arrivals</a></li>
                                    <li><a href="{{ route('book', ['in_stock' => 1]) }}#catalog">In Stock</a></li>
                                    <li><a href="mailto:prumrathana701@gmail.com">Contact us</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-4 col-6 footer-links-column">
                            <div class="widget">
                                <h4 class="widget-title">Customer Care</h4>
                                <ul class="widget-list">
                                    <li><a href="#store-footer">How to Order</a></li>
                                    <li><a href="#store-footer">Payment Methods</a></li>
                                    <li><a href="#store-footer">Returns &amp; Support</a></li>
                                    <li><a href="#store-footer">Terms &amp; Conditions</a></li>
                                    <li><a href="#store-footer">Privacy Policy</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-4 col-6 footer-links-column">
                            <div class="widget">
                                <h4 class="widget-title">Account</h4>
                                <ul class="widget-list">
                                    @guest
                                        <li><a href="{{ route('login') }}">Sign In</a></li>
                                        <li><a href="{{ route('register') }}">Sign Up</a></li>
                                    @else
                                        @if (auth()->user()->isAdmin())
                                            <li><a href="{{ route('dashboard') }}">Admin Dashboard</a></li>
                                        @endif
                                    @endguest
                                    <li><a href="mailto:prumrathana701@gmail.com">Help Desk</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="container">
                    <p class="footer-copyright" style="margin-right: 1.6rem;">Copyright © {{ date('Y') }} MBOOK. All Rights Reserved. Developed by <strong>Prum Rathna</strong>.</p>
                    <ul class="footer-menu">
                        <li><a href="#store-footer">Terms Of Use</a></li>
                        <li><a href="#store-footer">Privacy Policy</a></li>
                    </ul>

                    <div class="social-icons social-icons-color">
                        <span class="social-media-label">Social Media</span>
                        <a href="#" class="social-icon social-facebook" title="Facebook" target="_blank" rel="noopener noreferrer"><i class="icon-facebook-f"></i></a>
                        <a href="#" class="social-icon social-twitter" title="Twitter" target="_blank" rel="noopener noreferrer"><i class="icon-twitter"></i></a>
                        <a href="#" class="social-icon social-instagram" title="Instagram" target="_blank" rel="noopener noreferrer"><i class="icon-instagram"></i></a>
                        <a href="#" class="social-icon social-youtube" title="Youtube" target="_blank" rel="noopener noreferrer"><i class="icon-youtube"></i></a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <button id="scroll-top" title="Back to Top"><i class="icon-arrow-up"></i></button>

    <!-- Mobile Menu -->
    <div class="mobile-menu-overlay"></div>
    <div class="mobile-menu-container">
        <div class="mobile-menu-wrapper">
            <span class="mobile-menu-close"><i class="icon-close"></i></span>

            <form action="{{ route('book') }}#catalog" method="GET" class="mobile-search">
                <label for="mobile-search" class="sr-only">Search books</label>
                <input type="search" class="form-control" name="q" id="mobile-search"
                    value="{{ $searchQuery }}" placeholder="Search books, authors, ISBN...">
                <button class="btn book-btn-navy" type="submit" aria-label="Search"><i class="icon-search"></i></button>
            </form>

            <nav class="mobile-nav" aria-label="Mobile navigation">
                <ul class="mobile-menu">
                    <li class="active"><a href="{{ route('book') }}">Home</a></li>
                    <li>
                        <a href="{{ route('book') }}#catalog">Books</a>
                        <ul>
                            <li><a href="{{ route('book') }}#catalog">All Books ({{ $totalBooksCount }})</a></li>
                            <li><a href="{{ route('book', ['sort' => 'newest']) }}#catalog">New Arrivals</a></li>
                            <li><a href="{{ route('book', ['in_stock' => 1]) }}#catalog">In Stock Now</a></li>
                            <li><a href="{{ route('book', ['sort' => 'price_asc']) }}#catalog">Best Value</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="{{ route('book') }}#catalog">Categories</a>
                        <ul>
                            @foreach ($categories as $category)
                                <li>
                                    <a href="{{ route('book', ['category' => $category->cateid]) }}#catalog">
                                        {{ $category->catetitle }} ({{ $category->products_count }})
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                    <li><a href="#featured-slider">Featured</a></li>
                    <li><a href="#store-footer">Contact</a></li>
                    @guest
                        <li><a href="{{ route('login') }}">Sign in</a></li>
                        <li><a href="{{ route('register') }}">Sign up</a></li>
                    @else
                        @if (auth()->user()->isAdmin())
                            <li><a href="{{ route('dashboard') }}">Admin Dashboard</a></li>
                        @endif
                    @endguest
                </ul>
            </nav>
        </div>
    </div>

    <div class="container newsletter-popup-container mfp-hide" id="newsletter-popup-form">
        <div class="row justify-content-center">
            <div class="col-10">
                <div class="row no-gutters bg-white newsletter-popup-content" style="border-radius: 14px; overflow: hidden;">
                    <div class="col-xl-3-5col col-lg-7 banner-content-wrap">
                        <div class="banner-content text-center">
                            <img src="{{ asset('assets/book/images/mbook-logo.png') }}" class="logo" alt="MBOOK"
                                style="height: 64px; width: auto; margin: 0 auto 1.4rem; object-fit: contain;">
                            <h2 class="banner-title">get <span style="color: #2f4be0;">25<light>%</light></span> off</h2>
                            <p>Subscribe to the MBOOK newsletter to receive timely updates on new arrivals, special offers,
                                and your favorite books.</p>
                            <form action="#">
                                <div class="input-group input-group-round">
                                    <input type="email" class="form-control form-control-white"
                                        placeholder="Your Email Address" aria-label="Email Address" required>
                                    <div class="input-group-append">
                                        <button class="btn" type="submit" style="background: #0b1026; border-color: #0b1026;"><span>go</span></button>
                                    </div>
                                </div>
                            </form>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="register-policy-2" required>
                                <label class="custom-control-label" for="register-policy-2">Do not show this popup
                                    again</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2-5col col-lg-5 d-flex align-items-center justify-content-center"
                        style="background: linear-gradient(145deg, #f2f4ff 0%, #e4e9ff 100%); padding: 2rem;">
                        <img src="{{ asset('assets/products/8a99151b-eeff-4ed8-bb4e-c4efa6a36f4f.jpg') }}"
                            class="newsletter-img" alt="MBOOK Featured Book Collection"
                            style="max-height: 360px; width: 100%; object-fit: contain; border-radius: 10px;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Plugins JS File -->
    <script src="{{ asset('assets/book/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/book/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/book/js/jquery.hoverIntent.min.js') }}"></script>
    <script src="{{ asset('assets/book/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/book/js/superfish.min.js') }}"></script>
    <script src="{{ asset('assets/book/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/book/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/book/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/book/js/wNumb.js') }}"></script>
    <script src="{{ asset('assets/book/js/nouislider.min.js') }}"></script>
    <script src="{{ asset('assets/book/js/bootstrap-input-spinner.js') }}"></script>
    <script src="{{ asset('assets/book/js/jquery.magnific-popup.min.js') }}"></script>

    <!-- Main JS File (restores original Isotope & filter drawer animations) -->
    <script src="{{ asset('assets/book/js/main.js') }}"></script>
    <script src="{{ asset('assets/book/js/demos/demo-11.js') }}"></script>
    <script>
        (() => {
            // Staggered editorial entrance reveal for book cards
            const cards = document.querySelectorAll('.editorial-book-card');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) {
                            return;
                        }
                        const card = entry.target;
                        const delay = (Number(card.dataset.staggerIndex || 0) % 4) * 70;
                        window.setTimeout(() => card.classList.add('is-visible'), delay);
                        observer.unobserve(card);
                    });
                }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

                cards.forEach((card, index) => {
                    card.dataset.staggerIndex = index;
                    observer.observe(card);
                });
            } else {
                cards.forEach((card) => card.classList.add('is-visible'));
            }

            // Integrate slide-down filter drawer (categories, sort, stock, price range) with Isotope
            window.addEventListener('load', () => {
                const $grid = window.jQuery ? window.jQuery('.products-container') : null;
                if (!$grid || !$grid.length || !window.jQuery.fn.isotope) {
                    return;
                }

                // Configure sortData on the Isotope instance created by main.js
                const ensureIsotope = () => {
                    $grid.isotope({
                        getSortData: {
                            newest: (el) => -parseInt(el.dataset.id || '0', 10),
                            price_asc: (el) => parseFloat(el.dataset.price || '0'),
                            price_desc: (el) => -parseFloat(el.dataset.price || '0'),
                            title: (el) => (el.dataset.title || '').toLowerCase(),
                        },
                    });
                };

                let minPrice = 0;
                let maxPrice = 10000;

                const applyDrawerFilters = () => {
                    ensureIsotope();
                    const selectedCats = Array.from(document.querySelectorAll('.js-cat-filter:checked')).map((el) => el.value);
                    const inStockOnly = Boolean(document.getElementById('filter-in-stock')?.checked);
                    const sortValue = document.querySelector('.js-sort-radio:checked')?.value || 'newest';

                    $grid.isotope({
                        transitionDuration: '0.65s',
                        sortBy: sortValue,
                        filter: function () {
                            const price = parseFloat(this.dataset.price || '0');
                            const stock = parseInt(this.dataset.stock || '0', 10);

                            if (price < minPrice || price > maxPrice) {
                                return false;
                            }
                            if (inStockOnly && stock <= 0) {
                                return false;
                            }
                            if (selectedCats.length > 0 && !selectedCats.some((selector) => this.matches(selector))) {
                                return false;
                            }
                            return true;
                        },
                    });
                };

                document.querySelectorAll('.js-cat-filter, .js-sort-radio, #filter-in-stock').forEach((input) => {
                    input.addEventListener('change', applyDrawerFilters);
                });

                const priceSlider = document.getElementById('price-slider');
                if (priceSlider && priceSlider.noUiSlider) {
                    priceSlider.noUiSlider.set([0, 1000]);
                    priceSlider.noUiSlider.on('update', (values) => {
                        const parseMoney = (val) => parseFloat(String(val).replace(/[^0-9.]/g, '')) || 0;
                        minPrice = parseMoney(values[0]);
                        maxPrice = parseMoney(values[1]) >= 1000 ? 100000 : parseMoney(values[1]);
                    });
                    priceSlider.noUiSlider.on('change', applyDrawerFilters);
                }

                document.querySelector('.widget-filter-clear')?.addEventListener('click', (e) => {
                    e.preventDefault();
                    document.querySelectorAll('.js-cat-filter, #filter-in-stock').forEach((el) => {
                        el.checked = false;
                    });
                    const defaultSort = document.getElementById('sort-newest');
                    if (defaultSort) {
                        defaultSort.checked = true;
                    }
                    minPrice = 0;
                    maxPrice = 100000;
                    if (priceSlider && priceSlider.noUiSlider) {
                        priceSlider.noUiSlider.set([0, 1000]);
                    }
                    ensureIsotope();
                    $grid.isotope({ filter: '*', sortBy: 'newest', transitionDuration: '0.65s' });
                });
            });

            // Cart AJAX (safe DOM rendering + pop animation)
            const cartDropdown = document.querySelector('.cart-dropdown');
            const cartProducts = document.getElementById('book-cart-products');
            const cartCount = document.getElementById('book-cart-count');
            const cartHeaderTotal = document.getElementById('book-cart-header-total');
            const cartTotal = document.getElementById('book-cart-total');
            const clearButton = document.getElementById('book-cart-clear-btn');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            const formatPrice = (price) => `$${Number(price).toFixed(2)}`;

            const popCartBadge = () => {
                cartCount.classList.remove('is-popping');
                void cartCount.offsetWidth;
                cartCount.classList.add('is-popping');
            };

            const updateCartSummary = (result) => {
                renderCart(result.items || []);
                cartCount.textContent = result.count ?? 0;
                cartHeaderTotal.textContent = formatPrice(result.total ?? 0);
                cartTotal.textContent = formatPrice(result.total ?? 0);
                popCartBadge();
            };

            const renderCart = (items) => {
                while (cartProducts.firstChild) {
                    cartProducts.removeChild(cartProducts.firstChild);
                }

                if (items.length === 0) {
                    const emptyMessage = document.createElement('p');
                    emptyMessage.className = 'book-cart-empty';
                    emptyMessage.textContent = 'Your cart is empty.';
                    cartProducts.appendChild(emptyMessage);
                    return;
                }

                items.forEach((item) => {
                    const product = document.createElement('div');
                    product.className = 'product';

                    const details = document.createElement('div');
                    details.className = 'product-cart-details';
                    const title = document.createElement('h4');
                    title.className = 'product-title';
                    const titleLink = document.createElement('a');
                    titleLink.href = item.url;
                    titleLink.textContent = item.name;
                    title.appendChild(titleLink);

                    const info = document.createElement('span');
                    info.className = 'cart-product-info';
                    const quantity = document.createElement('span');
                    quantity.className = 'cart-product-qty';
                    quantity.textContent = item.quantity;
                    info.append(quantity, document.createTextNode(` x ${formatPrice(item.price)}`));
                    details.append(title, info);

                    const imageContainer = document.createElement('figure');
                    imageContainer.className = 'product-image-container';
                    const imageLink = document.createElement('a');
                    imageLink.className = 'product-image';
                    imageLink.href = item.url;
                    const image = document.createElement('img');
                    image.src = item.image;
                    image.alt = item.name;
                    imageLink.appendChild(image);
                    imageContainer.appendChild(imageLink);

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'book-cart-remove';
                    removeBtn.dataset.removeUrl = item.removeUrl;
                    removeBtn.setAttribute('aria-label', `Remove ${item.name}`);
                    removeBtn.textContent = '×';

                    product.append(details, imageContainer, removeBtn);
                    cartProducts.appendChild(product);
                });
            };

            document.addEventListener('click', async (event) => {
                const addButton = event.target.closest('.book-add-to-cart');
                if (addButton) {
                    const feedback = addButton.closest('.editorial-book-card')?.querySelector('.book-cart-feedback');
                    addButton.disabled = true;
                    if (feedback) {
                        feedback.classList.remove('is-error');
                        feedback.textContent = '';
                    }

                    try {
                        const response = await fetch(addButton.dataset.url, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            credentials: 'same-origin',
                        });
                        const result = await response.json();

                        if (!response.ok) {
                            throw new Error(result.message || 'Unable to add this book to your cart.');
                        }

                        updateCartSummary(result);
                        if (feedback) {
                            feedback.textContent = result.message;
                        }
                        addButton.disabled = result.addedQuantity >= result.stock;
                        addButton.textContent = addButton.disabled ? 'In Cart' : 'Add to Cart';

                        if (window.jQuery && window.jQuery.fn.dropdown) {
                            window.jQuery(cartDropdown.querySelector('.dropdown-toggle')).dropdown('show');
                        }
                    } catch (error) {
                        addButton.disabled = false;
                        if (feedback) {
                            feedback.classList.add('is-error');
                            feedback.textContent = error.message;
                        }
                    }
                    return;
                }

                const removeButton = event.target.closest('[data-remove-url]');
                if (removeButton) {
                    try {
                        const response = await fetch(removeButton.dataset.removeUrl, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            credentials: 'same-origin',
                        });
                        const result = await response.json();
                        if (response.ok) {
                            updateCartSummary(result);
                        }
                    } catch (_) {}
                }
            });

            clearButton?.addEventListener('click', async () => {
                try {
                    const response = await fetch(clearButton.dataset.clearUrl, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        credentials: 'same-origin',
                    });
                    const result = await response.json();
                    if (response.ok) {
                        updateCartSummary(result);
                    }
                } catch (_) {}
            });
        })();
    </script>
</body>

</html>
