@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Stock Valuation Report</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Filter Report</h3>
                </div>
                <form action="" method="GET">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select class="form-control" name="category_id">
                                        <option value="">All Categories</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ Request::get('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name_category }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4" style="margin-top: 31px;">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ route('admin.inventory.valuation') }}" class="btn btn-success">Clear</a>
                                <button type="button" class="btn btn-info" onclick="window.print()">Print Report</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-body table-responsive p-0">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Product Code</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Current Stock</th>
                                <th>Cost Price (Purchase)</th>
                                <th>Total Valuation</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $grandTotal = 0; @endphp
                            @foreach($getRecord as $value)
                            @php 
                                $valuation = $value->stock * $value->purchase_price; 
                                $grandTotal += $valuation;
                            @endphp
                            <tr>
                                <td>{{ $value->product_code }}</td>
                                <td>{{ $value->name_product }}</td>
                                <td>{{ $value->category ? $value->category->name_category : '' }}</td>
                                <td>{{ $value->stock }}</td>
                                <td>${{ number_format($value->purchase_price, 2) }}</td>
                                <td>${{ number_format($valuation, 2) }}</td>
                            </tr>
                            @endforeach
                            <tr>
                                <th colspan="5" class="text-right">Grand Total Valuation:</th>
                                <th>${{ number_format($grandTotal, 2) }}</th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
