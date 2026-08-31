@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Product Stock Ledger</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Select Product</h3>
                </div>
                <form action="" method="GET">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Product</label>
                                    <select class="form-control select2" name="product_id" required>
                                        <option value="">Select Product...</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}" {{ Request::get('product_id') == $product->id ? 'selected' : '' }}>
                                                {{ $product->name_product }} (Current Stock: {{ $product->stock }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2" style="margin-top: 31px;">
                                <button type="submit" class="btn btn-primary">View Ledger</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            @if($selectedProduct && $getRecord)
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Ledger for: {{ $selectedProduct->name_product }}</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Reference</th>
                                <th>Quantity Change</th>
                                <th>Reason / Note</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $runningTotal = 0; @endphp
                            @foreach($getRecord as $value)
                            <tr>
                                <td>{{ $value->created_at->format('d-m-Y H:i') }}</td>
                                <td>
                                    @if($value->movement_type == 'in') <span class="badge bg-success px-2 py-1" style="font-size: 14px;"><i class="fas fa-arrow-down"></i> IN</span>
                                    @elseif($value->movement_type == 'out') <span class="badge bg-danger px-2 py-1" style="font-size: 14px;"><i class="fas fa-arrow-up"></i> OUT</span>
                                    @elseif($value->movement_type == 'adjustment') <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 14px;"><i class="fas fa-edit"></i> ADJ</span>
                                    @else <span class="badge bg-primary px-2 py-1" style="font-size: 14px;"><i class="fas fa-flag"></i> OPEN</span>
                                    @endif
                                </td>
                                <td>{{ $value->reference_type }} {{ $value->reference_id ? '#'.$value->reference_id : '' }}</td>
                                <td>
                                    @if($value->quantity > 0)
                                        <span class="text-success font-weight-bold">+{{ $value->quantity }}</span>
                                    @else
                                        <span class="text-danger font-weight-bold">{{ $value->quantity }}</span>
                                    @endif
                                </td>
                                <td>{{ $value->reason }}</td>
                                <td>{{ $value->user ? $value->user->name : 'System' }}</td>
                            </tr>
                            @endforeach
                            @if($getRecord->isEmpty())
                                <tr><td colspan="6" class="text-center">No stock movements found for this product.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </section>
</div>
@endsection
