<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $posts = Post::with('user')->latest()->paginate(10);
        return PostResource::collection($posts);
    }

    public function store(PostRequest $request)
    {
        $data = $request->validated();

        // ⭐ Unique slug generation
        $slug = Str::slug($data['title']);
        $count = Post::where('slug', 'LIKE', "{$slug}%")->count();
        $data['slug'] = $count ? "{$slug}-{$count}" : $slug;

        // ⭐ Featured Image Upload
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('images', 'public');
        }

        $data['user_id'] = auth()->id();

        $post = Post::create($data);

        return new PostResource($post->load('user'));
    }

    public function show(Post $post)
    {
        return new PostResource($post->load('user'));
    }

    public function update(PostRequest $request, Post $post)
    {
        $this->authorize('update', $post);

        $data = $request->validated();

        // ⭐ If title changed → regenerate unique slug
        if ($data['title'] !== $post->title) {
            $slug = Str::slug($data['title']);

            $count = Post::where('slug', 'LIKE', "{$slug}%")
                         ->where('id', '!=', $post->id)
                         ->count();

            $data['slug'] = $count ? "{$slug}-{$count}" : $slug;
        }

        // ⭐ Replace featured image
        if ($request->hasFile('featured_image')) {

            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }

            $data['featured_image'] = $request->file('featured_image')->store('images', 'public');
        }

        $post->update($data);

        return new PostResource($post->load('user'));
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        $post->delete();

        return response()->json(['message' => 'Post deleted successfully']);
    }

    public function publish(Post $post)
    {
        $this->authorize('update', $post);

        $post->update([
            'published' => request()->boolean('published', true)
        ]);

        return new PostResource($post);
    }
}
