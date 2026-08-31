@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Stock Out Management</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Search</h3>
                </div>
                <form action="" method="GET">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Product Name</label>
                                    <input type="text" class="form-control" name="product_name" value="{{ Request::get('product_name') }}" placeholder="Product Name">
                                </div>
                            </div>
                            <div class="col-md-3" style="margin-top: 31px;">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="{{ route('admin.inventory.stock_out') }}" class="btn btn-success">Clear</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card shadow-sm">
                <div class="card-header border-0 bg-white">
                    <h3 class="card-title font-weight-bold">Stock Out List</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped text-nowrap">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Product</th>
                                <th>Quantity Removed</th>
                                <th>Reference</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($getRecord as $value)
                            <tr>
                                <td>{{ $value->created_at->format('d-m-Y h:i A') }}</td>
                                <td><strong>{{ $value->product ? $value->product->name_product : 'Unknown' }}</strong></td>
                                <td><span class="badge bg-danger px-2 py-1" style="font-size: 14px;"><i class="fas fa-arrow-up mr-1"></i> {{ $value->quantity }}</span></td>
                                <td>{{ $value->reference_type }} {{ $value->reference_id ? '#'.$value->reference_id : '' }}</td>
                                <td>{{ $value->reason }}</td>
                            </tr>
                            @endforeach
                            @if($getRecord->isEmpty())
                                <tr>
                                    <td colspan="5" class="text-center py-3">No stock out records found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    <div style="padding: 10px; float: right;">
                        {!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
