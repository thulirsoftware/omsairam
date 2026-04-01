 <style>
 .prodcut-item.text-center p {
    font-size: 15px;
    margin-top: 18px;
    text-align:center;
}

.non-download1 {
    object-fit: contain;
    width: 221px;
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}
@media (max-width: 575.98px) {
        .non-download1 {
    width: 221px !important;
   
}
    }
@media (max-width: 991.98px) {
    .non-download1 {
    object-fit: contain;
    width: 151px;
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}
}
</style>
    <!-- Offer Price Validation  -->
<div class="wocommerce-prodcut">
    <div class="container">
        <div class="row">
                
@foreach($products as $product)

@php
$collection = $product->prices;
$last = $collection->last();
$last_price = (int)$silver_price->silver_price * (int)$last['weight'];
    $url = route('product.details', [ 'price_id' => (@$silver_price->id ? @$silver_price->id : 'all'), 'slug' => $product->slug ]);
    $show  =false;
    $first = $collection->first();

@endphp

<div class="col-md-3 slick-sliders" style="padding-bottom:20px">

 <div class="prodct-bx">
             <a href="{{$url}}">
                                <img class="non-download1" src="{{ $product->ThumbnailUrl }}" lazy="loading" alt="">
                                <div class="prodcut-item text-center">
                                     <?php
                    if($last['weight']==null)
                        {
                            $price = $last['price'] ;
                        }
                        else
                        {
                            $price = (int)$first['weight'] * $silver_price->silver_price;
                        }?>
                    <p>{{ $product->name }}</p>
                   @if($last['weight']==null && $last['price']==null)
                     <a href="#" class="price">₹{{ $price }} </a>
                    @elseif($last['weight']==null && $last['price']!=null)
                        <?php 
                            $first_price = $first->price;
                        ?>
                        @if($first_price!=null)
                            @if($first_price != $last['price'])
                              <a href="#" class="price">₹{{ $first_price }} - ₹ {{ $last['price']}}</a>
                            @else
                               <a href="#" class="price">₹ {{$last['price']}}</a>
                            @endif
                        @else
                             <a href="#" class="price">₹ {{$last['price']}}</a>
                        @endif
                     @elseif($last['weight']!=null && $collection->count()==1)
                     <a href="#" class="price">₹{{ $price }} </a>
                    @else
                      <a href="#" class="price">₹{{ $price }} - ₹ {{$last_price}}</a>
                    @endif

                                   
                                </div>
                                <ul class="buy-item">
                                    <li><a target="blank" href="https://api.whatsapp.com/send?text={{$url}}"><img src="{{url('/assetsnew/img/whatsapp.png')}}" alt="" width="34px" height="29px"></a></li>
                                    <li><a onclick="$('#cart_form_{{$product->id}}').submit();" data-toggle="modal" data-target="#addCartModal" style="cursor:pointer"><img src="{{url('/assetsnew/img/car3.png')}}" alt=""></a>
                  <form action="{{ route('cart.add') }}" method="post" id="cart_form_{{$product->id}}">
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                  @if($last['weight']!=null)
                <input type="hidden" name="product_price_id" value="{{ $first->id }}">
                @else
                    <input type="hidden" name="product_price_id" value=" {{ $last['id'] }}" >
                @endif
                @if($last['weight']==null)
                <?php 
                        $first_price = $first->price;
                    ?>
                    @if($first_price!=null)
                      <input type="hidden" name="price" value=" {{ $first_price}}" id="price">
                    @else
                       <input type="hidden" name="price" value="{{ $last['price'] }}" id="price">
                    @endif 
                @else
                    <input type="hidden" name="price" value=" {{ $price }}" id="price">
                @endif
                <input type="hidden" name="offer_price" value="{{ $show == true ? $silver_price->silver_price : 0 }}">
                <input type="hidden" name="weight" value="{{ @$silver_price->weight }}">
                <input type="hidden" name="quantity" id="quantity" value="1"> 
                @if($last['weight']==null)
                <input type="hidden" name="gst" value="0">
                @else
                    <input type="hidden" name="gst" value=" {{ $product->gst }}" id="gst">
                @endif                        
            </form>
                                    </li>
                                     @php
                $heart = in_array($product->id, $wishlists);
                $type = ($heart == true) ? 'false' : 'true';
            @endphp
                                    <li><a href="{{ route('wishlist.add', [ 'product_id' => $product->id, 'type' => $type ] ) }}"><img src="{{url('/assetsnew/img/heart.png')}}" alt=""></a></li>
                                </ul>
                            </a>
           </div>
           </div>

@endforeach

</div>
   <br>      
</div>
</div>
