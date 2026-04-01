<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/whatsapp-order', 'CommonController@store')->name('order')->middleware('auth'); 

Route::get('/loginAs', 'Auth\LoginController@LoginAs')->name('login.as.user');

Route::get('/loginAsGuest', 'Auth\LoginController@loginAsGuest')->name('guest.login');

Route::get('/createGuestUser', 'Auth\RegisterController@LoginAs')->name('create.guest.user');


Auth::routes();
Route::get('make-order', 'CommonController@makeToOrder')->name('customer.make.order');
Route::post('make-order', 'CommonController@makeToOrderSave')->name('make.order.save');

// Social Logins
Route::get('/login/{provider}', 'Auth\LoginController@redirectToProvider')->name('social.login');
Route::get('/login/{provider}/callback', 'Auth\LoginController@handleProviderCallback')->name('social.callback');

Route::get('/savings/{plan}', 'Auth\LoginController@SavingsLogin')->name('savings.login');


// OTP
Route::any('/add-mobileno/{user_id}', 'OTPController@addMobile')->name('mobile.add');
Route::post('/save-mobileno', 'OTPController@saveMobile')->name('mobile.save');

// OTP
Route::any('/{type}/otp', 'OTPController@verifyOTP')->name('verify.otp');

// Carts
Route::get('/cart', 'CartController@cart')->name('cart');
Route::post('/add-cart', 'CartController@addCart')->name('cart.add');
Route::get('/cart/remove/{cart_id}', 'CartController@removeCart')->name('cart.remove');
Route::get('/cart/add/{cart_id}', 'CartController@plusOne')->name('cart.plusOne');
Route::get('/cart/minus/{cart_id}', 'CartController@minusOne')->name('cart.minusOne');

Route::get('/check-out', 'CartController@proceedCart')->name('cart.checkout');

// Role Redirect Routes
Route::get('/role', 'RoleController@redirectRoutes');
Route::get('/home', 'RoleController@redirectRoutes');

Route::get('/about-us', 'CommonController@aboutUs');
Route::get('/contact-us', 'CommonController@contactUs')->name('contact-us');
Route::post('/contact-us', 'CommonController@sendContact')->name('contact');
Route::get('/privacy-policy', 'CommonController@privacyPolicy')->name('privacy.policy');
Route::get('/refund-policy', 'CommonController@refundPolicy')->name('refund.policy');
Route::get('/terms-conditions', 'CommonController@termsConditions')->name('terms.conditions');
Route::get('/faq', 'CommonController@faq')->name('faq');
Route::post('/subscription/save', 'Admin\SubscriptionController@save')->name('subscription.save');
Route::get('/know-your-silver', 'CommonController@knowYourSilver')->name('know-your-silver');
Route::get('/osr-saving-scheme', 'CommonController@savingScheme')->name('osr-saving-scheme');
Route::get('/shipping-policy', 'CommonController@shippingPolicy')->name('shipping.policy');
Route::get('/product-info', 'CommonController@productInfo')->name('product.info');

// Admin + Super Admin + Executive Routes
Route::group([ 'prefix' => 'admin', 'middleware'=> ['auth' => 'Admin']], function () {

    Route::get('/dashboard', 'Admin\DashboardController@dashboard')->name('dashboard');
    
    // Users
    Route::group(['prefix' => 'user'], function () {
        Route::get('/create', 'Admin\UserController@addUser')->name('user.create');
        Route::post('/save', 'Admin\UserController@saveUser')->name('user.save');
        Route::get('/list', 'Admin\UserController@listUser')->name('user.list');
        Route::get('/edit/{user_id}', 'Admin\UserController@editUser')->name('user.edit');
        Route::post('/update', 'Admin\UserController@updateUser')->name('user.update');
    });

    // Category
    Route::group(['prefix' => 'category'], function () {
        Route::get('/list', 'Admin\CategoryController@list')->name('category.list');
        Route::post('/save', 'Admin\CategoryController@save')->name('category.save');
        Route::get('/edit/{id}', 'Admin\CategoryController@edit')->name('category.edit');
        Route::post('/update', 'Admin\CategoryController@update')->name('category.update');
    });

    // Sub Category
    Route::group(['prefix' => 'subcategory'], function () {
        Route::get('/list', 'Admin\SubcategoryController@list')->name('subcategory.list');
        Route::post('/save', 'Admin\SubcategoryController@save')->name('subcategory.save');
        Route::get('/edit/{id}', 'Admin\SubcategoryController@edit')->name('subcategory.edit');
        Route::post('/update', 'Admin\SubcategoryController@update')->name('subcategory.update');
    });
   
    // Banner
    Route::group(['prefix' => 'banner'], function () {
        Route::get('/list', 'Admin\BannerController@list')->name('banner.list');
        Route::post('/save', 'Admin\BannerController@save')->name('banner.save');
        Route::get('/edit/{id}', 'Admin\BannerController@edit')->name('banner.edit');
        Route::post('/update', 'Admin\BannerController@update')->name('banner.update');
    });
    
    // Type
    Route::group(['prefix' => 'type'], function () {
        Route::get('/list', 'Admin\TypeController@list')->name('type.list');
        Route::post('/save', 'Admin\TypeController@save')->name('type.save');
        Route::get('/edit/{id}', 'Admin\TypeController@edit')->name('type.edit');
        Route::post('/update', 'Admin\TypeController@update')->name('type.update');
    });

    // Products
    Route::group(['prefix' => 'product'], function () {

        Route::get('/list', 'Admin\ProductController@list')->name('product.list');
        Route::post('/save', 'Admin\ProductController@save')->name('product.save');
        Route::get('/edit/{id}/{tab}', 'Admin\ProductController@edit')->name('product.edit');
        Route::post('/update', 'Admin\ProductController@update')->name('product.update');
        
        // Price
        Route::group(['prefix' => 'price'], function () {
            Route::post('/update', 'Admin\ProductPriceController@update')->name('product.price.update');
            Route::get('/delete/{id}', 'Admin\ProductPriceController@delete')->name('product.price.delete');
        });
       
        // Specification
        Route::group(['prefix' => 'specification'], function () {
            Route::post('/update', 'Admin\ProductSpecificationController@update')->name('product.specification.update');
            Route::get('/delete/{id}', 'Admin\ProductSpecificationController@delete')->name('product.specification.delete');
        });
        
        // Feature
        Route::group(['prefix' => 'feature'], function () {
            Route::post('/update', 'Admin\ProductFeatureController@update')->name('product.feature.update');
            Route::get('/delete/{id}', 'Admin\ProductFeatureController@delete')->name('product.feature.delete');
        });
        
        // Image
        Route::group(['prefix' => 'image'], function () {
            Route::post('/update', 'Admin\ProductImageController@update')->name('product.image.update');
            Route::get('/delete/{id}', 'Admin\ProductImageController@delete')->name('product.image.delete');
        });
                  
    });
             
    // Shipping
    Route::group(['prefix' => 'shipping'], function () {
        Route::group(['prefix' => 'rate'], function () {
            Route::get('/list', 'Admin\ShippingRateController@list')->name('shipping.rate.list');
            Route::post('/save', 'Admin\ShippingRateController@save')->name('shipping.rate.save');
            Route::get('/edit/{id}', 'Admin\ShippingRateController@edit')->name('shipping.rate.edit');
            Route::post('/update', 'Admin\ShippingRateController@update')->name('shipping.rate.update');
        });
        Route::group(['prefix' => 'zone'], function () {
            Route::get('/list', 'Admin\ShippingZoneController@list')->name('shipping.zone.list');
            Route::post('/save', 'Admin\ShippingZoneController@save')->name('shipping.zone.save');
            Route::get('/edit/{id}', 'Admin\ShippingZoneController@edit')->name('shipping.zone.edit');
            Route::post('/update', 'Admin\ShippingZoneController@update')->name('shipping.zone.update');
        });
    });

     // Promo Code
     Route::group(['prefix' => 'promo-code'], function () {
        Route::get('/list', 'Admin\PromoCodeController@index')->name('promocode.list');
        Route::post('/save', 'Admin\PromoCodeController@store')->name('promocode.store');
        Route::get('/edit/{id}', 'Admin\PromoCodeController@edit')->name('promocode.edit');
        Route::post('/update/{id}', 'Admin\PromoCodeController@update')->name('promocode.update');        
    });

     // Order
    Route::group(['prefix' => 'order'], function () {
        Route::get('/list', 'Admin\OrderController@list')->name('order.list');
        Route::get('/detail/{id}/{type}', 'Admin\OrderController@details')->name('order.detail');
        Route::post('/update/{id}', 'Admin\OrderController@update')->name('order.update');
        Route::get('/invoice/{id}', 'Admin\OrderController@viewPdf')->name('order.invoice.pdf');
        Route::get('/sticker/{id}', 'Admin\OrderController@viewSticker')->name('order.sticker.pdf');
        Route::get('/detail/{id}/{type}', 'Admin\OrderController@details')->name('order.detail');

        // Customer orders
        Route::group(['prefix' => 'customer'], function () {
            Route::get('/', 'Admin\OrderController@customers')->name('order.customers');
            Route::get('/view/{id}', 'Admin\OrderController@customerOrderView')->name('order.customer.view');
        });

        
    });

    // Enquiries
    Route::group(['prefix' => 'enquiries'], function () {
        Route::get('/', 'Admin\EnquiryController@list')->name('enquiry.list');
        Route::get('/edit/{id}', 'Admin\EnquiryController@edit')->name('enquiry.edit');
        Route::post('/upadte', 'Admin\EnquiryController@update')->name('enquiry.update');
    });

    // Subscriptions
    Route::group(['prefix' => 'subscription'], function () {
        Route::get('/', 'Admin\SubscriptionController@list')->name('subscription.list');
        
    });

    // Settings
    Route::group(['prefix' => 'settings'], function () {
        Route::get('/edit', 'Admin\SettingsController@edit')->name('setting.edit');
        Route::post('/save', 'Admin\SettingsController@save')->name('setting.save');
        Route::post('/upadte', 'Admin\SettingsController@update')->name('setting.update');
         Route::get('MakeToOrder', 'Admin\SettingsController@MakeToOrder')->name('make.order');
    });

    // Reviews
    Route::group(['prefix' => 'review'], function () {
        Route::get('/list', 'Admin\ReviewController@list')->name('review.list');
        Route::get('/delete/{product_id}/{id}', 'Admin\ReviewController@delete')->name('review.delete');
        Route::get('/update/{product_id}/{id}/{status}', 'Admin\ReviewController@update')->name('review.update');
    });

    Route::group(['prefix' => 'savings'], function () {
        Route::get('/list', 'Admin\SettingsController@Savingslist')->name('savings.list');

        Route::get('/transaction/list/{user_id}', 'Admin\SettingsController@Transactionlist')->name('savings.transaction.list');

        Route::get('/update/{transaction_id}/{status}', 'Admin\SettingsController@Savingsupdate')->name('savings.update');
    });



});


// Customer Routes
Route::group([ 'prefix' => 'customer', 'middleware'=> ['auth' => 'Customer']], function () {
    Route::get('/profile', 'Customer\DashboardController@profile')->name('customer.profile');
    Route::post('/profile', 'Customer\DashboardController@profileUpdate')->name('customer.profile.update');
    Route::get('/orders', 'Customer\DashboardController@orders')->name('customer.orders');
    Route::get('/wishlist', 'Customer\DashboardController@wishlist')->name('customer.wishlist');
    Route::get('/orderdetails/{id}', 'Customer\DashboardController@orderdetails')->name('customer.orderdetails');
    Route::get('/downloads', 'Customer\DashboardController@downloads')->name('customer.downloads');
    Route::get('/my-address', 'Customer\DashboardController@address')->name('customer.address');
    Route::get('/my-address/remove/{id}', 'Customer\DashboardController@deleteAddress')->name('customer.address.remove');
    Route::get('/edit/{id}/{type}', 'Customer\DashboardController@editAddress')->name('customer.address.edit');
    Route::post('/my-address/update', 'Customer\DashboardController@updateAddress')->name('customer.address.update');

    // Wishlist
    Route::get('/wishlist/{product_id}/{type}', 'Customer\WishListController@add')->name('wishlist.add');
    
    // Carts
    Route::get('/checkout', 'CartController@proceedCart')->name('cart.order.checkout');
    Route::get('/place-order', 'CartController@placeOrder')->name('cart.order.place');
    Route::get('/select-address', 'CartController@selectAddress')->name('customer.address.select');
    Route::post('/add-address', 'CartController@addAddress')->name('customer.address.add');
    Route::post('/add-mobile', 'CartController@addMobile')->name('customer.mobile.add');
    Route::get('/address-fare-update/{id}', 'CartController@updateAdressAndFare')->name('cart.order.update.address-fare');
    Route::any('/summary/{id}', 'CartController@summary')->name('customer.cart.summary');
    Route::get('/razorpay/{id}', 'CartController@razorpaySummary')->name('customer.cart.razorpay.summary');

    Route::post('razorpay-payment', 'Customer\PaymentController@Razorpaypayment')->name('razorpay.payment.store');
    // Payment
    Route::get('/payment/{order_id}', 'Customer\PaymentController@store')->name('cart.payment');

    Route::post('online-payment', 'Customer\PaymentController@Onlinepayment')->name('online.payment.store');

    Route::get('/savings', 'Customer\SavingsController@savingsList')->name('savings.pay');

     Route::get('/view/savings', 'Customer\SavingsController@viewJoinedsavings')->name('savings.joined.view');

    Route::post('/join/savings', 'Customer\SavingsController@savingsJoin')->name('savings.join');

    Route::get('/get/savings/{transaction_id}', 'Customer\SavingsController@getJoinedsavings')->name('savings.joined.get');

    Route::post('/update/savings/payment', 'Customer\SavingsController@updateJoinedSavings')->name('savings.joined.update');

    Route::get('/savings/checkout', 'Customer\SavingsController@Savingscheckout')->name('savings.checkout');

     Route::get('/savings/Razorpay', 'Customer\SavingsController@savingsRazorpay')->name('savings.razorpay');

    Route::post('/savings/checkout/Online', 'Customer\SavingsController@SavingsPayOnline')->name('savings.pay.online');

    Route::post('/savings/checkout/Razorpay', 'Customer\SavingsController@SavingsRazorPaycheckout')->name('savings.pay.Razorpay');



});


// Review
Route::get('/review', 'ReviewController@review')->name('customer.review');

// Auth Free Routes

Route::get('/', 'HomeController@upgradationScreen')->name('upgrade');
Route::get('/welcome', 'HomeController@home')->name('home');

Route::get('/product/{menu}/{slug}/{sub_slug}', 'HomeController@products')->name('products');
Route::get('/product/{price_id}/{slug}', 'HomeController@product')->name('product.details');
Route::get('/search', 'HomeController@searchProducts')->name('product.search');

Route::get('/clear', function () {
    Artisan::call('view:clear');
    Artisan::call('config:cache');
    Artisan::call('storage:link');
    echo 'done';
});
Route::get('/storages', function () {
    Artisan::call('storage:link');
    echo 'done';
});

// Test Routes
Route::get('/test', 'TestController@test');
Route::get('generate-pdf','PDFController@generatePDF');

