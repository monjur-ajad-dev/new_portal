<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // 1. Auth routes (Public)
    Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('api.register');
    Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('api.login');
    Route::post('/verify-2fa', [\App\Http\Controllers\AuthController::class, 'verify2fa'])->name('api.verify2fa');

    // 2. Public News
    Route::get('/articles', [\App\Http\Controllers\ArticleController::class, 'index']);
    Route::get('/articles/{slug}', [\App\Http\Controllers\ArticleController::class, 'show']);
    Route::get('/articles/{article}/comments', [\App\Http\Controllers\CommentController::class, 'index']);
    Route::get('/categories', [\App\Http\Controllers\CategoryController::class, 'index']);

    // 3. Protected routes (Auth required)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout']);
        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        // 4. News Management (Permission required)
        Route::prefix('cms')->group(function () {
            Route::get('/articles', [\App\Http\Controllers\ArticleController::class, 'index'])
                ->middleware('permission:news.view');

            Route::post('/articles', [\App\Http\Controllers\ArticleController::class, 'store'])
                ->middleware('permission:news.create');

            Route::put('/articles/{article}', [\App\Http\Controllers\ArticleController::class, 'update'])
                ->middleware('permission:news.edit');

            Route::delete('/articles/{article}', [\App\Http\Controllers\ArticleController::class, 'destroy'])
                ->middleware('permission:news.delete');
            
            Route::post('/articles/{article}/review', [\App\Http\Controllers\ArticleController::class, 'submitReview'])
                ->middleware('permission:news.submit');

            Route::post('/articles/{article}/approve', [\App\Http\Controllers\ArticleController::class, 'approve'])
                ->middleware('permission:news.approve');

            // 5. Ad Management
            Route::post('/ads', [\App\Http\Controllers\AdController::class, 'store'])
                ->middleware('permission:ads.manage');

            // 6. Comment Management
            Route::post('/comments/{comment}/moderate', [\App\Http\Controllers\CommentController::class, 'moderate'])
                ->middleware('permission:comments.moderate');

            // 7. Media Management
            Route::post('/media/upload', [\App\Http\Controllers\MediaController::class, 'upload'])
                ->middleware('permission:media.upload');

            // 8. Categories Management
            Route::post('/categories', [\App\Http\Controllers\CategoryController::class, 'store'])
                ->middleware('permission:news.manage_categories');

            Route::put('/categories/{category}', [\App\Http\Controllers\CategoryController::class, 'update'])
                ->middleware('permission:news.manage_categories');

            Route::delete('/categories/{category}', [\App\Http\Controllers\CategoryController::class, 'destroy'])
                ->middleware('permission:news.manage_categories');
        });

        Route::post('/articles/{article}/comments', [\App\Http\Controllers\CommentController::class, 'store']);
        
        // 7. General Ads (Public)
        Route::get('/active-ads', [\App\Http\Controllers\AdController::class, 'getActive']);

        // 5. RBAC Management (Admin only)
        Route::middleware('permission:rbac.manage')->group(function () {
            Route::get('/roles', [\App\Http\Controllers\RbacController::class, 'getRoles']);
            Route::get('/permissions', [\App\Http\Controllers\RbacController::class, 'getPermissions']);
            Route::post('/roles/{role}/assign', [\App\Http\Controllers\RbacController::class, 'assignPermission']);
        });
    });
});
