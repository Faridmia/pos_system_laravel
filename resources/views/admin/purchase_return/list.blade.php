@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Purchase Returns History</h3>
        </div>
        <div class="col-sm-6 text-end">
            <a href="{{ route('admin.purchase_return.create') }}" class="btn btn-primary">Process New Return</a>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            @include('admin.layouts._message')
          <div class="card shadow-sm">
            <div class="card-body p-0">
              <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Return ID</th>
                    <th>Purchase ID</th>
                    <th>Supplier Name</th>
                    <th>Return Date</th>
                    <th>Total Refund</th>
                    <th>Refund Type</th>
                    <th>Processed By</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($returns as $value)
                  <tr>
                    <td>RTN-{{ $value->id }}</td>
                    <td>PUR-{{ $value->purchase_id }}</td>
                    <td>{{ $value->supplier ? $value->supplier->supplier_name : '' }}</td>
                    <td>{{ date('d-m-Y', strtotime($value->return_date)) }}</td>
                    <td class="text-danger fw-bold">${{ number_format($value->total_return_amount, 2) }}</td>
                    <td>
                        @if($value->refund_type == 'due_adjustment')
                            <span class="badge bg-warning text-dark">Due Adjustment</span>
                        @else
                            <span class="badge bg-success">Cash</span>
                        @endif
                    </td>
                    <td>{{ $value->creator ? $value->creator->name : 'N/A' }}</td>
                    <td>
                        <a href="{{ route('admin.purchase_return.show', $value->id) }}" class="btn btn-info btn-sm text-white">Details</a>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="8" class="text-center">No purchase returns found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
              </div>
              <div style="padding: 10px; float: right;">
                  {!! $returns->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
