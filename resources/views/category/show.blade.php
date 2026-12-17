@extends('shared.layout_dashboard')

@section('content')
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-3">Category Details</h1>
                    </div>
                    <div class="col-sm-6">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb float-sm-end mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('category') }}">Categories</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $category->catetitle }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <div class="card mb-4">
                    <div class="card-body">
                        <h2>{{ $category->catetitle }}</h2>
                        <p class="mb-0">Category ID: {{ $category->cateid }} · Products: {{ $category->products->count() }}</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('category') }}" class="btn btn-secondary">Back to Categories</a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Products in this category</h2>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($category->products as $product)
                                        <tr>
                                            <td>
                                                @if ($product->img1)
                                                    <img src="{{ asset($product->img1) }}" alt="{{ $product->proname }}"
                                                        class="rounded"
                                                        style="width:48px;height:48px;object-fit:cover;">
                                                @else
                                                    <span class="text-secondary">No image</span>
                                                @endif
                                            </td>
                                            <td>{{ $product->proname }}</td>
                                            <td>${{ number_format((float) $product->price, 2) }}</td>
                                            <td>{{ $product->qty }}</td>
                                            <td>
                                                <a href="{{ route('product.show', $product) }}"
                                                    class="btn btn-info btn-sm">Details</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                No products are assigned to this category.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
