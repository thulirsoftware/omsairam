<?php

namespace App\Http\Controllers;

use App\Author;
use App\Cart;
use App\Category;
use App\Subcategory;
use App\City;
use App\Maincategory;
use App\Mainservice;
use App\ProductReview;
use App\Product;
use App\ProductPrice;
use App\Publisher;
use App\ProductAuthor;
use App\User;
use App\Banner;
use App\Wishlist;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Auth;
use Session;
use Carbon\Carbon;
use Response;
use App\cfgGoldSilverPrice;
use DB;
use Illuminate\Support\Facades\Log;


class HomeController extends Controller
{
    public function home()
    {
        if(!Auth::user()){
            Session::put('session_id', Session::getId());
        }

        $banners = Banner::where('status', 'Active')->orderBy('display_order', 'asc')->get();
        $categories = Category::where('status', 'Active')->limit(4)->get();

        $ones = Product::where('category_id', '1')->where('show_in_home','Yes')->orderBy('updated_at')->limit(8)->get();
        $twos = Product::where('category_id', '2')->where('show_in_home','Yes')->orderBy('updated_at')->limit(8)->get(); 
        $threes = Product::where('category_id', '3')->where('show_in_home','Yes')->orderBy('updated_at')->limit(8)->get(); 
        $fours = Product::where('category_id', '4')->where('show_in_home','Yes')->orderBy('updated_at')->limit(8)->get(); 
        $fives = Product::where('category_id', '5')->where('show_in_home','Yes')->orderBy('updated_at')->limit(8)->get(); 

        $one_title = Category::where('id', '1')->value('category');
        $two_title = Category::where('id', '2')->value('category');
        $three_title = Category::where('id', '3')->value('category');
        $four_title = Category::where('id', '4')->value('category');
        $five_title = Category::where('id', '5')->value('category');
        
        $user_id = Auth::user() ? Auth::user()->id : 0;
        $wishlists = Wishlist::where('user_id', $user_id)->pluck('product_id')->toArray();

        return view('customer.front.home')->with([
            'banners' => $banners,
            'categories' => $categories,
            'ones' => $ones,
            'twos' => $twos,
            'threes' => $threes,
            'fours' => $fours,
            'fives' => $fives,
            'one_title' => $one_title,
            'two_title' => $two_title,
            'three_title' => $three_title,
            'four_title' => $four_title,
            'five_title' => $five_title,
            'wishlists' => $wishlists
        ]); 
    }

    public function upgradationScreen()
{
    // Optional: Product rating update logic (commented out)
    /*
    $products = Product::get();
    foreach ($products as $index => $product) {
        $update = Product::find($product->id);
        if ($index % 2 == 0) {
            $update->average_ratings = 4;
            $update->ratings_count = 4;
        } elseif ($index % 3 == 0) {
            $update->average_ratings = 4.5;
            $update->ratings_count = 5;
        } else {
            $update->average_ratings = 3.5;
            $update->ratings_count = 5;
        }
        $update->save();
    }
    */

    // Set session if not authenticated
    if (!Auth::user()) {
        Session::put('session_id', Session::getId());
    }

    $dt = Carbon::now();
    $todayDate = $dt->format('d/m/Y');
    $time = $dt->format("H");

    // Format fetch date with morning/evening label
    $today = ($time <= 12)
        ? $todayDate . " Morning " . $dt->format('H:i A')
        : $todayDate . " Evening " . $dt->format('H:i A');

    // Check if today's gold/silver rate is already stored
    $product_price = cfgGoldSilverPrice::where('fetch_date', $today)->count();

    if ($product_price < 1) {
        try {
            $client = new \GuzzleHttp\Client();
            $url = "http://thejewellersassociation.org/api/mjdtarates.php";
            $response = $client->get($url);
            $body = trim((string) $response->getBody(), '"');
            $json = json_decode(stripslashes($body));

            if ($json && isset($json->goldrate_22ct)) {

                cfgGoldSilverPrice::truncate(); // remove old data (optional)
                $new = new cfgGoldSilverPrice();
                $new->silver_price = $json->silverrate_1gm;
                $new->fetch_date = $today;
                $new->gold_price = $json->goldrate_22ct;
                $new->weight = 1;
                $new->save();
            }
        } catch (\Exception $e) {
            Log::error('Failed to fetch rates from MJDTA API', ['error' => $e->getMessage()]);
        }
    }

    // Load page data
    $banners = Banner::where('status', 'Active')->orderBy('display_order', 'asc')->get();
    $categories = Category::where('status', 'Active')->limit(4)->get();
    $products = Product::with('prices', 'category')
        ->where('show_in_home', 'Yes')
        ->take(13)
        ->get();

    $user_id = Auth::user() ? Auth::user()->id : 0;
    $wishlists = Wishlist::where('user_id', $user_id)->pluck('product_id')->toArray();
    $silver_price = cfgGoldSilverPrice::latest()->first();

    return view('customer.front.home')->with([
        'banners' => $banners,
        'categories' => $categories,
        'products' => $products,
        'wishlists' => $wishlists,
        'silver_price' => $silver_price
    ]);
}


    public function getRate()
    {
        $silver_price =  cfgGoldSilverPrice::orderby('id','desc')->first();
         return Response::json($silver_price);
    }

    public function products($menu, $slug = 'all', $sub_slug="all")
    {
        $category = Category::where('slug',$slug)->where('status', 'Active')->first();

        $p = Product::with('prices','category');
        $dt = Carbon::now();
        $today =  $dt->toDateString();
        $today =  date('d/m/Y');
        $silver_price = cfgGoldSilverPrice::orderby('id','desc')->first();
        $menus = Category::where('status', 'Active')->get();
        $products = $p->where('category_id',$category->id)->where('status', 'Active')->get();
        if($slug == 'all'){
            $banner = '/images/shop/banner.jpg';
            $title = 'Categories';
        }else{
            $c = Category::where('slug', $slug)->first();
            $banner = $c->HomeImageUrl;
            $title = $c->category;
        }

        $user_id = Auth::user() ? Auth::user()->id : 0;
        $wishlists = WishList::where('user_id', $user_id)->pluck('product_id')->toArray();
        return view('customer.front.products')->with([
            'menus' => $menus,
            'products' => $products,
            'menu' => $menu,
            'slug' => $slug,
            'sub_slug' => $sub_slug,
            'banner' => $banner,
            'title' => $title,
            'wishlists' => $wishlists,
            'silver_price' => $silver_price
        ]); 
    }

    public function searchProducts(Request $request)
    {
        $search = $request->search;
        $query = Product::with('prices','category');
        $dt = Carbon::now();
        $today =  $dt->toDateString();
        $today =  date('d/m/Y');
        $silver_price =  cfgGoldSilverPrice::orderby('id','desc')->first();

        if($search != ''){
            $query->where('name', 'like', '%'.$search.'%');
        }
        $products = $query->where('status', 'Active')->paginate(20);

        $user_id = Auth::user() ? Auth::user()->id : 0;
        $wishlists = WishList::where('user_id', $user_id)->pluck('product_id')->toArray();

        return view('customer.front.search')->with([
            'products' => $products,
            'search' => $search,
            'wishlists' => $wishlists,
            'silver_price' => $silver_price
        ]); 
    }

    public function product($price_id, $slug)
    {
        if(!Auth::user()){
            Session::put('session_id', Session::getId());
        }
        
        $selected_price = ProductPrice::where('product_id', $price_id)->first();
        $dt = Carbon::now();
        $today =  $dt->toDateString();
        $today =  date('d/m/Y');
        $silver_price =  cfgGoldSilverPrice::orderby('id','desc')->first();
        $product = Product::where('slug', $slug)->with(
            'category',
            'features',
            'specifications',
            'images'
            )->first();
         if($product!=null)
         {
              $query = Cart::where('product_id', $product->id);

                $related_products = Product::with('prices')->where('id', '!=', $product->id)->where('subcategory_id', $product->subcategory_id)->with('category')->limit(4)->get();
        
                if(Auth::user()){
                    $user_id = Auth::user()->id;
                    $query->where('user_id', $user_id);
                }else{
                    $session_id = Session::getId();
                    $query->where('session_id', $session_id);
                }
                // carts
                
                $user_id = Auth::user() ? Auth::user()->id : 0;
                $wishlists = WishList::where('user_id', $user_id)->pluck('product_id')->toArray();
        
                return view('customer.front.product-detail')->with([
                    'product' => $product,           
                    'reviews' => $this->reviews($product->id),
                    'selected_price' => $selected_price,
                    'silver_price' => $silver_price,
                    'cart' => $query->first(),
                    'products' => $related_products,
                    'wishlists' => $wishlists
                ]);
         }
         else
         {
             return redirect()->back();
         }

        // carts
       
    }

    public function reviews($id)
    {
        return ProductReview::where('product_id', $id)
                ->orderBy('id', 'desc')
                ->where('status', 'Active')
                ->get();
    }

}
