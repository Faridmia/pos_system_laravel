@extends('admin.layouts.app')
@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Customer Dues</h1>
                </div>
            </div>
        </div>
    </section>
    
    <div class="container-fluid">
        @include('admin.layouts._message')
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Customers with Due Balances</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Customer ID</th>
                                <th>Name</th>
                                <th>Due Balance</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($getRecord as $value)
                            <tr class="align-middle">
                                <td>{{ $value->code_member }}</td>
                                <td>{{ $value->name_member }}</td>
                                <td class="text-danger font-weight-bold">${{ number_format($value->due_balance, 2) }}</td>
                                <td>
                                    <a href="{{ route('admin.customer_payment.pay', $value->id) }}" class="btn btn-sm btn-success">Receive Payment</a>
                                    <a href="{{ route('admin.customer_payment.ledger', $value->id) }}" class="btn btn-sm btn-info">View Ledger</a>    
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-primary bg-light">No Customers with Due Balances</td>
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
