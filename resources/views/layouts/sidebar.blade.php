<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTFHP3KlmXIL_GDDyZ94WPjv-cVxSnXBWkm0A&usqp=CAU" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
           style="opacity: .8">
      <span class="brand-text font-weight-light">Silver Cart</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="/assets/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{ ucfirst(Auth::user()->name) }}</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ (request()->segment(2) == 'dashboard') ? 'active' : '' }}">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p> Dashboard</p>
                </a>
            </li>

            <li class="nav-item has-treeview {{ (request()->segment(2) == 'user') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link {{ (request()->segment(2) == 'user') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-users"></i>
                    <p> Users <i class="fas fa-angle-left right"></i> </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('user.create') }}" class="nav-link {{ (request()->segment(2) == 'user') && (request()->segment(3) == 'create') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Add User</p>
                        </a>
                    </li>
                </ul>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('user.list') }}" class="nav-link {{ (request()->segment(2) == 'user') && (request()->segment(3) == 'list') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>User List</p>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-header">Configuration</li>

            <li class="nav-item">
                <a href="{{ route('category.list') }}" class="nav-link {{ (request()->segment(2) == 'category') ? 'active' : '' }}">
                <i class="nav-icon fas fa-list-alt"></i>
                <p> Category</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('subcategory.list') }}" class="nav-link {{ (request()->segment(2) == 'subcategory') ? 'active' : '' }}">
                <i class="nav-icon fas fa-list-alt"></i>
                <p> Subcategory</p>
                </a>
            </li>

           <!--- <li class="nav-item">
                <a href="{{ route('banner.list') }}" class="nav-link {{ (request()->segment(2) == 'banner') ? 'active' : '' }}">
                <i class="nav-icon fas fa-clock"></i>
                <p> Banner</p>
                </a>
            </li>-->
            
            <li class="nav-item">
                <a href="{{ route('type.list') }}" class="nav-link {{ (request()->segment(2) == 'type') ? 'active' : '' }}">
                <i class="nav-icon fas fa-list-alt"></i>
                <p> Type</p>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ route('product.list') }}" class="nav-link {{ (request()->segment(2) == 'product') ? 'active' : '' }}">
                <i class="nav-icon fas fa-book"></i>
                <p> Products</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('shipping.zone.list') }}" class="nav-link {{ (request()->segment(2) == 'shipping' && request()->segment(3) == 'zone') ? 'active' : '' }}">
                <i class="nav-icon fas fa-map-marker"></i>
                <p> Shipping Zone</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('shipping.rate.list') }}" class="nav-link {{ (request()->segment(2) == 'shipping' && request()->segment(3) == 'rate') ? 'active' : '' }}">
                <i class="nav-icon fas fa-dollar-sign"></i>
                <p> Shipping Rate</p>
                </a>
            </li>

           <li class="nav-item">
                <a href="{{ route('promocode.list') }}" class="nav-link {{ (request()->segment(2) == 'promocode') ? 'active' : '' }}">
                <i class="nav-icon fas fa-circle"></i>
                <p> Promocode</p>
                </a>
            </li>

         

            <li class="nav-header">Orders</li>

            <li class="nav-item">
                <a href="{{ route('order.list') }}" class="nav-link {{ (request()->segment(2) == 'order'&& request()->segment(3) != 'customer') ? 'active' : '' }}">
                <i class="nav-icon fas fa-newspaper"></i>
                <p> Orders Received</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('order.customers') }}" class="nav-link {{ (request()->segment(2) == 'order' && request()->segment(3) == 'customer') ? 'active' : '' }}">
                <i class="nav-icon fas fa-newspaper"></i>
                <p>Customer Orders</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('enquiry.list') }}" class="nav-link {{ (request()->segment(2) == 'enquiries') ? 'active' : '' }}">
                <i class="nav-icon fas fa-newspaper"></i>
                <p>Enquiries</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('subscription.list') }}" class="nav-link {{ (request()->segment(2) == 'subscription') ? 'active' : '' }}">
                <i class="nav-icon fas fa-newspaper"></i>
                <p>Subscriptions</p>
                </a>
            </li>
              <li class="nav-item">
                <a href="{{ route('make.order') }}" class="nav-link {{ (request()->segment(2) == 'MakeToOrder') ? 'active' : '' }}">
                <i class="nav-icon fas fa-circle"></i>
                <p> Make to order</p>
                </a>
            </li>
             <li class="nav-item">
                <a href="{{ route('savings.list') }}" class="nav-link {{ (request()->segment(2) == 'savings') ? 'active' : '' }}">
                <i class="nav-icon fas fa-circle"></i>
                <p> Savings</p>
                </a>
            </li>
            
            <li class="nav-header">Reviews</li>

            <li class="nav-item">
                <a href="{{ route('review.list') }}" class="nav-link {{ (request()->segment(2) == 'review') ? 'active' : '' }}">
                <i class="nav-icon fas fa-star"></i>
                <p> Customer Reviews</p>
                </a>
            </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
