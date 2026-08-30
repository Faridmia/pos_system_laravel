@extends('admin.layouts.app')
@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Sale Detail</h1>
                </div>
                <div class="col-sm-6" style="text-align: right;">
                    <a href="{{ route('admin.sale_detail.list') }}" class="btn btn-link">Back</a>
                </div>
            </div>
        </div>
    </section>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                    <form method="post" action="{{ route('admin.sale_detail.update', $getRecord->id) }}">
                        {{ csrf_field() }}
                        <div class="card-body">
                            <div class="form-group">
                                <label>Product</label>
                                <select class="form-control" name="product_id">
                                    <option value="">Select Product</option>
                                    @foreach($products as $product)
                                        <option {{ ($getRecord->product_id == $product->id) ? 'selected' : '' }} value="{{ $product->id }}">{{ $product->name_product }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Selling Price</label>
                                <input type="number" class="form-control" name="selling_price" value="{{ old('selling_price', $getRecord->selling_price) }}" required>
                            </div>

                            <div class="form-group">
                                <label>Amount</label>
                                <input type="number" class="form-control" name="amount" value="{{ old('amount', $getRecord->amount) }}" required>
                            </div>

                            <div class="form-group">
                                <label>Discount</label>
                                <input type="number" class="form-control" name="discount" value="{{ old('discount', $getRecord->discount) }}" required>
                            </div>

                            <div class="form-group">
                                <label>Sub Total</label>
                                <input type="number" class="form-control" name="subtotal" value="{{ old('subtotal', $getRecord->subtotal) }}" required>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
