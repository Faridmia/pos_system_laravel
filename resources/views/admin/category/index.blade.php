@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Category List</h3>
        </div>
        <div class="col-sm-6 text-end">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal" id="addNewBtn">
            Add New Category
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
                    <th>Category Name</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody id="categoryData">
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
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="categoryModalLabel">Add Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="categoryForm">
        @csrf
        <div class="modal-body">
            <ul id="save_errorList"></ul>
            <input type="hidden" id="category_id">
            
            <div class="form-group mb-3">
                <label>Category Name</label>
                <input type="text" id="category_name" name="category_name" class="form-control" required>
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

        fetchCategories();

        function fetchCategories(page = 1) {
            currentPage = page;
            $.ajax({
                type: "GET",
                url: "{{ route('admin.category.fetch') }}?page=" + page,
                dataType: "json",
                success: function (response) {
                    $('tbody').html("");
                    var count = (page - 1) * 10 + 1;
                    $.each(response.categories, function (key, item) {
                        let created_at = new Date(item.created_at).toLocaleString();
                        let updated_at = new Date(item.updated_at).toLocaleString();
                        
                        $('tbody').append('<tr>\
                            <td><input type="checkbox" class="rowCheckbox" value="' + item.id + '"></td>\
                            <td>' + count + '</td>\
                            <td>' + item.category_name + '</td>\
                            <td>' + created_at + '</td>\
                            <td>' + updated_at + '</td>\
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
            fetchCategories(page);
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
                        url: "{{ route('admin.category.bulk') }}",
                        data: {
                            'ids': ids,
                            '_token': '{{ csrf_token() }}'
                        },
                        dataType: "json",
                        success: function (response) {
                            if (response.status == 200) {
                                $('#success_message').html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + response.message + '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                                fetchCategories(currentPage);
                                $('#selectAll').prop('checked', false);
                            }
                        }
                    });
                }
            } else {
                alert("Please select an action and at least one item.");
            }
        });

        $('#addNewBtn').on('click', function() {
            $('#categoryForm')[0].reset();
            $('#category_id').val('');
            $('#categoryModalLabel').text('Add Category');
            $('#save_errorList').html('');
        });

        $('#categoryForm').on('submit', function(e) {
            e.preventDefault();
            var id = $('#category_id').val();
            var url = id ? "{{ url('admin/category/update') }}/" + id : "{{ route('admin.category.store') }}";
            
            var data = {
                'category_name': $('#category_name').val(),
                '_token': '{{ csrf_token() }}'
            };

            $.ajax({
                type: "POST",
                url: url,
                data: data,
                dataType: "json",
                success: function (response) {
                    if (response.status == 200) {
                        $('#success_message').html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + response.message + '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        $('#categoryModal').modal('hide');
                        fetchCategories();
                    } else if(response.status == 404) {
                        $('#success_message').html('<div class="alert alert-danger">' + response.message + '</div>');
                    }
                },
                error: function(xhr) {
                    $('#save_errorList').html('');
                    if(xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function(key, err_value) {
                            $('#save_errorList').append('<li class="text-danger">' + err_value + '</li>');
                        });
                    }
                }
            });
        });

        $(document).on('click', '.editBtn', function() {
            var category_id = $(this).val();
            $('#categoryModalLabel').text('Edit Category');
            $('#save_errorList').html('');
            
            $.ajax({
                type: "GET",
                url: "{{ url('admin/category/edit') }}/" + category_id,
                success: function (response) {
                    if (response.status == 200) {
                        $('#category_id').val(response.category.id);
                        $('#category_name').val(response.category.category_name);
                        $('#categoryModal').modal('show');
                    }
                }
            });
        });

        $(document).on('click', '.deleteBtn', function() {
            if(confirm('Are you sure you want to delete this category?')) {
                var category_id = $(this).val();
                $.ajax({
                    type: "POST",
                    url: "{{ url('admin/category/delete') }}/" + category_id,
                    data: {
                        '_token': '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        if (response.status == 200) {
                            $('#success_message').html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + response.message + '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                            fetchCategories();
                        }
                    }
                });
            }
        });
    });
</script>
@endsection
