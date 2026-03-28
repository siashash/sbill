@extends('headerfooter')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit product</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.update', $product) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="category_id">Category</label>
                                <select id="category_id" name="category_id" class="form-control" required>
                                    <option value="">Select category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->category_id }}" {{ old('category_id', $product->category_id) == $category->category_id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="sub_category_id">Sub category</label>
                                <select id="sub_category_id" name="sub_category_id" class="form-control" required>
                                    <option value="">Select sub category</option>
                                    @foreach ($subCategories as $subCategory)
                                        <option value="{{ $subCategory->sub_category_id }}" {{ old('sub_category_id', $product->sub_category_id) == $subCategory->sub_category_id ? 'selected' : '' }}>
                                            {{ $subCategory->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sub_category_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="product_name">Product name</label>
                                <input type="text" id="product_name" name="product_name" class="form-control" value="{{ old('product_name', $product->product_name) }}" required>
                                @error('product_name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="product_code">Product code</label>
                                <input type="text" id="product_code" name="product_code" class="form-control" value="{{ old('product_code', $product->product_code) }}" required>
                                @error('product_code')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="hsn_code">Hsn code</label>
                                <input type="text" id="hsn_code" name="hsn_code" class="form-control" value="{{ old('hsn_code', $product->hsn_code) }}" required>
                                @error('hsn_code')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="w-100"></div>

                            <div class="col-md-3 mb-3">
                                <label for="primary_uom">Primary UOM</label>
                                <select id="primary_uom" name="primary_uom" class="form-control" required>
                                    <option value="">Select primary UOM</option>
                                    @foreach ($primaryUoms as $uomOption)
                                        <option value="{{ $uomOption }}" {{ old('primary_uom', $product->primary_uom) === $uomOption ? 'selected' : '' }}>{{ $uomOption }}</option>
                                    @endforeach
                                </select>
                                @error('primary_uom')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="primary_uom_price">Primary UOM price</label>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    id="primary_uom_price"
                                    name="primary_uom_price"
                                    class="form-control"
                                    value="{{ old('primary_uom_price', $product->primary_uom_price ?? 0) }}"
                                    required
                                >
                                @error('primary_uom_price')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="sec_uom">Secondary UOM</label>
                                <select id="sec_uom" name="sec_uom" class="form-control" required>
                                    <option value="">Select secondary UOM</option>
                                    @foreach ($secondaryUoms as $uomOption)
                                        <option value="{{ $uomOption }}" {{ old('sec_uom', $product->sec_uom) === $uomOption ? 'selected' : '' }}>{{ $uomOption }}</option>
                                    @endforeach
                                </select>
                                @error('sec_uom')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="sec_uom_price">Secondary UOM price</label>
                                <input type="number" step="0.01" min="0" id="sec_uom_price" name="sec_uom_price" class="form-control" value="{{ old('sec_uom_price', $product->sec_uom_price ?? 0) }}" required>
                                @error('sec_uom_price')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="w-100"></div>

                            <input type="hidden" id="discount_percent" name="discount_percent" value="{{ old('discount_percent', $product->discount_percent ?? 0) }}">
                            <input type="hidden" id="discount_amount" name="discount_amount" value="{{ old('discount_amount', $product->discount_amount) }}">

                            <div class="col-md-2 mb-3">
                                <label for="cgst_percent">Cgst %</label>
                                <input type="number" step="0.01" min="0" max="100" id="cgst_percent" name="cgst_percent" class="form-control" value="{{ old('cgst_percent', $product->cgst_percent ?? 0) }}" required>
                                @error('cgst_percent')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-2 mb-3">
                                <label for="sgst_percent">Sgst %</label>
                                <input type="number" step="0.01" min="0" max="100" id="sgst_percent" name="sgst_percent" class="form-control" value="{{ old('sgst_percent', $product->sgst_percent ?? 0) }}" required>
                                @error('sgst_percent')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-2 mb-3">
                                <label for="igst_percent">Igst %</label>
                                <input type="number" step="0.01" min="0" max="100" id="igst_percent" name="igst_percent" class="form-control" value="{{ old('igst_percent', $product->igst_percent ?? 0) }}" required>
                                @error('igst_percent')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-2 mb-3">
                                <label for="status">Status</label>
                                <select id="status" name="status" class="form-control" required>
                                    <option value="1" {{ old('status', (string) $product->status) == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', (string) $product->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Update product</button>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const categorySelect = document.getElementById('category_id');
        const subCategorySelect = document.getElementById('sub_category_id');
        const baseUrl = "{{ url('/ajax/categories') }}";
        const selectedSubCategoryId = "{{ old('sub_category_id', $product->sub_category_id) }}";

        async function loadSubCategories(categoryId, selectedId = '') {
            subCategorySelect.innerHTML = '<option value="">Select sub category</option>';
            if (!categoryId) {
                return;
            }

            try {
                const response = await fetch(baseUrl + '/' + categoryId + '/subcategories');
                const data = await response.json();

                data.forEach(function (item) {
                    const option = document.createElement('option');
                    option.value = item.sub_category_id;
                    option.textContent = item.name;
                    if (String(selectedId) === String(item.sub_category_id)) {
                        option.selected = true;
                    }
                    subCategorySelect.appendChild(option);
                });
            } catch (error) {
                console.error('Failed to load sub categories:', error);
            }
        }

        categorySelect.addEventListener('change', function () {
            loadSubCategories(this.value);
        });

        if (categorySelect.value) {
            loadSubCategories(categorySelect.value, selectedSubCategoryId);
        }

    })();
</script>
@endpush
