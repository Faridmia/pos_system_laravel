@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Add Purchase</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-primary">
            <form action="{{ route('admin.purchase.store') }}" method="post">
              {{ csrf_field() }}
              <div class="card-body">
                
                <div class="form-group mb-3">
                  <label>Supplier Name <span class="text-danger">*</span></label>
                  <select class="form-control" name="supplier_id" required>
                    <option value="">Select Supplier</option>
                    @foreach($suppliers as $supplier)
                      <option value="{{ $supplier->id }}">{{ $supplier->supplier_name }}</option>
                    @endforeach
                  </select>
                </div>

                <!-- Fields like total_item, price, discount are usually calculated automatically based on purchase_details, but I'll add them here just in case based on the requirements -->
                <div class="form-group mb-3">
                  <label>Total Item</label>
                  <input type="number" class="form-control" name="total_item" value="0">
                </div>

                <div class="form-group mb-3">
                  <label>Price</label>
                  <input type="number" step="0.01" class="form-control" name="price" value="0">
                </div>

                <div class="form-group mb-3">
                  <label>Discount (%)</label>
                  <input type="number" step="0.01" class="form-control" name="discount" value="0">
                </div>

                <div class="form-group mb-3">
                  <label>Net Discount (Value)</label>
                  <input type="number" step="0.01" class="form-control" name="net_discount" value="0">
                </div>

                <div class="form-group mb-3">
                  <label>Total Price</label>
                  <input type="number" step="0.01" class="form-control" name="total_price" value="0">
                </div>
                
              </div>
              <div class="card-footer text-end">
                <button type="submit" class="btn btn-warning text-dark fw-bold">Submit</button>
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
