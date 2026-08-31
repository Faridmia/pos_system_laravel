@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Inventory Alerts</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-danger shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-times-circle mr-1"></i> Out of Stock Alerts</h3>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover table-striped text-nowrap">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Code</th>
                                        <th>Stock</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($outOfStock as $product)
                                    <tr>
                                        <td><strong>{{ $product->name_product }}</strong></td>
                                        <td>{{ $product->product_code }}</td>
                                        <td><span class="badge badge-danger px-2 py-1" style="font-size:14px;">{{ $product->stock }}</span></td>
                                        <td><a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-sm btn-outline-danger">Manage</a></td>
                                    </tr>
                                    @endforeach
                                    @if($outOfStock->isEmpty())
                                        <tr><td colspan="4" class="text-center py-4 text-muted">No out of stock products!</td></tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card card-warning shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-exclamation-triangle mr-1"></i> Low Stock Alerts</h3>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover table-striped text-nowrap">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Code</th>
                                        <th>Stock</th>
                                        <th>Min Stock</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lowStock as $product)
                                    <tr>
                                        <td><strong>{{ $product->name_product }}</strong></td>
                                        <td>{{ $product->product_code }}</td>
                                        <td><span class="badge badge-warning text-dark px-2 py-1" style="font-size:14px;">{{ $product->stock }}</span></td>
                                        <td><span class="badge badge-info">{{ $product->min_stock }}</span></td>
                                        <td><a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-sm btn-outline-warning">Manage</a></td>
                                    </tr>
                                    @endforeach
                                    @if($lowStock->isEmpty())
                                        <tr><td colspan="5" class="text-center py-4 text-muted">No low stock products!</td></tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
