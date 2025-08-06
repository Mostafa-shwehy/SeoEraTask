<?php

namespace App\Services\Api;

use App\Models\Post;
use App\Models\PostImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PostService
{
    public function store($dataValidated)
    {
        DB::beginTransaction();

        try {
            $data = [
                'user_id' => auth()->id(),
                'title' => $dataValidated['title'],
                'description' => $dataValidated['description'],
                'contact_phone' => $dataValidated['contact_phone'],
            ];
            $post = Post::create($data);

            if (!empty($dataValidated['images']) && is_array($dataValidated['images'])) {
                foreach ($dataValidated['images'] as $image) {
                    $path = $image->store('posts', 'public');

                    PostImage::create([
                        'post_id' => $post->id,
                        'image' => $path,
                    ]);
                }
            }

            DB::commit();

            return $post;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(Post $post, $dataValidated)
    {
        DB::beginTransaction();

        try {
            $post->update([
                'title' => $dataValidated['title'],
                'description' => $dataValidated['description'],
                'contact_phone' => $dataValidated['contact_phone'],
            ]);

            if (!empty($dataValidated['images'])) {
                foreach ($post->images as $image) {
                    $image->delete();
                }

                foreach ($dataValidated['images'] as $imageFile) {
                    $path = $imageFile->store('posts', 'public');

                    $post->images()->create([
                        'image' => $path,
                    ]);
                }
            }

            DB::commit();

            return $post;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }


    public function delete(Post $post)
    {
        DB::beginTransaction();
        try {


            foreach ($post->images as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }

            $post->delete();

            DB::commit();

            return true;
        } catch (\Exception $e) {
            DB::rollBack();

            return false;
        }
    }
}
