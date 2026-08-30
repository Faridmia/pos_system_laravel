@extends('admin.layouts.app')
@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Add Wallets</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right" style="justify-content: flex-end;">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Add Wallets</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card" style="border-top: 3px solid #ffc107;">
                        <div class="card-header">
                            <h3 class="card-title">Add Wallets</h3>
                        </div>
                        <form action="" method="post">
                            @csrf
                            <div class="card-body">
                                <div class="form-group row align-items-center mb-3">
                                    <label class="col-sm-2 col-form-label">Wallets</label>
                                    <div class="col-sm-10">
                                        <input type="number" name="wallets" class="form-control" required placeholder="10">
                                        <div style="color:red">{{ $errors->first('wallets') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-warning text-dark">Submit</button>
                                <a href="{{ route('admin.admin.list') }}" class="btn btn-primary float-end">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
