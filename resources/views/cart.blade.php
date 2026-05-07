@extends("Layouts.layout")
@section("title")
Cart
@endsection

@section("content")
<main>
        <!-- Breadcrumb Start -->
        <div class="breadcrumb-section">
            <div class="container-fluid custom-container">
                <div class="breadcrumb-wrapper text-center">
                    <h2 class="breadcrumb-wrapper__title">Cart</h2>
                    <ul class="breadcrumb-wrapper__items justify-content-center">
                        <li><a href="">Home</a></li>
                        <li><span>Cart</span></li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Breadcrumb End -->

        <!-- Cart Start -->
        <div class="cart-section section-padding-2">
            <div class="container-fluid custom-container">
                <!-- Cart Wrapper Start-->
                <div class="cart-wrapper">
                    <!-- Cart Form Start-->
                    <div class="cart-form">
                        

                        <!-- Cart Table Start-->
                        <div class="cart-table table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="cart-product-remove">
                                            &nbsp;
                                        </th>
                                        <th class="cart-product-thumbnail">
                                            &nbsp;
                                        </th>
                                        <th class="cart-product-name">
                                            Product
                                        </th>
                                        <th class="cart-product-price text-center">
                                            Price
                                        </th>
                                        <th class="cart-product-quantity text-center">
                                            Quantity
                                        </th>
                                        <th class="cart-product-subtotal text-center">
                                            Subtotal
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total = 0; @endphp
                                @foreach(session('cart', []) as $id => $item)
                                @php $total += $item['PlantPrice'] * $item['quantity']; @endphp

                                    <tr class="cart-item">
                                        <td class="cart-product-remove">
                                            <a href="javascript:void()" data-plant-id="{{$id}}" data-access-id="{{$id}}" class="remove removebtn"></a>
                                        </td>

                                        <td class="cart-product-thumbnail">
                                            <a href="">
                                            @if(isset($item['PlantImage']))
                        <img src="{{ asset('upload/' . $item['PlantImage']) }}" alt="Product Image">
                        @else
                        No Image
                        @endif
                                            </a>
                                        </td>

                                        <td class="cart-product-name">
                                            <a href="">
                                            {{$item['PlantName']}}
                                            </a>
                                        </td>

                                        <td class="cart-product-price text-md-center" data-title="Price">
                                            <span class="price-amount" id="pprice">
                                                    <ins>${{$item['PlantPrice']}}</ins>
                                                </span>
                                        </td>

                                        <td class="cart-product-quantity text-md-center" data-title="Quantity">
                                            <div class="cart-table__quantity product-quantity">
                                            
                                                <input type="number" max="10" min="1" class="qtybtn" data-plant-id="{{$id}}"  value="{{$item['quantity']}}" />
                                           
                                            </div>
                                        </td>

                                        <td class="cart-product-subtotal text-md-center" data-title="Subtotal">
                                            <span class="price-amount subtotal" id="subtotal">
                                                    ${{$item['PlantPrice'] * $item['quantity']}}
                                                </span>
                                        </td>
                                    </tr>

                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- Cart Table Start-->
                    </div>
                    <!-- Cart Form End-->

                    <!-- Cart Collaterals Start-->
                    <div class="cart-collaterals">
                        <!-- Cart Totals Start-->
                        <div class="cart-totals">
                            <h3 class="cart-totals__title">Cart totals</h3>

                            <div class="cart-totals__table table-responsive">
                                <table class="table">
                                    <tbody>
                                    

                                        <tr class="order-total">
                                            <th>Total</th>
                                           
                                            <td>
                                                <strong id="grandtotal">${{$total}}</strong>
                                            </td>
                                           
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="cart-totals__checkout">
                                <a href="/checkout">Proceed to checkout</a>
                            </div>
                        </div>
                        <!-- Cart Totals End-->
                    </div>
                    <!-- Cart Collaterals End-->
                </div>
                <!-- Cart Wrapper End -->
            </div>
            
        </div>
        <!-- Cart End -->

    </main>

    <!-- ... (remaining HTML code) ... -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $(".qtybtn").click(function (e) {
        e.preventDefault();
        var plantId = $(this).data("plant-id");
        console.log(plantId);
        var qty = $(this).val();
        
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

	var url = "/updateqty/"+plantId+"/"+qty;
       $.get(url,(data)=>{
		var subtotal = qty*parseInt($(this).parents("tr").find("#pprice").text().replace("$",""));
        $(this).parents("tr").find("#subtotal").html("Rs/"+subtotal);
        $("#grandtotal").text("Rs/"+parseInt(data))
	   })
    });

//delete request

$(".removebtn").click(function (e) {
        e.preventDefault();
        
        var plantId = $(this).data("plant-id");
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

	var url = "/CartItemRemove/"+plantId;
       $.get(url,(data)=>{
		console.log(data);

		$(this).parents("tr").remove();
	   })
    });




});
</script>


@endsection