@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Add Transaction</h3>
        </div>
        <div class="col-sm-6 text-end">
          Home / Add Transaction
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card card-warning">
            <div class="card-header">
              <h3 class="card-title">Add Transaction</h3>
            </div>
            <form action="{{ route('admin.transaction.store') }}" method="post">
              @csrf
              <div class="card-body">
                <div class="form-group mb-3">
                  <label>User <span style="color:red">*</span></label>
                  <select class="form-control" name="user_id" required>
                    <option value="">Select User</option>
                    @foreach($users as $user)
                      <option value="{{ $user->id }}">{{ $user->name }} (Wallet: {{ $user->wallets }})</option>
                    @endforeach
                  </select>
                  <span style="color:red">{{ $errors->first('user_id') }}</span>
                </div>
                
                <div class="form-group mb-3">
                  <label>Amount <span style="color:red">*</span></label>
                  <input type="number" step="0.01" class="form-control" name="amount" value="{{ old('amount') }}" required placeholder="Amount">
                  <span style="color:red">{{ $errors->first('amount') }}</span>
                  <small class="text-muted">This amount will be deducted from the user's wallet.</small>
                </div>

                <div class="form-group mb-3">
                  <label>Payment Type</label>
                  <select class="form-control" name="payment_type">
                    <option value="Completed">Completed</option>
                    <option value="Pending">Pending</option>
                  </select>
                </div>

                <div class="form-group mb-3">
                  <label>Description</label>
                  <textarea class="form-control" name="description" rows="3" placeholder="Description">{{ old('description') }}</textarea>
                </div>
              </div>
              
              <div class="card-footer">
                <button type="submit" class="btn btn-warning">Submit</button>
                <a href="{{ route('admin.transaction.list') }}" class="btn btn-primary">Back</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
