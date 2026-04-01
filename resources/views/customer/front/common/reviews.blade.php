    <div class="container pt-2">
        <div class="row">
    <div class="d-flex align-items-center mb-3">
        @php
            $average_ratings = $product->average_ratings;
            $ratings_count = $product->ratings_count;
        @endphp
        <p class="mb-0 mr-2">Average Rating:</p>&nbsp;&nbsp;
        <div class="ratings-container average-rating mb-0">
               @if($average_ratings>=0 && $average_ratings<=2)
                 <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
                  <span class="fa fa-star unchecked"></span>
                  <span class="fa fa-star unchecked"></span>
                  <span class="fa fa-star unchecked"></span>
            @elseif($average_ratings>2&&$average_ratings<=3)
                 <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
                  <span class="fa fa-star unchecked"></span>
                  <span class="fa fa-star unchecked"></span>
            @elseif($average_ratings>3&&$average_ratings<=4)
                 <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
                   <span class="fa fa-star checked"></span>
                  <span class="fa fa-star unchecked"></span>
             @elseif($average_ratings>4.0&&$average_ratings<=5)
                 <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
                   <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
            @else
             <span class="fa fa-star unchecked"></span>
                  <span class="fa fa-star unchecked"></span>
                  <span class="fa fa-star unchecked"></span>
                   <span class="fa fa-star unchecked"></span>
                  <span class="fa fa-star unchecked"></span>
                  <span class="fa fa-star unchecked"></span>
            @endif&nbsp;&nbsp;

               
            </div>
           
        </div>
    </div>
</div>
    <div class="container">
<div class="col-md-12">
        <div class="row   p-3 ">

    @if(count($reviews) > 0)
    @foreach($reviews as $review)
      @php
         $rating = $review->ratings;
        $star = $rating * 20;
        $user = App\User::where('id',$review->user_id)->first();
        $i=1;
       @endphp
       @if($user!=null)
        <div class="col-md-8 card mt-3 mb-3">

                    <div class="mt-3">
                     <img src="/images/avatar.png" width="30" class="user-img rounded-circle mr-2"> <span><small class="font-weight-bold text-primary">&nbsp;&nbsp;{{$user->name}}</small> </span>

                         <div class="rating text-left"></div>
                        <div class="ratings-full1"  style="margin-left:40px">
               @for($i; $i <= $review->ratings; $i++)
                            <span class="fa fa-star checked"></span>@endfor
                         @if($review->ratings!= 5)
                         @for($j=1; $j <= 5-$review->ratings; $j++)
                            <span class="fa fa-star"></span>
                            @endfor
                          @endif
                           </div> 
                      <small class="font-weight-normal" style="margin-left:40px">{{ $review->review }} - {{ $review->created_at->diffForHumans() }}</small>

                    
                   
            </div>
    </div>
      @endif
@endforeach
@endif
</div>

          
</div>
  
<div class="col-md-12">
 <div class="row">

    <!-- End Comments -->
    <div class="col-md-12 card  p-3">
        <div class="title-wrapper text-left">
            <h5 class="title title-simple text-left text-normal" style="color:green">Add a Review</h5>
            <p>Your email address will not be published. Required fields are marked *</p>
        </div> 
        <form action="{{ route('customer.review') }}">
                        <div class="rating text-left"> <input type="radio" name="ratings" value="5" id="5"><label for="5">☆</label>&nbsp;&nbsp;<input type="radio" name="ratings" value="4" id="4"><label for="4" >☆</label>&nbsp;<input type="radio" name="ratings" value="3" id="3"><label for="3">☆</label> &nbsp;&nbsp;<input type="radio" name="ratings" value="2" id="2"><label for="2">☆</label>&nbsp;&nbsp; <input type="radio" name="ratings" value="1" id="1" ><label for="1">☆</label> </div>
                        <br>
                         <input type="text" name="name" class="form-control mb-4" placeholder="Enter your name *" required="">
                      <input type="text" name="location" class="form-control mb-4" placeholder="Location *" required="">

       
            <textarea id="review" cols="30" rows="4" name="review" class="form-control mb-4" placeholder="Comment *"
                required></textarea>
            
            <div class="row">
                <input type="hidden" name="product_id" value="{{ $product->id }}">
            </div>
            <button type="submit" class="btn btn-primary btn-md">Submit<i class="d-icon-arrow-right"></i></button>
        </form>
    </div>
    <!-- End Reply -->
</div>
</div>
