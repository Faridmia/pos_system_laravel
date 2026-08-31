@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-12 text-center">
          <h3 class="mb-0">Open Cash Register</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid d-flex justify-content-center">
      <div class="col-md-6 mt-4">
        @include('admin.layouts._message')
        <div class="card card-primary">
          <div class="card-header text-center">
             <i class="bi bi-wallet2" style="font-size: 3rem;"></i>
             <h4>Shift Management</h4>
             <p>You must open a cash register before you can access the POS Terminal.</p>
          </div>
          <form action="{{ route('admin.shifts.open') }}" method="post">
            @csrf
            <div class="card-body">
                <div class="form-group mb-3">
                  <label>Opening Cash Balance ($) <span style="color:red">*</span></label>
                  <input type="number" step="0.01" class="form-control form-control-lg" name="opening_balance" value="0.00" required>
                  <small class="form-text text-muted">Enter the total amount of cash in the drawer right now.</small>
                </div>
            </div>
            <div class="card-footer text-center">
              <button type="submit" class="btn btn-success btn-lg w-100">Open Register & Go to POS</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
