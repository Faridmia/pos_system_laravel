@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Coupons</h3>
        </div>
        <div class="col-sm-6" style="text-align: right;">
          <a href="{{ route('admin.coupons.add') }}" class="btn btn-primary">Add New Coupon</a>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            @include('admin.layouts._message')
          <div class="card">
            <div class="card-body p-0">
              <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Code</th>
                    <th>Type</th>
                    <th>Discount</th>
                    <th>Usage Limit</th>
                    <th>Used</th>
                    <th>Duration</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($getRecord as $value)
                  <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->code }}</td>
                    <td>{{ ucfirst($value->type) }}</td>
                    <td>{{ $value->type == 'percentage' ? $value->discount_value.'%' : '$'.number_format($value->discount_value, 2) }}</td>
                    <td>{{ $value->usage_limit }}</td>
                    <td>{{ $value->used_count }}</td>
                    <td>{{ \Carbon\Carbon::parse($value->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($value->end_date)->format('d-m-Y') }}</td>
                    <td>{{ $value->status == 1 ? 'Active' : 'Inactive' }}</td>
                    <td>
                      <a href="{{ route('admin.coupons.edit', $value->id) }}" class="btn btn-info btn-sm">Edit</a>
                      <a href="{{ route('admin.coupons.delete', $value->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this?')">Delete</a>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="9" class="text-center">No Record Found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
              </div>
              <div style="padding: 10px; float: right;">
                  {!! $getRecord->links() !!}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
