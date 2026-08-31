@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Promotional Campaigns</h3>
        </div>
        <div class="col-sm-6" style="text-align: right;">
          <a href="{{ route('admin.promotions.add') }}" class="btn btn-primary">Add New Promotion</a>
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
                    <th>Name</th>
                    <th>Type</th>
                    <th>Target</th>
                    <th>Customer Group</th>
                    <th>Duration</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($getRecord as $value)
                  <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->name }}</td>
                    <td>
                        @if($value->type == 'buy_x_get_y')
                            <span class="badge bg-warning">Buy {{ $value->buy_x }} Get {{ $value->get_y }}</span>
                        @else
                            {{ ucfirst($value->type) }} ({{ $value->type == 'percentage' ? $value->discount_value.'%' : '$'.number_format($value->discount_value, 2) }})
                        @endif
                    </td>
                    <td>
                        @if($value->target_type == 'all_products')
                            All Products
                        @elseif($value->target_type == 'product')
                            Product: {{ $value->targetProduct->name_product ?? 'N/A' }}
                        @elseif($value->target_type == 'category')
                            Category: {{ $value->targetCategory->category_name ?? 'N/A' }}
                        @endif
                    </td>
                    <td>{{ $value->customerGroup->name ?? 'All Customers' }}</td>
                    <td>{{ \Carbon\Carbon::parse($value->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($value->end_date)->format('d-m-Y') }}</td>
                    <td>{{ $value->status == 1 ? 'Active' : 'Inactive' }}</td>
                    <td>
                      <a href="{{ route('admin.promotions.edit', $value->id) }}" class="btn btn-info btn-sm">Edit</a>
                      <a href="{{ route('admin.promotions.delete', $value->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this?')">Delete</a>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="8" class="text-center">No Record Found.</td>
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
