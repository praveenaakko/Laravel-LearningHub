<?php

namespace App\Services;

use App\Models\Post;

class BlogService
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function createPost(array $payload): Post
    {
        return Post::query()->create($payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function updatePost(Post $post, array $payload): Post
    {
        $post->update($payload);

        return $post->refresh();
    }

    public function deletePost(Post $post): void
    {
        $post->delete();
    }
}
