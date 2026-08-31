@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Member List</h3>
        </div>
        <div class="col-sm-6 text-end">
          <a href="{{ route('admin.member.pdf_list') }}" class="btn btn-success me-2">Member PDF</a>
          <a href="{{ route('admin.member.add') }}" class="btn btn-primary">Add New Member</a>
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
              <h3 class="card-title">Search Member</h3>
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
                  <div class="col-md-2">
                    <div class="form-group">
                      <label>Code Member</label>
                      <input type="text" name="code_member" value="{{ request('code_member') }}" class="form-control" placeholder="Code Member">
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Name Member</label>
                      <input type="text" name="name_member" value="{{ request('name_member') }}" class="form-control" placeholder="Name Member">
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Address</label>
                      <input type="text" name="address" value="{{ request('address') }}" class="form-control" placeholder="Address">
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Telefone</label>
                      <input type="text" name="telefone" value="{{ request('telefone') }}" class="form-control" placeholder="Telefone">
                    </div>
                  </div>
                </div>
                
                <div class="row mb-3">
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Created At</label>
                      <input type="date" name="created_at" value="{{ request('created_at') }}" class="form-control">
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Updated At</label>
                      <input type="date" name="updated_at" value="{{ request('updated_at') }}" class="form-control">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12">
                    <button class="btn btn-primary me-1" type="submit">Search</button>
                    <a href="{{ route('admin.member.list') }}" class="btn btn-success" style="background-color: #198754; border-color: #198754;">Reset</a>
                  </div>
                </div>
              </div>
            </form>
          </div>

          <div class="card">
            <div class="card-body p-0">
              <form method="post" action="{{ route('admin.member.bulk') }}">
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
                    <th>#</th>
                    <th>Code Member</th>
                    <th>Name Member</th>
                    <th>Telephone</th>
                    <th>Customer Group</th>
                    <th>Due Balance</th>
                    <th>Created At</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($members as $value)
                  <tr>
                    <td><input type="checkbox" name="ids[]" value="{{ $value->id }}" class="rowCheckbox"></td>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->code_member }}</td>
                    <td>{{ $value->name_member }}</td>
                    <td>{{ $value->telefone }}</td>
                    <td>
                        @if($value->customer_group_id && $value->group)
                            <span class="badge bg-primary">{{ $value->group->name }}</span>
                        @else
                            <span class="text-muted">None</span>
                        @endif
                    </td>
                    <td class="{{ $value->due_balance > 0 ? 'text-danger font-weight-bold' : '' }}">
                        ${{ number_format($value->due_balance, 2) }}
                    </td>
                    <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                    <td>
                      <a href="{{ route('admin.member.pdf_single', $value->id) }}" class="btn btn-primary btn-sm">PDF</a>
                      <a href="{{ route('admin.member.edit', $value->id) }}" class="btn btn-success btn-sm">Edit</a>
                      <a href="{{ route('admin.member.delete', $value->id) }}" onclick="return confirm('Are you sure you want to delete?');" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="8" class="text-center">No Member Found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
              </div>
              </form>
              <div style="padding: 10px; float: right;">
                  {!! $members->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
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
