@extends("Layouts.layout")
@section("title")
Accessory Shop
@endsection

@section("content")

<main>
        <!-- Breadcrumb Start -->
        <div class="breadcrumb-section">
            <div class="container-fluid custom-container">
                <div class="breadcrumb-wrapper text-center">
                    <h2 class="breadcrumb-wrapper__title">
                        Accessories Shop
                    </h2>
                    <ul class="breadcrumb-wrapper__items justify-content-center">
                        <li><a href="/">Home</a></li>
                        <li><span>Accessories Shop</span></li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Breadcrumb End -->

<!-- Shop Start -->
<div class="shop-section section-padding-2">
            <div class="container-fluid custom-container">
                

                <!-- Shop Wrapper Start -->
                <div class="shop-wrapper">
                    <div class="row ">
                    
                        <!-- Single product Start -->
                        @foreach($AccItem as $ai)
                    <div class="col-lg-3 col-md-6 col-sm-12" >
                        <div class="single-product js-scroll ShortFadeInUp">    
                                <div class="single-product__thumbnail">
                                    <div class="single-product__thumbnail--meta-3">
                                        <a href="#" data-bs-tooltip="tooltip" data-bs-placement="top" data-bs-title="Add to wishlist" data-bs-custom-class="p-meta-tooltip" aria-label="wishlist"><i
                                                    class="lastudioicon-heart-2"
                                                ></i></a>
                                    </div>
                                    <div class="single-product__thumbnail--badge onsale">
                                        Sale
                                    </div>
                                    <div class="single-product__thumbnail--holder">
                                    
                                            <img src="{{ asset('upload/' . $ai->acessories_img) }}" alt=" Image" width="100%" height="370">
                                        
                                    </div>
                                    <div class="single-product__thumbnail--meta-2">
                                        <a href="javascript:void()" class="cart-btn" data-access-id="{{$ai->id}}" data-bs-tooltip="tooltip" data-bs-placement="top" data-bs-title="Add to cart" data-bs-custom-class="p-meta-tooltip" aria-label="cart"><i
                                                    class="lastudioicon-shopping-cart-3"
                                                ></i></a>
                                       
                                    </div>
                                </div>
                                
                                <div class="single-product__info text-center">
                                    <div class="single-product__info--tags">
                                        <a href="#">{{$ai->acessories_name}}</a>
                                    </div>
                                    <h3 class="single-product__info--title">
                                        <a href="product-single.html">
                                        {{$ai->acessories_price}}
                                        </a>
                                    </h3>
                                    <div class="single-product__info--price">
                                        <ins>{{$ai->acessories_description}}</ins>
                                    </div>
                                </div>
                            </div>
                            </div>
                            @endforeach
                            <!-- Single product End -->      
                    </div>
                </div>
                <!-- Shop Wrapper End -->

                
            </div>
        </div>
        <!-- Shop End -->

    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $(".cart-btn").click(function (e) {
        e.preventDefault();
        console.log("working");
        var accessId = $(this).data("access-id");
        
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

	var url = "/add-to-cart/"+accessId;
       $.get(url,(data)=>{
		console.log(data);
	   })
    });
});
</script>

@endsection