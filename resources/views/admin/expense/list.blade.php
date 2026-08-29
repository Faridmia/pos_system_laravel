@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Expense List</h3>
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
                <h3 class="card-title">Search Expense</h3>
            </div>
            <form method="get" action="">
              <div class="card-body">
                <div class="row mb-3 align-items-end">
                  <div class="col-md-2">
                    <label class="form-label">ID</label>
                    <input type="text" name="id" value="{{ request('id') }}" class="form-control" placeholder="ID">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" value="{{ request('description') }}" class="form-control" placeholder="Description">
                  </div>
                  <div class="col-md-2">
                    <label class="form-label">Amount</label>
                    <input type="text" name="amount" value="{{ request('amount') }}" class="form-control" placeholder="Amount">
                  </div>
                  <div class="col-md-2">
                    <label class="form-label">Created AT</label>
                    <input type="date" name="created_at" value="{{ request('created_at') }}" class="form-control">
                  </div>
                  <div class="col-md-2">
                    <label class="form-label">Updated AT</label>
                    <input type="date" name="updated_at" value="{{ request('updated_at') }}" class="form-control">
                  </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <button class="btn btn-primary me-1" type="submit">Search</button>
                        <a href="{{ route('admin.expense.list') }}" class="btn btn-success" style="background-color: #198754; border-color: #198754;">Reset</a>
                    </div>
                </div>
              </div>
            </form>
          </div>

          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Expense List</h3>
                <a href="{{ route('admin.expense.add') }}" class="btn btn-primary float-end">Add Expense</a>
            </div>
            <div class="card-body p-0">
              <form method="post" action="{{ route('admin.expense.bulk') }}">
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
                    <th>Description</th>
                    <th>Amount</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @php
                      $pageTotal = 0;
                  @endphp
                  @forelse($expenses as $value)
                  @php
                      $pageTotal += $value->amount;
                  @endphp
                  <tr>
                    <td><input type="checkbox" name="ids[]" value="{{ $value->id }}" class="rowCheckbox"></td>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->description }}</td>
                    <td>{{ number_format($value->amount, 2) }}</td>
                    <td>{{ date('d-m-Y H:i:s', strtotime($value->created_at)) }}</td>
                    <td>{{ date('d-m-Y H:i:s', strtotime($value->updated_at)) }}</td>
                    <td>
                      <a href="{{ route('admin.expense.edit', $value->id) }}" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></a>
                      <a href="{{ route('admin.expense.delete', $value->id) }}" onclick="return confirm('Are you sure you want to delete?');" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="7" class="text-center">No Expense Found.</td>
                  </tr>
                  @endforelse
                </tbody>
                <tfoot>
                  <tr class="fw-bold">
                    <td colspan="3" class="text-end">Page Total:</td>
                    <td>{{ number_format($pageTotal, 2) }}</td>
                    <td colspan="3"></td>
                  </tr>
                  <tr class="fw-bold bg-light">
                    <td colspan="3" class="text-end">All Total (Matched):</td>
                    <td>{{ number_format($total_amount, 2) }}</td>
                    <td colspan="3"></td>
                  </tr>
                </tfoot>
              </table>
              </div>
              </form>
              <div style="padding: 10px; float: right;">
                  {!! $expenses->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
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
