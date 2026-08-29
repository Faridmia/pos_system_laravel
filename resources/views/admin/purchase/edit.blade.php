@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Edit Purchase</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-primary">
            <form action="{{ route('admin.purchase.update', $purchase->id) }}" method="post">
              {{ csrf_field() }}
              <div class="card-body">
                
                <div class="form-group mb-3">
                  <label>Supplier Name <span class="text-danger">*</span></label>
                  <select class="form-control" name="supplier_id" required>
                    <option value="">Select Supplier</option>
                    @foreach($suppliers as $supplier)
                      <option value="{{ $supplier->id }}" {{ $purchase->supplier_id == $supplier->id ? 'selected' : '' }}>{{ $supplier->supplier_name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="form-group mb-3">
                  <label>Total Item</label>
                  <input type="number" class="form-control" name="total_item" value="{{ $purchase->total_item }}">
                </div>

                <div class="form-group mb-3">
                  <label>Price</label>
                  <input type="number" step="0.01" class="form-control" name="price" value="{{ $purchase->price }}">
                </div>

                <div class="form-group mb-3">
                  <label>Discount (%)</label>
                  <input type="number" step="0.01" class="form-control" name="discount" value="{{ $purchase->discount }}">
                </div>

                <div class="form-group mb-3">
                  <label>Net Discount (Value)</label>
                  <input type="number" step="0.01" class="form-control" name="net_discount" value="{{ $purchase->net_discount }}">
                </div>

                <div class="form-group mb-3">
                  <label>Total Price</label>
                  <input type="number" step="0.01" class="form-control" name="total_price" value="{{ $purchase->total_price }}">
                </div>
                
              </div>
              <div class="card-footer text-end">
                <button type="submit" class="btn btn-warning text-dark fw-bold">Update</button>
                <a href="{{ route('admin.purchase.list') }}" class="btn btn-primary">Cancel</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
