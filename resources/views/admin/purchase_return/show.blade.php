@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Purchase Return Details (RTN-{{ $return->id }})</h3>
        </div>
        <div class="col-sm-6 text-end">
            <a href="{{ route('admin.purchase_return.list') }}" class="btn btn-secondary">Back to List</a>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <!-- Summary Info -->
        <div class="col-md-4">
          <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Return Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr><th>Return Date:</th><td>{{ date('d-m-Y', strtotime($return->return_date)) }}</td></tr>
                    <tr><th>Original Purchase:</th><td>PUR-{{ $return->purchase_id }}</td></tr>
                    <tr><th>Supplier:</th><td>{{ $return->supplier ? $return->supplier->supplier_name : 'N/A' }}</td></tr>
                    <tr><th>Processed By:</th><td>{{ $return->creator ? $return->creator->name : 'N/A' }}</td></tr>
                    <tr><th>Refund Type:</th>
                        <td>
                        @if($return->refund_type == 'due_adjustment')
                            <span class="badge bg-warning text-dark">Due Adjustment</span>
                        @else
                            <span class="badge bg-success">Cash</span>
                        @endif
                        </td>
                    </tr>
                    <tr><th>Total Refund:</th><td class="text-danger fw-bold fs-5">${{ number_format($return->total_return_amount, 2) }}</td></tr>
                </table>
                @if($return->notes)
                <div class="mt-3 p-2 bg-light border rounded">
                    <strong>Notes:</strong><br>{{ $return->notes }}
                </div>
                @endif
            </div>
          </div>
        </div>

        <!-- Returned Items -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Returned Items</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped m-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Returned Qty</th>
                                    <th>Unit Price</th>
                                    <th>Total Refund</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($return->details as $item)
                                <tr>
                                    <td>{{ $item->product ? $item->product->title : 'Unknown Product' }}</td>
                                    <td>{{ $item->return_quantity }}</td>
                                    <td>${{ number_format($item->unit_price, 2) }}</td>
                                    <td class="fw-bold">${{ number_format($item->total_price, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total:</th>
                                    <th class="text-danger fs-5">${{ number_format($return->total_return_amount, 2) }}</th>
                                </tr>
                            </tfoot>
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
