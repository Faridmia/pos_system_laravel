@extends('admin.layouts.app')
@section('content')

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Sales</h1>
                </div>
                <div class="col-sm-6" style="text-align: right;">
                </div>
            </div>
        </div>
    </section>
    
    <div class="container-fluid">
        <!-- Search Form -->
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Search Sales</h3>
                    </div>
                    <div class="card-body">
                        <form method="get" action="">
                            <div class="row">
                                <div class="form-group col-md-1">
                                    <label>ID</label>
                                    <input type="text" name="id" class="form-control" value="{{ Request::get('id') }}" placeholder="ID">
                                </div>
                                <div class="form-group col-md-3">
                                    <label>Member Name</label>
                                    <input type="text" name="member_name" class="form-control" value="{{ Request::get('member_name') }}" placeholder="Member Name">
                                </div>
                                <div class="form-group col-md-2">
                                    <label>Total Item</label>
                                    <input type="text" name="total_item" class="form-control" value="{{ Request::get('total_item') }}" placeholder="Total Item">
                                </div>
                                <div class="form-group col-md-2">
                                    <label>Accepted</label>
                                    <select name="accepted" class="form-control">
                                        <option value="">Select Accepted</option>
                                        <option value="Yes" {{ Request::get('accepted') == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ Request::get('accepted') == 'No' ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label>Username</label>
                                    <input type="text" name="username" class="form-control" value="{{ Request::get('username') }}" placeholder="Username">
                                </div>
                                <div class="form-group col-md-2">
                                    <button class="btn btn-primary" type="submit" style="margin-top: 30px;">Search</button>
                                    <a href="{{ route('admin.sale.list') }}" class="btn btn-success" style="margin-top: 30px;">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.layouts._message')

        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Sales List</h3>
                        <div class="ms-auto" style="margin-left: auto;">
                            <a href="{{ route('admin.sale.truncate') }}" class="btn btn-danger btn-sm me-2" style="margin-right: 5px;" onclick="return confirm('Are you sure you want to truncate the sales table?')">Truncate</a>
                            <a href="{{ route('admin.sale.add') }}" class="btn btn-primary btn-sm">Add Sales</a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped table-bordered" role="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Member Name</th>
                                <th>Total Item</th>
                                <th>Total Price</th>
                                <th>Discount</th>
                                <th>Accepted</th>
                                <th>Username</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $total_items_sum = 0;
                                $total_price_sum = 0;
                                $total_discount_sum = 0;
                            @endphp
                            @forelse($getRecord as $value)
                            @php
                                $total_items_sum += $value->total_item;
                                $total_price_sum += $value->total_price;
                                $total_discount_sum += $value->discount;
                            @endphp
                            <tr class="align-middle">
                                <td>{{ $value->id }}</td>
                                <td>{{ !empty($value->member) ? $value->member->name_member : 'Walk-in' }}</td>
                                <td>{{ $value->total_item }}</td>
                                <td>${{ number_format($value->total_price, 2) }}</td>
                                <td>
                                    {{ $value->discount }}
                                    @if($value->total_price > 0)
                                        ({{ number_format(($value->discount / $value->total_price) * 100, 2) }}%)
                                    @else
                                        (0%)
                                    @endif
                                </td>
                                <td>
                                    @if($value->accepted == 'Yes')
                                        <span class="badge text-bg-success">Accepted</span>
                                    @else
                                        <span class="badge text-bg-warning">Pending</span>
                                    @endif
                                </td>
                                <td>{{ !empty($value->user) ? $value->user->name : '' }}</td>
                                <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                <td>{{ date('d-m-Y', strtotime($value->updated_at)) }}</td>
                                <td>
                                    <a href="{{ route('admin.pos.invoice', $value->id) }}" class="btn btn-sm btn-info" target="_blank">Print Invoice</a>
                                    <a href="{{ route('admin.sale.details', $value->id) }}" class="btn btn-sm btn-warning">Details</a>
                                    <a href="{{ route('admin.sale.edit', $value->id) }}" class="btn btn-sm btn-success">Edit</a>
                                    <a href="{{ route('admin.sale.delete', $value->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record? Note: This will also delete related sale details.')">Delete</a>    
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center text-primary bg-light">No Record Found</td>
                            </tr>
                            @endforelse
                            <!-- Summary Row -->
                            <tr style="font-weight: bold; background-color: #f4f6f9;">
                                <td colspan="2">All Total</td>
                                <td>{{ $total_items_sum }}</td>
                                <td>{{ number_format($total_price_sum, 2) }}</td>
                                <td>{{ number_format($total_discount_sum, 2) }}</td>
                                <td colspan="5"></td>
                            </tr>
                        </tbody>
                        </table>
                        <div class="card-footer clearfix">
                            {{ $getRecord->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
    </div>
</div>

@endsection
