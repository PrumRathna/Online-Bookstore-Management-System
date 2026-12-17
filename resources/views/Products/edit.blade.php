@extends('shared.layout_dashboard')

@section('content')
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-3">Edit Product</h1>
                    </div>
                    <div class="col-sm-6">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('products') }}">Products</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit Product</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card edit-product-card">
                            <div class="card-header">
                                <h3 class="card-title">Update {{ $product->proname }}</h3>
                            </div>
                            <form class="edit-product-form" action="{{ route('product.update', $product) }}"
                                method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="card-body edit-product-body">
                                    @if ($errors->editProduct->any())
                                        <div class="alert alert-danger">
                                            <ul class="mb-0">
                                                @foreach ($errors->editProduct->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <div class="mb-3">
                                        <label for="cateid" class="form-label">Category</label>
                                        <select id="cateid" name="cateid"
                                            class="form-select @error('cateid', 'editProduct') is-invalid @enderror" required>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->cateid }}"
                                                    @selected(old('cateid', $product->cateid) == $category->cateid)>
                                                    {{ $category->catetitle }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('cateid', 'editProduct')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="proname" class="form-label">Product Name</label>
                                        <input id="proname" name="proname" type="text"
                                            class="form-control @error('proname', 'editProduct') is-invalid @enderror"
                                            value="{{ old('proname', $product->proname) }}" maxlength="255" required>
                                        @error('proname', 'editProduct')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="author" class="form-label">Author</label>
                                        <input id="author" name="author" type="text"
                                            class="form-control @error('author', 'editProduct') is-invalid @enderror"
                                            value="{{ old('author', $product->author) }}" maxlength="255">
                                        @error('author', 'editProduct')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="isbn" class="form-label">ISBN</label>
                                        <input id="isbn" name="isbn" type="text"
                                            class="form-control @error('isbn', 'editProduct') is-invalid @enderror"
                                            value="{{ old('isbn', $product->isbn) }}" maxlength="32">
                                        @error('isbn', 'editProduct')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Book Description</label>
                                        <textarea id="description" name="description" rows="5"
                                            class="form-control @error('description', 'editProduct') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                                        @error('description', 'editProduct')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="qty" class="form-label">Quantity</label>
                                        <input id="qty" name="qty" type="number" min="0"
                                            class="form-control @error('qty', 'editProduct') is-invalid @enderror"
                                            value="{{ old('qty', $product->qty) }}" required>
                                        @error('qty', 'editProduct')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="price" class="form-label">Price</label>
                                        <input id="price" name="price" type="number" min="0" step="0.01"
                                            class="form-control @error('price', 'editProduct') is-invalid @enderror"
                                            value="{{ old('price', $product->price) }}" required>
                                        @error('price', 'editProduct')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    @foreach (['img1', 'img2', 'img3', 'img4'] as $imageField)
                                        <div class="mb-3">
                                            <label for="{{ $imageField }}" class="form-label">
                                                Product Image {{ substr($imageField, -1) }}
                                            </label>
                                            @if ($product->{$imageField})
                                                <div class="mb-2">
                                                    <img src="{{ asset($product->{$imageField}) }}"
                                                        alt="{{ $product->proname }}"
                                                        class="rounded border"
                                                        style="width:100px;height:100px;object-fit:cover;">
                                                </div>
                                            @endif
                                            <input id="{{ $imageField }}" name="{{ $imageField }}" type="file"
                                                accept="image/jpeg,image/png,image/webp"
                                                class="form-control @error($imageField, 'editProduct') is-invalid @enderror">
                                            <div class="form-text">Optional. Leave empty to keep the current image. JPG, PNG, or WebP; up to 5 MB.</div>
                                            @error($imageField, 'editProduct')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    @endforeach
                                </div>

                                <div class="card-footer edit-product-footer d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                    <a href="{{ route('products') }}" class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <style>
        .edit-product-card {
            overflow: hidden;
        }

        .edit-product-form {
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        .edit-product-body {
            max-height: calc(100vh - 290px);
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        .edit-product-footer {
            position: sticky;
            bottom: 0;
            z-index: 2;
            flex-shrink: 0;
            background: var(--bs-card-bg, #fff);
            border-top: 1px solid rgba(0, 0, 0, 0.12);
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.06);
        }

        @media (max-width: 575.98px) {
            .edit-product-body {
                max-height: calc(100vh - 250px);
            }
        }
    </style>
@endsection
