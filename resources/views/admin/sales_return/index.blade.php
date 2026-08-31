@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Sales Return History</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.sales_return.create') }}" class="btn btn-primary">Process New Return</a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @include('admin.layouts._message')
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Search Returns</h3>
                </div>
                <form action="" method="GET">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Return ID</label>
                                    <input type="text" class="form-control" name="return_id" value="{{ Request::get('return_id') }}" placeholder="Return ID">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Sale ID</label>
                                    <input type="text" class="form-control" name="sale_id" value="{{ Request::get('sale_id') }}" placeholder="Sale ID">
                                </div>
                            </div>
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
                            <div class="col-md-2" style="margin-top: 31px;">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="{{ route('admin.sales_return.index') }}" class="btn btn-success">Clear</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Return List</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Return ID</th>
                                <th>Sale ID</th>
                                <th>Customer Name</th>
                                <th>Return Date</th>
                                <th>Refund Amount</th>
                                <th>Refund Method</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($getRecord as $value)
                            <tr>
                                <td>{{ $value->id }}</td>
                                <td>{{ $value->sale_id }}</td>
                                <td>{{ !empty($value->sale->member) ? $value->sale->member->name_member : 'Walk-in Customer' }}</td>
                                <td>{{ date('d-m-Y', strtotime($value->return_date)) }}</td>
                                <td>${{ number_format($value->total_return_amount, 2) }}</td>
                                <td>{{ ucfirst($value->refund_method) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div style="padding: 10px; float: right;">
                        {!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
