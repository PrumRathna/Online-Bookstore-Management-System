<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $product->proname }} | MBOOK</title>
    <link rel="stylesheet" href="{{ asset('assets/book/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/book/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/book/css/demos/demo-11.css') }}">
    <style>
        :root {
            --mbook-navy: #0b1026;
            --mbook-indigo: #2f4be0;
            --mbook-indigo-soft: #eef2ff;
            --mbook-teal: #0d9488;
            --mbook-slate: #5a6380;
            --mbook-border: #e6eaf5;
            --mbook-bg: #f6f8fd;
        }

        .mbook-nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .mbook-nav-links a {
            color: var(--mbook-navy);
            font-size: 1.4rem;
            font-weight: 600;
        }

        .mbook-nav-links a:hover {
            color: var(--mbook-indigo);
        }

        .mbook-cart-pill {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            padding: .7rem 1.4rem;
            border-radius: 999px;
            background: var(--mbook-indigo-soft);
            color: var(--mbook-indigo);
            font-size: 1.3rem;
            font-weight: 700;
        }

        .book-detail-page {
            padding: 3rem 0 5.5rem;
            background: #fff;
        }

        .book-breadcrumb {
            margin-bottom: 2rem;
            color: var(--mbook-slate);
            font-size: 1.3rem;
        }

        .book-breadcrumb a {
            color: var(--mbook-indigo);
            font-weight: 600;
        }

        .book-gallery {
            display: grid;
            grid-template-columns: 78px minmax(0, 1fr);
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
            border: 1.5px solid var(--mbook-border);
            border-radius: .6rem;
            background: #fff;
            cursor: pointer;
        }

        .book-thumbnail.active,
        .book-thumbnail:focus-visible {
            border-color: var(--mbook-indigo);
            outline: none;
        }

        .book-thumbnail img {
            display: block;
            width: 100%;
            height: 92px;
            border-radius: .4rem;
            object-fit: cover;
        }

        .book-main-image {
            display: flex;
            min-height: 500px;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid var(--mbook-border);
            border-radius: 1.2rem;
            background: var(--mbook-bg);
            padding: 2rem;
        }

        .book-main-image img {
            width: 100%;
            max-height: 560px;
            object-fit: contain;
        }

        .book-info {
            padding: 0.5rem 0 0 1.4rem;
        }

        .book-category-pill {
            display: inline-block;
            margin-bottom: 1rem;
            padding: .3rem 1rem;
            border-radius: 999px;
            background: var(--mbook-indigo-soft);
            color: var(--mbook-indigo);
            font-size: 1.2rem;
            font-weight: 700;
        }

        .book-title {
            margin-bottom: .6rem;
            color: var(--mbook-navy);
            font-size: 2.8rem;
            font-weight: 800;
            line-height: 1.25;
        }

        .book-author {
            margin-bottom: 1.4rem;
            color: var(--mbook-slate);
            font-size: 1.5rem;
        }

        .book-price {
            margin-bottom: 1.6rem;
            color: var(--mbook-navy);
            font-size: 2.4rem;
            font-weight: 800;
        }

        .book-stock {
            margin-bottom: 1.6rem;
            font-size: 1.4rem;
            font-weight: 600;
        }

        .book-buy-row {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin: 1.5rem 0 1rem;
        }

        .book-quantity {
            width: 88px;
            height: 48px;
            border: 1.5px solid #d5dcf5;
            border-radius: 999px;
            padding: 0 1.4rem;
            font-size: 1.4rem;
            font-weight: 700;
            text-align: center;
        }

        .book-add-btn {
            min-width: 210px;
            height: 48px;
            padding: 0 2.4rem;
            border: 0;
            border-radius: 999px;
            background: var(--mbook-navy);
            color: #fff;
            font-size: 1.4rem;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s ease, transform .15s ease;
        }

        .book-add-btn:hover:not(:disabled) {
            background: var(--mbook-indigo);
            transform: translateY(-1px);
        }

        .book-add-btn:disabled {
            background: #e5e7eb;
            color: #6b7280;
            cursor: not-allowed;
        }

        .detail-cart-feedback {
            min-height: 2rem;
            margin-bottom: 1.2rem;
            color: var(--mbook-teal);
            font-size: 1.35rem;
            font-weight: 600;
        }

        .detail-cart-feedback.is-error {
            color: #b91c1c;
        }

        .book-information {
            margin-top: 2rem;
            border-top: 1px solid var(--mbook-border);
        }

        .book-information-row {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.2rem 0;
            border-bottom: 1px solid var(--mbook-border);
            font-size: 1.35rem;
        }

        .book-information-row strong {
            color: var(--mbook-navy);
        }

        .related-section {
            margin-top: 5rem;
            padding-top: 3.5rem;
            border-top: 1px solid var(--mbook-border);
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .related-card {
            display: flex;
            flex-direction: column;
            padding: 1.1rem;
            border: 1px solid var(--mbook-border);
            border-radius: 1rem;
            background: #fff;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .related-card:hover {
            transform: translateY(-.25rem);
            box-shadow: 0 1rem 2.4rem rgba(11, 16, 38, .08);
        }

        .related-card img {
            width: 100%;
            aspect-ratio: 3 / 4;
            object-fit: contain;
            background: var(--mbook-bg);
            border-radius: .7rem;
            padding: .8rem;
            margin-bottom: 1rem;
        }

        .related-card h3 {
            margin: 0 0 .4rem;
            color: var(--mbook-navy);
            font-size: 1.4rem;
            font-weight: 700;
        }

        .related-card span {
            margin-top: auto;
            color: var(--mbook-indigo);
            font-size: 1.5rem;
            font-weight: 800;
        }

        .mbook-detail-footer {
            background: #0b1026;
            color: #c8d0eb;
            padding: 2rem 0;
            text-align: center;
            font-size: 1.3rem;
        }

        .mbook-detail-footer strong {
            color: #fff;
        }

        @media (max-width: 991.98px) {
            .related-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {
            .mbook-nav-links {
                display: none;
            }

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

            .book-info {
                padding: 2rem 0 0;
            }
        }
    </style>
</head>

<body>
    <div class="page-wrapper">
        <header class="header header-7">
            <div class="header-middle sticky-header" style="border-bottom: 1px solid #e6eaf5;">
                <div class="container d-flex align-items-center justify-content-between py-2">
                    <a href="{{ route('book') }}" class="logo" style="display:inline-flex;align-items:center;">
                        <img src="{{ asset('assets/book/images/mbook-logo.png') }}" alt="MBOOK Logo"
                            style="height:52px;width:auto;object-fit:contain;">
                    </a>

                    <nav class="mbook-nav-links" aria-label="Bookstore navigation">
                        <a href="{{ route('book') }}">Home</a>
                        <a href="{{ route('book') }}#catalog">All Books</a>
                        @if ($product->category)
                            <a href="{{ route('book', ['category' => $product->category->cateid]) }}#catalog">
                                {{ $product->category->catetitle }}
                            </a>
                        @endif
                    </nav>

                    <div class="d-flex align-items-center" style="gap:.9rem;">
                        <a href="{{ route('book') }}#catalog" class="mbook-cart-pill">
                            <span>Cart</span>
                            <span id="detail-cart-count">{{ $cartCount }}</span>
                            <span>•</span>
                            <span id="detail-cart-total">${{ number_format($cartTotal, 2) }}</span>
                        </a>
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-outline-primary-2" style="border-radius:999px;">Sign in</a>
                        @else
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-primary-2" style="border-radius:999px;">Dashboard</a>
                            @endif
                        @endguest
                    </div>
                </div>
            </div>
        </header>

        <main class="book-detail-page">
            <div class="container">
                <nav class="book-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('book') }}">Home</a>
                    <span class="mx-2">/</span>
                    @if ($product->category)
                        <a href="{{ route('book', ['category' => $product->category->cateid]) }}#catalog">
                            {{ $product->category->catetitle }}
                        </a>
                        <span class="mx-2">/</span>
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
                            <div class="book-category-pill">
                                {{ $product->category?->catetitle ?? 'Books' }}
                            </div>
                            <h1 class="book-title" id="bookTitle">{{ $product->proname }}</h1>
                            @if ($product->author)
                                <p class="book-author">by {{ $product->author }}</p>
                            @endif
                            <div class="book-price">${{ number_format((float) $product->price, 2) }}</div>

                            <div class="book-stock">
                                @if ($product->qty > 5)
                                    <span style="color:#0f766e;">In stock</span>
                                    <span class="text-muted">({{ $product->qty }} available)</span>
                                @elseif ($product->qty > 0)
                                    <span style="color:#b45309;">Low stock</span>
                                    <span class="text-muted">(only {{ $product->qty }} left)</span>
                                @else
                                    <span style="color:#b91c1c;">Currently out of stock</span>
                                @endif
                            </div>

                            @if ($product->qty > 0)
                                <form class="book-buy-row" id="detailCartForm"
                                    data-url="{{ route('book.cart.add', $product) }}">
                                    <label class="sr-only" for="bookQuantity">Quantity</label>
                                    <input class="book-quantity" id="bookQuantity" name="quantity" type="number"
                                        min="1" max="{{ $product->qty }}" value="1">
                                    <button type="submit" class="book-add-btn" id="detailAddBtn">
                                        Add to Cart
                                    </button>
                                </form>
                                <div class="detail-cart-feedback" id="detailCartFeedback" aria-live="polite"></div>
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
                                    <strong>Book ID</strong>
                                    <span>#{{ $product->proid }}</span>
                                </div>
                            </div>

                            @if ($product->description)
                                <section class="book-description mt-4" aria-labelledby="descriptionTitle">
                                    <h2 class="h4" id="descriptionTitle" style="color:#0b1026;font-weight:700;">About this book</h2>
                                    <p class="text-muted" style="line-height:1.7;">{{ $product->description }}</p>
                                </section>
                            @endif

                            <a href="{{ route('book') }}#catalog" class="btn btn-outline-dark mt-3" style="border-radius:999px;padding:.8rem 2rem;">
                                Continue browsing
                            </a>
                        </section>
                    </div>
                </div>

                @if ($relatedBooks->isNotEmpty())
                    <section class="related-section" aria-labelledby="relatedBooksTitle">
                        <h2 id="relatedBooksTitle" style="color:#0b1026;font-size:2.2rem;font-weight:800;">More Books in This Category</h2>
                        <div class="related-grid">
                            @foreach ($relatedBooks as $related)
                                <a href="{{ route('book.product.show', $related) }}" class="related-card">
                                    <img src="{{ $related->img1 ? asset($related->img1) : asset('assets/book/images/demos/demo-11/products/product-1.jpg') }}"
                                        alt="{{ $related->proname }}">
                                    <h3>{{ $related->proname }}</h3>
                                    <span>${{ number_format((float) $related->price, 2) }}</span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>
        </main>

        <footer class="mbook-detail-footer">
            <div class="container">
                Copyright © {{ date('Y') }} <strong>MBOOK</strong>. All Rights Reserved. Developed by <strong>Prum Rathna</strong>.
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

        const detailForm = document.getElementById('detailCartForm');
        if (detailForm) {
            detailForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                const btn = document.getElementById('detailAddBtn');
                const feedback = document.getElementById('detailCartFeedback');
                const qtyInput = document.getElementById('bookQuantity');
                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

                btn.disabled = true;
                feedback.classList.remove('is-error');
                feedback.textContent = '';

                try {
                    const response = await fetch(detailForm.dataset.url, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({ quantity: Number(qtyInput.value) || 1 }),
                    });
                    const result = await response.json();

                    if (!response.ok) {
                        throw new Error(result.message || 'Unable to add this book to your cart.');
                    }

                    document.getElementById('detail-cart-count').textContent = result.count;
                    document.getElementById('detail-cart-total').textContent = `$${Number(result.total).toFixed(2)}`;
                    feedback.textContent = result.message;
                } catch (error) {
                    feedback.classList.add('is-error');
                    feedback.textContent = error.message;
                } finally {
                    btn.disabled = false;
                }
            });
        }
    </script>
</body>

</html>
