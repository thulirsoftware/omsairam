<div class="tab-pane @if($tab == 'price') active @endif" id="price">
    <div class="add-button">
        <button type="button" onclick="add_price();" class="btn btn-primary btn-sm">Add Price</button>
    </div>
    <br>
    <div>
        <form action="{{ route('product.price.update') }}" method="post">
            @csrf
            <input type="hidden" name="id" value="{{ $product->id }}">
            <input type="hidden" name="tab" value="price">
            <table id="price_table" class="table">
                <tr id="-1">
                </tr>
                @foreach($product->prices as $pkey => $price)
                    <tr id="{{$pkey}}">
                        <td>
                            <label>{{ $pkey+1 }}.</label>
                            <input type="hidden" name="data[{{$pkey}}][id]" value="{{ $price->id }}">
                            <input type="hidden" name="data[{{$pkey}}][product_id]" value="{{ $price->product_id }}">
                        </td>
                        
                        
                        <td>
                            <label>Price</label>
                            <input class="form-control" type="text" step="0.01" id="price_{{$pkey}}" onChange="enterOffer({{$pkey}})" name="data[{{$pkey}}][price]" value="{{ $price->price }}">
                           
                        </td>
                      
                        <td>
                           
                            <label>Weight</label>
                            <input class="form-control" type="number" name="data[{{$pkey}}][weight]" value="{{ $price->weight }}">
                        </td>
                       
                        <td>
                            
                            <label>Action</label>
                            <br> <a href="{{ route('product.price.delete', [ 'id' => $price->id ]) }}"><span class="badge bg-danger"><i class="fas fa-trash"></i></span></a>
                        </td>
                    </tr>
                @endforeach
            </table>
            <div class="card-footer" style="text-align: right;">
                <button type="submit" class="btn btn-primary btn-sm">Update</button>
            </div>
        </form>
    </div>
    
</div>
<script>
    function add_price(){
        var pkey = parseInt($('#price_table tr:last-child').attr('id')) + 1;
       

        var add_price = '<tr id="'+pkey+'">'+
                        '<td>'+
                            '<label>'+(pkey+1)+'.</label>'+
                            '<input type="hidden" name="data['+pkey+'][id]" value="0">'+
                            '<input type="hidden" name="data['+pkey+'][product_id]" value="{{ $product->id }}">'+
                        '</td>'+
                       
                        '<td>'+                                                        
                            '<label>Price</label>'+
                            '<input class="form-control" type="text" step="0.01" id="price_'+pkey+'" onChange="enterOffer('+pkey+')" name="data['+pkey+'][price]" value="">'+                                                        
                           
                        '</td>'+
                        
                        '<td>'+                                                        
                                                                         
                            '<label>Weight</label>'+
                            '<input class="form-control" type="number" name="data['+pkey+'][weight]">'+
                        '</td>'+
                       
                        '<td>'+                                                                                        
                            '<label>Action</label><br>'+
                            '<a onclick="remove_price('+pkey+');" id="delete_price_'+pkey+'"><span class="badge bg-danger"><i class="fas fa-trash"></i></span></a>'+
                        '</td>'+
                    '</tr>';
                    $('#price_table').append(add_price);
    }
    function remove_price(key){
        $('#delete_price_'+key).closest('tr').remove();
    }
</script>


<script>
    function enterOffer(pkey){
        var price = $('#price_'+pkey).val();
        var offer_percentage = $('#offer_percentage_'+pkey).val();
        var offer_price = parseInt(price) - (parseInt(price) * parseInt(offer_percentage) / 100);
        if(offer_percentage > 0){
        $('#offer_price_'+pkey).val(offer_price);
            document.getElementById("start_date_"+pkey).required = true;
            document.getElementById("end_date_"+pkey).required = true;
        }else{
            $('#offer_price_'+pkey).val('');
            document.getElementById("start_date_"+pkey).required = false;
            document.getElementById("end_date_"+pkey).required = false;
        }
    }
</script>