@extends('admin.layouts.app')
@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Customer Ledger: {{ $member->name_member }}</h1>
                </div>
                <div class="col-sm-6" style="text-align: right;">
                    <a href="{{ route('admin.customer_payment.index') }}" class="btn btn-secondary float-sm-right" >Back</a>
                </div>
            </div>
        </div>
    </section>
    
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Profile Info</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Code:</strong> {{ $member->code_member }}</p>
                        <p><strong>Email:</strong> {{ $member->email ?? 'N/A' }}</p>
                        <p><strong>Credit Limit:</strong> ${{ number_format($member->credit_limit, 2) }}</p>
                        <p><strong>Current Due Balance:</strong> <span class="text-danger font-weight-bold">${{ number_format($member->due_balance, 2) }}</span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Credit Sales History</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Sale ID</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Due Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($member->sales->where('due_amount', '>', 0) as $sale)
                            <tr>
                                <td>#{{ $sale->id }}</td>
                                <td>{{ date('d-m-Y', strtotime($sale->created_at)) }}</td>
                                <td>${{ number_format($sale->total_price, 2) }}</td>
                                <td class="text-danger">${{ number_format($sale->due_amount, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-primary bg-light">No Credit Sales Found</td>
                            </tr>
                            @endforelse
                        </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Payment History</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Method</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($member->payments as $payment)
                            <tr>
                                <td>{{ date('d-m-Y', strtotime($payment->payment_date)) }}</td>
                                <td>{{ $payment->payment_method }}</td>
                                <td class="text-success font-weight-bold">${{ number_format($payment->amount, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-primary bg-light">No Payments Found</td>
                            </tr>
                            @endforelse
                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
