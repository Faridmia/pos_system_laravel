@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Loyalty Point History: {{ $member->name_member }}</h3>
        </div>
        <div class="col-sm-6 text-end">
            <a href="{{ route('admin.loyalty.report') }}" class="btn btn-secondary">Back to Report</a>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            @include('admin.layouts._message')
            
          <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5>Current Balance: <span class="badge bg-success fs-5">{{ number_format($member->loyalty_points) }} pts</span></h5>
            </div>
          </div>

          <div class="card">
            <div class="card-body p-0">
              <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Points</th>
                    <th>Reference</th>
                    <th>Expiry Date</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($transactions as $value)
                  <tr>
                    <td>{{ date('d-m-Y h:i A', strtotime($value->created_at)) }}</td>
                    <td>
                        @if($value->type == 'earn')
                            <span class="badge bg-success">Earned</span>
                        @elseif($value->type == 'redeem')
                            <span class="badge bg-danger">Redeemed</span>
                        @else
                            <span class="badge bg-warning text-dark">Expired</span>
                        @endif
                    </td>
                    <td>
                        <span class="fw-bold {{ $value->type == 'earn' ? 'text-success' : 'text-danger' }}">
                            {{ $value->type == 'earn' ? '+' : '-' }}{{ number_format($value->points) }}
                        </span>
                    </td>
                    <td>
                        @if($value->reference_type)
                            {{ class_basename($value->reference_type) }} #{{ $value->reference_id }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        {{ $value->expiry_date ? date('d-m-Y', strtotime($value->expiry_date)) : 'N/A' }}
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="5" class="text-center">No Point History Found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
              </div>
              <div style="padding: 10px; float: right;">
                  {!! $transactions->links() !!}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
