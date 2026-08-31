@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Create Purchase Order</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card shadow-sm">
            <form action="{{ route('admin.purchase_order.store') }}" method="post">
              @csrf
              <div class="card-body">
                <div class="form-group mb-3">
                  <label>Supplier Name <span class="text-danger">*</span></label>
                  <select name="supplier_id" class="form-control" required>
                    <option value="">Select Supplier</option>
                    @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">{{ $supplier->supplier_name }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="form-group mb-3">
                  <label>Total Price (Optional - can be calculated from items later)</label>
                  <input type="number" step="0.01" name="total_price" class="form-control" placeholder="Total Price">
                </div>
              </div>
              <div class="card-footer text-end bg-white border-0">
                <button type="submit" class="btn btn-primary">Create Order</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
