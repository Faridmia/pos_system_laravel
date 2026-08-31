@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Manual Stock Adjustment</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @include('admin.layouts._message')
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">New Adjustment</h3>
                        </div>
                        <form action="{{ route('admin.inventory.adjustment.store') }}" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Product <span style="color:red">*</span></label>
                                    <select class="form-control" name="product_id" required>
                                        <option value="">Select Product</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}">{{ $product->name_product }} (Current Stock: {{ $product->stock }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Adjustment Type <span style="color:red">*</span></label>
                                    <select class="form-control" name="adjustment_type" required>
                                        <option value="add">Add Stock (+)</option>
                                        <option value="subtract">Subtract Stock (-)</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Quantity <span style="color:red">*</span></label>
                                    <input type="number" class="form-control" name="quantity" required min="1" placeholder="Quantity">
                                </div>

                                <div class="form-group">
                                    <label>Reason / Note <span style="color:red">*</span></label>
                                    <textarea name="reason" class="form-control" rows="3" required placeholder="Reason for adjustment (e.g. Damage, Expiry, Found)"></textarea>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Process Adjustment</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
