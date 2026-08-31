@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Supplier List</h3>
        </div>
        <div class="col-sm-6 text-end">
          <a href="{{ route('admin.supplier.pdf_list') }}" class="btn btn-success me-2">Supplier PDF</a>
          <a href="{{ route('admin.supplier.add') }}" class="btn btn-primary">Add New Supplier</a>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            @include('admin.layouts._message')
            
          <!-- Search Filter Box -->
          <div class="card mb-3">
            <div class="card-header">
              <h3 class="card-title">Search Supplier</h3>
            </div>
            <form method="get" action="">
              <div class="card-body">
                <div class="row mb-3">
                  <div class="col-md-1">
                    <div class="form-group">
                      <label>ID</label>
                      <input type="text" name="id" value="{{ request('id') }}" class="form-control" placeholder="ID">
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Supplier Name</label>
                      <input type="text" name="supplier_name" value="{{ request('supplier_name') }}" class="form-control" placeholder="Name">
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Telephone</label>
                      <input type="text" name="supplier_telephone" value="{{ request('supplier_telephone') }}" class="form-control" placeholder="Telephone">
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Address</label>
                      <input type="text" name="supplier_address" value="{{ request('supplier_address') }}" class="form-control" placeholder="Address">
                    </div>
                  </div>
                </div>
                
                <div class="row">
                  <div class="col-md-12">
                    <button class="btn btn-primary me-1" type="submit">Search</button>
                    <a href="{{ route('admin.supplier.list') }}" class="btn btn-success" style="background-color: #198754; border-color: #198754;">Reset</a>
                  </div>
                </div>
              </div>
            </form>
          </div>

          <div class="card">
            <div class="card-body p-0">
              <form method="post" action="{{ route('admin.supplier.bulk') }}">
                @csrf
                <div class="d-flex align-items-center mb-2 mt-3 ms-3">
                  <select name="bulk_action" class="form-select form-select-sm w-auto me-2" required>
                    <option value="">Bulk Actions</option>
                    <option value="delete">Delete</option>
                  </select>
                  <button type="submit" class="btn btn-sm btn-secondary" onclick="return confirm('Are you sure you want to apply this action to the selected items?');">Apply</button>
                </div>
              <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>ID</th>
                    <th>Supplier Name</th>
                    <th>Supplier Telefone</th>
                    <th>Supplier Address</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($suppliers as $value)
                  <tr>
                    <td><input type="checkbox" name="ids[]" value="{{ $value->id }}" class="rowCheckbox"></td>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->supplier_name }}</td>
                    <td>{{ $value->supplier_telephone }}</td>
                    <td>{{ $value->supplier_address }}</td>
                    <td>{{ $value->created_at }}</td>
                    <td>{{ $value->updated_at }}</td>
                    <td>
                      <a href="{{ route('admin.supplier.pdf_single', $value->id) }}" class="btn btn-primary btn-sm">PDF</a>
                      <a href="{{ route('admin.supplier.edit', $value->id) }}" class="btn btn-success btn-sm">Edit</a>
                      <a href="{{ route('admin.supplier.delete', $value->id) }}" onclick="return confirm('Are you sure you want to delete?');" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="8" class="text-center">No Supplier Found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
              </div>
              </form>
              <div style="padding: 10px; float: right;">
                  {!! $suppliers->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection

@section('script')
<script>
    document.getElementById('selectAll').addEventListener('change', function() {
        var checkboxes = document.querySelectorAll('.rowCheckbox');
        for (var checkbox of checkboxes) {
            checkbox.checked = this.checked;
        }
    });
</script>
@endsection
