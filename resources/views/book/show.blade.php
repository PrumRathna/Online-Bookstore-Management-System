<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $product->proname }} | Book Store</title>
    <link rel="stylesheet" href="{{ asset('assets/book/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/book/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/book/css/demos/demo-11.css') }}">
    <style>
        .book-detail-page {
            padding: 3rem 0 5rem;
            background: #fff;
        }

        .book-breadcrumb {
            margin-bottom: 1.5rem;
            color: #777;
            font-size: 1.3rem;
        }

        .book-breadcrumb a {
            color: inherit;
        }

        .book-gallery {
            display: grid;
            grid-template-columns: 76px minmax(0, 1fr);
            gap: 1.2rem;
            align-items: start;
        }

        .book-thumbnails {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .book-thumbnail {
            padding: 0.25rem;
            border: 1px solid #ddd;
            background: #fff;
            cursor: pointer;
        }

        .book-thumbnail.active,
        .book-thumbnail:focus-visible {
            border: 2px solid #333;
            outline: none;
        }

        .book-thumbnail img {
            display: block;
            width: 100%;
            height: 90px;
            object-fit: cover;
        }

        .book-main-image {
            display: flex;
            min-height: 520px;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #f7f7f7;
        }

        .book-main-image img {
            width: 100%;
            height: 600px;
            object-fit: contain;
        }

        .book-info {
            padding: 0.5rem 0 0 1.2rem;
        }

        .book-category {
            margin-bottom: 0.6rem;
            color: #777;
            font-size: 1.3rem;
        }

        .book-title {
            margin-bottom: 1rem;
            color: #222;
            font-size: 2.5rem;
            line-height: 1.3;
        }

        .book-price {
            margin-bottom: 2rem;
            color: #222;
            font-size: 2rem;
            font-weight: 600;
        }

        .book-stock {
            margin-bottom: 1.5rem;
            font-size: 1.4rem;
        }

        .book-buy-row {
            display: flex;
            gap: 1rem;
            margin: 1.5rem 0 2rem;
        }

        .book-quantity {
            width: 84px;
            min-height: 48px;
            border: 1px solid #ddd;
            padding: 0.6rem;
        }

        .book-buy-row .btn {
            min-width: 190px;
        }

        .book-information {
            margin-top: 2rem;
            border-top: 1px solid #e5e5e5;
        }

        .book-information-row {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.2rem 0;
            border-bottom: 1px solid #e5e5e5;
            font-size: 1.35rem;
        }

        .book-information-row strong {
            color: #333;
        }

        @media (max-width: 767.98px) {
            .book-detail-page {
                padding-top: 1.5rem;
            }

            .book-gallery {
                grid-template-columns: 58px minmax(0, 1fr);
                gap: 0.7rem;
            }

            .book-thumbnail img {
                height: 70px;
            }

            .book-main-image {
                min-height: 360px;
            }

            .book-main-image img {
                height: 420px;
            }

            .book-info {
                padding: 2rem 0 0;
            }
        }
    </style>
</head>

<body>
    <div class="page-wrapper">
        <header class="header header-7">
            <div class="header-middle sticky-header">
                <div class="container d-flex align-items-center justify-content-between">
                    <a href="{{ route('book') }}" class="logo" style="display:inline-flex;align-items:center;">
                        <img src="{{ asset('assets/book/images/mbook-logo.png') }}" alt="MBOOK Logo"
                            style="height:52px;width:auto;object-fit:contain;">
                    </a>
                    <a href="{{ route('book') }}" class="btn btn-outline-dark">Back to books</a>
                </div>
            </div>
        </header>

        <main class="book-detail-page">
            <div class="container">
                <nav class="book-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('book') }}">Home</a>
                    <span class="mx-2">&gt;</span>
                    @if ($product->category)
                        <span>{{ $product->category->catetitle }}</span>
                        <span class="mx-2">&gt;</span>
                    @endif
                    <span>{{ $product->proname }}</span>
                </nav>

                <div class="row">
                    <div class="col-lg-7">
                        <div class="book-gallery">
                            <div class="book-thumbnails" aria-label="Book images">
                                @foreach ($images as $index => $image)
                                    <button type="button" class="book-thumbnail {{ $loop->first ? 'active' : '' }}"
                                        data-book-image="{{ $image }}" aria-label="Show book image {{ $index + 1 }}"
                                        aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                                        <img src="{{ $image }}" alt="">
                                    </button>
                                @endforeach
                            </div>
                            <div class="book-main-image">
                                <img id="bookMainImage" src="{{ $images->first() }}" alt="{{ $product->proname }}">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <section class="book-info" aria-labelledby="bookTitle">
                            <div class="book-category">
                                {{ $product->category?->catetitle ?? 'Books' }}
                            </div>
                            <h1 class="book-title" id="bookTitle">{{ $product->proname }}</h1>
                            @if ($product->author)
                                <p class="book-author">by {{ $product->author }}</p>
                            @endif
                            <div class="book-price">${{ number_format((float) $product->price, 2) }}</div>

                            <div class="book-stock">
                                @if ($product->qty > 0)
                                    <span class="text-success">In stock</span>
                                    <span class="text-muted">({{ $product->qty }} available)</span>
                                @else
                                    <span class="text-danger">Currently out of stock</span>
                                @endif
                            </div>

                            @if ($product->qty > 0)
                                <form class="book-buy-row" action="#" method="GET"
                                    onsubmit="return false;">
                                    <label class="visually-hidden" for="bookQuantity">Quantity</label>
                                    <input class="book-quantity" id="bookQuantity" type="number" min="1"
                                        max="{{ $product->qty }}" value="1">
                                    <button type="button" class="btn btn-primary" disabled
                                        title="Online ordering is not configured yet">
                                        Online ordering unavailable
                                    </button>
                                </form>
                            @endif

                            <div class="book-information">
                                @if ($product->isbn)
                                    <div class="book-information-row">
                                        <strong>ISBN</strong>
                                        <span>{{ $product->isbn }}</span>
                                    </div>
                                @endif
                                <div class="book-information-row">
                                    <strong>Category</strong>
                                    <span>{{ $product->category?->catetitle ?? 'Uncategorized' }}</span>
                                </div>
                                <div class="book-information-row">
                                    <strong>Availability</strong>
                                    <span>{{ $product->qty > 0 ? 'In stock' : 'Out of stock' }}</span>
                                </div>
                                <div class="book-information-row">
                                    <strong>Product number</strong>
                                    <span>{{ $product->proid }}</span>
                                </div>
                            </div>

                            @if ($product->description)
                                <section class="book-description mt-4" aria-labelledby="descriptionTitle">
                                    <h2 class="h4" id="descriptionTitle">About this book</h2>
                                    <p class="text-muted">{{ $product->description }}</p>
                                </section>
                            @endif

                            <a href="{{ route('book') }}" class="btn btn-outline-dark mt-3">Continue browsing</a>
                        </section>
                    </div>
                </div>
            </div>
        </main>

        <footer class="footer footer-2">
            <div class="footer-bottom">
                <div class="container">
                    <p class="footer-copyright">Book Store</p>
                </div>
            </div>
        </footer>
    </div>

    <script>
        document.querySelectorAll('[data-book-image]').forEach((thumbnail) => {
            thumbnail.addEventListener('click', () => {
                document.getElementById('bookMainImage').src = thumbnail.dataset.bookImage;
                document.querySelectorAll('[data-book-image]').forEach((button) => {
                    button.classList.remove('active');
                    button.setAttribute('aria-pressed', 'false');
                });
                thumbnail.classList.add('active');
                thumbnail.setAttribute('aria-pressed', 'true');
            });
        });
    </script>
</body>

</html>
