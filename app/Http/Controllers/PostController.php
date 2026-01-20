<?php

namespace App\Http\Controllers;

use App\Http\Requests\Post\StorePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function create(StorePostRequest $request)
    {
        $validate =$request->validated();

        $post=Post::create([
                'user_id'=>currentUserId(),
                'title'=>$validate['title'],
                'content'=>$validate['content'],
        ]);
        return successRessponse($post,'post created successfully',201);
    }
}


