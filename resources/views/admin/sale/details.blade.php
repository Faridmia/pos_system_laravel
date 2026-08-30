@extends('admin.layouts.app')
@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Sales Details</h1>
                </div>
                <div class="col-sm-6" style="text-align: right;">
                    <a href="{{ route('admin.sale.list') }}" class="btn btn-link">Home / Sales Details</a>
                </div>
            </div>
        </div>
    </section>
    
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Sale #{{ $sale->id }} Information</h3>
                    </div>
                    
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-sm-4">
                                <h6 class="mb-3">To:</h6>
                                <div>
                                    <strong>{{ !empty($sale->member) ? $sale->member->name_member : 'N/A' }}</strong>
                                </div>
                                @if(!empty($sale->member))
                                <div>Address: {{ $sale->member->address }}</div>
                                <div>Phone: {{ $sale->member->telefone }}</div>
                                @endif
                            </div>
                            
                            <div class="col-sm-4">
                                <h6 class="mb-3">Processed By:</h6>
                                <div>
                                    <strong>{{ !empty($sale->user) ? $sale->user->name : 'N/A' }}</strong>
                                </div>
                                @if(!empty($sale->user))
                                <div>Email: {{ $sale->user->email }}</div>
                                @endif
                            </div>
                            
                            <div class="col-sm-4">
                                <h6 class="mb-3">Details:</h6>
                                <div>Date: {{ date('d-m-Y h:i A', strtotime($sale->created_at)) }}</div>
                                <div>Status: {{ $sale->accepted }}</div>
                                <div>Total Items: {{ $sale->total_item }}</div>
                            </div>
                        </div>

                        <!-- Demo Items Table -->
                        <div class="table-responsive-sm">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th class="center">#</th>
                                        <th>Item Name</th>
                                        <th class="right">Unit Cost</th>
                                        <th class="center">Qty</th>
                                        <th class="right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sale->sale_details as $index => $item)
                                    <tr>
                                        <td class="center">{{ $index + 1 }}</td>
                                        <td class="left">{{ !empty($item->product) ? $item->product->name_product : 'N/A' }}</td>
                                        <td class="right">${{ number_format((float)$item->selling_price, 2) }}</td>
                                        <td class="center">{{ $item->amount }}</td>
                                        <td class="right">${{ number_format((float)$item->subtotal, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="row">
                            <div class="col-lg-4 col-sm-5">
                            </div>
                            
                            <div class="col-lg-4 col-sm-5 ml-auto">
                                <table class="table table-clear">
                                    <tbody>
                                        <tr>
                                            <td class="left">
                                                <strong>Subtotal</strong>
                                            </td>
                                            <td class="right">${{ number_format($sale->total_price + $sale->discount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="left">
                                                <strong>Discount</strong>
                                            </td>
                                            <td class="right">${{ number_format($sale->discount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="left">
                                                <strong>Total Price</strong>
                                            </td>
                                            <td class="right">
                                                <strong>${{ number_format($sale->total_price, 2) }}</strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
