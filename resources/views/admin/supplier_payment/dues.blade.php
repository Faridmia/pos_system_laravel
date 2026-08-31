@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Supplier Dues</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-12">
           <div class="small-box bg-danger text-white shadow">
              <div class="inner">
                  <h3>${{ number_format($total_dues, 2) }}</h3>
                  <p>Total Outstanding Dues</p>
              </div>
              <div class="icon">
                  <i class="fas fa-money-bill-wave"></i>
              </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-12">
            @include('admin.layouts._message')
          <div class="card shadow-sm">
            <div class="card-body p-0">
              <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Supplier ID</th>
                    <th>Supplier Name</th>
                    <th>Telephone</th>
                    <th>Due Balance</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($suppliers as $value)
                  <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->supplier_name }}</td>
                    <td>{{ $value->supplier_telephone }}</td>
                    <td class="text-danger fw-bold">${{ number_format($value->due_balance, 2) }}</td>
                    <td>
                      <a href="{{ route('admin.supplier_payment.pay', $value->id) }}" class="btn btn-primary btn-sm mb-1">Make Payment</a>
                      <a href="{{ route('admin.supplier_payment.ledger', $value->id) }}" class="btn btn-info btn-sm text-white mb-1">Ledger</a>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="5" class="text-center">No outstanding dues found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
              </div>
              <div style="padding: 10px; float: right;">
                  {!! $suppliers->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
