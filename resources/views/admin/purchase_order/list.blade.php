@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Purchase Orders</h3>
        </div>
        <div class="col-sm-6 text-end">
          <a href="{{ route('admin.purchase_order.create') }}" class="btn btn-primary">Create Purchase Order</a>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            @include('admin.layouts._message')
            
          <div class="card mb-3 shadow-sm">
            <form method="get" action="">
              <div class="card-body">
                <div class="row mb-3">
                  <div class="col-md-3">
                    <label>ID</label>
                    <input type="text" name="id" value="{{ request('id') }}" class="form-control" placeholder="ID">
                  </div>
                  <div class="col-md-3">
                    <label>Supplier Name</label>
                    <input type="text" name="supplier_name" value="{{ request('supplier_name') }}" class="form-control" placeholder="Supplier Name">
                  </div>
                  <div class="col-md-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="">All</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    </select>
                  </div>
                  <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-primary me-1" type="submit">Search</button>
                    <a href="{{ route('admin.purchase_order.list') }}" class="btn btn-success" style="background-color: #198754; border-color: #198754;">Reset</a>
                  </div>
                </div>
              </div>
            </form>
          </div>

          <div class="card shadow-sm">
            <div class="card-body p-0">
              <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Supplier Name</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($orders as $value)
                  <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->supplier ? $value->supplier->supplier_name : '' }}</td>
                    <td>${{ number_format($value->total_price, 2) }}</td>
                    <td>
                        @if($value->status == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($value->status == 'approved')
                            <span class="badge bg-primary">Approved</span>
                        @endif
                    </td>
                    <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                    <td>
                      @if($value->status == 'pending')
                      <form action="{{ route('admin.purchase_order.approve', $value->id) }}" method="POST" style="display:inline-block;">
                          @csrf
                          <button type="submit" class="btn btn-success btn-sm mb-1" onclick="return confirm('Are you sure you want to approve this order?');">Approve</button>
                      </form>
                      @elseif($value->status == 'approved')
                      <form action="{{ route('admin.purchase_order.convert', $value->id) }}" method="POST" style="display:inline-block;">
                          @csrf
                          <button type="submit" class="btn btn-primary btn-sm mb-1" onclick="return confirm('Are you sure you want to convert this PO to a Purchase? This will update inventory and supplier dues.');">Convert to Purchase</button>
                      </form>
                      @endif
                      <a href="{{ route('admin.purchase_detail.list', $value->id) }}" class="btn btn-warning btn-sm text-dark fw-bold mb-1">Add/View Items</a>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="6" class="text-center">No Purchase Orders Found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
              </div>
              <div style="padding: 10px; float: right;">
                  {!! $orders->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
