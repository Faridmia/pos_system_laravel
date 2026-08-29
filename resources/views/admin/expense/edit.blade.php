@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Edit Expense</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-warning mb-4" style="border-top-color: #ffc107;">
            <div class="card-header">
              <h3 class="card-title fw-bold">Edit Expense ID: {{ $expense->id }}</h3>
            </div>
            <form action="{{ route('admin.expense.update', $expense->id) }}" method="post">
              {{ csrf_field() }}
              <div class="card-body">
                
                <div class="form-group row mb-3 align-items-center">
                  <label class="col-sm-2 col-form-label">Description</label>
                  <div class="col-sm-10">
                      <input type="text" class="form-control" name="description" value="{{ $expense->description }}" placeholder="Enter Description">
                  </div>
                </div>

                <div class="form-group row mb-3 align-items-center">
                  <label class="col-sm-2 col-form-label">Amount</label>
                  <div class="col-sm-10">
                      <input type="number" step="0.01" class="form-control" name="amount" value="{{ $expense->amount }}" required placeholder="Enter Amount">
                  </div>
                </div>

              </div>
              <div class="card-footer bg-light" style="border-top: 1px solid #e9ecef;">
                <button type="submit" class="btn btn-warning fw-bold text-dark">Update</button>
                <a href="{{ route('admin.expense.list') }}" class="btn btn-primary float-end">Cancel</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
