@extends('shared.layout_dashboard')
@section('content')

    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-3">Products</h1>
                    </div>
                    <div class="col-sm-6">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Products</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content Header-->

        <!--begin::App Content-->
        <div class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">Product List</h3>
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#addProductModal">
                                    <i class="bi bi-plus-lg me-1"></i> Add New
                                </button>
                            </div>
                            <!-- /.card-header -->

                            @if (session('success'))
                                <div class="alert alert-success mb-0 rounded-0">{{ session('success') }}</div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger mb-0 rounded-0">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="card-body p-0">
                                <table class="table table-striped align-middle">
                                    <thead>
                                        <tr>
                                            <th style="width: 10px">#</th>
                                            <th style="width: 180px">Images</th>
                                            <th>Product Name</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th style="width: 220px">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($products as $index => $product)
                                            <tr>
                                                <td>{{ $products->firstItem() + $index }}.</td>
                                                <td>
                                                    <div class="d-flex gap-1">
                                                        @foreach (['img1', 'img2', 'img3', 'img4'] as $imageField)
                                                            @if ($product->{$imageField})
                                                                <img src="{{ asset($product->{$imageField}) }}"
                                                                    alt="{{ $product->proname }}" class="rounded"
                                                                    style="width:36px;height:36px;object-fit:cover;">
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </td>
                                                <td>{{ $product->proname }}</td>
                                                <td>{{ optional($product->category)->catetitle ?? 'N/A' }}</td>
                                                <td>${{ number_format($product->price, 2) }}</td>
                                                <td>
                                                    {{ $product->qty }}
                                                    @if ($product->qty <= 0)
                                                        <span class="badge text-bg-danger ms-1">Out</span>
                                                    @elseif ($product->qty <= 5)
                                                        <span class="badge text-bg-warning ms-1">Low</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('product.show', $product) }}"
                                                        class="btn btn-info btn-sm">Details</a>
                                                    <button type="button" class="btn btn-primary btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editProductModal-{{ $product->proid }}">
                                                        Edit
                                                    </button>
                                                    <form action="{{ url('/products/' . $product->proid) }}" method="POST"
                                                        class="d-inline" onsubmit="return confirm('Delete this product?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            Del
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4">No products found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->

                            @if ($products->hasPages())
                                <div class="card-footer">
                                    {{ $products->links('pagination::bootstrap-5') }}
                                </div>
                            @endif
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content-->
    </main>

    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable add-book-dialog">
            <div class="modal-content">
                <form id="addProductForm" class="add-book-form" action="{{ route('product.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="addProductModalLabel">Add Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body add-book-modal-body">
                        <div class="mb-3">
                            <label for="cateid" class="form-label">Category</label>
                            <select id="cateid" name="cateid"
                                class="form-select @error('cateid') is-invalid @enderror" required>
                                <option value="">Select a category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->cateid }}"
                                        @selected(old('cateid') == $category->cateid)>
                                        {{ $category->catetitle }}
                                    </option>
                                @endforeach
                            </select>
                            @error('cateid')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="proname" class="form-label">Product Name</label>
                            <input id="proname" name="proname" type="text"
                                class="form-control @error('proname') is-invalid @enderror"
                                value="{{ old('proname') }}" maxlength="255" required>
                            @error('proname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="author" class="form-label">Author</label>
                            <input id="author" name="author" type="text"
                                class="form-control @error('author') is-invalid @enderror"
                                value="{{ old('author') }}" maxlength="255">
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="isbn" class="form-label">ISBN</label>
                            <input id="isbn" name="isbn" type="text"
                                class="form-control @error('isbn') is-invalid @enderror"
                                value="{{ old('isbn') }}" maxlength="32">
                            @error('isbn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Book Description</label>
                            <textarea id="description" name="description" rows="4"
                                class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="qty" class="form-label">Quantity</label>
                                <input id="qty" name="qty" type="number" min="0"
                                    class="form-control @error('qty') is-invalid @enderror"
                                    value="{{ old('qty') }}" required>
                                @error('qty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">Price</label>
                                <input id="price" name="price" type="number" min="0" step="0.01"
                                    class="form-control @error('price') is-invalid @enderror"
                                    value="{{ old('price') }}" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            @foreach (['img1', 'img2', 'img3', 'img4'] as $imageField)
                                <div class="col-md-6 mb-3">
                                    <label for="{{ $imageField }}" class="form-label">
                                        Product Image {{ substr($imageField, -1) }}
                                    </label>
                                    <input id="{{ $imageField }}" name="{{ $imageField }}" type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="form-control @error($imageField) is-invalid @enderror">
                                    <div class="form-text">Optional. JPG, PNG, or WebP; up to 5 MB.</div>
                                    @error($imageField)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="modal-footer add-book-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" form="addProductForm" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Save Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @foreach ($products as $product)
        <div class="modal fade" id="editProductModal-{{ $product->proid }}" tabindex="-1"
            aria-labelledby="editProductModalLabel-{{ $product->proid }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <form id="editProductForm-{{ $product->proid }}"
                        class="edit-book-form"
                        action="{{ route('product.update', $product) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="edited_product_id" value="{{ $product->proid }}">

                        <div class="modal-header">
                            <h5 class="modal-title" id="editProductModalLabel-{{ $product->proid }}">
                                Edit Product
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body edit-book-modal-body">
                            @if ($errors->editProduct->any() && old('edited_product_id') == $product->proid)
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->editProduct->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="cateid-{{ $product->proid }}" class="form-label">Category</label>
                                <select id="cateid-{{ $product->proid }}" name="cateid"
                                    class="form-select @error('cateid', 'editProduct') is-invalid @enderror" required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->cateid }}"
                                            @selected(old('edited_product_id') == $product->proid
                                                ? old('cateid') == $category->cateid
                                                : $product->cateid == $category->cateid)>
                                            {{ $category->catetitle }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="proname-{{ $product->proid }}" class="form-label">Product Name</label>
                                <input id="proname-{{ $product->proid }}" name="proname" type="text"
                                    class="form-control @error('proname', 'editProduct') is-invalid @enderror"
                                    value="{{ old('edited_product_id') == $product->proid ? old('proname') : $product->proname }}"
                                    maxlength="255" required>
                            </div>

                            <div class="mb-3">
                                <label for="author-{{ $product->proid }}" class="form-label">Author</label>
                                <input id="author-{{ $product->proid }}" name="author" type="text"
                                    class="form-control @error('author', 'editProduct') is-invalid @enderror"
                                    value="{{ old('edited_product_id') == $product->proid ? old('author') : $product->author }}"
                                    maxlength="255">
                            </div>

                            <div class="mb-3">
                                <label for="isbn-{{ $product->proid }}" class="form-label">ISBN</label>
                                <input id="isbn-{{ $product->proid }}" name="isbn" type="text"
                                    class="form-control @error('isbn', 'editProduct') is-invalid @enderror"
                                    value="{{ old('edited_product_id') == $product->proid ? old('isbn') : $product->isbn }}"
                                    maxlength="32">
                            </div>

                            <div class="mb-3">
                                <label for="description-{{ $product->proid }}" class="form-label">Book Description</label>
                                <textarea id="description-{{ $product->proid }}" name="description" rows="4"
                                    class="form-control @error('description', 'editProduct') is-invalid @enderror">{{ old('edited_product_id') == $product->proid ? old('description') : $product->description }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="qty-{{ $product->proid }}" class="form-label">Quantity</label>
                                <input id="qty-{{ $product->proid }}" name="qty" type="number" min="0"
                                    class="form-control @error('qty', 'editProduct') is-invalid @enderror"
                                    value="{{ old('edited_product_id') == $product->proid ? old('qty') : $product->qty }}"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="price-{{ $product->proid }}" class="form-label">Price</label>
                                <input id="price-{{ $product->proid }}" name="price" type="number" min="0"
                                    step="0.01"
                                    class="form-control @error('price', 'editProduct') is-invalid @enderror"
                                    value="{{ old('edited_product_id') == $product->proid ? old('price') : $product->price }}"
                                    required>
                            </div>

                            <div class="row">
                                @foreach (['img1', 'img2', 'img3', 'img4'] as $imageField)
                                    <div class="col-md-6 mb-3">
                                        <label for="{{ $imageField }}-{{ $product->proid }}" class="form-label">
                                            Product Image {{ substr($imageField, -1) }}
                                        </label>
                                        @if ($product->{$imageField})
                                            <div class="mb-2">
                                                <img src="{{ asset($product->{$imageField}) }}"
                                                    alt="{{ $product->proname }}" class="rounded border"
                                                    style="width:80px;height:80px;object-fit:cover;">
                                            </div>
                                        @endif
                                        <input id="{{ $imageField }}-{{ $product->proid }}" name="{{ $imageField }}"
                                            type="file" accept="image/jpeg,image/png,image/webp"
                                            class="form-control @error($imageField, 'editProduct') is-invalid @enderror">
                                        <div class="form-text">Optional. Leave empty to keep the current image.</div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="form-text">Images must be JPG, PNG, or WebP and no larger than 5 MB.</div>
                        </div>

                        <div class="modal-footer edit-book-modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" form="editProductForm-{{ $product->proid }}"
                                class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    @if ($errors->default->any())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('addProductModal')).show();
            });
        </script>
    @endif
    @if ($errors->editProduct->any() && old('edited_product_id'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById('editProductModal-{{ old('edited_product_id') }}')
                ).show();
            });
        </script>
    @endif

    <style>
        .modal-dialog-scrollable .modal-content {
            height: calc(100vh - 3.5rem);
            max-height: calc(100vh - 3.5rem);
        }

        .add-book-form,
        .edit-book-form {
            display: flex;
            flex: 1 1 auto;
            flex-direction: column;
            min-height: 0;
        }

        .add-book-modal-body,
        .edit-book-modal-body {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        #addProductModal .add-book-footer,
        .edit-book-modal-footer {
            position: sticky;
            bottom: 0;
            z-index: 2;
            flex-shrink: 0;
            background: var(--bs-modal-bg, #fff);
            border-top: 1px solid rgba(0, 0, 0, 0.12);
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.06);
        }
    </style>

@endsection