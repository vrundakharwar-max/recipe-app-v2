<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ChefController;
use App\Http\Controllers\Admin\CategoryController;

use App\Http\Controllers\Admin\RecipeManagementController;

use App\Http\Controllers\Chef\RecipeController;
use App\Http\Controllers\Chef\ChefDashboardController;

use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\User\SubscriptionController;

use App\Http\Controllers\Admin\SubscriptionPlanController;
use App\Http\Controllers\Admin\PaymentController;

use App\Http\Controllers\User\RatingController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\CookingVideoController;
use App\Http\Controllers\Chef\CookingVideoController as ChefCookingVideoController;
use App\Http\Controllers\Admin\CookingVideoController as AdminCookingVideoController;

// use Illuminate\Support\Facades\Mail;

// Route::get('/test-mail', function () {

//     Mail::raw(
//         'Laravel Mail Working',
//         function ($message) {

//             $message->to('yourgmail@gmail.com')
//                     ->subject('Test Email');
//         }
//     );

//     return 'Mail Sent';
// });


Route::middleware('auth')->group(function () {

    Route::get('/notifications', function () {

        $notifications = auth()->user()->notifications;

        return view(
            'notifications.index',
            compact('notifications')
        );

    })->name('notifications.index');

});


/*
|--------------------------------------------------------------------------
| Home Route
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerStore']);

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'logincheck']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard',
            [AdminDashboardController::class, 'dashboard'])
            ->name('admin.dashboard');

        Route::get('/chef/recipes',
            [RecipeManagementController::class, 'index'])
            ->name('admin.recipes.index');

        Route::get('/users',
            [UserController::class, 'index']);

        Route::get('/users/delete/{id}',
            [UserController::class, 'delete']);

        Route::get('/users/block/{id}',
            [UserController::class, 'block']);

        Route::get('/users/view/{id}',
            [UserController::class, 'view']);

        Route::get('/users/edit/{id}',
            [UserController::class, 'edit']);

        Route::post('/users/update/{id}',
            [UserController::class, 'update']);

        Route::post('/users/store',
            [UserController::class, 'store']);
            Route::get('/chefs',
    [ChefController::class, 'index'])
    ->name('admin.chefs');

Route::get('/chefs/approve/{id}',
    [ChefController::class, 'approve'])
    ->name('admin.chefs.approve');

Route::get('/chefs/reject/{id}',
    [ChefController::class, 'reject'])
    ->name('admin.chefs.reject');

      Route::get('/recipes', [RecipeManagementController::class, 'index'])
    ->name('admin.recipes.index');

Route::get('/recipes/approve/{id}', [RecipeManagementController::class, 'approve'])
    ->name('admin.recipes.approve');

Route::get('/recipes/reject/{id}', [RecipeManagementController::class, 'reject'])
    ->name('admin.recipes.reject');

Route::get('/recipes/delete/{id}', [RecipeManagementController::class, 'delete'])
    ->name('admin.recipes.delete');


        Route::get('/categories',
            [CategoryController::class, 'index']);

        Route::post('/categories/store',
            [CategoryController::class, 'store']);

        Route::post('/categories/update/{id}',
            [CategoryController::class, 'update']);

        Route::get('/categories/delete/{id}',
            [CategoryController::class, 'delete']);
Route::get('/subscriptions',
    [AdminSubscriptionController::class, 'index']);

Route::post('/subscriptions/activate',
    [AdminSubscriptionController::class, 'activate']);

Route::get('/subscriptions/expire/{id}',
    [AdminSubscriptionController::class, 'expire']);

Route::get('/subscriptions/history',
    [AdminSubscriptionController::class, 'history']);

        Route::get('/videos', [AdminCookingVideoController::class, 'index'])
            ->name('admin.videos.index');

        Route::get('/videos/create', [AdminCookingVideoController::class, 'create'])
            ->name('admin.videos.create');

        Route::post('/videos/store', [AdminCookingVideoController::class, 'store'])
            ->name('admin.videos.store');

        Route::post('/videos/update/{id}', [AdminCookingVideoController::class, 'update'])
            ->name('admin.videos.update');

        Route::get('/videos/approve/{id}', [AdminCookingVideoController::class, 'approve'])
            ->name('admin.videos.approve');

        Route::get('/videos/reject/{id}', [AdminCookingVideoController::class, 'reject'])
            ->name('admin.videos.reject');

        Route::get('/videos/delete/{id}', [AdminCookingVideoController::class, 'delete'])
            ->name('admin.videos.delete');
    });

    Route::resource(
    'subscription-plans',
    SubscriptionPlanController::class

);

Route::get(
    '/payments',
    [PaymentController::class, 'index']
)->name('admin.payments.index');


        Route::get('/coupons/create',
            [CouponController::class,'create'])
            ->name('admin.coupons.create');

        Route::post('/coupons/store',
            [CouponController::class,'store'])
            ->name('admin.coupons.store');

            Route::get('/coupons',
        [CouponController::class,'index'])
        ->name('coupons');

    Route::put('/coupons/{coupon}',
        [CouponController::class,'update'])
        ->name('coupons.update');

    Route::delete('/coupons/{coupon}',
        [CouponController::class,'destroy'])
        ->name('coupons.destroy');



//     Route::get('/subscription/plans', function () {
//     return view('user.subscription.plans');
// })->name('subscription.plans');

// Route::get(
//     '/subscription/plans',
//     [SubscriptionController::class, 'plans']
// )->name('subscription.plans');

/*
|--------------------------------------------------------------------------
| Chef Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('chef')
    ->group(function () {

        Route::get('/dashboard',
            [ChefDashboardController::class, 'index'])
            ->name('chef.dashboard');

        Route::get('/recipes',
            [RecipeController::class, 'index']);

        Route::get('/recipes/create',
            [RecipeController::class, 'create']);

        Route::post('/recipes/store',
            [RecipeController::class, 'store']);

        Route::get('/recipes/delete/{id}',
            [RecipeController::class, 'delete']);

        Route::post('/recipes/update/{id}',
            [RecipeController::class, 'update']);

        Route::get('/recipes/publish/{id}',
            [RecipeController::class, 'publish']);

        Route::get('/recipes/show/{slug}',
            [RecipeController::class, 'show']);

                Route::get('/profile', function () {
    return view('chef.profile');
})->name('chef.profile');

Route::post('/profile/update',
    [ChefDashboardController::class, 'updateProfile'])
    ->name('chef.profile.update');

        Route::get('/videos', [ChefCookingVideoController::class, 'index'])
            ->name('chef.videos.index');

        Route::get('/videos/create', [ChefCookingVideoController::class, 'create'])
            ->name('chef.videos.create');

        Route::post('/videos/store', [ChefCookingVideoController::class, 'store'])
            ->name('chef.videos.store');

        Route::post('/videos/update/{id}', [ChefCookingVideoController::class, 'update'])
            ->name('chef.videos.update');

        Route::get('/videos/delete/{id}', [ChefCookingVideoController::class, 'delete'])
            ->name('chef.videos.delete');
         
    });

    
        
/*
|--------------------------------------------------------------------------
| User Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->group(function () {

       Route::get('/user/dashboard', function () {
        return view('user.home');
    })->name('user.dashboard');

    Route::get('/recipe/{slug}',
        [HomeController::class, 'recipeDetails'])
        ->name('recipe.details');

    Route::get('/subscription/plans',
        [SubscriptionController::class,'plans'])
        ->name('subscription.plans');

    Route::post('/subscription/pay',
        [SubscriptionController::class,'pay'])
        ->name('subscription.pay');

    Route::post('/subscription/success',
        [SubscriptionController::class,'success'])
        ->name('subscription.success');

        Route::get(
    '/subscription/plans',
    [SubscriptionController::class,'plans']
)->name('subscription.plans');

 Route::get(
        '/my-subscription',
        [SubscriptionController::class, 'mySubscription']
    )->name('subscription.my');

     Route::get('/profile', function () {
        return view('user.profile');
    })->name('profile');

    Route::get(
    '/subscription/history',
    [SubscriptionController::class, 'history']
)->name('subscription.history');

 Route::post('/rating/store', [RatingController::class, 'store'])
        ->name('rating.store');

        Route::post(
    '/coupon/apply',
    [SubscriptionController::class,'applyCoupon']
)->name('coupon.apply');

    });

/*
|--------------------------------------------------------------------------
| Frontend Recipe Routes
|--------------------------------------------------------------------------
*/

Route::get('/category/{id}',
    [HomeController::class, 'categoryRecipes'])
    ->name('category.recipes');

Route::get('/subcategory/{id}',
    [HomeController::class, 'subcategories'])
    ->name('subcategories');

    Route::get('/all-recipes', [HomeController::class, 'allRecipes'])
    ->name('all.recipes');

Route::get('/watch-and-cook', [CookingVideoController::class, 'index'])
    ->name('watch.cook');

Route::get('/watch-and-cook/{slug}', [CookingVideoController::class, 'show'])
    ->name('watch.cook.show');

    

