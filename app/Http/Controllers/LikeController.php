<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    private $like;

    public function __construct(Like $like)
    {
        $this->like = $like;
    }
        

    /**
     * Store a newly created resource in storage.
     */
    public function store($post_id)
    {
        $this->like->post_id = $post_id;
        $this->like->user_id = auth()->user()->id;
        $this->like->save();

        return back();
    }

    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($post_id)
    {
        $this->like->where('user_id', auth()->user()->id)->where('post_id', $post_id)->delete();

        return back();
    }
}
