@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Supplier Payment History</h3>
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
                    <th>ID</th>
                    <th>Supplier Name</th>
                    <th>Amount Paid</th>
                    <th>Payment Method</th>
                    <th>Payment Date</th>
                    <th>Notes</th>
                    <th>Recorded By</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($payments as $value)
                  <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->supplier ? $value->supplier->supplier_name : '' }}</td>
                    <td class="text-success fw-bold">${{ number_format($value->amount, 2) }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $value->payment_method)) }}</td>
                    <td>{{ date('d-m-Y', strtotime($value->payment_date)) }}</td>
                    <td>{{ $value->notes }}</td>
                    <td>{{ $value->creator ? $value->creator->name : 'N/A' }}</td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="7" class="text-center">No payment history found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
              </div>
              <div style="padding: 10px; float: right;">
                  {!! $payments->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
