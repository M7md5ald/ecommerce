@extends('dashboard.index')
@section('content')


<div class="page-wrapper py-5" style="background-color: #f8f9fa;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-7">
        <div class="card shadow-sm border-0 rounded">
          <div class="card-header bg-success text-white text-center fs-4 fw-semibold">
            Add New Product
          </div>


          <div class="card-body">
            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Product Name</label>
                @error('name')
                  <div class="text-danger small mb-1">{{ $message }}</div>
                @enderror
                <input
                  type="text"
                  name="name" 
                  class="form-control form-control-lg"
                  placeholder="Enter product name"
                  value="{{ old('name') }}"
                >
                
              </div>

              <div class="mb-3">
                <label for="price" class="form-label fw-semibold">Price</label>
                @error('price')
                  <div class="text-danger small mb-1">{{ $message }}</div>
                @enderror
                <input
                  type="number"
                  name="price"
                  step="0.01"
                  class="form-control form-control-lg"
                  placeholder="Enter price"
                >
              </div>

              <div class="mb-3">
                <label for="quantity" class="form-label fw-semibold">Quantity</label>
                @error('quantity')
                  <div class="text-danger small mb-1">{{ $message }}</div>
                @enderror
                <input
                  type="number"
                  name="quantity"
                  class="form-control form-control-lg"
                  placeholder="Enter quantity"
                >
              </div>

              <div class="mb-3">
                <label for="category_id" class="form-label fw-semibold">Category</label>
                @error('category_id')
                  <div class="text-danger small mb-1">{{ $message }}</div>
                @enderror
                <select name="category_id" class="form-control form-control-lg">
                  <option value="">-- Select Category --</option>
                  @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                  @endforeach
                </select>
              </div>

              <div class="mb-3">
                <label for="image" class="form-label fw-semibold">Product Image</label>
                <input
                  type="file"
                  name="image"
                  class="form-control form-control-lg"
                >
              </div>

              <div class="mb-4">
                <label for="description" class="form-label fw-semibold">Description</label>
                @error('description')
                  <div class="text-danger small mb-1">{{ $message }}</div>
                @enderror
                <textarea
                  name="description"
                  rows="3"
                  class="form-control form-control-lg"
                  placeholder="Enter product description"
                ></textarea>
              </div>

              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-success fw-semibold">
                  Save Product
                </button>
                <a href="{{ route('product.showall') }}" class="btn btn-secondary fw-semibold">
                  Cancel
                </a>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>












@endsection