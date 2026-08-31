@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Transaction</h3>
        </div>
        <div class="col-sm-6 text-end">
          Home / Transaction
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
              <h3 class="card-title">Search Transaction</h3>
            </div>
            <form method="get" action="">
              <div class="card-body">
                <div class="row mb-3">
                  <div class="col-md-2">
                    <div class="form-group">
                      <label>ID</label>
                      <input type="text" name="id" value="{{ request('id') }}" class="form-control" placeholder="ID">
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Username</label>
                      <input type="text" name="username" value="{{ request('username') }}" class="form-control" placeholder="Enter name">
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Amount</label>
                      <input type="text" name="amount" value="{{ request('amount') }}" class="form-control" placeholder="Enter amount">
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                      <label>Description</label>
                      <input type="text" name="description" value="{{ request('description') }}" class="form-control" placeholder="Description">
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                      <label>Created AT</label>
                      <input type="date" name="created_at" value="{{ request('created_at') }}" class="form-control">
                    </div>
                  </div>
                </div>
                
                <div class="row">
                  <div class="col-md-12">
                    <button class="btn btn-primary me-1" type="submit">Search</button>
                    <a href="{{ route('admin.transaction.list') }}" class="btn btn-success" style="background-color: #198754; border-color: #198754;">Reset</a>
                  </div>
                </div>
              </div>
            </form>
          </div>

          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h3 class="card-title mb-0">Transaction List</h3>
              <a href="{{ route('admin.transaction.add') }}" class="btn btn-primary btn-sm ms-auto">Add Transaction</a>
            </div>
            <div class="card-body p-0">
              <form method="post" action="{{ route('admin.transaction.bulk') }}">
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
                    <th>Username</th>
                    <th>Amount</th>
                    <th>Payment Type</th>
                    <th>Description</th>
                    <th>Created At</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($getRecord as $value)
                  <tr>
                    <td><input type="checkbox" name="ids[]" value="{{ $value->id }}" class="rowCheckbox"></td>
                    <td>{{ $value->id }}</td>
                    <td>{{ !empty($value->user) ? $value->user->name : 'N/A' }}</td>
                    <td>{{ $value->amount }}</td>
                    <td>{{ $value->payment_type }}</td>
                    <td>{{ $value->description }}</td>
                    <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                    <td>
                      <a href="{{ route('admin.transaction.pdf_single', $value->id) }}" class="btn btn-info btn-sm text-white"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
                      <a href="{{ route('admin.transaction.edit', $value->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                      <a href="{{ route('admin.transaction.delete', $value->id) }}" onclick="return confirm('Are you sure you want to delete?');" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Delete</a>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="8" class="text-center">No Transaction Found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
              </div>
              </form>
              <div style="padding: 10px; float: right;">
                  {!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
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
