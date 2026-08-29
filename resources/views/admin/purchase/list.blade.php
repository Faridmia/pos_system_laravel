@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Purchase List</h3>
        </div>
        <div class="col-sm-6 text-end">
          <a href="{{ route('admin.purchase.add') }}" class="btn btn-primary">Add Purchase</a>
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
            <form method="get" action="">
              <div class="card-body">
                <div class="row mb-3">
                  <div class="col-md-1">
                    <label>ID</label>
                    <input type="text" name="id" value="{{ request('id') }}" class="form-control" placeholder="ID">
                  </div>
                  <div class="col-md-3">
                    <label>Supplier Name</label>
                    <input type="text" name="supplier_name" value="{{ request('supplier_name') }}" class="form-control" placeholder="Supplier Name">
                  </div>
                  <div class="col-md-2">
                    <label>Total Item</label>
                    <input type="text" name="total_item" value="{{ request('total_item') }}" class="form-control" placeholder="Total Item">
                  </div>
                  <div class="col-md-2">
                    <label>Price</label>
                    <input type="text" name="price" value="{{ request('price') }}" class="form-control" placeholder="Price">
                  </div>
                  <div class="col-md-2">
                    <label>Discount</label>
                    <input type="text" name="discount" value="{{ request('discount') }}" class="form-control" placeholder="Discount">
                  </div>
                  <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary me-1" type="submit">Search</button>
                    <a href="{{ route('admin.purchase.list') }}" class="btn btn-success" style="background-color: #198754; border-color: #198754;">Reset</a>
                  </div>
                </div>
              </div>
            </form>
          </div>

          <div class="card">
            <div class="card-body p-0">
              <form method="post" action="{{ route('admin.purchase.bulk') }}">
                @csrf
                <div class="d-flex align-items-center mb-2 mt-3 ms-3">
                  <select name="bulk_action" class="form-select form-select-sm w-auto me-2" required>
                    <option value="">Bulk Actions</option>
                    <option value="delete">Delete</option>
                  </select>
                  <button type="submit" class="btn btn-sm btn-secondary" onclick="return confirm('Are you sure you want to apply this action to the selected items?');">Apply</button>
                </div>
              <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>ID</th>
                    <th>Supplier Name</th>
                    <th>Total Item</th>
                    <th>Price</th>
                    <th>Discount</th>
                    <th>Net Discount</th>
                    <th>Total Price</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($purchases as $value)
                  <tr>
                    <td><input type="checkbox" name="ids[]" value="{{ $value->id }}" class="rowCheckbox"></td>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->supplier ? $value->supplier->supplier_name : '' }}</td>
                    <td>{{ number_format($value->total_item, 2) }}</td>
                    <td>{{ number_format($value->price, 2) }}</td>
                    <td>{{ number_format($value->discount, 2) }} %</td>
                    <td>{{ number_format($value->net_discount, 2) }}</td>
                    <td>{{ number_format($value->total_price, 2) }}</td>
                    <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                    <td>{{ date('d-m-Y H:i A', strtotime($value->updated_at)) }}</td>
                    <td>
                      <a href="{{ route('admin.purchase_detail.list', $value->id) }}" class="btn btn-warning btn-sm text-dark fw-bold mb-1">Purchase Details</a>
                      <a href="{{ route('admin.purchase.edit', $value->id) }}" class="btn btn-success btn-sm mb-1">Edit</a>
                      <a href="{{ route('admin.purchase.delete', $value->id) }}" onclick="return confirm('Are you sure you want to delete?');" class="btn btn-danger btn-sm mb-1">Delete</a>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="11" class="text-center">No Purchase Found.</td>
                  </tr>
                  @endforelse
                </tbody>
                <tfoot>
                  <tr class="fw-bold">
                    <td colspan="3" class="text-end">All Total</td>
                    <td>{{ number_format($total_all_items, 2) }}</td>
                    <td>{{ number_format($total_all_price, 2) }}</td>
                    <td>{{ number_format($total_all_discount, 2) }} %</td>
                    <td>{{ number_format($total_all_net_discount, 2) }}</td>
                    <td>{{ number_format($total_all_final_price, 2) }}</td>
                    <td colspan="3"></td>
                  </tr>
                </tfoot>
              </table>
              </div>
              </form>
              <div style="padding: 10px; float: right;">
                  {!! $purchases->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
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
