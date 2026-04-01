@extends('layouts.app-front')
@section('content')
<style>
.jew-banner{
height: 520px;
object-fit: fill;
background-position: center;
}
@media (max-width: 575.98px) {
    .jew-banner{
     background-size: 100%;

}
}
@media (max-width: 767.98px) {
    .jew-banner{
        height: 40vh;
}
.jew-banner.product-listing {
    margin-bottom: -5rem;
}


}

.prodct-bx:hover .prodcut-item.text-center p{
    color: #f2b80c;
}
.prodct-bx:hover{
    border: 1px solid #f2b80c;
    color: #f2b80c;
}
.jew-banner.product-listing {
    margin-bottom: 2rem;
}

</style>
<!--jewllery-banner-->
<div class="jew-banner product-listing" style="background-image: url('{{ $banner }}');">
   
</div>
 @include('customer.front.common.product') 

@endsection