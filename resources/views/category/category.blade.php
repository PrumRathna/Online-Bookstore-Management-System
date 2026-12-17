@extends('shared.layout_dashboard')

@section('content')
    <main class="app-main category-page">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h1 class="mb-0 page-title">Category</h1>
                    </div>
                    <div class="col-sm-6">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb float-sm-end mb-0">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Category</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card category-card shadow-sm border-0">
                            <div class="card-header category-card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title mb-0">Category List</h3>
                                <button type="button" class="btn btn-primary btn-sm add-btn" id="showAddCategory">
                                    <i class="bi bi-plus-lg me-1"></i>Add New
                                </button>
                            </div>

                            @if (session('success'))
                                <div class="alert alert-success m-3 mb-0">{{ session('success') }}</div>
                            @endif
                            @if (session('error'))
                                <div class="alert alert-danger m-3 mb-0">{{ session('error') }}</div>
                            @endif
                            @if ($errors->default->any())
                                <div class="alert alert-danger m-3 mb-0">
                                    <ul class="mb-0">
                                        @foreach ($errors->default->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table category-table mb-0 align-middle">
                                        <thead>
                                            <tr>
                                                <th style="width: 8%;">#</th>
                                                <th>Category Name</th>
                                                <th>Products</th>
                                                <th style="width: 260px;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($tbl as $category)
                                                <tr class="align-middle">
                                                    <td>{{ $loop->iteration }}.</td>
                                                    <td><strong>{{ $category->catetitle }}</strong></td>
                                                    <td>{{ $category->products_count }}</td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            <a href="{{ route('category.show', $category) }}"
                                                                class="btn btn-sm btn-outline-info action-btn">Details</a>
                                                            <button type="button"
                                                                class="btn btn-sm btn-outline-primary action-btn"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editCategoryModal-{{ $category->cateid }}">
                                                                Edit
                                                            </button>
                                                            <form action="{{ route('category.destroy', $category) }}"
                                                                method="POST" onsubmit="return confirm('Delete this category?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger action-btn">
                                                                    Delete
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center py-4">No categories found.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="category-modal {{ $errors->default->any() ? '' : 'd-none' }}" id="addCategoryCard" role="dialog" aria-modal="true"
        aria-labelledby="addCategoryTitle">
        <div class="category-modal-dialog">
            <div class="card category-card shadow-lg border-0">
                <div class="card-header category-card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0" id="addCategoryTitle">Add Category</h3>
                    <button type="button" class="btn-close" id="closeAddCategory" aria-label="Close"></button>
                </div>
                <div class="card-body">
                    <form id="addCategoryForm" action="{{ route('category.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="categoryName" class="form-label">Category Name</label>
                                <input type="text" class="form-control @error('catetitle') is-invalid @enderror"
                                    id="categoryName" name="catetitle" value="{{ old('catetitle') }}"
                                    placeholder="Enter category name" maxlength="255" required>
                                @error('catetitle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light cancel-add-btn" id="cancelAddCategory">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Save Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @foreach ($tbl as $category)
        <div class="modal fade" id="editCategoryModal-{{ $category->cateid }}" tabindex="-1"
            aria-labelledby="editCategoryModalLabel-{{ $category->cateid }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('category.update', $category) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="edited_category_id" value="{{ $category->cateid }}">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editCategoryModalLabel-{{ $category->cateid }}">
                                Edit Category
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if ($errors->editCategory->any() && old('edited_category_id') == $category->cateid)
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->editCategory->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <label for="categoryName-{{ $category->cateid }}" class="form-label">Category Name</label>
                            <input type="text" id="categoryName-{{ $category->cateid }}" name="catetitle"
                                class="form-control @error('catetitle', 'editCategory') is-invalid @enderror"
                                value="{{ old('edited_category_id') == $category->cateid ? old('catetitle') : $category->catetitle }}"
                                maxlength="255" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <style>
        .category-page {
            background: #edf4f3;
            min-height: calc(100vh - 56px);
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1f2b3a;
        }

        .category-card {
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(27, 85, 98, 0.18);
            border-radius: 10px;
            overflow: hidden;
        }

        .category-modal {
            position: fixed;
            inset: 0;
            z-index: 1050;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(15, 35, 42, 0.48);
            backdrop-filter: blur(2px);
        }

        .category-modal-dialog {
            width: min(100%, 560px);
            animation: category-modal-show 0.18s ease-out;
        }

        .category-modal .category-card {
            margin: 0;
            background: #fff;
        }

        @keyframes category-modal-show {
            from {
                opacity: 0;
                transform: translateY(-12px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .category-modal .form-label {
            color: #2c3e50;
            font-weight: 600;
        }

        .category-modal .form-control,
        .category-modal .form-select {
            border-color: rgba(27, 85, 98, 0.25);
            border-radius: 6px;
            padding: 0.6rem 0.75rem;
        }

        .category-modal .form-control:focus,
        .category-modal .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.12);
        }

        .cancel-add-btn {
            border: 1px solid rgba(31, 43, 58, 0.15);
        }

        .category-card-header {
            background: rgba(145, 179, 175, 0.18);
            border-bottom: 1px solid rgba(31, 43, 58, 0.1);
            padding: 0.9rem 1rem;
        }

        .category-card-header .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
        }

        .add-btn {
            background: #0d6efd;
            border: none;
            border-radius: 6px;
            font-weight: 500;
        }

        .category-table thead th {
            background: rgba(161, 195, 190, 0.18);
            color: #1f2b3a;
            border-bottom: 1px solid rgba(31, 43, 58, 0.12);
            font-weight: 700;
            padding: 0.9rem 1rem;
        }

        .category-table tbody td {
            padding: 0.85rem 1rem;
            color: #2e3b4e;
            border-bottom: 1px solid rgba(31, 43, 58, 0.08);
            background: rgba(255, 255, 255, 0.08);
        }

        .category-table tbody tr:nth-child(even) td {
            background: rgba(190, 216, 212, 0.08);
        }

        .category-table strong {
            font-weight: 700;
            color: #1f2b3a;
        }

        .action-btn {
            min-width: 58px;
            padding: 0.25rem 0.7rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .btn-outline-primary {
            color: #0d6efd;
            border-color: rgba(13, 110, 253, 0.45);
        }

        .btn-outline-danger {
            color: #dc3545;
            border-color: rgba(220, 53, 69, 0.45);
        }

        @media (max-width: 767.98px) {
            .page-title {
                font-size: 1.6rem;
            }

            .category-card-header {
                display: block !important;
            }

            .category-card-header .card-title {
                margin-bottom: 0.75rem;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const addButton = document.getElementById('showAddCategory');
            const cancelButton = document.getElementById('cancelAddCategory');
            const addCard = document.getElementById('addCategoryCard');
            const addForm = document.getElementById('addCategoryForm');

            addButton.addEventListener('click', function () {
                addCard.classList.remove('d-none');
                document.getElementById('categoryName').focus();
            });

            function closeAddCategory() {
                addCard.classList.add('d-none');
            }

            cancelButton.addEventListener('click', closeAddCategory);
            document.getElementById('closeAddCategory').addEventListener('click', closeAddCategory);

            addCard.addEventListener('click', function (event) {
                if (event.target === addCard) {
                    closeAddCategory();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !addCard.classList.contains('d-none')) {
                    closeAddCategory();
                }
            });

            @if ($errors->editCategory->any() && old('edited_category_id'))
                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById('editCategoryModal-{{ old('edited_category_id') }}')
                ).show();
            @endif
        });
    </script>
@endsection