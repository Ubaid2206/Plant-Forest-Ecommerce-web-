@extends("Layouts.layout")
@section("title")
Home
@endsection
@include('sweetalert::alert')





@section("content")

<main>
        <!-- Slider Start -->
        <div class="slider-section slider-active">
            <div class="swiper">
                <div class="swiper-wrapper">
                    <!-- Slider Item Start -->
                    <div class="slider-item home-1-slider-style-1 swiper-slide d-md-flex align-items-center">
                        <!-- Slider Image Start -->
                        <div class="home-1-slider-style-1__image">
                            <img src="assets/images/slider/slider-1.png" alt="slider" width="740" height="744" />
                        </div>
                        <!-- Slider Image End -->

                        <div class="container-fluid custom-container">
                            <!-- Slider Content Start -->
                            <div class="home-1-slider-content-style-1">
                                <h4 class="home-1-slider-content-style-1__sub-title">
                                    Design your home with passion
                                </h4>
                                <h2 class="home-1-slider-content-style-1__title">
                                    House Plant & Office Plant
                                </h2>

                                <ul class="home-1-slider-content-style-1__btns">
                                    <li class="button-01">
                                        <a class="home-1-slider-content-style-1__btn" href="shop-fullwidth.html">
                                            Shop now
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <!-- Slider Content End -->
                        </div>
                    </div>
                    <!-- Slider Item End -->

                    <!-- Slider Item Start -->
                    <div class="slider-item home-1-slider-style-1 swiper-slide d-md-flex align-items-center" style="
                                background-image: url(assets/images/slider/slider-bg-1.jpg);
                            ">
                        <div class="container-fluid custom-container">
                            <!-- Slider Content Start -->
                            <div class="home-1-slider-content-style-1">
                                <h4 class="home-1-slider-content-style-1__sub-title">
                                    Design your home with passion
                                </h4>
                                <h2 class="home-1-slider-content-style-1__title">
                                    Make your home green
                                </h2>

                                <ul class="home-1-slider-content-style-1__btns">
                                    <li class="button-01">
                                        <a class="home-1-slider-content-style-1__btn" href="shop-fullwidth.html">
                                            Shop now
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <!-- Slider Content End -->
                        </div>
                    </div>
                    <!-- Slider Item End -->

                    <!-- Slider Item Start -->
                    <div class="slider-item home-1-slider-style-2 swiper-slide d-md-flex align-items-center">
                        <!-- Slider Image Start -->
                        <div class="home-1-slider-style-1__image">
                            <img src="assets/images/slider/slider-2.jpg" alt="slider" width="818" height="818" />
                        </div>
                        <!-- Slider Image End -->

                        <div class="container-fluid custom-container">
                            <!-- Slider Content Start -->
                            <div class="home-1-slider-content-style-1">
                                <h4 class="home-1-slider-content-style-1__sub-title">
                                    Design your home with passion
                                </h4>
                                <h2 class="home-1-slider-content-style-1__title">
                                    Make your home green
                                </h2>

                                <ul class="home-1-slider-content-style-1__btns">
                                    <li class="button-01">
                                        <a class="home-1-slider-content-style-1__btn" href="shop-fullwidth.html">
                                            Shop now
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <!-- Slider Content End -->
                        </div>
                    </div>
                    <!-- Slider Item End -->
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
        <!-- Slider End -->

        <!-- Banner Start -->
        <div class="banner-section section-padding-1">
            <div class="container-fluid custom-container">
                <div class="row gy-4 g-xxl-5">
                    <div class="col-md-6">
                        <!-- Single Banner Start -->
                        <div class="single-banner js-scroll ShortFadeInUp">
                            <a class="single-banner__link" href="shop-fullwidth.html">
                                <div class="single-banner__image">
                                    <img src="assets/images/banner/banner-1.jpg" alt="banner" width="699" height="402" loading="lazy" />
                                </div>
                                <div class="single-banner__content">
                                    <h4 class="single-banner__title">
                                        Plant for office
                                    </h4>
                                    <p class="single-banner__sale">
                                        Sale 40%
                                    </p>
                                    <span class="single-banner__btn">
                                            Shop now
                                        </span>
                                </div>
                            </a>
                        </div>
                        <!-- Single Banner End -->
                    </div>
                    <div class="col-md-6">
                        <!-- Single Banner Start -->
                        <div class="single-banner js-scroll ShortFadeInUp">
                            <a class="single-banner__link" href="shop-fullwidth.html">
                                <div class="single-banner__image">
                                    <img src="assets/images/banner/banner-2.jpg" alt="banner" width="699" height="402" loading="lazy" />
                                </div>
                                <div class="single-banner__content">
                                    <h4 class="single-banner__title">
                                        Rose for home
                                    </h4>
                                    <p class="single-banner__sale">
                                        Sale 40%
                                    </p>
                                    <span class="single-banner__btn">
                                            Shop now
                                        </span>
                                </div>
                            </a>
                        </div>
                        <!-- Single Banner End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Banner End -->

        <!-- New Arrival Start -->
        <div class="product-section section-padding-1">
            <div class="container-fluid custom-container">
                <!-- Section Title Start -->
                <div class="section-title text-center js-scroll ShortFadeInUp">
                    <h3 class="section-title__title">New Arrival</h3>
                </div>
                <!-- Section Title End -->


                <!-- Product Wrapper Start -->
                <div class="product-wrapper">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="all">
                            <div class="row">
                                <center><h1>Featured Products</h1></center>
                                
                                        @foreach($Plant as $p)
                                    @if($p->PlantFeatured == "Non-Featured")
                                    <!-- Single product Start -->
                                    

                                    @else
                                    <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="single-product js-scroll ShortFadeInUp scrolled">
                                        <div class="single-product__thumbnail">
                                            <div class="single-product__thumbnail--meta-3">
                                                <a href="#" data-bs-tooltip="tooltip" data-bs-placement="top" data-bs-title="Add to wishlist" data-bs-custom-class="p-meta-tooltip" aria-label="wishlist">
                                                    <i
                                                            class="lastudioicon-heart-2"
                                                        ></i>
                                                </a>
                                            </div>
                                            <div class="single-product__thumbnail--holder">
                                                <a href="">
                                                    <img src="{{ asset('upload/' . $p->PlantImage) }}" alt="Product" width="100%" height="370" loading="lazy" loading="lazy" />
                                                    <img class="product-hover" src="{{ asset('upload/' . $p->PlantImage) }}"  alt="Product" width="344" height="370" loading="lazy" loading="lazy" />
                                                </a>
                                            </div>
                                            <div class="single-product__thumbnail--meta-2">
                                                <a href="/shop"  class="cart-btn" data-plant-id="{{$p->id}}"  onclick="confirmation(event)" data-bs-tooltip="tooltip" data-bs-placement="top" data-bs-title="Go to shop" data-bs-custom-class="p-meta-tooltip" aria-label="cart">
                                                    Shop
                                                </a>

                                            </div>
                                        </div>
                                        <div class="single-product__info">
                                            <div class="single-product__info--tags">
                                                <a href="#">{{$p->PlantName}}</a>
                                            </div>
                                            <h3 class="single-product__info--title">
                                                <a href="">
                                                    {{$p->PlantDescription}}
                                                </a>
                                            </h3>
                                            <div class="single-product__info--price">
                                                <ins>{{$p->PlantPrice}}</ins>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                    
                                @endif

                                    @endforeach
                                    <!-- Single product End -->

                </div>
                <!-- Product Wrapper End -->
                                <!-- Product Wrapper Start -->
                <div class="product-wrapper">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="all">
                            <div class="row">
                                <center><h1>Featured Accesories</h1></center>
                                
                                        @foreach($AccItem as $ai)
                                    @if($ai->acessories_featured == "Non-Featured")
                                    <!-- Single product Start -->
                                    

                                    @else
                                    <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="single-product js-scroll ShortFadeInUp scrolled">
                                        <div class="single-product__thumbnail">
                                            <div class="single-product__thumbnail--meta-3">
                                                <a href="#" data-bs-tooltip="tooltip"  data-bs-placement="top" data-bs-title="Add to wishlist" data-bs-custom-class="p-meta-tooltip" aria-label="wishlist">
                                                    <i class="lastudioicon-heart-2" ></i>
                                                </a>
                                            </div>
                                            <div class="single-product__thumbnail--holder">
                                                <a href="">
                                                    <img src="{{ asset('upload/' . $ai->acessories_img) }}" alt="Product" width="100%" height="370" loading="lazy" loading="lazy" />
                                                    <img class="product-hover" src="{{ asset('upload/' . $ai->acessories_img) }}"  alt="Product" width="344" height="370" loading="lazy" loading="lazy" />
                                                </a>
                                            </div>
                                            <div class="single-product__thumbnail--meta-2">
                                                <a href="/accessshop"  class="cart-btn" data-access-id="{{$ai->id}}" data-bs-tooltip="tooltip" data-bs-placement="top" data-bs-title="Go to shop" data-bs-custom-class="p-meta-tooltip" aria-label="cart">
                                                    Shop
                                                </a>

                                               
                                            </div>
                                        </div>
                                        <div class="single-product__info">
                                            <div class="single-product__info--tags">
                                                <a href="#">{{$ai->acessories_name}}</a>
                                            </div>
                                            <h3 class="single-product__info--title">
                                                <a href="">
                                                    {{$ai->acessories_description}}
                                                </a>
                                            </h3>
                                            <div class="single-product__info--price">
                                                <ins>{{$ai->acessories_price}}</ins>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                    
                                @endif

                                    @endforeach
                                    <!-- Single product End -->

                </div>
                <!-- Product Wrapper End -->
            </div>
        </div>
        <!-- New Arrival End -->

        <!-- Trending Start -->
        <div class="trending-section section-padding-1 overflow-hidden">
            <div class="container-fluid custom-container">
                <!-- Section Title Start -->
                <div class="section-title text-center js-scroll ShortFadeInUp">
                    <h3 class="section-title__title">Hand pick by staff</h3>
                </div>
                <!-- Section Title End -->

                <!-- Trending Active Start -->
                <div class="trending-active">
                    <div class="swiper">
                        <div class="swiper-wrapper">
                            <!-- Trending Item Start -->
                            <div class="trending-item swiper-slide js-scroll ShortFadeInUp">
                                <a class="trending-item__link" href="shop-fullwidth.html">
                                    <div class="trending-item__image">
                                        <img src="assets/images/trending/trending-1.jpg" alt="Trending" width="708" height="553" loading="lazy" />
                                    </div>
                                    <div class="trending-item__content">
                                        <p class="trending-item__title">
                                            Outdoor Plants
                                        </p>
                                    </div>
                                </a>
                            </div>
                            <!-- Trending Item End -->

                            <!-- Trending Item Start -->
                            <div class="trending-item swiper-slide js-scroll ShortFadeInUp">
                                <a class="trending-item__link" href="shop-fullwidth.html">
                                    <div class="trending-item__image">
                                        <img src="assets/images/trending/trending-2.jpg" alt="Trending" width="708" height="553" loading="lazy" />
                                    </div>
                                    <div class="trending-item__content">
                                        <p class="trending-item__title">
                                            Office Plants
                                        </p>
                                    </div>
                                </a>
                            </div>
                            <!-- Trending Item End -->

                            <!-- Trending Item Start -->
                            <div class="trending-item swiper-slide js-scroll ShortFadeInUp">
                                <a class="trending-item__link" href="shop-fullwidth.html">
                                    <div class="trending-item__image">
                                        <img src="assets/images/trending/trending-3.jpg" alt="Trending" width="708" height="553" loading="lazy" />
                                    </div>
                                    <div class="trending-item__content">
                                        <p class="trending-item__title">
                                            Low water
                                        </p>
                                    </div>
                                </a>
                            </div>
                            <!-- Trending Item End -->

                            <!-- Trending Item Start -->
                            <div class="trending-item swiper-slide js-scroll ShortFadeInUp">
                                <a class="trending-item__link" href="shop-fullwidth.html">
                                    <div class="trending-item__image">
                                        <img src="assets/images/trending/trending-4.jpg" alt="Trending" width="708" height="553" loading="lazy" />
                                    </div>
                                    <div class="trending-item__content">
                                        <p class="trending-item__title">
                                            Home Plants
                                        </p>
                                    </div>
                                </a>
                            </div>
                            <!-- Trending Item End -->
                        </div>

                        <div class="swiper-button-prev">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12.624" height="30.79" viewBox="0 0 12.624 30.79">
                                <path d="m11.229 1.395-10 14 10 14" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
                            </svg>
                        </div>
                        <div class="swiper-button-next">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12.624" height="30.79" viewBox="0 0 12.624 30.79">
                                <path d="m1.395 1.395 10 14-10 14" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                <!-- Trending Active End -->
            </div>
        </div>
        <!-- Trending End -->

   


        <!-- About Start -->
        <div class="about-section section-padding">
            <div class="container-fluid about-container">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-5">
                        <!-- About Content Start -->
                        <div class="about-content js-scroll ShortFadeInUp">
                            <h4 class="about-content__sub-title">
                                Little about us
                            </h4>
                            <h2 class="about-content__title">
                                Designed to Fit your Home
                            </h2>
                            <div class="about-content__description">
                                <p>
                                    Introducing a botanical masterpiece, meticulously designed to embrace your home with the vibrant touch of nature. 
                                    Our creations seamlessly integrate lush greenery, bringing the outdoors in and infusing life into your living spaces
                                    . Let your home breathe with the beauty of carefully curated plants, harmonizing tranquility and design. Elevate your
                                     environment to a new level of serenity, where each leaf and petal finds its place, and your home becomes a sanctuary of natural elegance.
                                </p>
                            </div>
                            <a class="about-content__btn" href="about.html">
                                Learn more
                            </a>
                        </div>
                        <!-- About Content End -->
                    </div>
                    <div class="col-lg-7">
                        <!-- About Image Start -->
                        <div class="about-image js-scroll ShortFadeInUp">
                            <img src="assets/images/about-bg-2.jpg" alt="About Image" width="1053" height="730" loading="lazy" />
                        </div>
                        <!-- About Image End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->

      

     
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
       $.get(url,(data)=>{
		console.log(data);
	   })
    });
    $(".cart-btn").click(function (e) {
        e.preventDefault();
        console.log("working");
        var accessoryid = $(this).data("access-id");
        
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

	var url = "/add-to-cart/"+accessoryid;
       $.get(url,(data)=>{
		console.log(data);
	   })
    });
});

function confirmation(ev){
        ev.preventDefault();

        var urlToRedirect=ev.currentTarget.getAttribute('href');
        console.log(urlToRedirect)

        swal({
            title: "Product Add To Cart", 
            text:"You Item successfully add in cart",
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
    
  

//     var url = "/GetCategory";
//     $.get(url,(data)=>{
//         var categories = JSON.parse(data);
        
//         var lis = ``;
//         for (const category of categories) {
//             lis += `
//             <li role="presentation">
//                             <button data-bs-toggle="tab" data-bs-target="#offices" role="tab" aria-controls="offices">
//                                 ${category.category}
//                             </button>
//                         </li>
//             `;
//         }
//         $("#categoryoptoins").html(lis);



//     })
   
// </script>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>


</script>

@endsection