@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Sales Return Report</h1>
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
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Start Date</label>
                                    <input type="date" class="form-control" name="start_date" value="{{ Request::get('start_date') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>End Date</label>
                                    <input type="date" class="form-control" name="end_date" value="{{ Request::get('end_date') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Refund Method</label>
                                    <select name="refund_method" class="form-control">
                                        <option value="">All</option>
                                        <option value="cash" {{ Request::get('refund_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="credit" {{ Request::get('refund_method') == 'credit' ? 'selected' : '' }}>Credit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3" style="margin-top: 31px;">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="{{ route('admin.sales_return.report') }}" class="btn btn-success">Clear</a>
                                <button type="button" class="btn btn-info" onclick="window.print()">Print</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-body table-responsive p-0" id="print-area">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Return ID</th>
                                <th>Sale ID</th>
                                <th>Return Date</th>
                                <th>Customer Name</th>
                                <th>Refund Amount</th>
                                <th>Method</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalRefund = 0;
                            @endphp
                            @foreach($getRecord as $value)
                            @php
                                $totalRefund += $value->total_return_amount;
                            @endphp
                            <tr>
                                <td>{{ $value->id }}</td>
                                <td>{{ $value->sale_id }}</td>
                                <td>{{ date('d-m-Y', strtotime($value->return_date)) }}</td>
                                <td>{{ !empty($value->sale->member) ? $value->sale->member->name_member : 'Walk-in' }}</td>
                                <td>${{ number_format($value->total_return_amount, 2) }}</td>
                                <td>{{ ucfirst($value->refund_method) }}</td>
                                <td>{{ $value->note }}</td>
                            </tr>
                            @endforeach
                            <tr>
                                <th colspan="4" class="text-right">Total Refunded:</th>
                                <th colspan="3">${{ number_format($totalRefund, 2) }}</th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
