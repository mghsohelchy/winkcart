@props(['product' => null, 'categories' => []])

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div>
    <label class="block text-sm font-medium mb-1">Name</label>
    <input type="text" name="name" class="w-full rounded-lg border-gray-300"
           value="{{ old('name', $product->name ?? '') }}" required>
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Category</label>
    <select name="category_id" class="w-full rounded-lg border-gray-300" required>
      <option value="">Select…</option>
      @foreach($categories as $c)
        <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? null)==$c->id)>{{ $c->name }}</option>
      @endforeach
    </select>
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Price</label>
    <input type="number" step="0.01" name="price" class="w-full rounded-lg border-gray-300"
           value="{{ old('price', $product->price ?? '') }}" required>
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Stock</label>
    <input type="number" name="stock" class="w-full rounded-lg border-gray-300"
           value="{{ old('stock', $product->stock ?? 0) }}" required>
  </div>
  <div class="md:col-span-2">
    <label class="block text-sm font-medium mb-1">Description</label>
    <textarea name="description" rows="4" class="w-full rounded-lg border-gray-300">{{ old('description', $product->description ?? '') }}</textarea>
  </div>
  <div class="md:col-span-2">
    <label class="block text-sm font-medium mb-1">Image</label>
    <input type="file" name="image" class="w-full rounded-lg border-gray-300" {{ isset($product) ? '' : 'required' }}>
  </div>
</div>
