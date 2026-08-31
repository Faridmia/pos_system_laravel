@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Opening Stock Management</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @include('admin.layouts._message')
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Set Opening Stocks</h3>
                    <p class="text-muted mb-0"><small>Note: Submitting this form will overwrite the current stock with the specified opening stock quantity and log it as an opening entry.</small></p>
                </div>
                <form action="{{ route('admin.inventory.opening_stock.store') }}" method="POST">
                    @csrf
                    <div class="card-body table-responsive p-0" style="max-height: 500px;">
                        <table class="table table-hover text-nowrap table-head-fixed">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Product Name</th>
                                    <th>Current Stock</th>
                                    <th>Set Opening Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $product)
                                <tr>
                                    <td>{{ $product->product_code }}</td>
                                    <td>{{ $product->name_product }}</td>
                                    <td>{{ $product->stock }}</td>
                                    <td>
                                        <input type="number" class="form-control" name="opening_stock[{{ $product->id }}]" min="0" placeholder="Opening Qty">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Save Opening Stocks</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
