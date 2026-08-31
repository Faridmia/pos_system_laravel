@extends('admin.layouts.app')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Receive Customer Payment</h1>
                </div>
            </div>
        </div>
    </section>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Customer: {{ $member->name_member }} ({{ $member->code_member }}) - Due: ${{ number_format($member->due_balance, 2) }}</h3>
                    </div>
                    <form action="{{ route('admin.customer_payment.store') }}" method="post">
                        @csrf
                        <input type="hidden" name="member_id" value="{{ $member->id }}">
                        
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label>Payment Amount ($) <span style="color:red">*</span></label>
                                <input type="number" step="0.01" class="form-control" name="amount" max="{{ $member->due_balance }}" value="{{ old('amount', $member->due_balance) }}" required placeholder="Enter Payment Amount">
                                <div style="color:red">{{ $errors->first('amount') }}</div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label>Payment Method</label>
                                <select class="form-control" name="payment_method">
                                    <option value="Cash">Cash</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Credit Card">Credit Card</option>
                                    <option value="Mobile Money">Mobile Money</option>
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label>Payment Date <span style="color:red">*</span></label>
                                <input type="date" class="form-control" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                            </div>

                            <div class="form-group mb-3">
                                <label>Notes</label>
                                <textarea class="form-control" name="notes" placeholder="Optional notes..."></textarea>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-success">Receive Payment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
