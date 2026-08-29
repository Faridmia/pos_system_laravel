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
          <a href="{{ route('admin.dashboard') }}" class="brand-link" style="display: flex; align-items: center; justify-content: center; height: 100%;">
            <span class="brand-text font-weight-light">POS System</span>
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

              <li class="nav-item">
                  <a href="{{ route('admin.admin.list') }}"
                    class="nav-link {{ request()->segment(2) == 'admin' && request()->segment(3) == 'list' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-person"></i>
                      <p>Admin</p>
                  </a>
              </li>

              <li class="nav-item">
                  <a href="{{ route('admin.supplier.list') }}"
                    class="nav-link {{ request()->segment(2) == 'supplier' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-truck"></i>
                      <p>Suppliers</p>
                  </a>
              </li>

              <li class="nav-item">
                  <a href="{{ route('admin.purchase.list') }}"
                    class="nav-link {{ request()->segment(2) == 'purchase' || request()->segment(2) == 'purchase_detail' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-cart-check"></i>
                      <p>Purchases</p>
                  </a>
              </li>

              <li class="nav-item">
                  <a href="{{ route('admin.expense.list') }}"
                    class="nav-link {{ request()->segment(2) == 'expense' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-wallet2"></i>
                      <p>Expenses</p>
                  </a>
              </li>

              <li class="nav-item">
                  <a href="{{ route('admin.member.list') }}"
                    class="nav-link {{ request()->segment(2) == 'member' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-people"></i>
                      <p>Members</p>
                  </a>
              </li>

              <li class="nav-item">
                  <a href="{{ route('admin.category.index') }}"
                    class="nav-link {{ request()->segment(2) == 'category' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-tags"></i>
                      <p>Categories (AJAX)</p>
                  </a>
              </li>

              <li class="nav-item">
                  <a href="{{ route('admin.product.index') }}"
                    class="nav-link {{ request()->segment(2) == 'product' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-box-seam"></i>
                      <p>Products (AJAX)</p>
                  </a>
              </li>
              
              <li class="nav-item">
                  <a href="{{ route('admin.profile') }}"
                    class="nav-link {{ request()->segment(2) == 'profile' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-person-fill-gear"></i>
                      <p>Profile Settings</p>
                  </a>
              </li>

              <li class="nav-item">
                <form action="{{ route('admin.logout') }}" method="POST">
                  @csrf
                  <button type="submit" class="nav-link btn btn-link text-start" style="width: 100%;">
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