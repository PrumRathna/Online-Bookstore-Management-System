@extends('shared.layout_dashboard')

@section('title', 'Store Overview')

@section('content')
<main class="app-main ops-dashboard">
  <!-- Compact Action Header -->
  <div class="app-content-header py-3">
    <div class="container-fluid">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
          <h1 class="h3 fw-bold mb-1">Store Overview</h1>
          <p class="text-secondary small mb-0">
            Managing <strong>{{ number_format($bookCount) }}</strong> books across
            <strong>{{ number_format($categoryCount) }}</strong> categories &middot;
            Updated {{ now()->format('M d, Y') }}
          </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <button type="button" class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#quickAddBookModal">
            <i class="bi bi-plus-lg me-1"></i> Add Book
          </button>
          <button type="button" class="btn btn-outline-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#quickAddCategoryModal">
            <i class="bi bi-folder-plus me-1"></i> Add Category
          </button>
          <a href="{{ route('slides.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
            <i class="bi bi-images me-1"></i> Slideshow
          </a>
          <a href="{{ route('book') }}" target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm fw-semibold">
            <i class="bi bi-box-arrow-up-right me-1"></i> Storefront
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 small" role="status">
          <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
          <button type="button" class="btn-close btn-sm py-2" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif
      @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small" role="alert">
          <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
          <button type="button" class="btn-close btn-sm py-2" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <!-- 4 Clickable Control KPI Cards -->
      <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
          <a href="{{ route('products') }}" class="kpi-link card border-0 shadow-sm h-100 kpi-accent-indigo">
            <div class="card-body py-3 px-3">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <div class="text-secondary small fw-medium mb-1">Books in Catalog</div>
                  <div class="fs-3 fw-bold lh-1">{{ number_format($bookCount) }}</div>
                </div>
                <span class="kpi-badge bg-primary-subtle text-primary"><i class="bi bi-book"></i></span>
              </div>
              <div class="small text-primary mt-2 fw-medium">Manage inventory <i class="bi bi-arrow-right"></i></div>
            </div>
          </a>
        </div>

        <div class="col-xl-3 col-sm-6">
          <a href="{{ route('category') }}" class="kpi-link card border-0 shadow-sm h-100 kpi-accent-teal">
            <div class="card-body py-3 px-3">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <div class="text-secondary small fw-medium mb-1">Categories</div>
                  <div class="fs-3 fw-bold lh-1">{{ number_format($categoryCount) }}</div>
                </div>
                <span class="kpi-badge bg-success-subtle text-success"><i class="bi bi-tags"></i></span>
              </div>
              <div class="small text-success mt-2 fw-medium">Edit genres <i class="bi bi-arrow-right"></i></div>
            </div>
          </a>
        </div>

        <div class="col-xl-3 col-sm-6">
          <a href="{{ route('products', ['stock' => 'in']) }}" class="kpi-link card border-0 shadow-sm h-100 kpi-accent-slate">
            <div class="card-body py-3 px-3">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <div class="text-secondary small fw-medium mb-1">Stock &amp; Est. Value</div>
                  <div class="fs-3 fw-bold lh-1">{{ number_format($stockCount) }}</div>
                </div>
                <span class="kpi-badge bg-info-subtle text-info"><i class="bi bi-box-seam"></i></span>
              </div>
              <div class="small text-secondary mt-2">Worth <strong>${{ number_format($inventoryValue, 2) }}</strong></div>
            </div>
          </a>
        </div>

        <div class="col-xl-3 col-sm-6">
          <a href="{{ route('products', ['stock' => 'low']) }}" class="kpi-link card border-0 shadow-sm h-100 kpi-accent-amber">
            <div class="card-body py-3 px-3">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <div class="text-secondary small fw-medium mb-1">Needs Restock</div>
                  <div class="fs-3 fw-bold lh-1 {{ $lowStockCount > 0 ? 'text-warning-emphasis' : '' }}">{{ number_format($lowStockCount) }}</div>
                </div>
                <span class="kpi-badge bg-warning-subtle text-warning-emphasis"><i class="bi bi-exclamation-triangle"></i></span>
              </div>
              <div class="small {{ $outOfStockCount > 0 ? 'text-danger fw-semibold' : 'text-secondary' }} mt-2">
                {{ number_format($outOfStockCount) }} out of stock
              </div>
            </div>
          </a>
        </div>
      </div>

      <!-- Main Two-Column Control Workspace -->
      <div class="row g-3 mb-4">
        <!-- Left: Quick Inventory Control Table -->
        <div class="col-lg-8">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2 py-3 px-3">
              <div>
                <h2 class="h6 fw-bold mb-0">Quick Inventory Control</h2>
                <small class="text-secondary">Adjust stock levels directly or jump to edit</small>
              </div>
              <div class="d-flex align-items-center gap-2">
                <input type="search" id="quickBookFilter" class="form-control form-control-sm"
                       placeholder="Filter books..." style="width: 180px;">
                <a href="{{ route('products') }}" class="btn btn-sm btn-outline-primary text-nowrap">Full Inventory</a>
              </div>
            </div>

            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="quickInventoryTable">
                  <thead class="table-light small text-uppercase">
                    <tr>
                      <th class="ps-3">Book</th>
                      <th>Category</th>
                      <th>Price</th>
                      <th class="text-center">Stock Control</th>
                      <th class="text-end pe-3">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($books as $book)
                      <tr>
                        <td class="ps-3">
                          <div class="d-flex align-items-center gap-2">
                            <img src="{{ $book->img1 ? asset($book->img1) : asset('assets/book/images/demos/demo-11/products/product-1.jpg') }}"
                                 alt="{{ $book->proname }}"
                                 class="rounded border flex-shrink-0"
                                 style="width: 36px; height: 46px; object-fit: cover;">
                            <div class="min-w-0">
                              <div class="fw-semibold text-truncate" style="max-width: 190px;">{{ $book->proname }}</div>
                              <small class="text-secondary text-truncate d-block" style="max-width: 190px;">
                                {{ $book->author ?: ($book->isbn ?: 'No author') }}
                              </small>
                            </div>
                          </div>
                        </td>
                        <td>
                          <span class="badge bg-body-secondary text-body border fw-normal">
                            {{ $book->category?->catetitle ?? 'Uncategorized' }}
                          </span>
                        </td>
                        <td class="fw-semibold text-nowrap">${{ number_format((float) $book->price, 2) }}</td>
                        <td class="text-center text-nowrap">
                          <div class="stock-stepper d-inline-flex align-items-center gap-1">
                            <form method="POST" action="{{ route('product.stock.update', $book) }}" class="d-inline">
                              @csrf
                              @method('PATCH')
                              <input type="hidden" name="delta" value="-1">
                              <button type="submit" class="btn btn-xs btn-outline-secondary" title="Decrease stock by 1" @disabled($book->qty <= 0)>−</button>
                            </form>
                            <span class="badge stock-pill {{ $book->qty <= 0 ? 'text-bg-danger' : ($book->qty <= 5 ? 'text-bg-warning' : 'text-bg-success') }}">
                              {{ $book->qty }}
                            </span>
                            <form method="POST" action="{{ route('product.stock.update', $book) }}" class="d-inline">
                              @csrf
                              @method('PATCH')
                              <input type="hidden" name="delta" value="1">
                              <button type="submit" class="btn btn-xs btn-outline-secondary" title="Increase stock by 1">+</button>
                            </form>
                            <form method="POST" action="{{ route('product.stock.update', $book) }}" class="d-inline">
                              @csrf
                              @method('PATCH')
                              <input type="hidden" name="delta" value="5">
                              <button type="submit" class="btn btn-xs btn-outline-primary" title="Restock 5 copies">+5</button>
                            </form>
                          </div>
                        </td>
                        <td class="text-end pe-3 text-nowrap">
                          <a href="{{ route('product.edit', $book) }}" class="btn btn-sm btn-outline-primary py-0 px-2" title="Edit">
                            <i class="bi bi-pencil"></i>
                          </a>
                          <form method="POST" action="{{ route('product.destroy', $book) }}" class="d-inline"
                                onsubmit="return confirm('Delete &quot;{{ addslashes($book->proname) }}&quot;?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Delete">
                              <i class="bi bi-trash"></i>
                            </button>
                          </form>
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="5" class="text-center py-5 text-secondary">
                          No books yet. Click <strong>Add Book</strong> above to add your first title.
                        </td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Low Stock Action Queue + Recent Accounts -->
        <div class="col-lg-4 d-flex flex-column gap-3">
          <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3 px-3">
              <div>
                <h2 class="h6 fw-bold mb-0">Low Stock Queue</h2>
                <small class="text-secondary">One-click +5 restock</small>
              </div>
              <a href="{{ route('products', ['stock' => 'low']) }}" class="small fw-semibold text-decoration-none">View all</a>
            </div>
            <div class="card-body p-0">
              <div class="list-group list-group-flush">
                @forelse ($lowStockBooks as $alertBook)
                  <div class="list-group-item d-flex align-items-center justify-content-between gap-2 px-3 py-2">
                    <div class="min-w-0">
                      <div class="fw-semibold small text-truncate">{{ $alertBook->proname }}</div>
                      <span class="badge {{ $alertBook->qty <= 0 ? 'text-bg-danger' : 'text-bg-warning' }} fw-normal" style="font-size: 0.7rem;">
                        {{ $alertBook->qty <= 0 ? 'Out of stock' : "{$alertBook->qty} left" }}
                      </span>
                    </div>
                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                      <form method="POST" action="{{ route('product.stock.update', $alertBook) }}" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="delta" value="5">
                        <button type="submit" class="btn btn-sm btn-primary py-0 px-2" title="Add 5 copies">+5</button>
                      </form>
                      <a href="{{ route('product.edit', $alertBook) }}" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Edit">
                        <i class="bi bi-pencil"></i>
                      </a>
                    </div>
                  </div>
                @empty
                  <div class="text-center py-4 text-secondary small px-3">
                    <i class="bi bi-check-circle text-success fs-4 d-block mb-1"></i>
                    All books have more than 5 copies in stock.
                  </div>
                @endforelse
              </div>
            </div>
          </div>

          <div class="card border-0 shadow-sm flex-grow-1">
            <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3 px-3">
              <div>
                <h2 class="h6 fw-bold mb-0">Accounts</h2>
                <small class="text-secondary">{{ number_format($verifiedUserCount) }} of {{ number_format($userCount) }} verified</small>
              </div>
              <a href="{{ route('users') }}" class="small fw-semibold text-decoration-none">Manage Users</a>
            </div>
            <div class="card-body p-0">
              <div class="list-group list-group-flush">
                @forelse ($recentUsers as $account)
                  <div class="list-group-item d-flex align-items-center justify-content-between gap-2 px-3 py-2">
                    <div class="min-w-0">
                      <div class="fw-semibold small text-truncate">{{ $account->name }}</div>
                      <div class="text-secondary text-truncate" style="font-size: 0.78rem;">{{ $account->email }}</div>
                    </div>
                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                      @if ($account->is_admin)
                        <span class="badge text-bg-dark" style="font-size: 0.68rem;">Admin</span>
                      @endif
                      <span class="badge {{ $account->email_verified_at ? 'text-bg-success' : 'text-bg-warning' }}" style="font-size: 0.68rem;">
                        {{ $account->email_verified_at ? 'Verified' : 'Pending' }}
                      </span>
                    </div>
                  </div>
                @empty
                  <div class="text-center py-4 text-secondary small">No user accounts yet.</div>
                @endforelse
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Compact Category Breakdown Chart -->
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3 px-3">
          <div>
            <h2 class="h6 fw-bold mb-0">Books by Category</h2>
            <small class="text-secondary">Number of titles per genre</small>
          </div>
          <a href="{{ route('category') }}" class="btn btn-sm btn-outline-secondary">Manage Categories</a>
        </div>
        <div class="card-body">
          @if ($categoryBreakdown->isEmpty())
            <p class="text-secondary text-center py-4 mb-0">No categories yet. Add categories to see your catalog breakdown.</p>
          @else
            <div id="category-breakdown-chart" style="min-height: 240px;"></div>
          @endif
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Quick Add Book Modal -->
<div class="modal fade" id="quickAddBookModal" tabindex="-1" aria-labelledby="quickAddBookModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h2 class="modal-title h6 fw-bold" id="quickAddBookModalLabel">Quick Add Book</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="quickCateId" class="form-label small fw-semibold">Category</label>
            <select id="quickCateId" name="cateid" class="form-select" required>
              <option value="">Select a category</option>
              @foreach ($categories as $category)
                <option value="{{ $category->cateid }}">{{ $category->catetitle }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label for="quickBookTitle" class="form-label small fw-semibold">Book Title</label>
            <input id="quickBookTitle" name="proname" type="text" class="form-control" maxlength="255" placeholder="e.g. The Hobbit" required>
          </div>
          <div class="mb-3">
            <label for="quickBookAuthor" class="form-label small fw-semibold">Author (optional)</label>
            <input id="quickBookAuthor" name="author" type="text" class="form-control" maxlength="255" placeholder="e.g. J.R.R. Tolkien">
          </div>
          <div class="row g-2 mb-3">
            <div class="col-6">
              <label for="quickBookPrice" class="form-label small fw-semibold">Price ($)</label>
              <input id="quickBookPrice" name="price" type="number" step="0.01" min="0" class="form-control" placeholder="19.99" required>
            </div>
            <div class="col-6">
              <label for="quickBookQty" class="form-label small fw-semibold">Initial Stock</label>
              <input id="quickBookQty" name="qty" type="number" min="0" class="form-control" value="10" required>
            </div>
          </div>
          <div>
            <label for="quickBookImg" class="form-label small fw-semibold">Cover Image (optional)</label>
            <input id="quickBookImg" name="img1" type="file" accept="image/jpeg,image/png,image/webp" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary btn-sm">Save Book</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Quick Add Category Modal -->
<div class="modal fade" id="quickAddCategoryModal" tabindex="-1" aria-labelledby="quickAddCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content border-0 shadow">
      <form action="{{ route('category.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h2 class="modal-title h6 fw-bold" id="quickAddCategoryModalLabel">Quick Add Category</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <label for="quickCatTitle" class="form-label small fw-semibold">Category Name</label>
          <input id="quickCatTitle" name="catetitle" type="text" class="form-control" maxlength="255" placeholder="e.g. History" required>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary btn-sm">Add Category</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
  .ops-dashboard .kpi-link {
    text-decoration: none;
    color: inherit;
    border-left: 4px solid transparent !important;
    transition: transform .16s ease, box-shadow .16s ease;
  }
  .ops-dashboard .kpi-link:hover {
    transform: translateY(-2px);
    box-shadow: 0 .5rem 1.2rem rgba(15, 23, 42, .08) !important;
  }
  .ops-dashboard .kpi-accent-indigo { border-left-color: #2f4be0 !important; }
  .ops-dashboard .kpi-accent-teal { border-left-color: #0d9488 !important; }
  .ops-dashboard .kpi-accent-slate { border-left-color: #475569 !important; }
  .ops-dashboard .kpi-accent-amber { border-left-color: #d97706 !important; }
  .ops-dashboard .kpi-badge {
    display: inline-grid;
    width: 38px;
    height: 38px;
    place-items: center;
    border-radius: 10px;
    font-size: 1.15rem;
  }
  .btn-xs {
    padding: 0.12rem 0.42rem;
    font-size: 0.78rem;
    line-height: 1.3;
    border-radius: 5px;
  }
  .stock-pill {
    min-width: 34px;
    font-size: 0.78rem;
  }
</style>
@endpush

@push('scripts')
<script>
  document.getElementById('quickBookFilter')?.addEventListener('input', function () {
    const query = this.value.toLowerCase();
    document.querySelectorAll('#quickInventoryTable tbody tr').forEach((row) => {
      row.hidden = !row.textContent.toLowerCase().includes(query);
    });
  });

  @if ($categoryBreakdown->isNotEmpty())
  document.addEventListener('DOMContentLoaded', () => {
    const chartEl = document.getElementById('category-breakdown-chart');
    if (!chartEl || typeof ApexCharts === 'undefined') {
      return;
    }

    const categories = @json($categoryBreakdown->pluck('catetitle')->values());
    const counts = @json($categoryBreakdown->pluck('products_count')->values());

    new ApexCharts(chartEl, {
      chart: {
        id: 'mbook-category-chart',
        type: 'bar',
        height: 240,
        toolbar: { show: false },
      },
      series: [{ name: 'Books', data: counts }],
      xaxis: { categories },
      plotOptions: {
        bar: {
          borderRadius: 5,
          columnWidth: '48%',
        },
      },
      colors: ['#2f4be0'],
      dataLabels: { enabled: false },
      yaxis: {
        allowDecimals: false,
        title: { text: 'Titles' },
      },
    }).render();
  });
  @endif
</script>
@endpush
