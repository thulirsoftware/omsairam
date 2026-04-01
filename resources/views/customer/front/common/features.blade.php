<div class="tab-pane @if(Session::get('tab') != 'review') active in @endif" id="feature">
    <table>
        @foreach($product->features as $feat)
        @php
        	$split = explode(':', nl2br($feat->feature),2);
        @endphp
        <tr><td style="width: 150px;vertical-align: baseline; color: #222">{{$split[0]}}:</td>
            <td>{!! html_entity_decode($split[1]) !!}</td>
        </tr>
        
        @endforeach
    </table>
</div>
