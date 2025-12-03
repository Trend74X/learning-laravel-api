<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Resources\PostResource;
use App\Http\Requests\StorePostRequest;

use App\Models\Post;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // if noemal data
        // return PostResource::collection(Post::with('author')->get());

        // with pagination
        // return PostResource::collection(Post::with('author')->paginate());

        $user = request()->user();
        // $posts = $user->posts()->with('author')->paginate();     // with author
        $posts = $user->posts()->paginate();    // without author
        return PostResource::collection($posts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        // to manuakally validate inside controller
        // $data = $request->validate([
        //     'title' => 'required|string|min:2',
        //     'body' => ['required', 'string', 'min:2']
        // ]);

        // validation using Form Request
        $data = $request->validated();
        $data['author_id'] = $request->user()->id; //hardcoded for testing purpose

        $post = Post::create($data);
        return new PostResource($post);
        // return response()->json(new PostResource($post), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        // $post = Post::findOrFail($post);
        // return response()->json($post);

        $user = request()->user();
        // if($user->id != $post->author_id) {              // long method
        //     abort(403, 'Access denied');
        // }

        abort_if($user->id != $post->author_id, 403, 'Access denied'); // short method
        return new PostResource($post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StorePostRequest $request, Post $post)
    {
        $user = request()->user();
        abort_if($user->id != $post->author_id, 403, 'Access denied');
        $data = $request->validated();
        $post->update($data);
        return new PostResource($post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $user = request()->user();
        abort_if($user->id != $post->author_id, 403, 'Access denied');
        $post->delete();
        return response()->noContent();
    }
}
