@extends('admin.layouts.app')
@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Sales Details List</h1>
                </div>
                <div class="col-sm-6" style="text-align: right;">
                    <a href="#" class="btn btn-link">Home / Sales Details List</a>
                </div>
            </div>
        </div>
    </section>
    
    <div class="container-fluid">
        <!-- Search Form -->
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Search Sales Details</h3>
                    </div>
                    <div class="card-body">
                        <form method="get" action="">
                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label>Product Name</label>
                                    <input type="text" name="product_name" class="form-control" value="{{ Request::get('product_name') }}" placeholder="Enter Product Name">
                                </div>
                                <div class="form-group col-md-3">
                                    <label>Selling Price</label>
                                    <input type="number" name="selling_price" class="form-control" value="{{ Request::get('selling_price') }}" placeholder="Enter Selling Price">
                                </div>
                                <div class="form-group col-md-3">
                                    <label>Amount</label>
                                    <input type="number" name="amount" class="form-control" value="{{ Request::get('amount') }}" placeholder="Enter Amount">
                                </div>
                                <div class="form-group col-md-3">
                                    <label>Discount</label>
                                    <input type="number" name="discount" class="form-control" value="{{ Request::get('discount') }}" placeholder="Enter Discount">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                    <a href="{{ route('admin.sale_detail.list') }}" class="btn btn-success">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.layouts._message')

        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Sales Details List</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Sales ID</th>
                                    <th>Product Name</th>
                                    <th>Selling Price</th>
                                    <th>Amount</th>
                                    <th>Discount</th>
                                    <th>Sub Total</th>
                                    <th>Created At</th>
                                    <th>Updated At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($getRecord as $value)
                            <tr class="align-middle">
                                <td>{{ $value->id }}</td>
                                <td>{{ $value->sales_id }}</td>
                                <td>{{ !empty($value->product) ? $value->product->name_product : '' }}</td>
                                <td>${{ number_format($value->selling_price, 2) }}</td>
                                <td>{{ $value->amount }}</td>
                                <td>
                                    {{ $value->discount }}
                                    @if($value->selling_price > 0 && $value->amount > 0)
                                        ({{ number_format(($value->discount / ($value->selling_price * $value->amount)) * 100, 2) }}%)
                                    @else
                                        (0%)
                                    @endif
                                </td>
                                <td>${{ number_format($value->subtotal, 2) }}</td>
                                <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                <td>{{ date('d-m-Y', strtotime($value->updated_at)) }}</td>
                                <td>
                                    <a href="{{ route('admin.sale_detail.edit', $value->id) }}" class="btn btn-sm btn-success">Edit</a>
                                    <a href="{{ route('admin.sale_detail.delete', $value->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>    
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center text-primary bg-light">No Record Found</td>
                            </tr>
                            @endforelse
                        </tbody>
                        </table>
                    </div>
                    <div class="card-footer clearfix">
                        {!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
