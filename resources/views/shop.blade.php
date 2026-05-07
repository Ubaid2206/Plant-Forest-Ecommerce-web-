@extends("Layouts.layout")
@section("title")
Shop
@endsection


@section("content")

<main>
    

        <!-- Breadcrumb Start -->
        <div class="breadcrumb-section">
            <div class="container-fluid custom-container">
                <div class="breadcrumb-wrapper text-center">
                    <h2 class="breadcrumb-wrapper__title">
                        Shop
                    </h2>
                    <ul class="breadcrumb-wrapper__items justify-content-center">
                        <li><a href="">Home</a></li>
                        <li><span>Shop</span></li>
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
                    <div class="mb-3">
                            <input type="text" class="form-control" id="search" placeholder="Search Your Product">
                    </div>

  <!-- Product Tab Menu Start -->
  <div class="product-tab-menu js-scroll ShortFadeInUp">
    <ul class="nav justify-content-center" role="tablist" id="categoryoptoins">
     {{-- dynamic category --}}
    </ul>
</div>
<!-- Product Tab Menu End -->


                        <!-- Single product Start -->
                    <div class="row" id="body">
                        @foreach($Plant as $p)
                        <div class="col-lg-3 col-md-6 col-sm-12">
                            <div class="single-product js-scroll ShortFadeInUp">    
                                    <div class="single-product__thumbnail">
                                        <div class="single-product__thumbnail--meta-3">
                                        <a href="javascript:void()" class="wish-btn" data-plant-id="{{$p->id}}" onclick="Wishlist(event)" data-bs-tooltip="tooltip" data-bs-placement="top" data-bs-title="Add to wishlist" data-bs-custom-class="p-meta-tooltip" aria-label="wishlist"><i
                                                        class="lastudioicon-heart-2"
                                                    ></i></a>
                                        </div>
                                        <div class="single-product__thumbnail--badge onsale">
                                            Sale
                                        </div>
                                        <div class="single-product__thumbnail--holder">

                                                <img src="{{ asset('upload/' . $p->PlantImage) }}" alt=" Image"width="100%" height="370">
                                        </div>
                                        <div class="single-product__thumbnail--meta-2">
                                            <a href="javascript:void()" class="cart-btn" onclick="confirmation(event)" data-plant-id="{{$p->id}}" data-bs-tooltip="tooltip" data-bs-placement="top" data-bs-title="Add to cart" data-bs-custom-class="p-meta-tooltip" aria-label="cart"><i
                                                        class="lastudioicon-shopping-cart-3"
                                                    ></i></a>
                                            
                                        </div>
                                    </div>
                                    
                                    <div class="single-product__info text-center">
                                        <div class="single-product__info--tags">
                                            <a href="#">{{$p->PlantName}}</a>
                                        </div>
                                        <h3 class="single-product__info--title">
                                            <a href="#">
                                            {{$p->PlantDescription}}
                                            </a>
                                        </h3>
                                        <div class="single-product__info--price">
                                            <ins>{{$p->PlantPrice}}</ins>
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

        <!-- Newsletter Start -->
        <div class="newsletter-section">
            <div class="newsletter-left" style="
                        background-image: url(assets/images/newsletter-bg-1.jpg);
                    ">
                <div class="newsletter-social">
                    <h4 class="newsletter-social__label">Follow us on</h4>
                    <ul class="newsletter-social__list">
                        <li>
                            <a href="#" aria-label="facebook"><i class="lastudioicon-b-facebook"></i></a>
                        </li>
                        <li>
                            <a href="#" aria-label="twitter"><i class="lastudioicon-b-twitter"></i></a>
                        </li>
                        <li>
                            <a href="#" aria-label="instagram"><i class="lastudioicon-b-instagram"></i></a>
                        </li>
                        <li>
                            <a href="#" aria-label="vimeo"><i class="lastudioicon-b-vimeo"></i></a>
                        </li>
                        <li>
                            <a href="#" aria-label="envato"><i class="lastudioicon-envato"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="newsletter-right" style="
                        background-image: url(assets/images/newsletter-bg-2.jpg);
                    ">
                <!-- Newsletter Wrapper Start -->
                <div class="newsletter-wrapper text-center">
                    <h4 class="newsletter-wrapper__title-2">
                        10% off when you sign up
                    </h4>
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
		$(".cartcount").html(data)
	   })
    });
    $(".wish-btn").click(function (e) {
                e.preventDefault();
                console.log("working");
                var plantId = $(this).data("plant-id");
                
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
        
                var url = "/add-to-wish-list/"+plantId;
                $.get(url, function (data) {
                    $(".whishlistcount").html(data);
                });
            });
        });

// Search Products
$(document).ready(function () {
    $('#search').keyup(function(){

var search = $("#search").val();
var url = "/getdataproducts/"+search;
if(search != "")
{



$.get(url,(data)=>{

    const Plants = JSON.parse(data);

    var body = ``;


   if(Plants.length<=0)
   {
    return $("#body").html("no data found");
   }


 

    for(let item of Plants )
    {

        body += `
                         <div class="col-lg-3 col-md-6 col-sm-12">
                            <div class="single-product">    
                                    <div class="single-product__thumbnail">
                                        <div class="single-product__thumbnail--meta-3">
                                        <a href="javascript:void()" class="wish-btn" data-plant-id="${item.id}" data-bs-tooltip="tooltip" data-bs-placement="top" data-bs-title="Add to wishlist" data-bs-custom-class="p-meta-tooltip" aria-label="wishlist"><i
                                                        class="lastudioicon-heart-2"
                                                    ></i></a>
                                        </div>
                                        <div class="single-product__thumbnail--badge onsale">
                                            Sale
                                        </div>
                                        <div class="single-product__thumbnail--holder">
                                                <img src="upload/${item.PlantImage}" alt=" Image" width="300px" height="200px">
                                        </div>
                                        <div class="single-product__thumbnail--meta-2">
                                            <a href="javascript:void()" class="cart-btn" data-plant-id="${item.id}" data-bs-tooltip="tooltip" data-bs-placement="top" data-bs-title="Add to cart" data-bs-custom-class="p-meta-tooltip" aria-label="cart"><i
                                                        class="lastudioicon-shopping-cart-3"
                                                    ></i></a>
                                            <button data-bs-tooltip="tooltip" data-bs-placement="top" data-bs-title="Quickview" data-bs-custom-class="p-meta-tooltip" data-bs-toggle="modal" data-bs-target="#quickView" aria-label="zoom-in">
                                                <i
                                                        class="lastudioicon-search-zoom-in"
                                                    ></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="single-product__info text-center">
                                        <div class="single-product__info--tags">
                                            <a href="#">${item.PlantName}</a>
                                        </div>
                                        <h3 class="single-product__info--title">
                                            <a href="#">
                                            ${item.PlantDescription}
                                            </a>
                                        </h3>
                                        <div class="single-product__info--price">
                                            <ins>${item.PlantPrice}</ins>
                                        </div>
                                    </div>
                                </div>
                                </div>
        `;
       
    }

    
    $("#body").html(body);

})
}
else{
    url = "/getalldata";
    $.get(url,(data)=>{

const Plants = JSON.parse(data);

var body = ``;


if(Plants.length<=0)
{
return $("#body").html("<p class='text-danger'>no data found</p>");
}




for(let item of Plants )
{

    body += `
                     <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="single-product">    
                                <div class="single-product__thumbnail">
                                    <div class="single-product__thumbnail--meta-3">
                                    <a href="javascript:void()" class="wish-btn" data-plant-id="${item.id}" data-bs-tooltip="tooltip" data-bs-placement="top" data-bs-title="Add to wishlist" data-bs-custom-class="p-meta-tooltip" aria-label="wishlist"><i
                                                    class="lastudioicon-heart-2"
                                                ></i></a>
                                    </div>
                                    <div class="single-product__thumbnail--badge onsale">
                                        Sale
                                    </div>
                                    <div class="single-product__thumbnail--holder">
                                            <img src="upload/${item.PlantImage}" alt=" Image" width="300px" height="200px">
                                    </div>
                                    <div class="single-product__thumbnail--meta-2">
                                        <a href="javascript:void()" class="cart-btn" data-plant-id="${item.id}" data-bs-tooltip="tooltip" data-bs-placement="top" data-bs-title="Add to cart" data-bs-custom-class="p-meta-tooltip" aria-label="cart"><i
                                                    class="lastudioicon-shopping-cart-3"
                                                ></i></a>
                                        <button data-bs-tooltip="tooltip" data-bs-placement="top" data-bs-title="Quickview" data-bs-custom-class="p-meta-tooltip" data-bs-toggle="modal" data-bs-target="#quickView" aria-label="zoom-in">
                                            <i
                                                    class="lastudioicon-search-zoom-in"
                                                ></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="single-product__info text-center">
                                    <div class="single-product__info--tags">
                                        <a href="#">${item.PlantName}</a>
                                    </div>
                                    <h3 class="single-product__info--title">
                                        <a href="#">
                                        ${item.PlantDescription}
                                        </a>
                                    </h3>
                                    <div class="single-product__info--price">
                                        <ins>${item.PlantPrice}</ins>
                                    </div>
                                </div>
                            </div>
                            </div>
    `;
   
}


$("#body").html(body);

})
    
}
})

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

    function Wishlist(ev){
        ev.preventDefault();

        var urlToRedirect=ev.currentTarget.getAttribute('href');
        console.log(urlToRedirect)

        swal({
            title: "Product Add To WishList", 
            text:"You Item successfully add in WishList",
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


    var url = "/GetCategory";
    $.get(url,(data)=>{
        var categories = JSON.parse(data);
        
        var lis = ``;
        for (const category of categories) {
            lis += `
            <li role="presentation">
                <form method="Post" action="/GetCategoryWiseData">
                    @csrf
                            <input type="hidden" name="id" value="${category.id}" />
                            <button type="submit" class="btn btn-success" >
                                ${category.category}
                            </button>
                            </form>
                        </li>
            `;
        }
        $("#categoryoptoins").html(lis);



    })


    function filterProduct(input)
    {
        
            


    }
    

   
</script>




@endsection