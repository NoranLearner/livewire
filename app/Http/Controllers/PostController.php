<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\ImageManager;

class PostController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with(['user', 'category'])->orderByDesc('id')->paginate(5);
        return view('frontend.index', compact('posts'));
    }

    public function index_livewire()
    {
        return view('frontend.index_livewire');
    }

    public function index_dynamic(){
        return view('frontend.index_dynamic');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('frontend.create', compact('categories'));
    }

    public function create_livewire()
    {
        return view('frontend.create_livewire');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'category' => 'required',
            'body' => 'required|string',
            'image' => 'nullable|image|max:2045',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data['user_id'] = Auth::user()->id;
        $data['title'] = $request->title;
        $data['category_id'] = $request->category;
        $data['body'] = $request->body;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $path = public_path('assets/images/' . $fileName);

            // استخدام v3
            $manager = new ImageManager(\Intervention\Image\Drivers\Gd\Driver::class);
            $manager->read($image->getRealPath())->save($path, quality: 100);

            $data['image'] = $fileName;
        }

        // $image = $request->file('image');
        // if ($image) {
        //     $fileName = Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
        //     $path = public_path('assets/images/' . $fileName);
        //     // Image::make($image->getRealPath())->save($path, 100);

        //     $data['image'] = $fileName;
        // }

        Post::create($data);

        return redirect()->route('posts.index')->with(['message' => 'Post Created Successfully', 'alert-type' => 'success']);

    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $post = Post::with(['category', 'user'])->whereId($post->id)->first();

        if ($post) {
            return view('frontend.show', compact('post'));
        }

        return redirect()->route('posts.index')->with(['message' => 'You have not permission to continue this process', 'alert-type' => 'danger']);

    }

    public function show_livewire(){
        return view('frontend.show_livewire');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $post = Post::whereId($post->id)->first();

        if ($post) {
            $categories = Category::all();
            return view('frontend.edit', compact('post', 'categories'));
        }

        return redirect()->route('posts.index')->with(['message' => 'You have not permission to continue this process', 'alert-type' => 'danger']);
    }

    public function edit_livewire(){
        return view('frontend.edit_livewire');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {

        $post = Post::whereId($post->id)->first();

        if ($post) {

            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'category' => 'required',
                'body' => 'required|string',
                'image' => 'nullable|image|max:2045',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            // $data['user_id'] = Auth::user()->id;
            $data['title'] = $request->title;
            $data['category_id'] = $request->category;
            $data['body'] = $request->body;

            if ($request->hasFile('image')) {

                $imagePath = public_path('assets/images/' . $post->image);

                if ($post->image && file_exists($imagePath)) {
                    unlink($imagePath);
                }

                $image = $request->file('image');
                $fileName = Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
                $path = public_path('assets/images/' . $fileName);

                // استخدام v3
                $manager = new ImageManager(\Intervention\Image\Drivers\Gd\Driver::class);
                $manager->read($image->getRealPath())->save($path, quality: 100);

                $data['image'] = $fileName;
            }

            $post->update($data);

            return redirect()->route('posts.index')->with(['message' => 'Post updated Successfully', 'alert-type' => 'success']);

        }

        return redirect()->route('posts.index')->with(['message' => 'You have not permission to continue this process', 'alert-type' => 'danger']);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post = Post::whereId($post->id)->first();

        if ($post) {

            $imagePath = public_path('assets/images/' . $post->image);

            if ($post->image && file_exists($imagePath)) {
                unlink($imagePath);
            }

            $post->delete();

            return redirect()->route('posts.index')->with(['message' => 'Post deleted Successfully', 'alert-type' => 'success']);

        }

        return redirect()->route('posts.index')->with(['message' => 'You have not permission to continue this process', 'alert-type' => 'danger']);

    }

    // public function delete_livewire(){

    // }
}
