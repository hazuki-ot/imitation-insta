<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PostsController extends Controller
{
    private $post;

    public function __construct(Post $post) {
        $this->post = $post;
    }

    public function index()
    {
       $all_posts = $this->post->withTrashed()->latest()->paginate(10);

        return view('admin.posts.index')->with('all_posts', $all_posts); 
    }

    public function hide($id)
    {
        $this->post->destroy($id);
        return redirect()->back();
    }

    public function unhide($id)
    {
        $this->post->onlyTrashed()->findOrFail($id)->restore();
        // onlyTrashed() - retrieves soft deleted rexords only.
        // restore() - this will 'un-delete' a soft deleted record. This will set the "delered_at" column to NULL.

        return redirect()->back();
    }
}
