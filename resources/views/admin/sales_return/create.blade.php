@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Process Sales Return</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 mx-auto">
                    @include('admin.layouts._message')
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Search Invoice</h3>
                        </div>
                        <form action="{{ route('admin.sales_return.search') }}" method="GET">
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Invoice / Sale ID</label>
                                    <input type="number" class="form-control" name="sale_id" required placeholder="Enter Invoice ID">
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Search</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
