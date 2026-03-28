@extends('headerfooter')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header"><h5 class="mb-0">Edit Sub-Category</h5></div>
        <div class="card-body">
            <form action="{{ route('sub_categories.update', $sub_category) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="category_id">Category</label>
                        <select id="category_id" name="category_id" class="form-control" required>
                            <option value="">-- Select Category --</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->category_id }}"
                                    {{ old('category_id', $sub_category->category_id) == $cat->category_id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="name">Sub-Category Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $sub_category->name) }}" data-upper required>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="1" {{ old('status', (string) $sub_category->status) == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', (string) $sub_category->status) == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update Sub-Category</button>
                <a href="{{ route('sub_categories.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
