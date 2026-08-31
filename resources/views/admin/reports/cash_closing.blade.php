@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Cash Closing Report</h3>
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
                    <th>Shift ID</th>
                    <th>Cashier</th>
                    <th>Opened At</th>
                    <th>Closed At</th>
                    <th>Opening Balance</th>
                    <th>Expected Closing</th>
                    <th>Actual Closing</th>
                    <th>Short / Excess</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($getRecord as $value)
                  <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->user->name ?? 'Unknown' }}</td>
                    <td>{{ \Carbon\Carbon::parse($value->opened_at)->format('d M Y h:i A') }}</td>
                    <td>{{ $value->closed_at ? \Carbon\Carbon::parse($value->closed_at)->format('d M Y h:i A') : 'N/A' }}</td>
                    <td>${{ number_format($value->opening_balance, 2) }}</td>
                    <td>${{ number_format($value->closing_balance, 2) }}</td>
                    <td>${{ number_format($value->actual_closing_balance, 2) }}</td>
                    <td>
                        @if($value->short_excess < 0)
                            <span class="text-danger">Short: ${{ number_format(abs($value->short_excess), 2) }}</span>
                        @elseif($value->short_excess > 0)
                            <span class="text-success">Excess: ${{ number_format($value->short_excess, 2) }}</span>
                        @else
                            <span class="text-muted">Matched</span>
                        @endif
                    </td>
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
                    <td colspan="9" class="text-center">No Record Found.</td>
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
