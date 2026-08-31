@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Process Return for Invoice #{{ $sale->id }}</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @include('admin.layouts._message')
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Invoice Details</h3>
                </div>
                <div class="card-body">
                    <p><strong>Member:</strong> {{ $sale->member ? $sale->member->name_member : 'Walk-in Customer' }}</p>
                    <p><strong>Date:</strong> {{ date('d-m-Y', strtotime($sale->created_at)) }}</p>
                    <p><strong>Total Price:</strong> ${{ number_format($sale->total_price, 2) }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Return Items</h3>
                </div>
                <form action="{{ route('admin.sales_return.store', $sale->id) }}" method="POST">
                    @csrf
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover text-nowrap">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>Unit Price</th>
                                    <th>Purchased Qty</th>
                                    <th>Already Returned</th>
                                    <th>Return Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sale->sale_details as $detail)
                                    <tr>
                                        <td>{{ $detail->product ? $detail->product->name_product : 'Unknown Product' }}</td>
                                        <td>${{ number_format($detail->selling_price, 2) }}</td>
                                        <td>{{ $detail->amount }}</td>
                                        <td>{{ $detail->returned_quantity }}</td>
                                        <td>
                                            @php
                                                $maxReturn = $detail->amount - $detail->returned_quantity;
                                            @endphp
                                            @if($maxReturn > 0)
                                                <input type="number" name="return_quantity[{{ $detail->id }}]" class="form-control" value="0" min="0" max="{{ $maxReturn }}" style="width: 100px;">
                                            @else
                                                <span class="badge bg-success">Fully Returned</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="card-body">
                        <div class="form-group">
                            <label>Refund Method</label>
                            <select name="refund_method" class="form-control" required>
                                <option value="cash">Cash</option>
                                <option value="credit">Customer Credit (Wallet Balance)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Note</label>
                            <textarea name="note" class="form-control" rows="3" placeholder="Enter return reason or notes..."></textarea>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-danger">Process Return</button>
                        <a href="{{ route('admin.sales_return.create') }}" class="btn btn-default">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
