@extends('shared.layout_dashboard')

@section('content')
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-3">Book Slideshow</h1>
                    </div>
                    <div class="col-sm-6">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb float-sm-end mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Book Slideshow</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if ($errors->default->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->default->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if ($errors->editSlide->any())
                    <div class="alert alert-danger">
                        <p class="mb-1">Please check the highlighted slide fields.</p>
                        <ul class="mb-0">
                            @foreach ($errors->editSlide->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card mb-4">
                    <div class="card-header">
                        <h2 class="card-title">Add a slide</h2>
                    </div>
                    <form action="{{ route('slides.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="new-slide-title" class="form-label">Main title</label>
                                    <input id="new-slide-title" name="title" type="text"
                                        class="form-control @error('title') is-invalid @enderror"
                                        value="{{ old('title') }}" maxlength="255" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="new-slide-subtitle" class="form-label">Small heading (optional)</label>
                                    <input id="new-slide-subtitle" name="subtitle" type="text"
                                        class="form-control @error('subtitle') is-invalid @enderror"
                                        value="{{ old('subtitle') }}" maxlength="255">
                                    @error('subtitle')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="new-slide-image" class="form-label">Slide image</label>
                                    <input id="new-slide-image" name="image" type="file"
                                        class="form-control @error('image') is-invalid @enderror"
                                        accept="image/jpeg,image/png,image/webp" required>
                                    <div class="form-text">JPG, PNG, or WebP; up to 5 MB. A wide landscape image works best.</div>
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="new-slide-button-label" class="form-label">Button text (optional)</label>
                                    <input id="new-slide-button-label" name="button_label" type="text"
                                        class="form-control @error('button_label') is-invalid @enderror"
                                        value="{{ old('button_label') }}" maxlength="100">
                                    @error('button_label')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="new-slide-order" class="form-label">Display order</label>
                                    <input id="new-slide-order" name="sort_order" type="number" min="0"
                                        class="form-control @error('sort_order') is-invalid @enderror"
                                        value="{{ old('sort_order', $slides->count() + 1) }}" required>
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="new-slide-url" class="form-label">Button link (optional)</label>
                                    <input id="new-slide-url" name="button_url" type="text"
                                        class="form-control @error('button_url') is-invalid @enderror"
                                        value="{{ old('button_url', '/book') }}" maxlength="2048"
                                        placeholder="/book or https://example.com">
                                    @error('button_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-1"></i>Add Slide
                            </button>
                        </div>
                    </form>
                </div>

                <div class="row g-4">
                    @forelse ($slides as $slide)
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h2 class="card-title">Slide {{ $loop->iteration }}</h2>
                                    <form action="{{ route('slides.destroy', $slide) }}" method="POST"
                                        onsubmit="return confirm('Delete this slideshow slide?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Delete slide</button>
                                    </form>
                                </div>
                                <form action="{{ route('slides.update', $slide) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="edited_slide_id" value="{{ $slide->id }}">
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-lg-5">
                                                <img src="{{ asset($slide->image_path) }}" alt="{{ $slide->title }}"
                                                    class="img-fluid rounded border w-100"
                                                    style="height:240px;object-fit:contain;background:#eee;">
                                                <label for="slide-image-{{ $slide->id }}" class="form-label mt-3">
                                                    Replace slide image
                                                </label>
                                                <input id="slide-image-{{ $slide->id }}" name="image" type="file"
                                                    class="form-control @error('image', 'editSlide') is-invalid @enderror"
                                                    accept="image/jpeg,image/png,image/webp">
                                                <div class="form-text">Leave empty to keep the current image.</div>
                                            </div>
                                            <div class="col-lg-7">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label for="slide-title-{{ $slide->id }}" class="form-label">Main title</label>
                                                        <input id="slide-title-{{ $slide->id }}" name="title" type="text"
                                                            class="form-control @error('title', 'editSlide') is-invalid @enderror"
                                                            value="{{ old('edited_slide_id') == $slide->id ? old('title') : $slide->title }}"
                                                            maxlength="255" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="slide-subtitle-{{ $slide->id }}" class="form-label">Small heading</label>
                                                        <input id="slide-subtitle-{{ $slide->id }}" name="subtitle" type="text"
                                                            class="form-control @error('subtitle', 'editSlide') is-invalid @enderror"
                                                            value="{{ old('edited_slide_id') == $slide->id ? old('subtitle') : $slide->subtitle }}"
                                                            maxlength="255">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="slide-button-label-{{ $slide->id }}" class="form-label">Button text</label>
                                                        <input id="slide-button-label-{{ $slide->id }}" name="button_label" type="text"
                                                            class="form-control @error('button_label', 'editSlide') is-invalid @enderror"
                                                            value="{{ old('edited_slide_id') == $slide->id ? old('button_label') : $slide->button_label }}"
                                                            maxlength="100">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="slide-order-{{ $slide->id }}" class="form-label">Display order</label>
                                                        <input id="slide-order-{{ $slide->id }}" name="sort_order" type="number"
                                                            min="0" class="form-control @error('sort_order', 'editSlide') is-invalid @enderror"
                                                            value="{{ old('edited_slide_id') == $slide->id ? old('sort_order') : $slide->sort_order }}"
                                                            required>
                                                    </div>
                                                    <div class="col-12">
                                                        <label for="slide-url-{{ $slide->id }}" class="form-label">Button link</label>
                                                        <input id="slide-url-{{ $slide->id }}" name="button_url" type="text"
                                                            class="form-control @error('button_url', 'editSlide') is-invalid @enderror"
                                                            value="{{ old('edited_slide_id') == $slide->id ? old('button_url') : $slide->button_url }}"
                                                            maxlength="2048" placeholder="/book or https://example.com">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-primary">Save slide changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info">No slides yet. Add your first book slideshow image above.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>
@endsection
