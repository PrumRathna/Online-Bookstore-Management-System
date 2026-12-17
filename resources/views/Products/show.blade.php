@extends('shared.layout_dashboard')

@section('content')
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-3">Product Details</h1>
                    </div>
                    <div class="col-sm-6">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb float-sm-end mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('products') }}">Products</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $product->proname }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <div class="row g-3">
                    <div class="col-lg-7">
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">{{ $product->proname }}</h2>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    @foreach (['img1', 'img2', 'img3', 'img4'] as $imageField)
                                        @if ($product->{$imageField})
                                            <div class="col-6 col-md-4">
                                                <img src="{{ asset($product->{$imageField}) }}"
                                                    alt="{{ $product->proname }} image {{ substr($imageField, -1) }}"
                                                    class="img-fluid rounded border"
                                                    style="width:100%;height:180px;object-fit:cover;">
                                            </div>
                                        @endif
                                    @endforeach
                                    @if (!collect(['img1', 'img2', 'img3', 'img4'])->contains(fn ($field) => $product->{$field}))
                                        <div class="col-12 text-secondary">No product images have been added.</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">Product Information</h2>
                            </div>
                            <div class="card-body">
                                <dl class="row mb-0">
                                    <dt class="col-sm-5">Product ID</dt>
                                    <dd class="col-sm-7">{{ $product->proid }}</dd>
                                    <dt class="col-sm-5">Author</dt>
                                    <dd class="col-sm-7">{{ $product->author ?: 'Not specified' }}</dd>
                                    <dt class="col-sm-5">ISBN</dt>
                                    <dd class="col-sm-7">{{ $product->isbn ?: 'Not specified' }}</dd>
                                    <dt class="col-sm-5">Category</dt>
                                    <dd class="col-sm-7">
                                        @if ($product->category)
                                            <a href="{{ route('category.show', $product->category) }}">
                                                {{ $product->category->catetitle }}
                                            </a>
                                        @else
                                            N/A
                                        @endif
                                    </dd>
                                    <dt class="col-sm-5">Price</dt>
                                    <dd class="col-sm-7">${{ number_format((float) $product->price, 2) }}</dd>
                                    <dt class="col-sm-5">Stock</dt>
                                    <dd class="col-sm-7">
                                        {{ $product->qty }}
                                        @if ($product->qty <= 0)
                                            <span class="badge text-bg-danger ms-1">Out of stock</span>
                                        @elseif ($product->qty <= 5)
                                            <span class="badge text-bg-warning ms-1">Low stock</span>
                                        @endif
                                    </dd>
                                </dl>
                                <h3 class="h6 mt-3">Book description</h3>
                                <p class="mb-0">{{ $product->description ?: 'No description has been added.' }}</p>
                            </div>
                            <div class="card-footer d-flex gap-2">
                                <a href="{{ route('product.edit', $product) }}" class="btn btn-primary">Edit Product</a>
                                <a href="{{ route('products') }}" class="btn btn-secondary">Back to Products</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
