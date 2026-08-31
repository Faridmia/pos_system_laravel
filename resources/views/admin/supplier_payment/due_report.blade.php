@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Supplier Due Report</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card shadow-sm">
            <div class="card-body p-0">
              <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Supplier Name</th>
                    <th>Telephone</th>
                    <th>Address</th>
                    <th>Current Due Balance</th>
                  </tr>
                </thead>
                <tbody>
                  @php $total = 0; @endphp
                  @forelse($suppliers as $value)
                  @php $total += $value->due_balance; @endphp
                  <tr>
                    <td>{{ $value->supplier_name }}</td>
                    <td>{{ $value->supplier_telephone }}</td>
                    <td>{{ $value->supplier_address }}</td>
                    <td class="text-danger fw-bold">${{ number_format($value->due_balance, 2) }}</td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="4" class="text-center">No outstanding dues.</td>
                  </tr>
                  @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total Dues Across All Suppliers</th>
                        <th class="text-danger fs-5">${{ number_format($total, 2) }}</th>
                    </tr>
                </tfoot>
              </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
