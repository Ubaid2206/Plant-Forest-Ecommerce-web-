<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\LayoutController;
use App\Http\Controllers\FeedBackController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\AccessoryController;
use App\Http\Controllers\AddtoCartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactusController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserAccountController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get("/layout",[LayoutController::class,"layoutfun"]);
// Route::get("/",[IndexController::class,"indexfun"]);
Route::get("/about",[AboutController::class,"aboutfun"]);
Route::get("/contactus",[ContactusController::class,"contactusfun"]);
Route::get("/Feedback",[FeedBackController::class,"feedbackfun"]);
Route::get("/shop",[ShopController::class,"shopfun"]);
Route::get("/accessshop",[AccessoryController::class,"accessshopfun"]);
Route::get("/cart",[CartController::class,"cartfun"]);
Route::get("/checkout",[CheckoutController::class,"checkout"]);
Route::get("/wishlist",[WishlistController::class,"wishlistfun"]);
Route::get("/Dash-layout",[DashLayoutController::class,"dashlayoutfun"]);
Route::get("/Dashboard",[indexController::class,"homefun"])->middleware('isadmin');
Route::get("/Dashboard-PlantsForm",[PlantController::class,"addplantfun"])->middleware('isadmin');
Route::get("/Dashboard-AccessoryForm",[AccessoryController::class,"AddAcc"])->middleware('isadmin');
Route::get("/Dashboard-CategoryForm",[CategoryController::class,"addcategory"])->middleware('isadmin');
Route::get("/Dashboard-Products-Details",[PlantController::class,"PlantsFetch"])->middleware('isadmin');
Route::get("/Dashboard-Contact-Details",[ContactusController::class,"ContactFetch"])->middleware('isadmin');
Route::get("/Dashboard-Feedback-Details",[FeedBackController::class,"FeedbackFetch"])->middleware('isadmin');
Route::get("/Dashboard-Accessory-Details",[AccessoryController::class,"AccessFetch"])->middleware('isadmin');
Route::get("/Dashboard-Review-Details",[ReviewController::class,"dashboardreviews"])->middleware('isadmin');
Route::get('/pdelete/{record}',[PlantController::class,'PlantsDelete']);
Route::get('/cdelete/{record}',[ContactusController::class,'ContactDelete']);
Route::get('/fdelete/{record}',[FeedBackController::class,'FeedbackDelete']);
Route::get('/adelete/{record}',[AccessoryController::class,'AccessDelete']);
Route::get('/udelete/{record}',[UserAccountController::class,'ProfileDelete']);
Route::get('/Plantedit/{id}',[PlantController::class,"PlantEditGet"]);
Route::get('/Accessoriesedit/{id}',[AccessoryController::class,"AccessEditGet"]);
Route::get("/user-account/{record}",[UserAccountController::class,"UserProfileEditGet"]);

//Insert Post
Route::POST("/plantsadd",[PlantController::class,"insertfun"]);
Route::POST('/AddContact',[ContactusController::class,'contactusinsertfunc']);
Route::POST('/AddFeedback',[FeedBackController::class,"feedbackinsertfunc"]);
Route::POST("/AddAccess",[AccessoryController::class,"AddItemData"]);
Route::POST("/AddCategory",[CategoryController::class,"insertcategory"]);
// Update Post
Route::POST('/Plantedit/{id}',[PlantController::class,"PlantEditPost"]);
Route::POST('/AccessoriesUpdatePost/{id}',[AccessoryController::class,"AccessEditPost"]);
Route::POST("/UpdateProfile/{record}",[UserAccountController::class,"UserProfileEditPost"]);


// ADD to cart functionality route

Route::get('/add-to-cart/{plantId}',[AddtoCartController::class,'addtocart']);
Route::get('/ShowCartItems',[AddtoCartController::class,'ShowCartItems']);
Route::get('/updateqty/{plantId}/{qty}',[AddtoCartController::class,'updatesession']);
Route::get('/CartItemRemove/{plantId}',[AddtoCartController::class,'deletefromsession']);


Route::get('/add-to-cart/{accessId}',[AddtoCartController::class,'addtocart']);
Route::get('/ShowCartItems',[AddtoCartController::class,'ShowCartItems']);
Route::get('/updateqty/{accessId}/{qty}',[AddtoCartController::class,'updatesession']);
Route::get('/CartItemRemove/{accessId}',[AddtoCartController::class,'deletefromsession']);

// Add to wish list functionality route
Route::get('/add-to-wish-list/{plantId}',[WishlistController::class,'addtowish']);
Route::get('/WishListItemRemove/{plantId}',[WishlistController::class,'wishlistdeletefromsession']);

// add to order functionality route
Route::POST("/Orderaddroute",[CheckoutController::class,"addToOrder"]);
Route::get("/statusupdate/{status}/{id}",[CheckoutController::class,"statusupdate"]);



//Search
Route::get("/getdata/{input}",[PlantController::class,"search"]);
Route::get("/getdata",[PlantController::class,"GetAllPlants"]);
Route::get("/getdatacontact/{input}",[ContactusController::class,"searchContact"]);
Route::get("/getdatacontact",[ContactusController::class,"searchContactall"]);
Route::get("/getdataproducts/{input}",[ShopController::class,"shopsearch"]);


//Category routes

Route::get("/GetCategory",[CategoryController::class,"GetCategory"]);
Route::post("/GetCategoryWiseData",[CategoryController::class,"GetCategoryWiseData"]);

// Review routes
Route::get("/Review/{id}",[ReviewController::class,"reviewview"]);
Route::POST("/AddReview/{id}",[ReviewController::class,"reviewinsert"]);


//Get all data

Route::get("/getalldata",[PlantController::class,"getalldata"]);


Auth::routes();
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

