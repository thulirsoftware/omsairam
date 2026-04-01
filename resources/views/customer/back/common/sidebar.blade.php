
  <div id="sidebar">
  
    <ul class="nav">
         <li class="@if(request()->segment(2) == 'savings' || request()->segment(2) == 'savings') active @endif"> <a  href="{{ route('savings.pay') }}" >
          <i class="fa fa-money"></i> Saving Scheme
        </a>
      </li>
     
      <li class="@if(request()->segment(2) == 'orders' || request()->segment(2) == 'orderdetails')  active @endif">
        <a href="{{ route('customer.orders') }}">
          <i class="fa fa-first-order"></i> My Orders
        </a>
      </li>
      <li class="@if(request()->segment(2) == 'wishlist' || request()->segment(2) == 'wishlist')  active @endif"> <a href="{{ route('customer.wishlist') }}" >
          <i class="fa fa-heart"></i> My Wishlist
        </a>
      </li>
      <li class="@if(request()->segment(2) == 'my-address' || request()->segment(2) == 'my-address')  active @endif"> <a  href="{{ route('customer.address') }}" >
          <i class="fa fa-address-book "></i> Manage Address
        </a>
      </li>
     <li class="@if(request()->segment(2) == 'profile') active @endif">
        <a href="{{ route('customer.profile') }}">
          <i class="fa fa-user"></i> My Profile
        </a>
      </li>
       <li> <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <i class="fa fa-address-book "></i> Logout
        </a>
      </li>
      
<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>

    </ul>
  </div>