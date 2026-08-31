@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Customer Reward Report</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            @include('admin.layouts._message')
          <div class="card">
            <div class="card-body p-0">
              <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Code Member</th>
                    <th>Name Member</th>
                    <th>Customer Group</th>
                    <th>Loyalty Points</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($getRecord as $value)
                  <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->code_member }}</td>
                    <td>{{ $value->name_member }}</td>
                    <td>
                        @if($value->customer_group_id && $value->group)
                            <span class="badge bg-primary">{{ $value->group->name }}</span>
                        @else
                            <span class="text-muted">None</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $value->loyalty_points > 0 ? 'bg-success' : 'bg-secondary' }} fs-6">
                            {{ number_format($value->loyalty_points) }} pts
                        </span>
                    </td>
                    <td>
                      <a href="{{ route('admin.loyalty.history', $value->id) }}" class="btn btn-info btn-sm">Point History</a>
                      <button type="button" class="btn btn-warning btn-sm" onclick="openAdjustModal({{ $value->id }}, '{{ addslashes($value->name_member) }}')">Adjust</button>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="6" class="text-center">No Record Found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
              </div>
              <div style="padding: 10px; float: right;">
                  {!! $getRecord->links() !!}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Adjust Points Modal -->
<div class="modal fade" id="adjustPointsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title fw-bold text-dark">Adjust Points for <span id="adjCustomerName"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('admin.loyalty.adjust') }}" method="POST">
          @csrf
          <div class="modal-body">
              <input type="hidden" name="member_id" id="adjMemberId">
              
              <div class="mb-3">
                  <label class="form-label fw-bold">Action</label>
                  <select class="form-select" name="action" required>
                      <option value="add">Add Points (+)</option>
                      <option value="deduct">Deduct Points (-)</option>
                  </select>
              </div>
              
              <div class="mb-3">
                  <label class="form-label fw-bold">Points Amount</label>
                  <input type="number" name="points" class="form-control" required min="1" placeholder="Enter number of points">
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
      </form>
    </div>
  </div>
</div>

@endsection

@section('script')
<script>
    function openAdjustModal(id, name) {
        document.getElementById('adjMemberId').value = id;
        document.getElementById('adjCustomerName').innerText = name;
        var adjustModal = new bootstrap.Modal(document.getElementById('adjustPointsModal'));
        adjustModal.show();
    }
</script>
@endsection
