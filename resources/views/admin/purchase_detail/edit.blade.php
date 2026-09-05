@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Edit Purchase Detail</h3>
        </div>
        <div class="col-sm-6 text-end">
          <a href="{{ route('admin.purchase_detail.list', $detail->purchase_id) }}" class="btn btn-secondary">Back to Details List</a>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
            @include('admin.layouts._message')
            
          <div class="card card-warning mb-4" style="border-top-color: #ffc107;">
            <div class="card-header">
              <h3 class="card-title fw-bold">Edit Purchase Detail ID: {{ $detail->id }}</h3>
            </div>
            <form action="{{ route('admin.purchase_detail.update', $detail->id) }}" method="post">
              {{ csrf_field() }}
              <div class="card-body">
                
                <div class="form-group row mb-3 align-items-center">
                  <label class="col-sm-2 col-form-label">Product Name</label>
                  <div class="col-sm-10">
                      <select class="form-control" name="product_id" id="product_id" required>
                        <option value="">Select Product</option>
                        @foreach($products as $product)
                          <option value="{{ $product->id }}" data-price="{{ $product->purchase_price }}" {{ $detail->product_id == $product->id ? 'selected' : '' }}>{{ $product->name_product }}</option>
                        @endforeach
                      </select>
                  </div>
                </div>

                <div class="form-group row mb-3 align-items-center">
                  <label class="col-sm-2 col-form-label">Purchase Price</label>
                  <div class="col-sm-10">
                      <input type="number" step="0.01" class="form-control" name="purchase_price" id="purchase_price" value="{{ $detail->purchase_price }}" required placeholder="Enter Purchase Price">
                  </div>
                </div>

                <div class="form-group row mb-3 align-items-center">
                  <label class="col-sm-2 col-form-label">Amount <span class="text-danger">*</span></label>
                  <div class="col-sm-10">
                      <input type="number" class="form-control" name="amount" id="amount" value="{{ $detail->amount }}" required>
                  </div>
                </div>

                @if(!empty($getSetting) && $getSetting->module_pharmacy)
                <div class="form-group row mb-3 align-items-center">
                  <label class="col-sm-2 col-form-label">Batch Number</label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" name="batch_number" id="batch_number" value="{{ $detail->batch_number }}" placeholder="Enter Batch Number (Optional)">
                  </div>
                </div>
                <div class="form-group row mb-3 align-items-center">
                  <label class="col-sm-2 col-form-label">Mfg Date</label>
                  <div class="col-sm-4">
                      <input type="date" class="form-control" name="mfg_date" id="mfg_date" value="{{ $detail->mfg_date }}">
                  </div>
                  <label class="col-sm-2 col-form-label text-end">Expiry Date</label>
                  <div class="col-sm-4">
                      <input type="date" class="form-control" name="expiry_date" id="expiry_date" value="{{ $detail->expiry_date }}">
                  </div>
                </div>
                @endif

                <div class="form-group row mb-3 align-items-center">
                  <label class="col-sm-2 col-form-label">Subtotal</label>
                  <div class="col-sm-10">
                      <input type="number" step="0.01" class="form-control" name="subtotal" id="subtotal" value="{{ $detail->subtotal }}" readonly placeholder="Enter Subtotal">
                  </div>
                </div>

              </div>
              <div class="card-footer bg-light" style="border-top: 1px solid #e9ecef;">
                <button type="submit" class="btn btn-warning fw-bold text-dark">Update</button>
              </div>
            </form>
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
