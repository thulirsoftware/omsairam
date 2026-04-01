<div class="sticky-footer sticky-content fix-bottom">
    <a href="/" class="sticky-link active">
        <i class="d-icon-home"></i>
        <span>Home</span>
    </a>
    @php
        $slug = \App\Category::where('id', '1')->value('slug');
    @endphp
    <a href="{{ route('products', [ 'menu' => 'categories', 'slug' => $slug, 'sub_slug' => 'all' ]) }}" class="sticky-link">
        <i class="d-icon-volume"></i>
        <span>Categories</span>
    </a>
     @if(Auth::user())
        <a href="{{ route('customer.wishlist') }}" class="sticky-link">
            <i class="d-icon-heart"></i>
            <span>Wishlist</span>
        </a>
    @else
        <a href="/login" class="sticky-link">
            <i class="d-icon-heart"></i>
            <span>Wishlist</span>
        </a>
    @endif
    @if(Auth::user())
        <a href="{{ route('customer.profile') }}" class="sticky-link">
            <i class="d-icon-user"></i>
            <span>{{ Auth::user()->name }}</span>
        </a>
    @else
        <a href="/login" class="sticky-link">
            <i class="d-icon-user"></i>
            <span>Login</span>
        </a>
    @endif
    <div class="dropdown cart-dropdown dir-up">
        <a href="#" class="sticky-link cart-toggle">
            <i class="d-icon-bag"></i>
            <span>Cart</span>
        </a>

        <!-- End of Cart Toggle -->

        @php
            use App\Cart;
            if(Auth::user()){
                $user_id = \Auth::user()->id;
                $query = Cart::where('user_id', $user_id);
            }else{
                $session_id = \Session::getId();
                $query = Cart::where('session_id', $session_id);
            }
            $cart_count = $query->count();
            $cart_amount = $query->sum('amount');
            $cart_products = $query->with('product')->get();
        @endphp

        <div class="dropdown-box">
            @if(count($cart_products) > 0)
                <div class="product product-cart-header">
                    <span class="product-cart-counts">{{ $cart_count }} items</span>
                    <span><a href="{{ route('cart') }}">View cart</a></span>
                </div>
                <div class="products scrollable">
                    <!-- End of Cart Product -->
                    @foreach($cart_products as $cp)
                                    
                        @php 
                            $product_price = ($cp->offer_price > 0) ? $cp->offer_price : $cp->price;
                            $productUrl =  route('product.details', [ 'price_id' => $cp->product_price_id, 'slug' => $cp->product->slug ]);
                        @endphp
                        <div class="product product-cart">
                            <div class="product-detail">
                                <a href="{{ $productUrl }}" class="product-name">{{ @$cp->product->name }}</a>
                                <div class="price-box">
                                    <span class="product-quantity">{{ @$cp->quantity }}</span>
                                    <span class="product-price">₹ {{ number_format($product_price, 2) }}</span>
                                </div>
                            </div>
                            <figure class="product-media">
                                <a href="{{ $productUrl }}">
                                    <img src="{{ @$cp->product->ThumbnailUrl }}" alt="product" width="90" height="90" />
                                </a>
                                <a href="{{ route('cart.remove', [ 'cart_id' => $cp->id ]) }}" class="btn btn-link btn-close">
                                    <i class="fas fa-times"></i>
                                </a>
                            </figure>
                        </div>

                    @endforeach
                    <!-- End of Cart Product -->
                </div>
                <!-- End of Products  -->
                <div class="cart-total">
                    <label>Subtotal:</label>
                    <span class="price">₹{{ number_format($cart_amount, 2) }}</span>
                </div>
            @else
                <h5>Your cart is Empty</h5>
            @endif
            <!-- End of Cart Total -->
            <div class="cart-action">
                @if(count($cart_products) > 0)
                <a href="{{ route('cart.checkout') }}" class="btn btn-dark"><span>Checkout</span></a>
                @else
                <a href="/" class="btn btn-light"><span>Continue Shopping</span></a>
                @endif
            </div>
            <!-- End of Cart Action -->
        </div>
        <!-- End of Dropdown Box -->

    </div>
</div>