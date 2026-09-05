<!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
          </ul>
          <!--end::Start Navbar Links-->

          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto">
            <!-- Notifications etc. removed for fresh POS build -->
            <li class="nav-item">
                <a class="nav-link" href="#" style="font-weight: bold;">
                  @if(Auth::check())
                  <span class="d-none d-md-inline">
                    <i class="bi bi-wallet2"></i> My Wallet: ${{ number_format(Auth::user()->wallets, 2) }}
                  </span>
                  @endif
                </a>
            </li>
            @if(Auth::check())
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img src="{{ Auth::user()->getProfilePicUrl() }}" class="user-image rounded-circle shadow" alt="User Image">
                <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li class="user-header text-bg-primary">
                  <img src="{{ Auth::user()->getProfilePicUrl() }}" class="rounded-circle shadow" alt="User Image">
                  <p>
                    {{ Auth::user()->name }}
                    <small>Member since {{ Auth::user()->created_at->format('M. Y') }}</small>
                  </p>
                </li>
                <li class="user-footer">
                  <a href="{{ route('admin.profile') }}" class="btn btn-default btn-flat">Profile</a>
                  <form action="{{ route('admin.logout') }}" method="POST" class="float-end">
                    @csrf
                    <button type="submit" class="btn btn-default btn-flat">Sign out</button>
                  </form>
                </li>
              </ul>
            </li>
            @endif
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>
      <!--end::Header-->
      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="{{ route('admin.dashboard') }}" class="brand-link" style="display: flex; align-items: center; justify-content: center; height: 100%; text-decoration: none;">
            @if(!empty($getSetting->logo))
                <img src="{{ $getSetting->getLogoUrl() }}" alt="Logo" class="brand-image img-circle shadow-sm opacity-75" style="max-height: 33px; margin-right: 10px;">
            @else
                <div style="background: #0d6efd; color: white; border-radius: 8px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; margin-right: 12px; box-shadow: 0 4px 10px rgba(13, 110, 253, 0.4);">
                    <i class="bi bi-cash-stack" style="font-size: 1.5rem;"></i>
                </div>
            @endif
            <span class="brand-text fw-bolder" style="font-size: 1.5rem; letter-spacing: 1px; color: #ffffff; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);">CashDesk</span>
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
                class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="navigation"
                aria-label="Main navigation"
                data-accordion="false"
              id="navigation">
              <li class="nav-item">
                  <a href="{{ route('admin.dashboard') }}"
                    class="nav-link {{ request()->segment(2) == 'dashboard' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-speedometer"></i>
                      <p>Dashboard</p>
                  </a>
              </li>

              @can('manage_users')
              <li class="nav-item {{ request()->segment(2) == 'admin' ? 'menu-open' : '' }}">
                  <a href="#" class="nav-link {{ request()->segment(2) == 'admin' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-person-badge"></i>
                      <p>
                          Admin Management
                          <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>
                  </a>
                  <ul class="nav nav-treeview">
                      <li class="nav-item">
                          <a href="{{ route('admin.admin.list') }}" class="nav-link {{ request()->segment(2) == 'admin' && request()->segment(3) == 'list' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Admin List</p>
                          </a>
                      </li>
                  </ul>
              </li>
              @endcan

              @can('manage_users')
              <li class="nav-item {{ request()->segment(2) == 'member' || request()->segment(2) == 'customer-group' || request()->segment(2) == 'customer-payment' ? 'menu-open' : '' }}">
                  <a href="#" class="nav-link {{ request()->segment(2) == 'member' || request()->segment(2) == 'customer-group' || request()->segment(2) == 'customer-payment' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-people"></i>
                      <p>
                          Customer CRM
                          <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>
                  </a>
                  <ul class="nav nav-treeview">
                      <li class="nav-item">
                          <a href="{{ route('admin.member.list') }}" class="nav-link {{ request()->segment(2) == 'member' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Customer Profile (Members)</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.customer_group.index') }}" class="nav-link {{ request()->segment(2) == 'customer-group' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Customer Groups</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.customer_payment.index') }}" class="nav-link {{ request()->segment(2) == 'customer-payment' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Payments & Ledger</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.loyalty.report') }}" class="nav-link {{ request()->segment(2) == 'loyalty' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Reward Report</p>
                          </a>
                      </li>
                  </ul>
              </li>
              @endcan

              @can('manage_sales')
                <!-- Marketing System Start -->
                <li class="nav-header">MARKETING ENGINE</li>
                <li class="nav-item {{ Request::segment(2) == 'promotions' || Request::segment(2) == 'coupons' ? 'menu-open' : '' }}">
                  <a href="#" class="nav-link {{ Request::segment(2) == 'promotions' || Request::segment(2) == 'coupons' ? 'active' : '' }}">
                    <i class="nav-icon bi bi-megaphone"></i>
                    <p>
                      Discounts & Offers
                      <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                  </a>
                  <ul class="nav nav-treeview">
                    <li class="nav-item">
                      <a href="{{ route('admin.promotions.index') }}" class="nav-link {{ Request::segment(2) == 'promotions' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Promotions</p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="{{ route('admin.coupons.index') }}" class="nav-link {{ Request::segment(2) == 'coupons' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Coupons</p>
                      </a>
                    </li>
                  </ul>
                <!-- Marketing System End -->
              @endcan

                @can('manage_users')
                <!-- Branch Management -->
                <li class="nav-item">
                    <a href="{{ route('admin.branches.index') }}" class="nav-link {{ Request::segment(2) == 'branches' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-building"></i>
                        <p>Branch Management</p>
                    </a>
                </li>
                @endcan
                
                <!-- Employee & Shift Management Start -->
                <li class="nav-header">STAFF & SHIFTS</li>
                <li class="nav-item {{ Request::segment(2) == 'admin' || Request::segment(2) == 'shifts' || Request::segment(2) == 'activity-log' ? 'menu-open' : '' }}">
                  <a href="#" class="nav-link {{ Request::segment(2) == 'admin' || Request::segment(2) == 'shifts' || Request::segment(2) == 'activity-log' ? 'active' : '' }}">
                    <i class="nav-icon bi bi-people"></i>
                    <p>
                      Employee Management
                      <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                  </a>
                  <ul class="nav nav-treeview">
                    @can('manage_users')
                    <li class="nav-item">
                      <a href="{{ route('admin.admin.list') }}" class="nav-link {{ Request::segment(2) == 'admin' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Employees / Users</p>
                      </a>
                    </li>
                    @endcan
                    <li class="nav-item">
                      <a href="{{ route('admin.shifts.closing_report') }}" class="nav-link {{ Request::segment(2) == 'shifts' && Request::segment(3) == 'closing-report' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Cash Closing Report</p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="{{ route('admin.shifts.sales_report') }}" class="nav-link {{ Request::segment(2) == 'shifts' && Request::segment(3) == 'sales-report' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Cashier Sales</p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="{{ route('admin.activity-log.index') }}" class="nav-link {{ Request::segment(2) == 'activity-log' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Activity Log</p>
                      </a>
                    </li>
                  </ul>
                </li>
                <!-- Employee & Shift Management End -->

              @can('manage_purchases')
              <li class="nav-item {{ request()->segment(2) == 'supplier' || request()->segment(2) == 'supplier-payment' ? 'menu-open' : '' }}">
                  <a href="#" class="nav-link {{ request()->segment(2) == 'supplier' || request()->segment(2) == 'supplier-payment' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-truck"></i>
                      <p>
                          Suppliers System
                          <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>
                  </a>
                  <ul class="nav nav-treeview">
                      <li class="nav-item">
                          <a href="{{ route('admin.supplier.list') }}" class="nav-link {{ request()->segment(2) == 'supplier' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Suppliers List</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.supplier_payment.dues') }}" class="nav-link {{ request()->segment(2) == 'supplier-payment' && request()->segment(3) == 'dues' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Supplier Dues</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.supplier_payment.history') }}" class="nav-link {{ request()->segment(2) == 'supplier-payment' && request()->segment(3) == 'history' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Payment History</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.supplier_payment.due_report') }}" class="nav-link {{ request()->segment(2) == 'supplier-payment' && request()->segment(3) == 'report' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Due Report</p>
                          </a>
                      </li>
                  </ul>
              </li>

              <li class="nav-item {{ request()->segment(2) == 'purchase' || request()->segment(2) == 'purchase-order' || request()->segment(2) == 'purchase-return' ? 'menu-open' : '' }}">
                  <a href="#" class="nav-link {{ request()->segment(2) == 'purchase' || request()->segment(2) == 'purchase-order' || request()->segment(2) == 'purchase-return' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-cart-check"></i>
                      <p>
                          Purchases System
                          <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>
                  </a>
                  <ul class="nav nav-treeview">
                      <li class="nav-item">
                          <a href="{{ route('admin.purchase_order.list') }}" class="nav-link {{ request()->segment(2) == 'purchase-order' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Purchase Orders</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.purchase.list') }}" class="nav-link {{ request()->segment(2) == 'purchase' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Purchases</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.purchase_return.list') }}" class="nav-link {{ request()->segment(2) == 'purchase-return' && request()->segment(3) == 'list' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Purchase Returns</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.purchase_return.create') }}" class="nav-link {{ request()->segment(2) == 'purchase-return' && request()->segment(3) == 'create' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Process Return</p>
                          </a>
                      </li>
                  </ul>
              </li>
              @endcan

              @can('manage_products')
              <li class="nav-item {{ in_array(request()->segment(2), ['category', 'product', 'brand', 'unit', 'barcode']) ? 'menu-open' : '' }}">
                  <a href="#" class="nav-link {{ in_array(request()->segment(2), ['category', 'product', 'brand', 'unit', 'barcode']) ? 'active' : '' }}">
                      <i class="nav-icon bi bi-boxes"></i>
                      <p>
                          Product Management
                          <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>
                  </a>
                  <ul class="nav nav-treeview">
                      <li class="nav-item">
                          <a href="{{ route('admin.category.index') }}" class="nav-link {{ request()->segment(2) == 'category' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Categories</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.product.index') }}" class="nav-link {{ request()->segment(2) == 'product' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Products</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.brand.index') }}" class="nav-link {{ request()->segment(2) == 'brand' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Brands</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.unit.index') }}" class="nav-link {{ request()->segment(2) == 'unit' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Units</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.barcode.index') }}" class="nav-link {{ request()->segment(2) == 'barcode' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Print Barcodes</p>
                          </a>
                      </li>
                      @if(!empty($getSetting) && $getSetting->module_pharmacy)
                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-capsule"></i><p>Batch & Expiry Mgmt</p>
                          </a>
                      </li>
                      @endif
                      @if(!empty($getSetting) && $getSetting->module_fashion)
                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-palette"></i><p>Sizes & Colors Matrix</p>
                          </a>
                      </li>
                      @endif
                      @if(!empty($getSetting) && $getSetting->module_electronics)
                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-phone"></i><p>IMEI & Serial Numbers</p>
                          </a>
                      </li>
                      @endif
                  </ul>
              </li>
              @endcan

              @can('manage_products')
              <li class="nav-item {{ request()->segment(2) == 'inventory' ? 'menu-open' : '' }}">
                  <a href="#" class="nav-link {{ request()->segment(2) == 'inventory' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-box-seam"></i>
                      <p>
                          Inventory System
                          <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>
                  </a>
                  <ul class="nav nav-treeview">
                      <li class="nav-item">
                          <a href="{{ route('admin.inventory.dashboard') }}" class="nav-link {{ request()->segment(3) == 'dashboard' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Dashboard</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.inventory.ledger') }}" class="nav-link {{ request()->segment(3) == 'ledger' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Stock Ledger</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.inventory.history') }}" class="nav-link {{ request()->segment(3) == 'history' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Movement History</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.inventory.stock_in') }}" class="nav-link {{ request()->segment(3) == 'stock-in' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Stock In</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.inventory.stock_out') }}" class="nav-link {{ request()->segment(3) == 'stock-out' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Stock Out</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.inventory.adjustment') }}" class="nav-link {{ request()->segment(3) == 'adjustment' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Stock Adjustment</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.inventory.alerts') }}" class="nav-link {{ request()->segment(3) == 'alerts' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Stock Alerts</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.inventory.valuation') }}" class="nav-link {{ request()->segment(3) == 'valuation' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Valuation Report</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.inventory.opening_stock') }}" class="nav-link {{ request()->segment(3) == 'opening-stock' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Opening Stock</p>
                          </a>
                      </li>
                      @if(!empty($getSetting) && $getSetting->module_pharmacy)
                      <li class="nav-item">
                          <a href="{{ route('admin.inventory.batch_expired') }}" class="nav-link text-danger">
                              <i class="nav-icon bi bi-exclamation-triangle"></i><p>Expired Stock Alert</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.inventory.batch_near_expiry') }}" class="nav-link text-warning">
                              <i class="nav-icon bi bi-clock-history"></i><p>Near Expiry Alert</p>
                          </a>
                      </li>
                      @endif
                      @if(!empty($getSetting) && $getSetting->module_warehouse)
                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-grid-3x3"></i><p>Bin & Rack Locations</p>
                          </a>
                      </li>
                      @endif
                  </ul>
              </li>
              @endcan

              @can('manage_sales')
              <li class="nav-item {{ in_array(request()->segment(2), ['sale', 'sale_detail', 'sales_return']) ? 'menu-open' : '' }}">
                  <a href="#" class="nav-link {{ in_array(request()->segment(2), ['sale', 'sale_detail', 'sales_return']) ? 'active' : '' }}">
                      <i class="nav-icon bi bi-graph-up-arrow"></i>
                      <p>
                          Sales System
                          <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>
                  </a>
                  <ul class="nav nav-treeview">
                      <li class="nav-item">
                          <a href="{{ route('admin.sale.list') }}" class="nav-link {{ request()->segment(2) == 'sale' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Sales List</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.sale_detail.list') }}" class="nav-link {{ request()->segment(2) == 'sale_detail' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Sales Details</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.sales_return.create') }}" class="nav-link {{ request()->segment(2) == 'sales_return' && request()->segment(3) == 'create' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Process Return</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.sales_return.index') }}" class="nav-link {{ request()->segment(2) == 'sales_return' && request()->segment(3) == 'list' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Return History</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.sales_return.report') }}" class="nav-link {{ request()->segment(2) == 'sales_return' && request()->segment(3) == 'report' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Return Report</p>
                          </a>
                      </li>
                      @if(!empty($getSetting) && $getSetting->module_restaurant)
                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-cup-hot"></i><p>Table Management</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-receipt"></i><p>Kitchen Order Tickets</p>
                          </a>
                      </li>
                      @endif
                      @if(!empty($getSetting) && $getSetting->module_electronics)
                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-shield-check"></i><p>Warranty Management</p>
                          </a>
                      </li>
                      @endif
                      @if(!empty($getSetting) && $getSetting->module_wholesale)
                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-box-seam"></i><p>Bulk Orders (B2B)</p>
                          </a>
                      </li>
                      @endif
                      @if(!empty($getSetting) && $getSetting->module_distributor)
                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-truck"></i><p>Delivery Routing</p>
                          </a>
                      </li>
                      @endif
                  </ul>
              </li>
              @endcan

              <li class="nav-item {{ request()->segment(2) == 'report' ? 'menu-open' : '' }}">
                  <a href="#" class="nav-link {{ request()->segment(2) == 'report' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-pie-chart"></i>
                      <p>
                          Reports & Analytics
                          <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>
                  </a>
                  <ul class="nav nav-treeview">
                      <li class="nav-item">
                          <a href="{{ route('admin.report.profit_loss') }}" class="nav-link {{ request()->segment(3) == 'profit-loss' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Profit & Loss (P&L)</p>
                          </a>
                      </li>
                  </ul>
              </li>
              
              @can('manage_users')
              <li class="nav-item {{ in_array(request()->segment(2), ['pos', 'transaction']) ? 'menu-open' : '' }}">
                  <a href="#" class="nav-link {{ in_array(request()->segment(2), ['pos', 'transaction']) ? 'active' : '' }}">
                      <i class="nav-icon bi bi-display"></i>
                      <p>
                          POS System
                          <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>
                  </a>
                  <ul class="nav nav-treeview">
                      <li class="nav-item">
                          <a href="{{ route('admin.pos.index') }}" class="nav-link {{ request()->segment(2) == 'pos' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>POS Terminal</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.transaction.add') }}" class="nav-link {{ request()->segment(2) == 'transaction' && request()->segment(3) == 'add' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>New Transaction</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.transaction.list') }}" class="nav-link {{ request()->segment(2) == 'transaction' && request()->segment(3) != 'add' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Active Transaction</p>
                          </a>
                      </li>
                  </ul>
              </li>
              @endcan

              @can('manage_expenses')
              <li class="nav-item">
                  <a href="{{ route('admin.expense.list') }}"
                    class="nav-link {{ request()->segment(2) == 'expense' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-wallet2"></i>
                      <p>Expenses</p>
                  </a>
              </li>
              @endcan
              <!-- Repair Service Module -->
              @if(!empty($getSetting) && $getSetting->module_repair)
              <li class="nav-item">
                  <a href="#" class="nav-link">
                      <i class="nav-icon bi bi-tools"></i>
                      <p>
                          Repair Services
                          <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>
                  </a>
                  <ul class="nav nav-treeview">
                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-circle"></i><p>Repair Tickets</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-circle"></i><p>Device Status</p>
                          </a>
                      </li>
                  </ul>
              </li>
              @endif
              
              <li class="nav-item {{ in_array(request()->segment(2), ['role', 'profile', 'smtp', 'setting']) ? 'menu-open' : '' }}">
                  <a href="#" class="nav-link {{ in_array(request()->segment(2), ['role', 'profile', 'smtp', 'setting']) ? 'active' : '' }}">
                      <i class="nav-icon bi bi-gear"></i>
                      <p>
                          System Settings
                          <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>
                  </a>
                  <ul class="nav nav-treeview">
                      @can('manage_roles')
                      <li class="nav-item">
                          <a href="{{ route('admin.role.list') }}" class="nav-link {{ request()->segment(2) == 'role' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Roles & Permissions</p>
                          </a>
                      </li>
                      @endcan
                      <li class="nav-item">
                          <a href="{{ route('admin.profile') }}" class="nav-link {{ request()->segment(2) == 'profile' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Profile Settings</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.smtp.update') }}" class="nav-link {{ request()->segment(2) == 'smtp' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>SMTP Settings</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.setting.update') }}" class="nav-link {{ request()->segment(2) == 'setting' && request()->segment(3) != 'modules' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Website Settings</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('admin.setting.modules') }}" class="nav-link {{ request()->segment(2) == 'setting' && request()->segment(3) == 'modules' ? 'active' : '' }}">
                              <i class="nav-icon bi bi-circle"></i><p>Module Settings</p>
                          </a>
                      </li>
                  </ul>
              </li>

              <li class="nav-item mt-3">
                <form action="{{ route('admin.logout') }}" method="POST">
                  @csrf
                  <button type="submit" class="nav-link btn btn-link text-start text-danger" style="width: 100%;">
                      <i class="nav-icon bi bi-box-arrow-right"></i> <p>Logout</p>
                  </button>
              </form>
              </li>
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->