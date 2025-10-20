<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Controllers\auth\AuthController;

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authentication'])->name('auth.login');
Route::get('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/register', [AuthController::class, 'store'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return redirect('/posts');
    })->name('home');

    Route::get('/posts', function () {
        return view('posts.index');
    })->name('index');
});

Route::prefix('posts')->group(function () {


    Route::get('/create', function(){
        return view('posts.create');
    })->name('posts.create');



    Route::post('/', function (Request $request) {
    $validated = $request->validate([
        'title' => 'required|string|max:200',
        'slug' => 'string|max:200|unique:posts,slug',
        'content' => 'required',
        'is_active' => 'boolean',
    ]);
    DB::table('posts')->insert([
        'user_id' => auth()->id() ?? null,
        'title' => $validated['title'],
        'slug' => Str::slug($validated['title']),
        'content' => $validated['content'],
        'is_active' => $request->has('is_active') ? 1 : 0,
        'is_published' => false,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    return redirect()->route('posts.index')->with('success', 'Post created successfully...');
    })->name('posts.store');



    Route::get('/{id}/edit', function ($id) {
    $post = DB::table('posts')->where('id', $id)->first();
    if (!$post) {
        abort(404);
    }
    return view('posts.edit', compact('post'));
    })->name('post.update');



    Route::put('/{id}', function (Request $request, $id) {
    $validated = $request->validate([
        'title' => 'required|string|max:200',
        'slug' => 'string|max:200|unique:posts,slug,' . $id,
        'content' => 'required'
    ]);
    $post = DB::table('posts')->where('id', $id);
    if (!$post->first()) {
        abort(404);
    }
    $post->update([
        'title' => $validated['title'],
        'slug' => Str::slug($validated['title']),
        'content' => $validated['content'],
        'is_active' => $request->has('is_active') ? 1 : 0,
        'updated_at' => now(),
    ]);
    return redirect()->route('posts.index')->with('success', 'Post updated successfully...');
    })->name('posts.update');



    Route::get('/{id}', function ($id) {
    $post = DB::table('posts')->where('id', $id)->first();
    if (!$post) {
        abort(404);
    }
    return view('posts.show', compact('post'));
    })->name('posts.show');



    Route::delete('/{id}/delete', function ($id) {
    $post = DB::table('posts')->where('id', $id)->delete();
    return redirect()->route('posts.index')->with('success', 'Post deleted successfully...');
    })->name('posts.destroy');



    Route::post('/{id}/publish', function (Request $request, $id) { 
    $post = DB::table('posts')->where('id', $id); 
    if (!$post->first()) { 
        abort(404); 
    }
    $isPublished = $post->first()->is_published; 
    $update=DB::table('posts')->where('id', $id)->update([ 
        'is_published' => $isPublished==0?1:0, 
        'updated_at' => now(), 
    ]); 
    if(!$update){
        return response()->json(['success' => false], 500); 
    }
    return response()->json(['success' => true]); 
    })->name('posts.publish');


    Route::post('/{id}/active', function ($id) { 
    $post = DB::table('posts')->where('id',$id)->first(); 
    DB::table('posts')->where('id',$id)->update([ 
        'is_active' => !$post->is_active 
    ]); 
    return response()->json(['status'=>'ok']); 
    });


    Route::get('/', function (Request $request) {
    $query = DB::table('posts');
    if ($request->has('active') && $request->active !== null) {
        $query->where('is_active', $request->active);
    }
    if ($request->has('published') && $request->published !== null) {
        $query->where('is_published', $request->published);
    }
    if ($request->has('search') && $request->search !== null) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('content', 'like', "%{$search}%");
        });
    }
    $posts = $query->orderBy('id', 'desc')->paginate(5)->appends($request->query());
    return view('posts.index', compact('posts'));
    })->name('posts.index');
});