@extends('headerfooter')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header"><h5 class="mb-0">Edit Category</h5></div>
        <div class="card-body">
            <form action="{{ route('categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-5 mb-3">
                        <label for="name">Category Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $category->name) }}" data-upper required>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="1" {{ old('status', (string) $category->status) == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', (string) $category->status) == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update Category</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
