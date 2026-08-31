@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Process Purchase Return</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
        @include('admin.layouts._message')
        
      <!-- Select Purchase Box -->
      <div class="row mb-4">
          <div class="col-md-6">
              <div class="card shadow-sm">
                  <div class="card-body">
                      <form action="" method="get">
                          <div class="form-group mb-3">
                              <label>Select Completed Purchase <span class="text-danger">*</span></label>
                              <div class="input-group">
                                  <select name="purchase_id" class="form-select" required onchange="window.location.href='{{ url('admin/purchase-return/create') }}/' + this.value">
                                      <option value="">-- Select Purchase --</option>
                                      @foreach($purchases as $pur)
                                      <option value="{{ $pur->id }}" {{ isset($purchase) && $purchase->id == $pur->id ? 'selected' : '' }}>
                                          PUR-{{ $pur->id }} | Supplier: {{ $pur->supplier ? $pur->supplier->supplier_name : 'N/A' }} | Date: {{ date('d-m-Y', strtotime($pur->created_at)) }}
                                      </option>
                                      @endforeach
                                  </select>
                              </div>
                          </div>
                      </form>
                  </div>
              </div>
          </div>
      </div>

      <!-- Return Form -->
      @if(isset($purchase))
      <div class="row">
        <div class="col-12">
          <div class="card shadow-sm border-top border-warning border-3">
            <form action="{{ route('admin.purchase_return.store') }}" method="post">
              @csrf
              <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
              
              <div class="card-header bg-white">
                  <h4 class="card-title">Return Details for PUR-{{ $purchase->id }}</h4>
              </div>
              <div class="card-body">
                  
                  <div class="row mb-4">
                      <div class="col-md-4">
                          <label>Return Date <span class="text-danger">*</span></label>
                          <input type="date" name="return_date" class="form-control" required value="{{ date('Y-m-d') }}">
                      </div>
                      <div class="col-md-4">
                          <label>Refund Strategy <span class="text-danger">*</span></label>
                          <select name="refund_type" class="form-select" required>
                              <option value="due_adjustment">Adjust Supplier Due Balance (Recommended)</option>
                              <option value="cash">Cash Refund (Manual Entry)</option>
                          </select>
                      </div>
                      <div class="col-md-4">
                          <label>Notes (Optional)</label>
                          <input type="text" name="notes" class="form-control" placeholder="Reason for return">
                      </div>
                  </div>

                  <h5 class="mb-3 border-bottom pb-2">Select Items to Return</h5>
                  <div class="table-responsive">
                      <table class="table table-bordered">
                          <thead class="table-light">
                              <tr>
                                  <th>Product</th>
                                  <th>Original Qty</th>
                                  <th>Unit Price</th>
                                  <th>Qty to Return</th>
                              </tr>
                          </thead>
                          <tbody>
                              @foreach($purchase->purchaseDetails as $index => $detail)
                              <tr>
                                  <td>
                                      {{ $detail->product ? $detail->product->title : 'Unknown' }}
                                      <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $detail->product_id }}">
                                      <input type="hidden" name="items[{{ $index }}][unit_price]" value="{{ $detail->price }}">
                                  </td>
                                  <td>{{ $detail->qty }}</td>
                                  <td>${{ number_format($detail->price, 2) }}</td>
                                  <td>
                                      <input type="number" name="items[{{ $index }}][return_qty]" class="form-control" min="0" max="{{ $detail->qty }}" value="0">
                                  </td>
                              </tr>
                              @endforeach
                          </tbody>
                      </table>
                  </div>

              </div>
              <div class="card-footer bg-white border-0 text-end">
                <button type="submit" class="btn btn-warning fw-bold text-dark" onclick="return confirm('Confirm returning these items? This will deduct stock and adjust supplier balance.');">Process Return</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      @endif

    </div>
  </div>
</main>
@endsection
