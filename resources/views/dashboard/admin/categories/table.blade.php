<div class="table-responsive bg-white rounded shadow-sm">
  <table class="table align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th style="width: 80px;">ID</th>
        <th>Name</th>
        <th style="width: 220px;">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($categories as $cat)
        <tr>
          <td>#{{ $cat->id }}</td>
          <td>{{ $cat->name }}</td>
          <td>
            <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="post" class="d-inline">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger"
                      onclick="return confirm('Delete this category?')">Delete</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="3" class="text-center text-muted py-4">No categories yet.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  @if(method_exists($categories, 'links'))
    <div class="mt-3">
      {{ $categories->links() }}
    </div>
  @endif
</div>
