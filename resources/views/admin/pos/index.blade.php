@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header bg-white py-2 shadow-sm mb-3">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h3 class="mb-0 fw-bold"><i class="bi bi-shop text-primary"></i> POS Terminal</h3>
        </div>
        <div class="col-sm-6 text-end">
            <a href="{{ route('admin.shifts.close') }}" class="btn btn-outline-danger btn-sm me-2">
                <i class="bi bi-lock"></i> Close Register
            </a>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#holdSalesModal">
              <i class="bi bi-clock-history"></i> Held Sales ({{ count($holdSales) }})
            </button>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <!-- Left Side: Cart -->
        <div class="col-md-5">
          <div class="card card-primary card-outline shadow-sm h-100">
            <div class="card-header pt-3 pb-2">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <select class="form-select" id="customerSelect">
                        <option value="0">Walk-in Customer</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" data-points="{{ $member->loyalty_points }}" {{ session('pos_member_id') == $member->id ? 'selected' : '' }}>{{ $member->name_member }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
              <table class="table table-striped table-hover mb-0" id="cartTable">
                <thead class="sticky-top bg-light">
                  <tr>
                    <th>Item</th>
                    <th width="120">Qty</th>
                    <th class="text-end">Total</th>
                    <th width="50"></th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($cartItems as $item)
                  <tr>
                    <td>
                        <div class="fw-bold text-truncate" style="max-width: 150px;" title="{{ $item->name }}">{{ $item->name }}</div>
                        <small class="text-muted">${{ number_format($item->price, 2) }}</small>
                    </td>
                    <td>
                        <div class="input-group input-group-sm">
                            <button class="btn btn-outline-secondary btn-minus" data-id="{{ $item->id }}" data-qty="{{ $item->quantity }}" type="button">-</button>
                            <input type="text" class="form-control text-center px-0 cart-qty" value="{{ $item->quantity }}" readonly>
                            <button class="btn btn-outline-secondary btn-plus" data-id="{{ $item->id }}" data-qty="{{ $item->quantity }}" type="button">+</button>
                        </div>
                    </td>
                    <td class="text-end align-middle fw-semibold">${{ number_format($item->price * $item->quantity, 2) }}</td>
                    <td class="align-middle">
                        <button class="btn btn-sm btn-danger btn-remove" data-id="{{ $item->id }}"><i class="bi bi-trash"></i></button>
                    </td>
                  </tr>
                  @empty
                  <tr>
                      <td colspan="4" class="text-center py-4 text-muted">Cart is empty</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            
            <div class="card-footer bg-light p-3">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary fw-semibold">Subtotal:</span>
                    <span class="fw-bold" id="cartSubtotal">${{ number_format(Cart::getSubTotal(), 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary fw-semibold">Discount (<span id="discountLabel">0</span>%):</span>
                    <span class="fw-bold text-success" id="cartDiscount">-${{ number_format(Cart::getCondition('Discount') ? Cart::getCondition('Discount')->getCalculatedValue(Cart::getSubTotal()) : 0, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary fw-semibold">Tax (<span id="taxLabel">0</span>%):</span>
                    <span class="fw-bold text-danger" id="cartTax">+${{ number_format(Cart::getCondition('Tax') ? Cart::getCondition('Tax')->getCalculatedValue(Cart::getSubTotal()) : 0, 2) }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <h4 class="fw-bold mb-0">Grand Total:</h4>
                    <h4 class="fw-bold text-primary mb-0" id="cartTotal">${{ number_format(Cart::getTotal(), 2) }}</h4>
                </div>
                
                <div class="row g-2">
                    <div class="col-6">
                        <button class="btn btn-warning w-100 fw-bold" id="btnHoldCart" {{ Cart::isEmpty() ? 'disabled' : '' }}>
                            <i class="bi bi-pause-circle"></i> Hold
                        </button>
                    </div>
                    <div class="col-6">
                        <button class="btn btn-success w-100 fw-bold btn-lg" id="btnCheckout" {{ Cart::isEmpty() ? 'disabled' : '' }} data-bs-toggle="modal" data-bs-target="#paymentModal">
                            <i class="bi bi-wallet2"></i> Pay
                        </button>
                    </div>
                </div>
                
                <div class="row g-2 mt-1">
                    <div class="col-4">
                        <button class="btn btn-outline-secondary w-100 btn-sm" onclick="promptDiscount()">Add Discount</button>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-outline-secondary w-100 btn-sm" onclick="promptTax()">Add Tax</button>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-outline-primary w-100 btn-sm" onclick="promptCoupon()">Coupon Code</button>
                    </div>
                </div>
            </div>
          </div>
        </div>

        <!-- Right Side: Products -->
        <div class="col-md-7">
          <div class="card shadow-sm h-100">
            <div class="card-header pt-3 pb-2 bg-white">
                <form id="searchForm" class="d-flex gap-2">
                    <div class="input-group">
                        <span class="input-group-text bg-primary text-white border-primary"><i class="bi bi-upc-scan"></i></span>
                        <input type="text" name="search" id="productSearch" class="form-control border-primary" placeholder="Scan Barcode or Search Name..." autofocus>
                    </div>
                    <select name="category_id" id="categoryFilter" class="form-select w-auto">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            
            <div class="card-body bg-body-tertiary">
                <div class="row g-3" id="productGrid">
                    @foreach($products as $product)
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                        <div class="card h-100 product-card shadow-sm border-0" role="button" onclick="addToCart({{ $product->id }})">
                            <div class="card-body p-3 text-center d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h6 class="card-title fw-bold text-truncate mb-0" title="{{ $product->name_product }}" style="max-width: 80%;">{{ $product->name_product }}</h6>
                                        <i class="bi bi-eye text-primary bg-light rounded-circle p-1" style="font-size: 14px;" onclick="event.stopPropagation(); quickView({{ $product->id }});" title="Quick View"></i>
                                    </div>
                                    <small class="text-muted d-block mb-2">{{ $product->product_code }}</small>
                                </div>
                                <div>
                                    <div class="badge bg-primary rounded-pill mb-2 px-3 py-2 fs-6">${{ number_format($product->selling_price, 2) }}</div>
                                    <div class="text-muted small">Stock: <span class="{{ $product->stock > 0 ? 'text-success' : 'text-danger' }} fw-bold">{{ $product->stock }}</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-4 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-success text-white border-0">
        <h5 class="modal-title fw-bold"><i class="bi bi-credit-card"></i> Complete Payment</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        
        <div class="text-center mb-4">
            <h2 class="display-4 fw-bold text-success mb-0" id="modalTotalAmount">${{ number_format(Cart::getTotal(), 2) }}</h2>
            <p class="text-muted">Total Amount Due</p>
        </div>

        <ul class="nav nav-pills nav-fill mb-3" id="paymentTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#cashTab" type="button" role="tab" onclick="setPaymentMethod('Cash')">Cash</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#cardTab" type="button" role="tab" onclick="setPaymentMethod('Card')">Card</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#mobileTab" type="button" role="tab" onclick="setPaymentMethod('Mobile')">Mobile</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#splitTab" type="button" role="tab" onclick="setPaymentMethod('Split')">Split</button>
          </li>
        </ul>
        
        <input type="hidden" id="selectedPaymentMethod" value="Cash">
        <input type="hidden" id="rawTotalAmount" value="{{ Cart::getTotal() }}">
        <input type="hidden" id="availablePoints" value="0">

        <div class="mb-3 p-3 bg-light rounded" id="redeemPointsSection" style="display: none;">
            <label class="form-label fw-bold text-primary">Redeem Loyalty Points</label>
            <div class="input-group">
                <input type="number" class="form-control" id="redeemPointsInput" placeholder="Enter points to redeem" min="0">
                <button class="btn btn-primary" type="button" id="btnRedeemPoints">Apply</button>
            </div>
            <small class="text-muted">Available: <span id="displayAvailablePoints" class="fw-bold">0</span> pts</small>
        </div>

        <div class="tab-content" id="paymentTabsContent">
          <!-- Cash Tab -->
          <div class="tab-pane fade show active" id="cashTab" role="tabpanel">
              <div class="mb-3">
                  <label class="form-label fw-bold">Amount Tendered</label>
                  <div class="input-group input-group-lg">
                      <span class="input-group-text bg-light">$</span>
                      <input type="number" class="form-control fw-bold text-end" id="tenderedAmount" placeholder="0.00">
                  </div>
              </div>
              <div class="mb-3">
                  <label class="form-label fw-bold">Change</label>
                  <div class="input-group input-group-lg">
                      <span class="input-group-text bg-light">$</span>
                      <input type="text" class="form-control fw-bold text-end text-danger bg-light" id="changeAmount" value="0.00" readonly>
                  </div>
              </div>
          </div>
          <!-- Other tabs just placeholders for now, logic handled by selectedPaymentMethod -->
          <div class="tab-pane fade" id="cardTab" role="tabpanel">
              <p class="text-center text-muted my-4"><i class="bi bi-credit-card fs-1"></i><br>Swipe/Insert Card into Terminal</p>
          </div>
          <div class="tab-pane fade" id="mobileTab" role="tabpanel">
              <p class="text-center text-muted my-4"><i class="bi bi-phone fs-1"></i><br>Scan QR or Enter Mobile Number</p>
          </div>
          <div class="tab-pane fade" id="splitTab" role="tabpanel">
              <p class="text-center text-muted my-4"><i class="bi bi-layout-split fs-1"></i><br>Split payment feature</p>
          </div>
        </div>

      </div>
      <div class="modal-footer bg-light border-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-success fw-bold px-4" id="btnConfirmPayment">Confirm Payment</button>
      </div>
    </div>
  </div>
</div>

<!-- Hold Sales Modal -->
<div class="modal fade" id="holdSalesModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Held Sales</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($holdSales as $hold)
                <tr>
                    <td>#{{ $hold->id }}</td>
                    <td>{{ $hold->created_at->format('d M Y, h:i A') }}</td>
                    <td>{{ $hold->member_id == 0 ? 'Walk-in' : ($hold->member->name_member ?? 'Unknown') }}</td>
                    <td>{{ $hold->total_item }}</td>
                    <td class="fw-bold">${{ number_format($hold->total_price, 2) }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.pos.cart.resume', $hold->id) }}" class="btn btn-sm btn-primary"><i class="bi bi-play-circle"></i> Resume</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No held sales found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Quick View Modal -->
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header border-0 pb-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4 pt-0 text-center">
        <img src="" id="qv_image" class="img-fluid rounded mb-3 shadow-sm" style="max-height: 200px; object-fit: cover;">
        <h4 class="fw-bold mb-1" id="qv_name"></h4>
        <p class="text-muted mb-3"><span id="qv_sku"></span> | <span id="qv_code"></span></p>
        
        <div class="d-flex justify-content-center gap-3 mb-3">
            <span class="badge bg-primary px-3 py-2 fs-6" id="qv_price"></span>
            <span class="badge bg-light text-dark border px-3 py-2 fs-6">Stock: <span id="qv_stock" class="fw-bold"></span></span>
        </div>
        
        <div class="row text-start bg-light rounded p-3 mb-3 mx-0">
            <div class="col-6 mb-2"><strong>Brand:</strong> <span id="qv_brand" class="text-muted"></span></div>
            <div class="col-6 mb-2"><strong>Category:</strong> <span id="qv_category" class="text-muted"></span></div>
            <div class="col-6"><strong>Unit:</strong> <span id="qv_unit" class="text-muted"></span></div>
            <div class="col-6"><strong>Discount:</strong> <span id="qv_discount" class="text-muted"></span>%</div>
        </div>
        
        <button type="button" class="btn btn-success w-100 fw-bold" id="qv_add_btn" onclick="">
            <i class="bi bi-cart-plus"></i> Add to Cart
        </button>
      </div>
    </div>
  </div>
</div>

@endsection

@section('style')
<style>
    .product-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        border-color: var(--bs-primary) !important;
    }
    #cartTable tbody tr {
        transition: background-color 0.2s;
    }
    .cart-qty {
        max-width: 50px;
    }
    /* Hide scrollbar for Chrome, Safari and Opera */
    .card-body::-webkit-scrollbar {
      display: none;
    }
    /* Hide scrollbar for IE, Edge and Firefox */
    .card-body {
      -ms-overflow-style: none;  /* IE and Edge */
      scrollbar-width: none;  /* Firefox */
    }
</style>
@endsection

@section('script')
<script>
    // Global Ajax Setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    });

    // Add to Cart
    function addToCart(id) {
        $.ajax({
            url: "{{ route('admin.pos.cart.add') }}",
            type: "POST",
            data: { id: id },
            success: function(response) {
                if(response.success) {
                    location.reload(); 
                } else {
                    alert(response.message); // Out of stock warning
                }
            }
        });
    }

    // Quick View
    function quickView(id) {
        $.get("{{ url('admin/pos/quick-view') }}/" + id, function(res) {
            if(res.status == 200) {
                let p = res.product;
                $('#qv_image').attr('src', res.imageUrl);
                $('#qv_name').text(p.name_product);
                $('#qv_sku').text(p.sku ? 'SKU: ' + p.sku : 'N/A');
                $('#qv_code').text('Code: ' + p.product_code);
                $('#qv_price').text('$' + p.selling_price);
                $('#qv_stock').text(p.stock).removeClass('text-danger text-success').addClass(p.stock > 0 ? 'text-success' : 'text-danger');
                
                $('#qv_brand').text(p.brand ? p.brand.name : '-');
                $('#qv_category').text(p.category ? p.category.category_name : '-');
                $('#qv_unit').text(p.unit ? p.unit.name : '-');
                $('#qv_discount').text(p.discount);
                
                if(p.stock > 0) {
                    $('#qv_add_btn').prop('disabled', false).attr('onclick', 'addToCart('+p.id+'); $("#quickViewModal").modal("hide");');
                } else {
                    $('#qv_add_btn').prop('disabled', true).attr('onclick', '');
                }

                $('#quickViewModal').modal('show');
            }
        });
    }

    // Cart Qty Update
    $('.btn-plus').click(function() {
        let id = $(this).data('id');
        let qty = $(this).data('qty') + 1;
        updateCart(id, qty);
    });

    $('.btn-minus').click(function() {
        let id = $(this).data('id');
        let qty = $(this).data('qty') - 1;
        if(qty > 0) {
            updateCart(id, qty);
        }
    });

    function updateCart(id, qty) {
        $.ajax({
            url: "{{ route('admin.pos.cart.update') }}",
            type: "POST",
            data: { id: id, quantity: qty },
            success: function(response) {
                if(response.success) location.reload();
            }
        });
    }

    // Remove from Cart
    $('.btn-remove').click(function() {
        let id = $(this).data('id');
        $.ajax({
            url: "{{ route('admin.pos.cart.remove') }}",
            type: "POST",
            data: { id: id },
            success: function(response) {
                if(response.success) location.reload();
            }
        });
    });

    // Discount & Tax Prompts
    function promptDiscount() {
        let val = prompt("Enter Discount Percentage (e.g. 10 for 10%)");
        if(val != null && val != "") {
            $.post("{{ route('admin.pos.cart.discount') }}", { discount: val }, function(res){
                if(res.success) location.reload();
            });
        }
    }

    function promptTax() {
        let val = prompt("Enter Tax Percentage (e.g. 5 for 5%)");
        if(val != null && val != "") {
            $.post("{{ route('admin.pos.cart.tax') }}", { tax: val }, function(res){
                if(res.success) location.reload();
            });
        }
    }

    function promptCoupon() {
        let val = prompt("Enter Coupon Code");
        if(val != null && val != "") {
            $.post("{{ route('admin.pos.cart.apply-coupon') }}", { code: val }, function(res){
                if(res.success) {
                    alert(res.message);
                    location.reload();
                } else {
                    alert(res.message);
                }
            });
        }
    }

    // Hold Cart
    $('#btnHoldCart').click(function() {
        let member_id = $('#customerSelect').val();
        $.post("{{ route('admin.pos.cart.hold') }}", { member_id: member_id }, function(res){
            if(res.success) {
                alert("Sale put on hold successfully");
                location.reload();
            }
        });
    });

    // Search and Filter (Submit form normally for simplicity, maintains pagination)
    $('#productSearch').keypress(function (e) {
        if (e.which == 13) {
            e.preventDefault();
            $('#searchForm').submit();
        }
    });
    
    $('#categoryFilter').change(function() {
        $('#searchForm').submit();
    });

    // USB Scanner Global Listener (Listens to rapid keystrokes globally if not in an input, or focuses search)
    let barcodeString = '';
    let barcodeTimeout;
    $(document).keypress(function(e) {
        // If user is typing in an input field other than search, let them
        if(e.target.tagName === 'INPUT' && e.target.id !== 'productSearch' && e.target.id !== 'tenderedAmount' || e.target.tagName === 'TEXTAREA') {
            return;
        }

        if(e.which === 13 && barcodeString.length > 2) {
            e.preventDefault();
            $('#productSearch').val(barcodeString);
            $('#searchForm').submit();
            barcodeString = '';
        } else {
            barcodeString += String.fromCharCode(e.which);
            clearTimeout(barcodeTimeout);
            barcodeTimeout = setTimeout(function() {
                barcodeString = ''; // Reset if typing is slow (human)
            }, 50); // 50ms per keystroke indicates a scanner
        }
    });

    // Payment Logic
    function setPaymentMethod(method) {
        $('#selectedPaymentMethod').val(method);
        
        // Auto-fill tendered amount for non-cash to total amount
        if(method !== 'Cash') {
            $('#tenderedAmount').val($('#rawTotalAmount').val());
            $('#changeAmount').val('0.00');
        } else {
            $('#tenderedAmount').val('');
            $('#changeAmount').val('0.00');
        }
    }

    $('#tenderedAmount').on('input', function() {
        let total = parseFloat($('#rawTotalAmount').val());
        let tendered = parseFloat($(this).val());
        
        if(!isNaN(tendered) && tendered >= total) {
            let change = tendered - total;
            $('#changeAmount').val(change.toFixed(2));
        } else {
            $('#changeAmount').val('0.00');
        }
    });

    // Show/hide Loyalty Points section based on customer and Evaluate Promotions
    $('#customerSelect').change(function() {
        let member_id = $(this).val();
        let points = $(this).find(':selected').data('points');
        
        // AJAX call to evaluate promotions for this customer group
        $.post("{{ route('admin.pos.cart.evaluate-promotions') }}", { member_id: member_id }, function(res){
            if(res.success) {
                // we reload to update cart totals and conditions displayed
                location.reload();
            }
        });

        if (points > 0) {
            $('#redeemPointsSection').show();
            $('#availablePoints').val(points);
            $('#displayAvailablePoints').text(points);
            $('#redeemPointsInput').attr('max', points);
        } else {
            $('#redeemPointsSection').hide();
            $('#availablePoints').val(0);
            $('#redeemPointsInput').val('');
            $('#btnRedeemPoints').text('Apply').removeClass('btn-danger').addClass('btn-primary');
            // reset total
            $('#rawTotalAmount').val('{{ Cart::getTotal() }}');
            $('#modalTotalAmount').text('$' + parseFloat('{{ Cart::getTotal() }}').toFixed(2));
            setPaymentMethod($('#selectedPaymentMethod').val());
        }
    });

    // When modal opens, trigger change to show points if customer is already selected
    $('#paymentModal').on('show.bs.modal', function () {
        $('#customerSelect').trigger('change');
    });

    let appliedRedeemPoints = 0;
    
    $('#btnRedeemPoints').click(function() {
        let inputPts = parseInt($('#redeemPointsInput').val());
        let maxPts = parseInt($('#availablePoints').val());
        let pointValue = {{ \App\Models\Setting::first()->point_value ?? 0.10 }};

        if ($(this).hasClass('btn-danger')) {
            // Remove points
            appliedRedeemPoints = 0;
            $('#redeemPointsInput').val('').prop('readonly', false);
            $(this).text('Apply').removeClass('btn-danger').addClass('btn-primary');
            
            let originalTotal = parseFloat('{{ Cart::getTotal() }}');
            $('#rawTotalAmount').val(originalTotal);
            $('#modalTotalAmount').text('$' + originalTotal.toFixed(2));
            setPaymentMethod($('#selectedPaymentMethod').val());
        } else {
            // Apply points
            if (isNaN(inputPts) || inputPts <= 0 || inputPts > maxPts) {
                alert("Invalid points amount.");
                return;
            }
            
            let discountAmt = inputPts * pointValue;
            let currentTotal = parseFloat('{{ Cart::getTotal() }}');
            
            if (discountAmt > currentTotal) {
                alert("Discount cannot exceed total amount.");
                return;
            }

            appliedRedeemPoints = inputPts;
            $('#redeemPointsInput').prop('readonly', true);
            $(this).text('Remove').removeClass('btn-primary').addClass('btn-danger');

            let newTotal = currentTotal - discountAmt;
            $('#rawTotalAmount').val(newTotal);
            $('#modalTotalAmount').text('$' + newTotal.toFixed(2) + ' (Discounted)');
            setPaymentMethod($('#selectedPaymentMethod').val());
        }
    });

    $('#btnConfirmPayment').click(function() {
        let member_id = $('#customerSelect').val();
        let method = $('#selectedPaymentMethod').val();
        let tendered = parseFloat($('#tenderedAmount').val());
        let total = parseFloat($('#rawTotalAmount').val());
        let change = parseFloat($('#changeAmount').val());

        if (isNaN(tendered) || tendered < total) {
            alert("Tendered amount must be greater than or equal to total amount.");
            return;
        }

        $(this).prop('disabled', true).text('Processing...');

        $.ajax({
            url: "{{ route('admin.pos.checkout') }}",
            type: "POST",
            data: {
                member_id: member_id,
                payment_method: method,
                tendered_amount: tendered,
                change_amount: change,
                redeem_points: appliedRedeemPoints
            },
            success: function(response) {
                if(response.success) {
                    $('#paymentModal').modal('hide');
                    // Open invoice in new window
                    window.open("{{ url('admin/pos/invoice') }}/" + response.sale_id, '_blank');
                    // Reload POS
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    alert(response.message);
                    $('#btnConfirmPayment').prop('disabled', false).text('Confirm Payment');
                }
            },
            error: function() {
                alert("An error occurred during checkout.");
                $('#btnConfirmPayment').prop('disabled', false).text('Confirm Payment');
            }
        });
    });
</script>
@endsection
