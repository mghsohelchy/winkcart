{{-- resources/views/dashboard/admin/products/edit.blade.php --}}
@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/dashboard-admin.css') }}">
<style>
  .img-preview {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    margin-top: .35rem;
  }
  .img-preview img {
    height: 56px;
    width: 56px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #e5e7eb;
    background: #f8fafc;
  }
  .text-mute { color:#64748b }
</style>
@endpush

@section('content')
<div class="container py-4">
  <h2 class="mb-3">Edit Product</h2>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @php
    use Illuminate\Support\Str;

    // Resolve current image for preview (works for storage paths or external URLs)
    $currentImg = $product->image_url;
    if ($currentImg && !Str::startsWith($currentImg, ['http://','https://','//'])) {
        $currentImg = asset('storage/'.$currentImg);
    }
    $currentImg = $currentImg ?: asset('images/placeholders/product.png');
  @endphp

  <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="card p-3">
    @csrf
    @method('PUT')

    <div class="form-row">
      <div class="form-group col-md-8">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name', $product->name) }}">
      </div>
      <div class="form-group col-md-4">
        <label>Category</label>
        <select name="category_id" class="form-control">
          <option value="">— Select —</option>
          @foreach(($categories ?? []) as $cat)
            <option value="{{ $cat->id }}" {{ (old('category_id', $product->category_id)==$cat->id)?'selected':'' }}>
              {{ $cat->name }}
            </option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group col-md-4">
        <label>Price (৳)</label>
        <input type="number" name="price" class="form-control" min="0" required value="{{ old('price', $product->price) }}">
      </div>
      <div class="form-group col-md-4">
        <label>Old Price (৳)</label>
        <input type="number" name="old_price" class="form-control" min="0" value="{{ old('old_price', $product->old_price) }}">
      </div>
      <div class="form-group col-md-4">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control" min="0" value="{{ old('stock', $product->stock) }}">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group col-md-4">
        <label>Brand</label>
        <input type="text" name="brand" class="form-control" value="{{ old('brand', $product->brand) }}">
      </div>
      <div class="form-group col-md-4">
        <label>Color</label>
        <input type="text" name="color" class="form-control" value="{{ old('color', $product->color) }}">
      </div>
      <div class="form-group col-md-4">
        <label>Status</label>
        @php $status = old('status', $product->status); @endphp
        <select name="status" class="form-control">
          <option value="active" {{ $status=='active'?'selected':'' }}>Active</option>
          <option value="draft"  {{ $status=='draft'?'selected':'' }}>Draft</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label>Short Description</label>
      <input type="text" name="short_description" class="form-control" value="{{ old('short_description', $product->short_description) }}">
    </div>

    <div class="form-group">
      <label>Description</label>
      <textarea name="description" rows="5" class="form-control">{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="form-row">
      <div class="form-group col-md-6">
        <label>Replace Image</label>
        <input type="file" name="image" id="fileInput" class="form-control-file" accept="image/*">
        <div class="img-preview">
          <img id="previewImg" src="{{ $currentImg }}" alt="Current image">
          <small class="text-mute">Current image</small>
        </div>
        <small class="text-muted d-block mt-1">Uploading a new file will override the URL below.</small>
      </div>

      <div class="form-group col-md-6">
        <label>Image URL (optional)</label>
        <input type="url" name="image_url" id="urlInput" class="form-control" value="{{ old('image_url', $product->image_url) }}" placeholder="https://example.com/image.jpg">
        <small class="text-muted">Paste a full image URL if you don’t upload a file.</small>
      </div>
    </div>

    <div class="d-flex justify-content-between">
      <a href="{{ route('admin.products.index') }}" class="btn btn-light">Back</a>
      <button class="btn btn-primary">Update Product</button>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
  // Live preview for uploaded file
  const fileInput   = document.getElementById('fileInput');
  const urlInput    = document.getElementById('urlInput');
  const previewImg  = document.getElementById('previewImg');

  if (fileInput) {
    fileInput.addEventListener('change', (e) => {
      const file = e.target.files?.[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        previewImg.src = ev.target.result;
      };
      reader.readAsDataURL(file);
      // If a file is chosen, clear URL field so the upload wins
      if (urlInput) urlInput.value = '';
    });
  }

  // Live preview for URL typing (only if no file is selected)
  if (urlInput) {
    urlInput.addEventListener('input', () => {
      if (!fileInput?.files?.length && urlInput.value.trim().length) {
        previewImg.src = urlInput.value.trim();
      }
    });
  }
</script>
@endpush
