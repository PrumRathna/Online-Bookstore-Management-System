<!DOCTYPE html>
<html lang="en">


<!-- molla/index-11.html  22 Nov 2019 09:58:23 GMT -->

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Book Stores</title>
    <meta name="keywords" content="HTML5 Template">
    <meta name="description" content="BOOK STORE - Bootstrap eCommerce Template">
    <meta name="author" content="p-themes">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/book/images/icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/book/images/icons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/book/images/icons/favicon-16x16.png">



    
    <link rel="manifest" href="assets/book/images/icons/site.html">
    <link rel="mask-icon" href="assets/book/images/icons/safari-pinned-tab.svg" color="#666666">
    <link rel="shortcut icon" href="assets/book/images/icons/favicon.ico">
    <meta name="apple-mobile-web-app-title" content="BOOK STORE">
    <meta name="application-name" content="BOOK STORE">
    <meta name="msapplication-TileColor" content="#cc9966">
    <meta name="msapplication-config" content="assets/book/images/icons/browserconfig.xml">
    <meta name="theme-color" content="#ffffff">
    <link rel="stylesheet" href="assets/vendor/line-awesome/line-awesome/line-awesome/css/line-awesome.min.css">
    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="assets/book/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/book/css/plugins/owl-carousel/owl.carousel.css">
    <link rel="stylesheet" href="assets/book/css/plugins/magnific-popup/magnific-popup.css">
    <!-- Main CSS File -->
    <link rel="stylesheet" href="assets/book/css/style.css">
    <link rel="stylesheet" href="assets/book/css/plugins/nouislider/nouislider.css">
    <link rel="stylesheet" href="assets/book/css/demos/demo-11.css">
    <style>
        .intro-slider-container,
        .intro-slide {
            height: clamp(280px, 30vw, 440px);
        }

        .intro-slide {
            position: relative;
            overflow: hidden;
            background-color: #eee;
            background-image: none !important;
        }

        .intro-slide-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
        }

        .intro-slide .intro-content {
            position: relative;
            z-index: 1;
        }

        .intro-slide .intro-title,
        .intro-slide .intro-subtitle {
            color: #ffeb3b;
        }

        .book-auth-actions {
            display: flex;
            align-items: center;
            gap: .6rem;
            margin-right: 1.5rem;
        }

        .book-auth-actions .btn {
            white-space: nowrap;
        }

        @media (max-width: 575.98px) {
            .intro-slider-container,
            .intro-slide {
                height: 280px;
            }

            .book-auth-actions {
                gap: .3rem;
                margin-right: .7rem;
            }

            .book-auth-actions .btn {
                padding: .7rem .8rem;
                font-size: 1.1rem;
            }
        }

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
            color: #0f1324;
            font-size: 2.4rem;
            font-weight: 700;
            letter-spacing: -.02em;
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
            box-shadow: 0 .4rem 1.4rem rgba(15, 19, 36, .04);
        }

        .book-footer .newsletter-form .form-control:focus {
            border-color: #2f4be0;
            box-shadow: 0 0 0 .3rem rgba(47, 75, 224, .14);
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
            box-shadow: 0 .8rem 2rem rgba(11, 16, 38, .18);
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
            letter-spacing: -.01em;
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

        .book-footer .footer-contact > a:hover {
            color: #0b1026;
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

        @media (max-width: 767.98px) {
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

        .products-container .product-item {
            margin-bottom: 2.4rem;
        }

        .products-container .product {
            height: 100%;
            padding: 1.2rem;
            border: 1px solid #eee;
            border-radius: .6rem;
            background: #fff;
            transition: box-shadow .2s ease, transform .2s ease;
        }

        .products-container .product:hover {
            box-shadow: 0 .8rem 2.4rem rgba(0, 0, 0, .08);
            transform: translateY(-.2rem);
        }

        .products-container .product-media {
            display: flex;
            align-items: center;
            justify-content: center;
            aspect-ratio: 3 / 4;
            margin: 0;
            overflow: hidden;
            border-radius: .4rem;
            background: #f7f7f7;
        }

        .products-container .product-media > a {
            display: flex;
            width: 100%;
            height: 100%;
            align-items: center;
            justify-content: center;
        }

        .products-container .product-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .products-container .product-body {
            display: flex;
            min-height: 11rem;
            flex-direction: column;
            align-items: flex-start;
            padding: 1.4rem .2rem .2rem;
        }

        .products-container .product-cat {
            margin-bottom: .4rem;
            color: #888;
            font-size: 1.2rem;
        }

        .products-container .product-title {
            display: -webkit-box;
            min-height: 3.6rem;
            margin-bottom: .8rem;
            overflow: hidden;
            font-size: 1.45rem;
            line-height: 1.3;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .products-container .product-price {
            margin-bottom: .6rem;
            color: #b87145;
            font-size: 1.45rem;
        }

        .products-container .product-action {
            margin-top: auto;
        }

        .products-container .product-action .btn-product {
            color: #777;
            font-size: 1.2rem;
        }

        .products-container .product-action .book-add-to-cart {
            width: 100%;
            padding: .9rem 1rem;
            border: 1px solid #cc9966;
            border-radius: .3rem;
            background: #fff;
            color: #b87145;
            font: inherit;
            font-size: 1.3rem;
            cursor: pointer;
        }

        .products-container .product-action .book-add-to-cart:hover:not(:disabled) {
            background: #cc9966;
            color: #fff;
        }

        .products-container .product-action .book-add-to-cart:disabled {
            border-color: #ddd;
            color: #999;
            cursor: not-allowed;
        }

        .book-cart-feedback {
            display: block;
            min-height: 1.8rem;
            margin-top: .4rem;
            color: #b87145;
            font-size: 1.1rem;
        }

        .book-cart-empty {
            margin: 0;
            padding: 1.5rem;
            text-align: center;
        }

        @media (max-width: 575.98px) {
            .products-container .product-item {
                margin-bottom: 1.6rem;
            }

            .products-container .product {
                padding: .8rem;
            }

            .products-container .product-body {
                min-height: 10rem;
                padding-top: 1rem;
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
                        <button class="mobile-menu-toggler">
                            <span class="sr-only">Toggle mobile menu</span>
                            <i class="icon-bars"></i>
                        </button>

                        <a href="{{ route('book') }}" class="logo" style="display:inline-flex;align-items:center;">
                            <img src="{{ asset('assets/book/images/mbook-logo.png') }}" alt="MBOOK Logo"
                                style="height:52px;width:auto;object-fit:contain;">
                        </a>
                    </div><!-- End .header-left -->

                    <div class="header-right">

                        <nav class="main-nav">
                            <ul class="menu sf-arrows">
                                <li class="megamenu-container active">
                                    <a href="index.html" class="sf-with-ul">Home</a>

                                    <div class="megamenu demo">
                                        <div class="menu-col">
                                            <div class="menu-title">Choose your demo</div><!-- End .menu-title -->

                                            <div class="demo-list">
                                                <div class="demo-item">
                                                    <a href="index-1.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/1.jpg);"></span>
                                                        <span class="demo-title">01 - furniture store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item">
                                                    <a href="index-2.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/2.jpg);"></span>
                                                        <span class="demo-title">02 - furniture store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item">
                                                    <a href="index-3.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/3.jpg);"></span>
                                                        <span class="demo-title">03 - electronic store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item">
                                                    <a href="index-4.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/4.jpg);"></span>
                                                        <span class="demo-title">04 - electronic store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item">
                                                    <a href="index-5.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/5.jpg);"></span>
                                                        <span class="demo-title">05 - fashion store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item">
                                                    <a href="index-6.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/6.jpg);"></span>
                                                        <span class="demo-title">06 - fashion store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item">
                                                    <a href="index-7.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/7.jpg);"></span>
                                                        <span class="demo-title">07 - fashion store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item">
                                                    <a href="index-8.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/8.jpg);"></span>
                                                        <span class="demo-title">08 - fashion store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item">
                                                    <a href="index-9.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/9.jpg);"></span>
                                                        <span class="demo-title">09 - fashion store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item">
                                                    <a href="index-10.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/10.jpg);"></span>
                                                        <span class="demo-title">10 - shoes store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item hidden">
                                                    <a href="index-11.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/11.jpg);"></span>
                                                        <span class="demo-title">11 - furniture simple store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item hidden">
                                                    <a href="index-12.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/12.jpg);"></span>
                                                        <span class="demo-title">12 - fashion simple store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item hidden">
                                                    <a href="index-13.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/13.jpg);"></span>
                                                        <span class="demo-title">13 - market</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item hidden">
                                                    <a href="index-14.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/14.jpg);"></span>
                                                        <span class="demo-title">14 - market fullwidth</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item hidden">
                                                    <a href="index-15.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/15.jpg);"></span>
                                                        <span class="demo-title">15 - lookbook 1</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item hidden">
                                                    <a href="index-16.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/16.jpg);"></span>
                                                        <span class="demo-title">16 - lookbook 2</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item hidden">
                                                    <a href="index-17.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/17.jpg);"></span>
                                                        <span class="demo-title">17 - fashion store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item hidden">
                                                    <a href="index-18.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/18.jpg);"></span>
                                                        <span class="demo-title">18 - fashion store (with
                                                            sidebar)</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item hidden">
                                                    <a href="index-19.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/19.jpg);"></span>
                                                        <span class="demo-title">19 - games store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item hidden">
                                                    <a href="index-20.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/20.jpg);"></span>
                                                        <span class="demo-title">20 - book store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item hidden">
                                                    <a href="index-21.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/21.jpg);"></span>
                                                        <span class="demo-title">21 - sport store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item hidden">
                                                    <a href="index-22.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/22.jpg);"></span>
                                                        <span class="demo-title">22 - tools store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item hidden">
                                                    <a href="index-23.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/23.jpg);"></span>
                                                        <span class="demo-title">23 - fashion left navigation
                                                            store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                                <div class="demo-item hidden">
                                                    <a href="index-24.html">
                                                        <span class="demo-bg"
                                                            style="background-image: url(assets/book/images/menu/demos/24.jpg);"></span>
                                                        <span class="demo-title">24 - extreme sport store</span>
                                                    </a>
                                                </div><!-- End .demo-item -->

                                            </div><!-- End .demo-list -->

                                            <div class="megamenu-action text-center">
                                                <a href="#" class="btn btn-outline-primary-2 view-all-demos"><span>View
                                                        All Demos</span><i class="icon-long-arrow-right"></i></a>
                                            </div><!-- End .text-center -->
                                        </div><!-- End .menu-col -->
                                    </div><!-- End .megamenu -->
                                </li>
                                <li>
                                    <a href="category.html" class="sf-with-ul">Shop</a>

                                    <div class="megamenu megamenu-md">
                                        <div class="row no-gutters">
                                            <div class="col-md-8">
                                                <div class="menu-col">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="menu-title">Shop with sidebar</div>
                                                            <!-- End .menu-title -->
                                                            <ul>
                                                                <li><a href="category-list.html">Shop List</a></li>
                                                                <li><a href="category-2cols.html">Shop Grid 2
                                                                        Columns</a></li>
                                                                <li><a href="category.html">Shop Grid 3 Columns</a></li>
                                                                <li><a href="category-4cols.html">Shop Grid 4
                                                                        Columns</a></li>
                                                                <li><a href="category-market.html"><span>Shop
                                                                            Market<span
                                                                                class="tip tip-new">New</span></span></a>
                                                                </li>
                                                            </ul>

                                                            <div class="menu-title">Shop no sidebar</div>
                                                            <!-- End .menu-title -->
                                                            <ul>
                                                                <li><a href="category-boxed.html"><span>Shop Boxed No
                                                                            Sidebar<span
                                                                                class="tip tip-hot">Hot</span></span></a>
                                                                </li>
                                                                <li><a href="category-fullwidth.html">Shop Fullwidth No
                                                                        Sidebar</a></li>
                                                            </ul>
                                                        </div><!-- End .col-md-6 -->

                                                        <div class="col-md-6">
                                                            <div class="menu-title">Product Category</div>
                                                            <!-- End .menu-title -->
                                                            <ul>
                                                                <li><a href="product-category-boxed.html">Product
                                                                        Category Boxed</a></li>
                                                                <li><a href="product-category-fullwidth.html"><span>Product
                                                                            Category Fullwidth<span
                                                                                class="tip tip-new">New</span></span></a>
                                                                </li>
                                                            </ul>
                                                            <div class="menu-title">Shop Pages</div>
                                                            <!-- End .menu-title -->
                                                            <ul>
                                                                <li><a href="cart.html">Cart</a></li>
                                                                <li><a href="checkout.html">Checkout</a></li>
                                                                <li><a href="wishlist.html">Wishlist</a></li>
                                                                <li><a href="dashboard.html">My Account</a></li>
                                                                <li><a href="#">Lookbook</a></li>
                                                            </ul>
                                                        </div><!-- End .col-md-6 -->
                                                    </div><!-- End .row -->
                                                </div><!-- End .menu-col -->
                                            </div><!-- End .col-md-8 -->

                                            <div class="col-md-4">
                                                <div class="banner banner-overlay">
                                                    <a href="category.html" class="banner banner-menu">
                                                        <img src="assets/book/images/menu/banner-1.jpg" alt="Banner">

                                                        <div class="banner-content banner-content-top">
                                                            <div class="banner-title text-white">Last
                                                                <br>Chance<br><span><strong>Sale</strong></span>
                                                            </div>
                                                            <!-- End .banner-title -->
                                                        </div><!-- End .banner-content -->
                                                    </a>
                                                </div><!-- End .banner banner-overlay -->
                                            </div><!-- End .col-md-4 -->
                                        </div><!-- End .row -->
                                    </div><!-- End .megamenu megamenu-md -->
                                </li>
                                <li>
                                    <a href="product.html" class="sf-with-ul">Product</a>

                                    <div class="megamenu megamenu-sm">
                                        <div class="row no-gutters">
                                            <div class="col-md-6">
                                                <div class="menu-col">
                                                    <div class="menu-title">Product Details</div>
                                                    <!-- End .menu-title -->
                                                    <ul>
                                                        <li><a href="product.html">Default</a></li>
                                                        <li><a href="product-centered.html">Centered</a></li>
                                                        <li><a href="product-extended.html"><span>Extended Info<span
                                                                        class="tip tip-new">New</span></span></a></li>
                                                        <li><a href="product-gallery.html">Gallery</a></li>
                                                        <li><a href="product-sticky.html">Sticky Info</a></li>
                                                        <li><a href="product-sidebar.html">Boxed With Sidebar</a></li>
                                                        <li><a href="product-fullwidth.html">Full Width</a></li>
                                                        <li><a href="product-masonry.html">Masonry Sticky Info</a></li>
                                                    </ul>
                                                </div><!-- End .menu-col -->
                                            </div><!-- End .col-md-6 -->

                                            <div class="col-md-6">
                                                <div class="banner banner-overlay">
                                                    <a href="category.html">
                                                        <img src="assets/book/images/menu/banner-2.jpg" alt="Banner">

                                                        <div class="banner-content banner-content-bottom">
                                                            <div class="banner-title text-white">New
                                                                Trends<br><span><strong>spring 2019</strong></span>
                                                            </div><!-- End .banner-title -->
                                                        </div><!-- End .banner-content -->
                                                    </a>
                                                </div><!-- End .banner -->
                                            </div><!-- End .col-md-6 -->
                                        </div><!-- End .row -->
                                    </div><!-- End .megamenu megamenu-sm -->
                                </li>
                                <li>
                                    <a href="#" class="sf-with-ul">Pages</a>

                                    <ul>
                                        <li>
                                            <a href="about.html" class="sf-with-ul">About</a>

                                            <ul>
                                                <li><a href="about.html">About 01</a></li>
                                                <li><a href="about-2.html">About 02</a></li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="contact.html" class="sf-with-ul">Contact</a>

                                            <ul>
                                                <li><a href="contact.html">Contact 01</a></li>
                                                <li><a href="contact-2.html">Contact 02</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="login.html">Login</a></li>
                                        <li><a href="faq.html">FAQs</a></li>
                                        <li><a href="404.html">Error 404</a></li>
                                        <li><a href="coming-soon.html">Coming Soon</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="blog.html" class="sf-with-ul">Blog</a>

                                    <ul>
                                        <li><a href="blog.html">Classic</a></li>
                                        <li><a href="blog-listing.html">Listing</a></li>
                                        <li>
                                            <a href="#">Grid</a>
                                            <ul>
                                                <li><a href="blog-grid-2cols.html">Grid 2 columns</a></li>
                                                <li><a href="blog-grid-3cols.html">Grid 3 columns</a></li>
                                                <li><a href="blog-grid-4cols.html">Grid 4 columns</a></li>
                                                <li><a href="blog-grid-sidebar.html">Grid sidebar</a></li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="#">Masonry</a>
                                            <ul>
                                                <li><a href="blog-masonry-2cols.html">Masonry 2 columns</a></li>
                                                <li><a href="blog-masonry-3cols.html">Masonry 3 columns</a></li>
                                                <li><a href="blog-masonry-4cols.html">Masonry 4 columns</a></li>
                                                <li><a href="blog-masonry-sidebar.html">Masonry sidebar</a></li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="#">Mask</a>
                                            <ul>
                                                <li><a href="blog-mask-grid.html">Blog mask grid</a></li>
                                                <li><a href="blog-mask-masonry.html">Blog mask masonry</a></li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="#">Single Post</a>
                                            <ul>
                                                <li><a href="single.html">Default with sidebar</a></li>
                                                <li><a href="single-fullwidth.html">Fullwidth no sidebar</a></li>
                                                <li><a href="single-fullwidth-sidebar.html">Fullwidth with sidebar</a>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="elements-list.html" class="sf-with-ul">Elements</a>

                                    <ul>
                                        <li><a href="elements-products.html">Products</a></li>
                                        <li><a href="elements-typography.html">Typography</a></li>
                                        <li><a href="elements-titles.html">Titles</a></li>
                                        <li><a href="elements-banners.html">Banners</a></li>
                                        <li><a href="elements-product-category.html">Product Category</a></li>
                                        <li><a href="elements-video-banners.html">Video Banners</a></li>
                                        <li><a href="elements-buttons.html">Buttons</a></li>
                                        <li><a href="elements-accordions.html">Accordions</a></li>
                                        <li><a href="elements-tabs.html">Tabs</a></li>
                                        <li><a href="elements-testimonials.html">Testimonials</a></li>
                                        <li><a href="elements-blog-posts.html">Blog Posts</a></li>
                                        <li><a href="elements-portfolio.html">Portfolio</a></li>
                                        <li><a href="elements-cta.html">Call to Action</a></li>
                                        <li><a href="elements-icon-boxes.html">Icon Boxes</a></li>
                                    </ul>
                                </li>
                            </ul><!-- End .menu -->
                        </nav><!-- End .main-nav -->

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
                            <a href="#" class="search-toggle" role="button"><i class="icon-search"></i></a>
                            <form action="#" method="get">
                                <div class="header-search-wrapper">
                                    <label for="q" class="sr-only">Search</label>
                                    <input type="search" class="form-control" name="q" id="q" placeholder="Search in..."
                                        required>
                                </div><!-- End .header-search-wrapper -->
                            </form>
                        </div><!-- End .header-search -->

                        <a href="wishlist.html" class="wishlist-link">
                            <i class="icon-heart-o"></i>
                            <span class="wishlist-count">3</span>
                        </a>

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
                                        </div><!-- End .product-cart-details -->

                                        <figure class="product-image-container">
                                            <a href="{{ $item['url'] }}" class="product-image">
                                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                                            </a>
                                        </figure>
                                        </div><!-- End .product -->
                                    @empty
                                        <p class="book-cart-empty">Your cart is empty.</p>
                                    @endforelse
                                </div><!-- End .dropdown-cart-products -->

                                <div class="dropdown-cart-total">
                                    <span>Total</span>

                                    <span class="cart-total-price" id="book-cart-total">${{ number_format($cartTotal, 2) }}</span>
                                </div><!-- End .dropdown-cart-total -->

                                <div class="dropdown-cart-action">
                                    <a href="cart.html" class="btn btn-primary">View Cart</a>
                                    <a href="checkout.html" class="btn btn-outline-primary-2"><span>Checkout</span><i
                                            class="icon-long-arrow-right"></i></a>
                                </div><!-- End .dropdown-cart-total -->
                            </div><!-- End .dropdown-menu -->
                        </div><!-- End .cart-dropdown -->
                    </div><!-- End .header-right -->
                </div><!-- End .container -->
            </div><!-- End .header-middle -->
        </header><!-- End .header -->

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
            <div class="intro-slider-container mb-4">
                <div class="intro-slider owl-carousel owl-simple owl-nav-inside" data-toggle="owl" data-owl-options='{
                        "nav": false, 
                        "dots": true,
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
                                    <h3 class="intro-subtitle text-primary">{{ $slide->subtitle }}</h3>
                                @endif
                                <h1 class="intro-title">{{ $slide->title }}</h1>

                                @if ($slide->button_label)
                                    <a href="{{ $slide->button_url ?: route('book') }}"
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
                                <h3 class="intro-subtitle text-primary">BOOKS FOR EVERY READER</h3>
                                <h1 class="intro-title">Find Your Next Great Read</h1>
                                <a href="{{ route('book') }}" class="btn btn-outline-primary-2">
                                    <span>SHOP BOOKS</span>
                                    <i class="icon-long-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div><!-- End .intro-slider owl-carousel owl-simple -->

                <span class="slider-loader"></span><!-- End .slider-loader -->
            </div><!-- End .intro-slider-container -->

            <div class="container">
                <div class="toolbox toolbox-filter">
                    <div class="toolbox-left">
                        <a href="#" class="filter-toggler">Filters</a>

                    </div><!-- End .toolbox-left -->
                    <div class="toolbox-right">
                        <ul class="nav-filter product-filter">
                            <li class="active"><a href="#" data-filter="*">All</a></li>
                            @foreach ($categories as $category)
                                <li>
                                    <a href="#" data-filter=".category-{{ $category->cateid }}">
                                        {{ $category->catetitle }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div><!-- End .toolbox-right -->
                </div><!-- End .filter-toolbox -->

                <div class="widget-filter-area" id="product-filter-area">
                    <a href="#" class="widget-filter-clear">Clean All</a>

                    <div class="filter-area-wrapper">
                        <div class="row">
                            <div class="col-sm-6 col-lg-3">
                                <div class="widget">
                                    <h3 class="widget-title">
                                        Category:
                                    </h3><!-- End .widget-title -->

                                    <div class="filter-items filter-items-count">
                                        <div class="filter-item">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="cat-1">
                                                <label class="custom-control-label" for="cat-1">All</label>
                                            </div><!-- End .custom-checkbox -->
                                            <span class="item-count">{{ $products->count() }}</span>
                                        </div><!-- End .filter-item -->

                                        @foreach ($categories as $category)
                                            <div class="filter-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input"
                                                        id="cat-{{ $category->cateid }}">
                                                    <label class="custom-control-label"
                                                        for="cat-{{ $category->cateid }}">
                                                        {{ $category->catetitle }}
                                                    </label>
                                                </div><!-- End .custom-checkbox -->
                                                <span class="item-count">{{ $category->products_count }}</span>
                                            </div><!-- End .filter-item -->
                                        @endforeach
                                    </div><!-- End .filter-items -->
                                </div><!-- End .widget -->
                            </div><!-- End .col-sm-6 col-lg-3 -->

                            <div class="col-sm-6 col-lg-3">
                                <div class="widget">
                                    <h3 class="widget-title">
                                        Sort by:
                                    </h3><!-- End .widget-title -->

                                    <div class="filter-items">
                                        <div class="filter-item">
                                            <div class="custom-control custom-checkbox">
                                                <input type="radio" class="custom-control-input" checked id="sort-1"
                                                    name="sortby">
                                                <label class="custom-control-label" for="sort-1">Default</label>
                                            </div><!-- End .custom-checkbox -->
                                        </div><!-- End .filter-item -->

                                        <div class="filter-item">
                                            <div class="custom-control custom-checkbox">
                                                <input type="radio" class="custom-control-input" id="sort-2"
                                                    name="sortby">
                                                <label class="custom-control-label" for="sort-2">Popularity</label>
                                            </div><!-- End .custom-checkbox -->
                                        </div><!-- End .filter-item -->

                                        <div class="filter-item">
                                            <div class="custom-control custom-checkbox">
                                                <input type="radio" class="custom-control-input" id="sort-3"
                                                    name="sortby">
                                                <label class="custom-control-label" for="sort-3">Average Rating</label>
                                            </div><!-- End .custom-checkbox -->
                                        </div><!-- End .filter-item -->

                                        <div class="filter-item">
                                            <div class="custom-control custom-checkbox">
                                                <input type="radio" class="custom-control-input" id="sort-4"
                                                    name="sortby">
                                                <label class="custom-control-label" for="sort-4">Newness</label>
                                            </div><!-- End .custom-checkbox -->
                                        </div><!-- End .filter-item -->

                                        <div class="filter-item">
                                            <div class="custom-control custom-checkbox">
                                                <input type="radio" class="custom-control-input" id="sort-5"
                                                    name="sortby">
                                                <label class="custom-control-label" for="sort-5">Price: Low to
                                                    High</label>
                                            </div><!-- End .custom-checkbox -->
                                        </div><!-- End .filter-item -->

                                        <div class="filter-item">
                                            <div class="custom-control custom-checkbox">
                                                <input type="radio" class="custom-control-input" id="sort-6"
                                                    name="sortby">
                                                <label class="custom-control-label" for="sort-6">Price: High to
                                                    Low</label>
                                            </div><!-- End .custom-checkbox -->
                                        </div><!-- End .filter-item -->
                                    </div><!-- End .filter-items -->
                                </div><!-- End .widget -->
                            </div><!-- End .col-sm-6 col-lg-3 -->

                            <div class="col-sm-6 col-lg-3">
                                <div class="widget">
                                    <h3 class="widget-title">
                                        Colour:
                                    </h3><!-- End .widget-title -->

                                    <div class="filter-colors filter-colors-vertical">
                                        <a href="#" style="background: #b87145;"><span>Brown</span></a>
                                        <a href="#" style="background: #f0c04a;"><span>Yellow</span></a>
                                        <a href="#" style="background: #333333;"><span>Black</span></a>
                                        <a href="#" class="selected" style="background: #cc3333;"><span>Red</span></a>
                                        <a href="#" style="background: #ebebeb;"><span>White</span></a>
                                    </div><!-- End .filter-colors -->
                                </div><!-- End .widget -->
                            </div><!-- End .col-sm-6 col-lg-3 -->

                            <div class="col-sm-6 col-lg-3">
                                <div class="widget">
                                    <h3 class="widget-title">
                                        Price:
                                    </h3><!-- End .widget-title -->

                                    <div class="filter-price">
                                        <div class="filter-price-text">
                                            Price Range:
                                            <span id="filter-price-range"></span>
                                        </div><!-- End .filter-price-text -->

                                        <div id="price-slider"></div><!-- End #price-slider -->
                                    </div><!-- End .filter-price -->
                                </div><!-- End .widget -->
                            </div><!-- End .col-sm-6 col-lg-3 -->
                        </div><!-- End .row -->
                    </div><!-- End .filter-area-wrapper -->
                </div><!-- End #product-filter-area.widget-filter-area -->

                <div class="products-container" data-layout="fitRows">
                    @foreach ($products as $product)
                        <div class="product-item category-{{ $product->cateid }} col-6 col-md-4 col-lg-3">
                            <div class="product product-4">
                                <figure class="product-media">
                                    @if ($product->qty <= 0)
                                        <span class="product-label">Out of stock</span>
                                    @endif
                                    <a href="{{ route('book.product.show', $product) }}">
                                        <img src="{{ $product->img1 ? asset($product->img1) : asset('assets/book/images/demos/demo-11/products/product-1.jpg') }}"
                                            alt="{{ $product->proname }}" class="product-image">
                                    </a>
                                </figure><!-- End .product-media -->

                                <div class="product-body">
                                    @if ($product->category)
                                        <div class="product-cat">{{ $product->category->catetitle }}</div>
                                    @endif
                                    <h3 class="product-title">
                                        <a href="{{ route('book.product.show', $product) }}">{{ $product->proname }}</a>
                                    </h3>
                                    <div class="product-price">${{ number_format((float) $product->price, 2) }}</div>
                                    <div class="product-action">
                                        <button type="button" class="book-add-to-cart"
                                            data-url="{{ route('book.cart.add', $product) }}"
                                            @disabled($product->qty <= 0)>
                                            {{ $product->qty > 0 ? 'Add to Cart' : 'Out of Stock' }}
                                        </button>
                                        <span class="book-cart-feedback" aria-live="polite"></span>
                                    </div><!-- End .product-action -->
                                </div><!-- End .product-body -->
                            </div><!-- End .product -->
                        </div><!-- End .product-item -->
                    @endforeach

                    @if ($products->isEmpty())
                    <div class="product-item furniture col-6 col-md-4 col-lg-3">
                        <div class="product product-4">
                            <figure class="product-media">
                                <a href="product.html">
                                    <img src="assets/book/images/demos/demo-11/products/product-1.jpg"
                                        alt="Product image" class="product-image">
                                </a>

                                <div class="product-action-vertical">
                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to
                                            wishlist</span></a>
                                </div><!-- End .product-action -->

                                <div class="product-action">
                                    <a href="popup/quickView.html" class="btn-product btn-quickview"
                                        title="Quick view"><span>quick view</span></a>
                                </div><!-- End .product-action -->
                            </figure><!-- End .product-media -->

                            <div class="product-body">
                                <h3 class="product-title"><a href="product.html">Flow Slim Armchair</a></h3>
                                <!-- End .product-title -->

                                <div class="product-action">
                                    <a href="#" class="btn-product btn-cart"><span>add to cart</span><i
                                            class="icon-long-arrow-right"></i></a>
                                </div><!-- End .product-action -->
                            </div><!-- End .product-body -->
                        </div><!-- End .product -->
                    </div><!-- End .product-item -->

                    <div class="product-item lighting col-6 col-md-4 col-lg-3">
                        <div class="product product-4">
                            <figure class="product-media">
                                <span class="product-label">Out of stock</span>
                                <a href="product.html">
                                    <img src="assets/book/images/demos/demo-11/products/product-2.jpg"
                                        alt="Product image" class="product-image">
                                </a>

                                <div class="product-action-vertical">
                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to
                                            wishlist</span></a>
                                </div><!-- End .product-action -->

                                <div class="product-action">
                                    <a href="popup/quickView.html" class="btn-product btn-quickview"
                                        title="Quick view"><span>quick view</span></a>
                                </div><!-- End .product-action -->
                            </figure><!-- End .product-media -->

                            <div class="product-body">
                                <h3 class="product-title"><a href="product.html">Swirl Suspension lamp</a></h3>
                                <!-- End .product-title -->
                                <div class="product-price">
                                    <div class="out-price">$446.00</div><!-- End .out-price -->
                                </div><!-- End .product-price -->

                                <div class="product-action">
                                    <a href="#" class="btn-product btn-cart"><span>add to cart</span><i
                                            class="icon-long-arrow-right"></i></a>
                                </div><!-- End .product-action -->
                            </div><!-- End .product-body -->
                        </div><!-- End .product -->
                    </div><!-- End .product-item -->

                    <div class="product-item furniture col-6 col-md-4 col-lg-3">
                        <div class="product product-4">
                            <figure class="product-media">
                                <a href="product.html">
                                    <img src="assets/book/images/demos/demo-11/products/product-3.jpg"
                                        alt="Product image" class="product-image">
                                </a>

                                <div class="product-action-vertical">
                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to
                                            wishlist</span></a>
                                </div><!-- End .product-action -->

                                <div class="product-action">
                                    <a href="popup/quickView.html" class="btn-product btn-quickview"
                                        title="Quick view"><span>quick view</span></a>
                                </div><!-- End .product-action -->
                            </figure><!-- End .product-media -->

                            <div class="product-body">
                                <h3 class="product-title"><a href="product.html">Block Side Table/Trolley</a></h3>
                                <!-- End .product-title -->
                                <div class="product-price">
                                    $229.00
                                </div><!-- End .product-price -->
                                <div class="product-nav product-nav-dots">
                                    <a href="#" class="active" style="background: #333333;"><span class="sr-only">Color
                                            name</span></a>
                                    <a href="#" style="background: #e2e2e2;"><span class="sr-only">Color name</span></a>
                                </div><!-- End .product-nav -->

                                <div class="product-action">
                                    <a href="#" class="btn-product btn-cart"><span>add to cart</span><i
                                            class="icon-long-arrow-right"></i></a>
                                </div><!-- End .product-action -->
                            </div><!-- End .product-body -->
                        </div><!-- End .product -->
                    </div><!-- End .product-item -->

                    <div class="product-item accessories lighting sale col-6 col-md-4 col-lg-3">
                        <div class="product product-4">
                            <figure class="product-media">
                                <span class="product-label">Sale</span>
                                <a href="product.html">
                                    <img src="assets/book/images/demos/demo-11/products/product-4.jpg"
                                        alt="Product image" class="product-image">
                                </a>

                                <div class="product-action-vertical">
                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to
                                            wishlist</span></a>
                                </div><!-- End .product-action -->

                                <div class="product-action">
                                    <a href="popup/quickView.html" class="btn-product btn-quickview"
                                        title="Quick view"><span>quick view</span></a>
                                </div><!-- End .product-action -->
                            </figure><!-- End .product-media -->

                            <div class="product-body">
                                <h3 class="product-title"><a href="product.html">Madra Log Holder</a></h3>
                                <!-- End .product-title -->
                                <div class="product-price">
                                    <span class="new-price">$103.00</span>
                                    <span class="old-price">Was $130.00</span>
                                </div><!-- End .product-price -->
                                <div class="product-nav product-nav-dots">
                                    <a href="#" class="active" style="background: #333333;"><span class="sr-only">Color
                                            name</span></a>
                                    <a href="#" style="background: #a48264;"><span class="sr-only">Color name</span></a>
                                </div><!-- End .product-nav -->

                                <div class="product-action">
                                    <a href="#" class="btn-product btn-cart"><span>add to cart</span><i
                                            class="icon-long-arrow-right"></i></a>
                                </div><!-- End .product-action -->
                            </div><!-- End .product-body -->
                        </div><!-- End .product -->
                    </div><!-- End .product-item -->

                    <div class="product-item furniture sale col-6 col-md-4 col-lg-3">
                        <div class="product product-4">
                            <figure class="product-media">
                                <span class="product-label">Sale</span>
                                <a href="product.html">
                                    <img src="assets/book/images/demos/demo-11/products/product-5.jpg"
                                        alt="Product image" class="product-image">
                                </a>

                                <div class="product-action-vertical">
                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to
                                            wishlist</span></a>
                                </div><!-- End .product-action -->

                                <div class="product-action">
                                    <a href="popup/quickView.html" class="btn-product btn-quickview"
                                        title="Quick view"><span>quick view</span></a>
                                </div><!-- End .product-action -->
                            </figure><!-- End .product-media -->

                            <div class="product-body">
                                <h3 class="product-title"><a href="product.html">Foldable Tray Table</a></h3>
                                <!-- End .product-title -->
                                <div class="product-price">
                                    <span class="new-price">$320.00</span>
                                    <span class="old-price">Was $480.00</span>
                                </div><!-- End .product-price -->
                                <div class="product-nav product-nav-dots">
                                    <a href="#" class="active" style="background: #333333;"><span class="sr-only">Color
                                            name</span></a>
                                    <a href="#" style="background: #cba374;"><span class="sr-only">Color name</span></a>
                                </div><!-- End .product-nav -->

                                <div class="product-action">
                                    <a href="#" class="btn-product btn-cart"><span>add to cart</span><i
                                            class="icon-long-arrow-right"></i></a>
                                </div><!-- End .product-action -->
                            </div><!-- End .product-body -->
                        </div><!-- End .product -->
                    </div><!-- End .product-item -->

                    <div class="product-item furniture accessories col-6 col-md-4 col-lg-3">
                        <div class="product product-4">
                            <figure class="product-media">
                                <a href="product.html">
                                    <img src="assets/book/images/demos/demo-11/products/product-6.jpg"
                                        alt="Product image" class="product-image">
                                </a>

                                <div class="product-action-vertical">
                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to
                                            wishlist</span></a>
                                </div><!-- End .product-action -->

                                <div class="product-action">
                                    <a href="popup/quickView.html" class="btn-product btn-quickview"
                                        title="Quick view"><span>quick view</span></a>
                                </div><!-- End .product-action -->
                            </figure><!-- End .product-media -->

                            <div class="product-body">
                                <h3 class="product-title"><a href="product.html">Original Stonewashed Beanbag</a></h3>
                                <!-- End .product-title -->
                                <div class="product-price">
                                    $209.00
                                </div><!-- End .product-price -->
                                <div class="product-action">
                                    <a href="#" class="btn-product btn-cart"><span>add to cart</span><i
                                            class="icon-long-arrow-right"></i></a>
                                </div><!-- End .product-action -->
                            </div><!-- End .product-body -->
                        </div><!-- End .product -->
                    </div><!-- End .product-item -->

                    <div class="product-item accessories lighting col-6 col-md-4 col-lg-3">
                        <div class="product product-4">
                            <figure class="product-media">
                                <a href="product.html">
                                    <img src="assets/book/images/demos/demo-11/products/product-7.jpg"
                                        alt="Product image" class="product-image">
                                </a>

                                <div class="product-action-vertical">
                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to
                                            wishlist</span></a>
                                </div><!-- End .product-action -->

                                <div class="product-action">
                                    <a href="popup/quickView.html" class="btn-product btn-quickview"
                                        title="Quick view"><span>quick view</span></a>
                                </div><!-- End .product-action -->
                            </figure><!-- End .product-media -->

                            <div class="product-body">
                                <h3 class="product-title"><a href="product.html">Wingback Chair</a></h3>
                                <!-- End .product-title -->
                                <div class="product-price">
                                    $2450.00
                                </div><!-- End .product-price -->
                                <div class="product-nav product-nav-dots">
                                    <a href="#" class="active" style="background: #cc9999;"><span class="sr-only">Color
                                            name</span></a>
                                    <a href="#" style="background: #999999;"><span class="sr-only">Color name</span></a>
                                </div><!-- End .product-nav -->

                                <div class="product-action">
                                    <a href="#" class="btn-product btn-cart"><span>add to cart</span><i
                                            class="icon-long-arrow-right"></i></a>
                                </div><!-- End .product-action -->
                            </div><!-- End .product-body -->
                        </div><!-- End .product -->
                    </div><!-- End .product-item -->

                    <div class="product-item furniture sale col-6 col-md-4 col-lg-3">
                        <div class="product product-4">
                            <figure class="product-media">
                                <a href="product.html">
                                    <img src="assets/book/images/demos/demo-11/products/product-8.jpg"
                                        alt="Product image" class="product-image">
                                </a>

                                <div class="product-action-vertical">
                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to
                                            wishlist</span></a>
                                </div><!-- End .product-action -->

                                <div class="product-action">
                                    <a href="popup/quickView.html" class="btn-product btn-quickview"
                                        title="Quick view"><span>quick view</span></a>
                                </div><!-- End .product-action -->
                            </figure><!-- End .product-media -->

                            <div class="product-body">
                                <h3 class="product-title"><a href="product.html">Cushion Set 3 Pieces</a></h3>
                                <!-- End .product-title -->
                                <div class="product-price">
                                    $99.00
                                </div><!-- End .product-price -->
                                <div class="product-action">
                                    <a href="#" class="btn-product btn-cart"><span>add to cart</span><i
                                            class="icon-long-arrow-right"></i></a>
                                </div><!-- End .product-action -->
                            </div><!-- End .product-body -->
                        </div><!-- End .product -->
                    </div><!-- End .product-item -->

                    <div class="product-item furniture accessories col-6 col-md-4 col-lg-3">
                        <div class="product product-4">
                            <figure class="product-media">
                                <a href="product.html">
                                    <img src="assets/book/images/demos/demo-11/products/product-9.jpg"
                                        alt="Product image" class="product-image">
                                </a>

                                <div class="product-action-vertical">
                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to
                                            wishlist</span></a>
                                </div><!-- End .product-action -->

                                <div class="product-action">
                                    <a href="popup/quickView.html" class="btn-product btn-quickview"
                                        title="Quick view"><span>quick view</span></a>
                                </div><!-- End .product-action -->
                            </figure><!-- End .product-media -->

                            <div class="product-body">
                                <h3 class="product-title"><a href="product.html">Garden Armchair</a></h3>
                                <!-- End .product-title -->
                                <div class="product-price">
                                    $94.00
                                </div><!-- End .product-price -->
                                <div class="product-action">
                                    <a href="#" class="btn-product btn-cart"><span>add to cart</span><i
                                            class="icon-long-arrow-right"></i></a>
                                </div><!-- End .product-action -->
                            </div><!-- End .product-body -->
                        </div><!-- End .product -->
                    </div><!-- End .product-item -->

                    <div class="product-item accessories col-6 col-md-4 col-lg-3">
                        <div class="product product-4">
                            <figure class="product-media">
                                <a href="product.html">
                                    <img src="assets/book/images/demos/demo-11/products/product-10.jpg"
                                        alt="Product image" class="product-image">
                                </a>

                                <div class="product-action-vertical">
                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to
                                            wishlist</span></a>
                                </div><!-- End .product-action -->

                                <div class="product-action">
                                    <a href="popup/quickView.html" class="btn-product btn-quickview"
                                        title="Quick view"><span>quick view</span></a>
                                </div><!-- End .product-action -->
                            </figure><!-- End .product-media -->

                            <div class="product-body">
                                <h3 class="product-title"><a href="product.html">Roots Sofa Bed</a></h3>
                                <!-- End .product-title -->
                                <div class="product-price">
                                    $337.00
                                </div><!-- End .product-price -->
                                <div class="product-action">
                                    <a href="#" class="btn-product btn-cart"><span>add to cart</span><i
                                            class="icon-long-arrow-right"></i></a>
                                </div><!-- End .product-action -->
                            </div><!-- End .product-body -->
                        </div><!-- End .product -->
                    </div><!-- End .product-item -->

                    <div class="product-item lighting sale col-6 col-md-4 col-lg-3">
                        <div class="product product-4">
                            <figure class="product-media">
                                <a href="product.html">
                                    <img src="assets/book/images/demos/demo-11/products/product-11.jpg"
                                        alt="Product image" class="product-image">
                                </a>

                                <div class="product-action-vertical">
                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to
                                            wishlist</span></a>
                                </div><!-- End .product-action -->

                                <div class="product-action">
                                    <a href="popup/quickView.html" class="btn-product btn-quickview"
                                        title="Quick view"><span>quick view</span></a>
                                </div><!-- End .product-action -->
                            </figure><!-- End .product-media -->

                            <div class="product-body">
                                <h3 class="product-title"><a href="product.html">Butler Stool Ladder</a></h3>
                                <!-- End .product-title -->
                                <div class="product-price">
                                    $251.00
                                </div><!-- End .product-price -->
                                <div class="product-action">
                                    <a href="#" class="btn-product btn-cart"><span>add to cart</span><i
                                            class="icon-long-arrow-right"></i></a>
                                </div><!-- End .product-action -->
                            </div><!-- End .product-body -->
                        </div><!-- End .product -->
                    </div><!-- End .product-item -->

                    <div class="product-item lighting sale col-6 col-md-4 col-lg-3">
                        <div class="product product-4">
                            <figure class="product-media">
                                <span class="product-label">Sale</span>
                                <a href="product.html">
                                    <img src="assets/book/images/demos/demo-11/products/product-12.jpg"
                                        alt="Product image" class="product-image">
                                </a>

                                <div class="product-action-vertical">
                                    <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to
                                            wishlist</span></a>
                                </div><!-- End .product-action -->

                                <div class="product-action">
                                    <a href="popup/quickView.html" class="btn-product btn-quickview"
                                        title="Quick view"><span>quick view</span></a>
                                </div><!-- End .product-action -->
                            </figure><!-- End .product-media -->

                            <div class="product-body">
                                <h3 class="product-title"><a href="product.html">Carronade Large Suspension Lamp</a>
                                </h3><!-- End .product-title -->
                                <div class="product-price">
                                    <span class="new-price">$892.00</span>
                                    <span class="old-price">Was $939.00</span>
                                </div><!-- End .product-price -->
                                <div class="product-nav product-nav-dots">
                                    <a href="#" class="active" style="background: #dddad5;"><span class="sr-only">Color
                                            name</span></a>
                                    <a href="#" style="background: #825a45;"><span class="sr-only">Color name</span></a>
                                </div><!-- End .product-nav -->

                                <div class="product-action">
                                    <a href="#" class="btn-product btn-cart"><span>add to cart</span><i
                                            class="icon-long-arrow-right"></i></a>
                                </div><!-- End .product-action -->
                            </div><!-- End .product-body -->
                        </div><!-- End .product -->
                    </div><!-- End .product-item -->
                    @endif
                </div><!-- End .products-container -->
            </div><!-- End .container -->

            <div class="more-container text-center mt-0 mb-7">
                <a href="category.html" class="btn btn-outline-dark-3 btn-more"><span>more products</span><i
                        class="la la-refresh"></i></a>
            </div><!-- End .more-container -->
        </main><!-- End .main -->

        <footer class="footer footer-2 book-footer">
            <div class="footer-newsletter">
                <div class="container">
                    <i class="la la-envelope newsletter-icon" aria-hidden="true"></i>
                    <h3 class="title">Subscribe for Our Newsletter</h3>
                    <p class="title-desc">Learn about new offers and get more deals by joining our newsletter</p>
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
                                <p>Welcome to Bookstore — your trusted online bookshop offering quality reads,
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
                                <h4 class="widget-title">Information</h4>
                                <ul class="widget-list">
                                    <li><a href="#">About Bookstore</a></li>
                                    <li><a href="#">How to Order</a></li>
                                    <li><a href="#">FAQ</a></li>
                                    <li><a href="mailto:prumrathana701@gmail.com">Contact us</a></li>
                                    <li><a href="{{ route('login') }}">Log in</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-4 col-6 footer-links-column">
                            <div class="widget">
                                <h4 class="widget-title">Customer Service</h4>
                                <ul class="widget-list">
                                    <li><a href="#">Payment Methods</a></li>
                                    <li><a href="#">Money-back guarantee!</a></li>
                                    <li><a href="#">Returns</a></li>
                                    <li><a href="#">Shipping</a></li>
                                    <li><a href="#">Terms and conditions</a></li>
                                    <li><a href="#">Privacy Policy</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-4 col-6 footer-links-column">
                            <div class="widget">
                                <h4 class="widget-title">My Account</h4>
                                <ul class="widget-list">
                                    <li><a href="{{ route('login') }}">Sign In</a></li>
                                    <li><a href="{{ route('register') }}">Sign Up</a></li>
                                    <li><a href="#">View Cart</a></li>
                                    <li><a href="#">My Wishlist</a></li>
                                    <li><a href="mailto:prumrathana701@gmail.com">Help</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="container">
                    <p class="footer-copyright" style="margin-right: 1.6rem;">Copyright © {{ date('Y') }} Bookstore. All Rights Reserved. Developed by <strong>Prum Rathna</strong>.</p>
                    <ul class="footer-menu">
                        <li><a href="#">Terms Of Use</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>

                    <div class="social-icons social-icons-color">
                        <span class="social-media-label">Social Media</span>
                        <a href="#" class="social-icon social-facebook" title="Facebook" target="_blank"><i
                                class="icon-facebook-f"></i></a>
                        <a href="#" class="social-icon social-twitter" title="Twitter" target="_blank"><i
                                class="icon-twitter"></i></a>
                        <a href="#" class="social-icon social-instagram" title="Instagram" target="_blank"><i
                                class="icon-instagram"></i></a>
                        <a href="#" class="social-icon social-youtube" title="Youtube" target="_blank"><i
                                class="icon-youtube"></i></a>
                        <a href="#" class="social-icon social-pinterest" title="Pinterest" target="_blank"><i
                                class="icon-pinterest"></i></a>
                    </div>
                </div>
            </div>
        </footer>
    </div><!-- End .page-wrapper -->
    <button id="scroll-top" title="Back to Top"><i class="icon-arrow-up"></i></button>

    <!-- Mobile Menu -->
    <div class="mobile-menu-overlay"></div><!-- End .mobil-menu-overlay -->

    <div class="mobile-menu-container">
        <div class="mobile-menu-wrapper">
            <span class="mobile-menu-close"><i class="icon-close"></i></span>

            <form action="#" method="get" class="mobile-search">
                <label for="mobile-search" class="sr-only">Search</label>
                <input type="search" class="form-control" name="mobile-search" id="mobile-search"
                    placeholder="Search in..." required>
                <button class="btn btn-primary" type="submit"><i class="icon-search"></i></button>
            </form>

            <nav class="mobile-nav">
                <ul class="mobile-menu">
                    <li class="active">
                        <a href="index.html">Home</a>

                        <ul>
                            <li><a href="index-1.html">01 - furniture store</a></li>
                            <li><a href="index-2.html">02 - furniture store</a></li>
                            <li><a href="index-3.html">03 - electronic store</a></li>
                            <li><a href="index-4.html">04 - electronic store</a></li>
                            <li><a href="index-5.html">05 - fashion store</a></li>
                            <li><a href="index-6.html">06 - fashion store</a></li>
                            <li><a href="index-7.html">07 - fashion store</a></li>
                            <li><a href="index-8.html">08 - fashion store</a></li>
                            <li><a href="index-9.html">09 - fashion store</a></li>
                            <li><a href="index-10.html">10 - shoes store</a></li>
                            <li><a href="index-11.html">11 - furniture simple store</a></li>
                            <li><a href="index-12.html">12 - fashion simple store</a></li>
                            <li><a href="index-13.html">13 - market</a></li>
                            <li><a href="index-14.html">14 - market fullwidth</a></li>
                            <li><a href="index-15.html">15 - lookbook 1</a></li>
                            <li><a href="index-16.html">16 - lookbook 2</a></li>
                            <li><a href="index-17.html">17 - fashion store</a></li>
                            <li><a href="index-18.html">18 - fashion store (with sidebar)</a></li>
                            <li><a href="index-19.html">19 - games store</a></li>
                            <li><a href="index-20.html">20 - book store</a></li>
                            <li><a href="index-21.html">21 - sport store</a></li>
                            <li><a href="index-22.html">22 - tools store</a></li>
                            <li><a href="index-23.html">23 - fashion left navigation store</a></li>
                            <li><a href="index-24.html">24 - extreme sport store</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="category.html">Shop</a>
                        <ul>
                            <li><a href="category-list.html">Shop List</a></li>
                            <li><a href="category-2cols.html">Shop Grid 2 Columns</a></li>
                            <li><a href="category.html">Shop Grid 3 Columns</a></li>
                            <li><a href="category-4cols.html">Shop Grid 4 Columns</a></li>
                            <li><a href="category-boxed.html"><span>Shop Boxed No Sidebar<span
                                            class="tip tip-hot">Hot</span></span></a></li>
                            <li><a href="category-fullwidth.html">Shop Fullwidth No Sidebar</a></li>
                            <li><a href="product-category-boxed.html">Product Category Boxed</a></li>
                            <li><a href="product-category-fullwidth.html"><span>Product Category Fullwidth<span
                                            class="tip tip-new">New</span></span></a></li>
                            <li><a href="cart.html">Cart</a></li>
                            <li><a href="checkout.html">Checkout</a></li>
                            <li><a href="wishlist.html">Wishlist</a></li>
                            <li><a href="#">Lookbook</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="product.html" class="sf-with-ul">Product</a>
                        <ul>
                            <li><a href="product.html">Default</a></li>
                            <li><a href="product-centered.html">Centered</a></li>
                            <li><a href="product-extended.html"><span>Extended Info<span
                                            class="tip tip-new">New</span></span></a></li>
                            <li><a href="product-gallery.html">Gallery</a></li>
                            <li><a href="product-sticky.html">Sticky Info</a></li>
                            <li><a href="product-sidebar.html">Boxed With Sidebar</a></li>
                            <li><a href="product-fullwidth.html">Full Width</a></li>
                            <li><a href="product-masonry.html">Masonry Sticky Info</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Pages</a>
                        <ul>
                            <li>
                                <a href="about.html">About</a>

                                <ul>
                                    <li><a href="about.html">About 01</a></li>
                                    <li><a href="about-2.html">About 02</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="contact.html">Contact</a>

                                <ul>
                                    <li><a href="contact.html">Contact 01</a></li>
                                    <li><a href="contact-2.html">Contact 02</a></li>
                                </ul>
                            </li>
                            <li><a href="{{ route('login') }}">Sign in</a></li>
                            <li><a href="{{ route('register') }}">Sign up</a></li>
                            <li><a href="faq.html">FAQs</a></li>
                            <li><a href="404.html">Error 404</a></li>
                            <li><a href="coming-soon.html">Coming Soon</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="blog.html">Blog</a>

                        <ul>
                            <li><a href="blog.html">Classic</a></li>
                            <li><a href="blog-listing.html">Listing</a></li>
                            <li>
                                <a href="#">Grid</a>
                                <ul>
                                    <li><a href="blog-grid-2cols.html">Grid 2 columns</a></li>
                                    <li><a href="blog-grid-3cols.html">Grid 3 columns</a></li>
                                    <li><a href="blog-grid-4cols.html">Grid 4 columns</a></li>
                                    <li><a href="blog-grid-sidebar.html">Grid sidebar</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#">Masonry</a>
                                <ul>
                                    <li><a href="blog-masonry-2cols.html">Masonry 2 columns</a></li>
                                    <li><a href="blog-masonry-3cols.html">Masonry 3 columns</a></li>
                                    <li><a href="blog-masonry-4cols.html">Masonry 4 columns</a></li>
                                    <li><a href="blog-masonry-sidebar.html">Masonry sidebar</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#">Mask</a>
                                <ul>
                                    <li><a href="blog-mask-grid.html">Blog mask grid</a></li>
                                    <li><a href="blog-mask-masonry.html">Blog mask masonry</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#">Single Post</a>
                                <ul>
                                    <li><a href="single.html">Default with sidebar</a></li>
                                    <li><a href="single-fullwidth.html">Fullwidth no sidebar</a></li>
                                    <li><a href="single-fullwidth-sidebar.html">Fullwidth with sidebar</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="elements-list.html">Elements</a>
                        <ul>
                            <li><a href="elements-products.html">Products</a></li>
                            <li><a href="elements-typography.html">Typography</a></li>
                            <li><a href="elements-titles.html">Titles</a></li>
                            <li><a href="elements-banners.html">Banners</a></li>
                            <li><a href="elements-product-category.html">Product Category</a></li>
                            <li><a href="elements-video-banners.html">Video Banners</a></li>
                            <li><a href="elements-buttons.html">Buttons</a></li>
                            <li><a href="elements-accordions.html">Accordions</a></li>
                            <li><a href="elements-tabs.html">Tabs</a></li>
                            <li><a href="elements-testimonials.html">Testimonials</a></li>
                            <li><a href="elements-blog-posts.html">Blog Posts</a></li>
                            <li><a href="elements-portfolio.html">Portfolio</a></li>
                            <li><a href="elements-cta.html">Call to Action</a></li>
                            <li><a href="elements-icon-boxes.html">Icon Boxes</a></li>
                        </ul>
                    </li>
                </ul>
            </nav><!-- End .mobile-nav -->

            <div class="social-icons">
                <a href="#" class="social-icon" target="_blank" title="Facebook"><i class="icon-facebook-f"></i></a>
                <a href="#" class="social-icon" target="_blank" title="Twitter"><i class="icon-twitter"></i></a>
                <a href="#" class="social-icon" target="_blank" title="Instagram"><i class="icon-instagram"></i></a>
                <a href="#" class="social-icon" target="_blank" title="Youtube"><i class="icon-youtube"></i></a>
            </div><!-- End .social-icons -->
        </div><!-- End .mobile-menu-wrapper -->
    </div><!-- End .mobile-menu-container -->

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
                                    </div><!-- .End .input-group-append -->
                                </div><!-- .End .input-group -->
                            </form>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="register-policy-2" required>
                                <label class="custom-control-label" for="register-policy-2">Do not show this popup
                                    again</label>
                            </div><!-- End .custom-checkbox -->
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
    <script src="assets/book/js/jquery.min.js"></script>
    <script src="assets/book/js/bootstrap.bundle.min.js"></script>
    <script src="assets/book/js/jquery.hoverIntent.min.js"></script>
    <script src="assets/book/js/jquery.waypoints.min.js"></script>
    <script src="assets/book/js/superfish.min.js"></script>
    <script src="assets/book/js/owl.carousel.min.js"></script>
    <script src="assets/book/js/imagesloaded.pkgd.min.js"></script>
    <script src="assets/book/js/isotope.pkgd.min.js"></script>
    <script src="assets/book/js/wNumb.js"></script>
    <script src="assets/book/js/nouislider.min.js"></script>
    <script src="assets/book/js/bootstrap-input-spinner.js"></script>
    <script src="assets/book/js/jquery.magnific-popup.min.js"></script>

    <!-- Main JS File -->
    <script src="assets/book/js/main.js"></script>
    <script src="assets/book/js/demos/demo-11.js"></script>
    <script>
        (() => {
            const cartDropdown = document.querySelector('.cart-dropdown');
            const cartProducts = document.getElementById('book-cart-products');
            const cartCount = document.getElementById('book-cart-count');
            const cartHeaderTotal = document.getElementById('book-cart-header-total');
            const cartTotal = document.getElementById('book-cart-total');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            const formatPrice = (price) => `$${Number(price).toFixed(2)}`;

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

                    product.append(details, imageContainer);
                    cartProducts.appendChild(product);
                });
            };

            document.addEventListener('click', async (event) => {
                const button = event.target.closest('.book-add-to-cart');
                if (!button) {
                    return;
                }

                const feedback = button.parentElement.querySelector('.book-cart-feedback');
                button.disabled = true;
                feedback.textContent = '';

                try {
                    const response = await fetch(button.dataset.url, {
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

                    renderCart(result.items);
                    cartCount.textContent = result.count;
                    cartHeaderTotal.textContent = formatPrice(result.total);
                    cartTotal.textContent = formatPrice(result.total);
                    feedback.textContent = result.message;
                    button.disabled = result.addedQuantity >= result.stock;
                    button.textContent = button.disabled ? 'In Cart' : 'Add to Cart';

                    if (window.jQuery && window.jQuery.fn.dropdown) {
                        window.jQuery(cartDropdown.querySelector('.dropdown-toggle')).dropdown('show');
                    }
                } catch (error) {
                    button.disabled = false;
                    feedback.textContent = error.message;
                }
            });
        })();
    </script>
</body>


<!-- molla/index-11.html  22 Nov 2019 09:58:42 GMT -->

</html>