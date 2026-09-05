@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Purchase Details <small class="text-muted">(Purchase ID: {{ $purchase->id }} | Supplier: {{ $purchase->supplier->supplier_name }})</small></h3>
        </div>
        <div class="col-sm-6 text-end">
          <a href="{{ route('admin.purchase.list') }}" class="btn btn-secondary">Back to Purchase List</a>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            @include('admin.layouts._message')
            
          <!-- Add Purchase Details Form Box -->
          <div class="card card-warning mb-4" style="border-top-color: #ffc107;">
            <div class="card-header">
              <h3 class="card-title fw-bold">Add Purchase Details</h3>
            </div>
            <form action="{{ route('admin.purchase_detail.store', $purchase->id) }}" method="post">
              {{ csrf_field() }}
              <div class="card-body">
                
                <div class="form-group row mb-3 align-items-center">
                  <label class="col-sm-2 col-form-label">Product Name</label>
                  <div class="col-sm-10">
                      <select class="form-control" name="product_id" id="product_id" required>
                        <option value="">Select Product</option>
                        @foreach($products as $product)
                          <option value="{{ $product->id }}" data-price="{{ $product->purchase_price }}">{{ $product->name_product }}</option>
                        @endforeach
                      </select>
                  </div>
                </div>

                <div class="form-group row mb-3 align-items-center">
                  <label class="col-sm-2 col-form-label">Purchase Price</label>
                  <div class="col-sm-10">
                      <input type="number" step="0.01" class="form-control" name="purchase_price" id="purchase_price" required placeholder="Enter Purchase Price">
                  </div>
                </div>

                <div class="form-group row mb-3 align-items-center">
                  <label class="col-sm-2 col-form-label">Amount</label>
                  <div class="col-sm-10">
                      <input type="number" class="form-control" name="amount" id="amount" required placeholder="Enter Amount">
                  </div>
                </div>

                @if(!empty($getSetting) && $getSetting->module_pharmacy)
                <div class="form-group row mb-3 align-items-center">
                  <label class="col-sm-2 col-form-label">Batch Number</label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" name="batch_number" id="batch_number" placeholder="Enter Batch Number (Optional)">
                  </div>
                </div>
                <div class="form-group row mb-3 align-items-center">
                  <label class="col-sm-2 col-form-label">Mfg Date</label>
                  <div class="col-sm-4">
                      <input type="date" class="form-control" name="mfg_date" id="mfg_date">
                  </div>
                  <label class="col-sm-2 col-form-label text-end">Expiry Date</label>
                  <div class="col-sm-4">
                      <input type="date" class="form-control" name="expiry_date" id="expiry_date">
                  </div>
                </div>
                @endif

                <div class="form-group row mb-3 align-items-center">
                  <label class="col-sm-2 col-form-label">Subtotal</label>
                  <div class="col-sm-10">
                      <input type="number" step="0.01" class="form-control" name="subtotal" id="subtotal" readonly placeholder="Enter Subtotal">
                  </div>
                </div>

              </div>
              <div class="card-footer bg-light" style="border-top: 1px solid #e9ecef;">
                <button type="submit" class="btn btn-warning fw-bold text-dark">Submit</button>
                <a href="{{ route('admin.purchase.list') }}" class="btn btn-primary float-end">Cancel</a>
              </div>
            </form>
          </div>

          <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-bold">Purchase Items List</h3>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Price (Per Unit)</th>
                    <th>Total Item (Amount)</th>
                    <th>Subtotal</th>
                    @if(!empty($getSetting) && $getSetting->module_pharmacy)
                    <th>Batch No</th>
                    <th>Expiry</th>
                    @endif
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($purchase_details as $value)
                  <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->product ? $value->product->name_product : '' }}</td>
                    <td>{{ number_format($value->purchase_price, 2) }}</td>
                    <td>{{ $value->amount }}</td>
                    <td>{{ number_format($value->subtotal, 2) }}</td>
                    @if(!empty($getSetting) && $getSetting->module_pharmacy)
                    <td>{{ $value->batch_number }}</td>
                    <td>{{ $value->expiry_date }}</td>
                    @endif
                    <td>
                      <a href="{{ route('admin.purchase_detail.edit', $value->id) }}" class="btn btn-success btn-sm">Edit</a>
                      <a href="{{ route('admin.purchase_detail.delete', $value->id) }}" onclick="return confirm('Are you sure you want to delete?');" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="6" class="text-center">No Items Found.</td>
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

@section('script')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    $('#product_id').change(function() {
        var price = $(this).find(':selected').data('price');
        $('#purchase_price').val(price);
        calculateSubtotal();
    });

    $('#purchase_price, #amount').on('keyup change', function() {
        calculateSubtotal();
    });

    function calculateSubtotal() {
        var price = parseFloat($('#purchase_price').val()) || 0;
        var amount = parseFloat($('#amount').val()) || 0;
        var subtotal = price * amount;
        $('#subtotal').val(subtotal.toFixed(2));
    }
});
</script>
@endsection
