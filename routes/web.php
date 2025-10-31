<?php
namespace Illuminate\Foundation\Http\Middleware;
use App\Models\Post;
use App\Models\User;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('posts');
});

Route::middleware(['auth'])->group(function () 
{
    Route::get('/posts/all', [PostController::class, 'view'])->name('posts');
    Route::get('/posts/all/deleted', [PostController::class, 'deleted']);
    Route::get('/posts/{id}', [PostController::class, 'singlePost']);
    Route::post('/posts/store', [PostController::class, 'store'])->withoutMiddleware([VerifyCsrfToken::class]);
    Route::post('/posts/delete', [PostController::class, 'softDelete'])->withoutMiddleware([VerifyCsrfToken::class]);
    Route::post('/posts/update/{id}', [PostController::class, 'update'])->withoutMiddleware([VerifyCsrfToken::class]);
    Route::get('/posts/restore/{id}', [PostController::class, 'restoreDeleted'])->withoutMiddleware([VerifyCsrfToken::class]);

    Route::get('/tags', [TagController::class, 'view'])->name('tags.names');
    Route::get('/tags/delete/{id}', [TagController::class, 'delete'])->withoutMiddleware([VerifyCsrfToken::class]);
    Route::post('/tags/update/{id}', [TagController::class, 'update'])->withoutMiddleware([VerifyCsrfToken::class]);
    Route::post('/tags/store', [TagController::class, 'store'])->withoutMiddleware([VerifyCsrfToken::class]);
});
Route::post('/auth/register',[UserController::class, 'createUser'])->withoutMiddleware([VerifyCsrfToken::class]);
Route::post('/auth/login',[UserController::class, 'loginUser'])->withoutMiddleware([VerifyCsrfToken::class]);

Route::get('/stats', function()
{
    $users= User::all()->count();
    $has_post = Post::select('user_id')->distinct()->get()->count();
    $stats=array('Number of all users'=>User::all()->count(),
                 'Number of all posts'=>Post::all()->count(),
                 'Number of users with 0 posts'=> $users-$has_post);
    return response()->json(['stats'=>$stats]);
});