@extends("Layouts.layout")
@section("title")
Wishlist
@endsection
@include('sweetalert::alert')


@section("content")
<main>
        <!-- Breadcrumb Start -->
        <div class="breadcrumb-section">
            <div class="container-fluid custom-container">
                <div class="breadcrumb-wrapper text-center">
                    <h2 class="breadcrumb-wrapper__title">Wishlist</h2>
                    <ul class="breadcrumb-wrapper__items justify-content-center">
                        <li><a href="index.html">Home</a></li>
                        <li><span>Wishlist</span></li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Breadcrumb End -->

        <!-- Wishlist Start -->
        <div class="wishlist-section section-padding-2">
            <div class="container-fluid custom-container">
                <!-- Wishlist Table Start -->
                <div class="wishlist-table">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="product-remove">&nbsp;</th>
                                <th class="product-thumbnail">&nbsp;</th>
                                <th class="product-name">Product</th>
                                <th class="product-price text-md-center">
                                    Price
                                </th>
                                <th class="product-stock text-md-center">
                                    Stock
                                </th>
                                <th class="product-action text-md-end">
                                    Add to Cart
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(session('wish', []) as $id => $item)
                            <tr class="wishlist-item">
                                <td class="product-remove">
                                    <a href="javascript:void()" data-plant-id="{{$id}}" class="remove removebtn">×</a>
                                </td>
                                <td class="product-thumbnail">
                                    <a href="">
                                        @if(isset($item['PlantImage']))
                                        <img src="{{ asset('upload/' . $item['PlantImage']) }}" alt="Product" width="90" height="114" />
                                        @else
                                        No Image
                                        @endif
                                    </a>
                                </td>
                                <td class="product-name">
                                    <a href="">
                                        {{$item['PlantName']}}
                                    </a>
                                </td>
                                <td class="product-price text-md-center" data-title="Price">
                                    <span>
                                            <ins>${{$item['PlantPrice']}}</ins>
                                        </span>
                                </td>
                                <td class="product-stock text-md-center" data-title="Stock status">
                                    <span class="stock in-stock">
                                            In stock
                                        </span> 
                                </td>
                                <td class="product-action text-md-end">
                                    <a href="javascript::void()" onclick="confirmation(event)"  data-plant-id="{{$id}}" class="wishlist-table__btn btn cart-btn">
                                        Add to cart
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Wishlist Table End -->
            </div>
        </div>
        <!-- Wishlist End -->

        <!-- Newsletter Start -->
        <!-- Newsletter Start -->
        <div class="newsletter-section">
            <div class="newsletter-left" style="background-image: url(assets/images/newsletter-bg-1.jpg)">
                <!-- Newsletter Wrapper Start -->
                <div class="newsletter-wrapper text-center">
                    <h4 class="newsletter-wrapper__title">Follow us on</h4>
                    <p>
                        Proin volutpat vitae libero at tincidunt. Maecenas sapien
                        lectus, vehicula vel euismod sed, vulputate
                    </p>

                    <div class="newsletter-social">
                        <ul class="newsletter-social__list">
                            <li>
                                <a href="#" aria-label="facebook">
                                    <i class="lastudioicon-b-facebook"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#" aria-label="twitter">
                                    <i class="lastudioicon-b-twitter"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#" aria-label="instagram">
                                    <i class="lastudioicon-b-instagram"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#" aria-label="vimeo">
                                    <i class="lastudioicon-b-vimeo"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#" aria-label="envato">
                                    <i class="lastudioicon-envato"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Newsletter Wrapper End -->
            </div>
            <div class="newsletter-right" style="background-image: url(assets/images/newsletter-bg-2.jpg)">
                <!-- Newsletter Wrapper Start -->
                <div class="newsletter-wrapper text-center">
                    <h4 class="newsletter-wrapper__title">10% off when you sign up</h4>
                    <p>
                        Proin volutpat vitae libero at tincidunt. Maecenas sapien
                        lectus, vehicula vel euismod sed, vulputate
                    </p>
                    <form action="#">
                        <div class="newsletter-form-style-1">
                            <input type="text" placeholder="Enter your email address..." />
                            <button>Subscribe</button>
                        </div>
                    </form>
                </div>
                <!-- Newsletter Wrapper End -->
            </div>
        </div>
        <!-- Newsletter End -->

        <!-- Newsletter End -->
    </main>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

$(document).ready(function () {
            $(".cart-btn").click(function (e) {
                e.preventDefault();
                console.log("working");
                var plantId = $(this).data("plant-id");
                
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
        
                var url = "/add-to-cart/"+plantId;
                $.get(url, function (data) {
                    console.log(data);
                });
            });
    // delete wishlist
    $(".removebtn").click(function (e) {
        e.preventDefault();
        
        var plantId = $(this).data("plant-id");
        console.log(plantId);
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

	var url = "/WishListItemRemove/"+plantId;
       $.get(url,(data)=>{
        console.log(data);
		$(this).parents("tr").remove();
	   })
    });
});
function confirmation(ev){
        ev.preventDefault();

        var urlToRedirect=ev.currentTarget.getAttribute('href');
        console.log(urlToRedirect)

        swal({
            title: "Product Added to Cart", 
            text:"Item successfull added in cart ",
            icon: "success",
            button: true,
            successMode:true,
        })
        .then((willCancel)=>
        {
            if(willCancel){
                window.location.href=urlToRedirect;
            }
        })
       
    };




</script>

@endsection