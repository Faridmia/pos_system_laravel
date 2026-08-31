@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Stock Movement History</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Filter History</h3>
                </div>
                <form action="" method="GET">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Product Name</label>
                                    <input type="text" class="form-control" name="product_name" value="{{ Request::get('product_name') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Movement Type</label>
                                    <select name="movement_type" class="form-control">
                                        <option value="">All</option>
                                        <option value="in" {{ Request::get('movement_type') == 'in' ? 'selected' : '' }}>Stock In</option>
                                        <option value="out" {{ Request::get('movement_type') == 'out' ? 'selected' : '' }}>Stock Out</option>
                                        <option value="adjustment" {{ Request::get('movement_type') == 'adjustment' ? 'selected' : '' }}>Adjustment</option>
                                        <option value="opening" {{ Request::get('movement_type') == 'opening' ? 'selected' : '' }}>Opening</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Start Date</label>
                                    <input type="date" class="form-control" name="start_date" value="{{ Request::get('start_date') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>End Date</label>
                                    <input type="date" class="form-control" name="end_date" value="{{ Request::get('end_date') }}">
                                </div>
                            </div>
                            <div class="col-md-3" style="margin-top: 31px;">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="{{ route('admin.inventory.history') }}" class="btn btn-success">Clear</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Product</th>
                                <th>Type</th>
                                <th>Quantity</th>
                                <th>Reference</th>
                                <th>User</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($getRecord as $value)
                            <tr>
                                <td>{{ $value->created_at->format('d-m-Y H:i') }}</td>
                                <td>{{ $value->product ? $value->product->name_product : 'Unknown' }}</td>
                                <td>
                                    @if($value->movement_type == 'in')
                                        <span class="badge bg-success px-2 py-1" style="font-size: 14px;"><i class="fas fa-arrow-down"></i> IN</span>
                                    @elseif($value->movement_type == 'out')
                                        <span class="badge bg-danger px-2 py-1" style="font-size: 14px;"><i class="fas fa-arrow-up"></i> OUT</span>
                                    @elseif($value->movement_type == 'adjustment')
                                        <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 14px;"><i class="fas fa-edit"></i> ADJ</span>
                                    @else
                                        <span class="badge bg-primary px-2 py-1" style="font-size: 14px;"><i class="fas fa-flag"></i> OPEN</span>
                                    @endif
                                </td>
                                <td>
                                    @if($value->quantity > 0)
                                        <span class="text-success font-weight-bold">+{{ $value->quantity }}</span>
                                    @else
                                        <span class="text-danger font-weight-bold">{{ $value->quantity }}</span>
                                    @endif
                                </td>
                                <td>{{ $value->reference_type }} {{ $value->reference_id ? '#'.$value->reference_id : '' }}</td>
                                <td>{{ $value->user ? $value->user->name : 'System' }}</td>
                                <td>{{ $value->reason }}</td>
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
