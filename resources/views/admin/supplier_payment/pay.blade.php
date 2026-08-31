@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Pay Supplier</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-6">
            @include('admin.layouts._message')
          <div class="card shadow-sm">
            <form action="{{ route('admin.supplier_payment.store') }}" method="post">
              @csrf
              <input type="hidden" name="supplier_id" value="{{ $supplier->id }}">
              <div class="card-body">
                <div class="form-group mb-3">
                  <label>Supplier</label>
                  <input type="text" class="form-control" value="{{ $supplier->supplier_name }}" disabled>
                </div>
                <div class="form-group mb-3">
                  <label>Due Balance</label>
                  <input type="text" class="form-control text-danger fw-bold" value="${{ number_format($supplier->due_balance, 2) }}" disabled>
                </div>
                <div class="form-group mb-3">
                  <label>Payment Amount <span class="text-danger">*</span></label>
                  <input type="number" step="0.01" max="{{ $supplier->due_balance }}" name="amount" class="form-control" required placeholder="Amount to pay">
                </div>
                <div class="form-group mb-3">
                  <label>Payment Method <span class="text-danger">*</span></label>
                  <select name="payment_method" class="form-select" required>
                      <option value="cash">Cash</option>
                      <option value="bank_transfer">Bank Transfer</option>
                      <option value="card">Credit Card</option>
                      <option value="cheque">Cheque</option>
                  </select>
                </div>
                <div class="form-group mb-3">
                  <label>Payment Date <span class="text-danger">*</span></label>
                  <input type="date" name="payment_date" class="form-control" required value="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group mb-3">
                  <label>Notes</label>
                  <textarea name="notes" class="form-control" rows="3"></textarea>
                </div>
              </div>
              <div class="card-footer bg-white border-0 text-end">
                <a href="{{ route('admin.supplier_payment.dues') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Submit Payment</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
