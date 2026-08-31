@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Product List</h3>
        </div>
        <div class="col-sm-6 text-end">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal" id="addNewBtn">
            Add New Product
          </button>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            <div id="success_message"></div>

            <!-- Search Filter Box -->
            <div class="card mb-3">
              <div class="card-header">
                <h3 class="card-title">Search Products</h3>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3 mb-2">
                    <label>Category</label>
                    <select id="search_category" class="form-control">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                        @endforeach
                    </select>
                  </div>
                  <div class="col-md-3 mb-2">
                    <label>Product Code</label>
                    <input type="text" id="search_code" class="form-control" placeholder="Product Code">
                  </div>
                  <div class="col-md-3 mb-2">
                    <label>Name Product</label>
                    <input type="text" id="search_name" class="form-control" placeholder="Name">
                  </div>
                  <div class="col-md-3 mb-2" style="padding-top: 24px;">
                    <button type="button" class="btn btn-primary" id="searchBtn">Search</button>
                    <button type="button" class="btn btn-danger" id="resetSearchBtn">Reset</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Bulk Action Form -->
            <div class="d-flex align-items-center mb-2 mt-3 ms-3">
                <select id="bulk_action" class="form-select form-select-sm w-auto me-2">
                    <option value="">Bulk Actions</option>
                    <option value="delete">Delete</option>
                </select>
                <button type="button" class="btn btn-sm btn-secondary" id="bulkApplyBtn">Apply</button>
            </div>
          <div class="card">
            <div class="card-body p-0">
              <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>#</th>
                    <th>Image</th>
                    <th>Category</th>
                    <th>Product Code</th>
                    <th>SKU</th>
                    <th>Name Product</th>
                    <th>Brand</th>
                    <th>Unit</th>
                    <th>Purchase Price</th>
                    <th>Selling Price</th>
                    <th>Discount</th>
                    <th>Stock</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody id="productData">
                  <!-- AJAX Data -->
                </tbody>
              </table>
              </div>
              <div id="pagination_links" style="padding: 10px; float: right;">
                  <!-- Pagination Links -->
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Modal -->
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="productModalLabel">Add Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="productForm">
        @csrf
        <div class="modal-body">
            <ul id="save_errorList"></ul>
            <input type="hidden" id="product_id">
            
            <div class="form-group mb-3">
                <label>Category</label>
                <select id="category_id" name="category_id" class="form-control">
                    <option value="">Select Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group mb-3">
                <label>Brand</label>
                <select id="brand_id" name="brand_id" class="form-control">
                    <option value="">Select Brand</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group mb-3">
                <label>Unit</label>
                <select id="unit_id" name="unit_id" class="form-control">
                    <option value="">Select Unit</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->name }} ({{ $unit->short_name }})</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label>Product Code</label>
                    <input type="text" id="product_code" name="product_code" class="form-control" required>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label>SKU</label>
                    <input type="text" id="sku" name="sku" class="form-control">
                </div>
            </div>
            <div class="form-group mb-3">
                <label>Name Product</label>
                <input type="text" id="name_product" name="name_product" class="form-control" required>
            </div>
            <div class="form-group mb-3">
                <label>Image</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
            </div>
            <div class="form-group mb-3">
                <label>Purchase Price</label>
                <input type="number" id="purchase_price" name="purchase_price" class="form-control" value="0">
            </div>
            <div class="form-group mb-3">
                <label>Selling Price</label>
                <input type="number" id="selling_price" name="selling_price" class="form-control" value="0">
            </div>
            <div class="form-group mb-3">
                <label>Discount</label>
                <input type="number" id="discount" name="discount" class="form-control" value="0">
            </div>
            <div class="form-group mb-3">
                <label>Stock</label>
                <input type="number" id="stock" name="stock" class="form-control" value="0">
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function(){
        var currentPage = 1;

        // Fetch products
        fetchProducts();

        function fetchProducts(page = 1) {
            currentPage = page;
            var search_category = $('#search_category').val();
            var search_code = $('#search_code').val();
            var search_name = $('#search_name').val();

            $.ajax({
                type: "GET",
                url: "{{ route('admin.product.fetch') }}?page=" + page,
                data: {
                    'search_category': search_category,
                    'search_code': search_code,
                    'search_name': search_name
                },
                dataType: "json",
                success: function (response) {
                    $('tbody').html("");
                    var count = (page - 1) * 10 + 1;
                    $.each(response.products, function (key, item) {
                        let catName = item.category ? item.category.category_name : '';
                        let prodCode = item.product_code ? item.product_code : '';
                        let sku = item.sku ? item.sku : '';
                        let brandName = item.brand ? item.brand.name : '';
                        let unitName = item.unit ? item.unit.name : '';
                        
                        let imageUrl = item.image ? "{{ url('upload/product') }}/" + item.image : "{{ url('upload/no_image.png') }}";
                        
                        let created_at = new Date(item.created_at);
                        let created_formatted = created_at.getFullYear() + '-' + String(created_at.getMonth() + 1).padStart(2, '0') + '-' + String(created_at.getDate()).padStart(2, '0');
                        
                        let updated_at = new Date(item.updated_at);
                        let updated_formatted = updated_at.getFullYear() + '-' + String(updated_at.getMonth() + 1).padStart(2, '0') + '-' + String(updated_at.getDate()).padStart(2, '0');

                        $('tbody').append('<tr>\
                            <td><input type="checkbox" class="rowCheckbox" value="' + item.id + '"></td>\
                            <td>' + count + '</td>\
                            <td><img src="' + imageUrl + '" width="40" height="40" style="object-fit:cover; border-radius:4px;"></td>\
                            <td>' + catName + '</td>\
                            <td>' + prodCode + '</td>\
                            <td>' + sku + '</td>\
                            <td>' + item.name_product + '</td>\
                            <td>' + brandName + '</td>\
                            <td>' + unitName + '</td>\
                            <td>' + item.purchase_price + '</td>\
                            <td>' + item.selling_price + '</td>\
                            <td>' + item.discount + '</td>\
                            <td>' + item.stock + '</td>\
                            <td>' + created_formatted + '</td>\
                            <td>' + updated_formatted + '</td>\
                            <td>\
                                <button type="button" value="' + item.id + '" class="btn btn-primary btn-sm editBtn"><i class="bi bi-pencil-square"></i></button>\
                                <button type="button" value="' + item.id + '" class="btn btn-danger btn-sm deleteBtn"><i class="bi bi-trash"></i></button>\
                            </td>\
                        </tr>');
                        count++;
                    });

                    $('#pagination_links').html(response.pagination);
                }
            });
        }

        $(document).on('click', '#pagination_links a', function(e) {
            e.preventDefault();
            var page = $(this).attr('href').split('page=')[1];
            fetchProducts(page);
        });

        $('#searchBtn').on('click', function() {
            fetchProducts(1);
        });

        $('#resetSearchBtn').on('click', function() {
            $('#search_category').val('');
            $('#search_code').val('');
            $('#search_name').val('');
            fetchProducts(1);
        });

        $('#selectAll').on('change', function() {
            var isChecked = $(this).is(':checked');
            $('.rowCheckbox').prop('checked', isChecked);
        });

        $('#bulkApplyBtn').on('click', function() {
            var action = $('#bulk_action').val();
            var ids = [];
            $('.rowCheckbox:checked').each(function() {
                ids.push($(this).val());
            });

            if(action == 'delete' && ids.length > 0) {
                if(confirm('Are you sure you want to delete selected items?')) {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('admin.product.bulk') }}",
                        data: {
                            'ids': ids,
                            '_token': '{{ csrf_token() }}'
                        },
                        dataType: "json",
                        success: function (response) {
                            if (response.status == 200) {
                                $('#success_message').html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + response.message + '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                                fetchProducts(currentPage);
                                $('#selectAll').prop('checked', false);
                            }
                        }
                    });
                }
            } else {
                alert("Please select an action and at least one item.");
            }
        });

        // Reset form when clicking add new
        $('#addNewBtn').on('click', function() {
            $('#productForm')[0].reset();
            $('#product_id').val('');
            $('#productModalLabel').text('Add Product');
        });

        // Store or Update
        $('#productForm').on('submit', function(e) {
            e.preventDefault();
            var id = $('#product_id').val();
            var url = id ? "{{ url('admin/product/update') }}/" + id : "{{ route('admin.product.store') }}";
            
            var formData = new FormData(this);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    if (response.status == 200) {
                        $('#success_message').html('<div class="alert alert-success">' + response.message + '</div>');
                        $('#productModal').modal('hide');
                        fetchProducts();
                    }
                }
            });
        });

        // Edit
        $(document).on('click', '.editBtn', function() {
            var product_id = $(this).val();
            $('#productModalLabel').text('Edit Product');
            
            $.ajax({
                type: "GET",
                url: "{{ url('admin/product/edit') }}/" + product_id,
                success: function (response) {
                    if (response.status == 200) {
                        $('#product_id').val(response.product.id);
                        $('#category_id').val(response.product.category_id);
                        $('#brand_id').val(response.product.brand_id);
                        $('#unit_id').val(response.product.unit_id);
                        $('#sku').val(response.product.sku);
                        $('#product_code').val(response.product.product_code);
                        $('#name_product').val(response.product.name_product);
                        $('#purchase_price').val(response.product.purchase_price);
                        $('#selling_price').val(response.product.selling_price);
                        $('#discount').val(response.product.discount);
                        $('#stock').val(response.product.stock);
                        $('#productModal').modal('show');
                    }
                }
            });
        });

        // Delete
        $(document).on('click', '.deleteBtn', function() {
            if(confirm('Are you sure you want to delete this product?')) {
                var product_id = $(this).val();
                $.ajax({
                    type: "POST",
                    url: "{{ url('admin/product/delete') }}/" + product_id,
                    data: {
                        '_token': '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        if (response.status == 200) {
                            $('#success_message').html('<div class="alert alert-success">' + response.message + '</div>');
                            fetchProducts();
                        }
                    }
                });
            }
        });
    });
</script>
@endsection
