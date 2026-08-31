@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-12">
          <h3 class="mb-0">Edit Promotion</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-primary">
            <form action="" method="post">
              @csrf
              <div class="card-body">
                  <div class="row">
                      <div class="form-group col-md-6 mb-3">
                        <label>Campaign Name <span style="color:red">*</span></label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', $getRecord->name) }}" required placeholder="e.g. Summer Mega Sale">
                      </div>

                      <div class="form-group col-md-6 mb-3">
                        <label>Promotion Type <span style="color:red">*</span></label>
                        <select class="form-control" name="type" id="promoType" required>
                            <option {{ $getRecord->type == 'percentage' ? 'selected' : '' }} value="percentage">Percentage (%)</option>
                            <option {{ $getRecord->type == 'fixed' ? 'selected' : '' }} value="fixed">Fixed Amount ($)</option>
                            <option {{ $getRecord->type == 'buy_x_get_y' ? 'selected' : '' }} value="buy_x_get_y">Buy X Get Y</option>
                        </select>
                      </div>

                      <div class="form-group col-md-4 mb-3 type_discount" style="{{ $getRecord->type == 'buy_x_get_y' ? 'display:none;' : '' }}">
                        <label>Discount Value</label>
                        <input type="number" step="0.01" class="form-control" name="discount_value" value="{{ old('discount_value', $getRecord->discount_value) }}">
                      </div>
                      
                      <div class="form-group col-md-4 mb-3 type_bogo" style="{{ $getRecord->type != 'buy_x_get_y' ? 'display:none;' : '' }}">
                        <label>Buy Quantity (X)</label>
                        <input type="number" class="form-control" name="buy_x" value="{{ old('buy_x', $getRecord->buy_x) }}">
                      </div>
                      
                      <div class="form-group col-md-4 mb-3 type_bogo" style="{{ $getRecord->type != 'buy_x_get_y' ? 'display:none;' : '' }}">
                        <label>Get Free Quantity (Y)</label>
                        <input type="number" class="form-control" name="get_y" value="{{ old('get_y', $getRecord->get_y) }}">
                      </div>

                      <div class="form-group col-md-4 mb-3">
                        <label>Target Type <span style="color:red">*</span></label>
                        <select class="form-control" name="target_type" id="targetType" required>
                            <option {{ $getRecord->target_type == 'all_products' ? 'selected' : '' }} value="all_products">All Products</option>
                            <option {{ $getRecord->target_type == 'category' ? 'selected' : '' }} value="category">Specific Category</option>
                            <option {{ $getRecord->target_type == 'product' ? 'selected' : '' }} value="product">Specific Product</option>
                        </select>
                      </div>

                      <div class="form-group col-md-4 mb-3" id="targetIdContainer" style="{{ $getRecord->target_type == 'all_products' ? 'display:none;' : '' }}">
                        <label>Select Target <span id="targetLabel"></span></label>
                        <select class="form-control" name="target_id" id="targetIdSelect">
                            <option value="">Select...</option>
                        </select>
                      </div>
                      
                      <div class="form-group col-md-4 mb-3">
                        <label>Customer Group</label>
                        <select class="form-control" name="customer_group_id">
                            <option value="">All Customers (Walk-in included)</option>
                            @foreach($customerGroups as $group)
                                <option {{ $getRecord->customer_group_id == $group->id ? 'selected' : '' }} value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>
                      </div>

                      <div class="form-group col-md-6 mb-3">
                        <label>Start Date <span style="color:red">*</span></label>
                        <input type="date" class="form-control" name="start_date" value="{{ old('start_date', $getRecord->start_date) }}" required>
                      </div>

                      <div class="form-group col-md-6 mb-3">
                        <label>End Date <span style="color:red">*</span></label>
                        <input type="date" class="form-control" name="end_date" value="{{ old('end_date', $getRecord->end_date) }}" required>
                      </div>

                      <div class="form-group col-md-12 mb-3">
                        <label>Status</label>
                        <select class="form-control" name="status">
                            <option {{ $getRecord->status == 1 ? 'selected' : '' }} value="1">Active</option>
                            <option {{ $getRecord->status == 0 ? 'selected' : '' }} value="0">Inactive</option>
                        </select>
                      </div>
                  </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary">Update</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection

@section('script')
<script>
    const categories = {!! json_encode($categories) !!};
    const products = {!! json_encode($products) !!};
    const currentTargetType = "{{ $getRecord->target_type }}";
    const currentTargetId = "{{ $getRecord->target_id }}";
    
    document.getElementById('promoType').addEventListener('change', function() {
        if(this.value === 'buy_x_get_y') {
            document.querySelectorAll('.type_discount').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.type_bogo').forEach(el => el.style.display = 'block');
        } else {
            document.querySelectorAll('.type_discount').forEach(el => el.style.display = 'block');
            document.querySelectorAll('.type_bogo').forEach(el => el.style.display = 'none');
        }
    });
    
    function populateTargetOptions(type, selectedId) {
        const container = document.getElementById('targetIdContainer');
        const select = document.getElementById('targetIdSelect');
        const label = document.getElementById('targetLabel');
        
        select.innerHTML = '<option value="">Select...</option>';
        
        if(type === 'all_products') {
            container.style.display = 'none';
        } else if(type === 'category') {
            container.style.display = 'block';
            label.innerText = 'Category';
            categories.forEach(c => {
                let selected = (c.id == selectedId) ? 'selected' : '';
                select.innerHTML += `<option ${selected} value="${c.id}">${c.category_name}</option>`;
            });
        } else if(type === 'product') {
            container.style.display = 'block';
            label.innerText = 'Product';
            products.forEach(p => {
                let selected = (p.id == selectedId) ? 'selected' : '';
                select.innerHTML += `<option ${selected} value="${p.id}">${p.name_product}</option>`;
            });
        }
    }
    
    document.getElementById('targetType').addEventListener('change', function() {
        populateTargetOptions(this.value, '');
    });
    
    // Initial load
    populateTargetOptions(currentTargetType, currentTargetId);
</script>
@endsection
