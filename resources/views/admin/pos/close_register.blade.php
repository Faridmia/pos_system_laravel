@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-12 text-center">
          <h3 class="mb-0">Close Cash Register</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid d-flex justify-content-center">
      <div class="col-md-6 mt-4">
        @include('admin.layouts._message')
        <div class="card card-danger">
          <div class="card-header text-center">
             <i class="bi bi-lock" style="font-size: 3rem;"></i>
             <h4>End of Shift</h4>
             <p>Register opened at: {{ \Carbon\Carbon::parse($register->opened_at)->format('d M Y h:i A') }}</p>
          </div>
          <form action="" method="post">
            @csrf
            <div class="card-body">
                <ul class="list-group mb-4">
                  <li class="list-group-item d-flex justify-content-between align-items-center">
                    Opening Balance
                    <span class="badge bg-primary rounded-pill">${{ number_format($register->opening_balance, 2) }}</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center">
                    Total Cash Sales Today
                    <span class="badge bg-success rounded-pill">${{ number_format($cashSales, 2) }}</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center bg-light font-weight-bold">
                    Expected Drawer Balance
                    <span class="badge bg-dark rounded-pill">${{ number_format($expectedBalance, 2) }}</span>
                  </li>
                </ul>

                <div class="form-group mb-3">
                  <label>Actual Cash in Drawer ($) <span style="color:red">*</span></label>
                  <input type="number" step="0.01" class="form-control form-control-lg" name="actual_closing_balance" placeholder="0.00" required>
                  <small class="form-text text-muted">Count the cash in your drawer and enter the total amount here.</small>
                </div>
                
                <div class="form-group mb-3">
                  <label>Closing Notes</label>
                  <textarea class="form-control" name="notes" rows="2" placeholder="Explain any discrepancies if necessary..."></textarea>
                </div>
            </div>
            <div class="card-footer text-center">
              <button type="submit" class="btn btn-danger btn-lg w-100" onclick="return confirm('Are you sure you want to close this register? You will not be able to process sales until you open a new one.')">Submit & Close Register</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
