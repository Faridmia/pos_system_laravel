@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Cashier-wise Sales Report</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body p-0">
              <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Shift ID</th>
                    <th>Cashier</th>
                    <th>Shift Duration</th>
                    <th>Total Orders</th>
                    <th>Total Sales</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($getRecord as $value)
                  <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->user->name ?? 'Unknown' }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($value->opened_at)->format('d M h:i A') }} - 
                        {{ $value->closed_at ? \Carbon\Carbon::parse($value->closed_at)->format('h:i A') : 'Present' }}
                    </td>
                    <td>{{ $value->total_orders }}</td>
                    <td>${{ number_format($value->total_sales, 2) }}</td>
                    <td>
                        @if($value->status == 'open')
                            <span class="badge bg-success">Open</span>
                        @else
                            <span class="badge bg-secondary">Closed</span>
                        @endif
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
@endsection
