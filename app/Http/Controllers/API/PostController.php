<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\CreatePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;
use App\Models\Post;
use App\Services\Api\PostService;
use Illuminate\Http\Request;

use function App\Helper\error;
use function App\Helper\success;

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function store(CreatePostRequest $request)
    {
        $post = $this->postService->store($request->validated());

        return success($post, __('api.Post created successfully'), 201);
    }

    public function update(UpdatePostRequest $request, $id)
    {
        $post = Post::find($id);
        if (!$post) {
            return error(__('api.Post not found'), 404);
        }
        if ($post->user_id !== auth()->id()) {
            return error(__('api.Unauthorized action'), 403);
        }
        $post = $this->postService->update($post, $request->validated());

        return success($post, __('api.Post updated successfully'), 200);
    }

    public function destroy($id)
    {
        $post = Post::find($id);
        if (!$post) {
            return error(__('api.Post not found'), 404);
        }
        if ($post->user_id !== auth()->id()) {
            return error(__('api.Unauthorized action'), 403);
        }

        $delted = $this->postService->delete($post);
        if (!$delted) {
            return error(__('api.Post deletion failed'), 500);
        }
        return success(__('api.Post deleted successfully'), 200);
    }
}
