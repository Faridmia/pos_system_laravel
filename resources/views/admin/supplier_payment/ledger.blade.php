@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Ledger: {{ $supplier->supplier_name }}</h3>
        </div>
        <div class="col-sm-6 text-end">
            <a href="{{ route('admin.supplier_payment.dues') }}" class="btn btn-secondary">Back</a>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card shadow-sm">
              <div class="card-header bg-white">
                  <h5 class="mb-0 text-danger fw-bold">Current Due Balance: ${{ number_format($supplier->due_balance, 2) }}</h5>
              </div>
            <div class="card-body p-0">
              <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Type</th>
                    <th>Amount (Dr)</th>
                    <th>Amount (Cr)</th>
                  </tr>
                </thead>
                <tbody>
                  @php $running_balance = 0; @endphp
                  @forelse($ledger as $item)
                  <tr>
                    <td>{{ date('d-m-Y', strtotime($item->date)) }}</td>
                    <td>{{ $item->description }} {{ $item->id }}</td>
                    <td>
                        @if($item->type == 'purchase')
                            <span class="badge bg-warning text-dark">Purchase</span>
                        @elseif($item->type == 'payment')
                            <span class="badge bg-success">Payment</span>
                        @elseif($item->type == 'return')
                            <span class="badge bg-info text-dark">Return</span>
                        @endif
                    </td>
                    <td>
                        @if($item->type == 'payment' || $item->type == 'return')
                            <span class="text-success">${{ number_format($item->amount, 2) }}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($item->type == 'purchase')
                            <span class="text-danger">${{ number_format($item->amount, 2) }}</span>
                        @else
                            -
                        @endif
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="5" class="text-center">No ledger entries found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
