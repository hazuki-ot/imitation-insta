<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    // use SoftDeletes;
    //とりあえずコメントに　１０・２１　エラーを治すため

    public function user()
    {
        #Post belongs to a user
        #To get the owner of the post
        return $this->belongsTo(User::class)->withTrashed();
    }

    #To get the categorirs under a post
    public function categoryPost()
    {
        return $this->hasMany(CategoryPost::class);
    }

    #Post has many comments
    #To get all the comments of a post
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    //relationships to check how many likes for this post
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function isLiked()
    {
        //check if the post is already liked by user (currently logged in)
        return $this->likes()->where('user_id', auth()->user()->id)->exists(); //will return true if you find the ID
    }
}
