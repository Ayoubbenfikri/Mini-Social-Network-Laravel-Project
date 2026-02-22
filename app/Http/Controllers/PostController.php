<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'likes', 'comments.user'])
            ->latest()
            ->paginate(10);
        
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'content' => 'required|string|max:5000',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB max
        'video' => 'nullable|mimes:mp4,mov,avi,wmv|max:20480', // 20MB max
        'privacy' => 'in:public,friends,private'
    ]);

    $post = new Post();
    $post->user_id = auth()->id();
    $post->content = $data['content'];
    $post->privacy = $data['privacy'] ?? 'public';

    // Upload image
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('posts/images', 'public');
        $post->image = $imagePath;
    }

    // Upload video
    if ($request->hasFile('video')) {
        $videoPath = $request->file('video')->store('posts/videos', 'public');
        $post->video = $videoPath;
    }

    $post->save();

    return redirect()->route('home')->with('success', 'Publication créée avec succès');
}
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        if ($post->user_id != auth()->id()) {
            return redirect()->route('home')->with('error', 'Vous n\'êtes pas autorisé à modifier cette publication');
        }
        
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        if ($post->user_id != auth()->id()) {
            return redirect()->route('home')->with('error', 'Vous n\'êtes pas autorisé à modifier cette publication');
        }
        
        $data = $request->validate([
            'content' => 'required|string|max:5000',
            'privacy' => 'in:public,friends,private'
        ]);

        $post->update($data);

        return redirect()->route('posts.show', $post)->with('success', 'Publication mise à jour');
    }

    public function destroy(Post $post)
    {
        if ($post->user_id != auth()->id()) {
            return redirect()->route('home')->with('error', 'Vous n\'êtes pas autorisé à supprimer cette publication');
        }
        
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        
        $post->delete();

        return redirect()->route('home')->with('success', 'Publication supprimée');
    }

    public function like(Post $post)
    {
        $like = Like::where('user_id', auth()->id())
            ->where('post_id', $post->id)
            ->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            Like::create([
                'user_id' => auth()->id(),
                'post_id' => $post->id
            ]);
            $liked = true;
        }

        if (request()->ajax()) {
            return response()->json([
                'liked' => $liked,
                'count' => $post->likes()->count()
            ]);
        }

        return back();
    }

    public function comment(Request $request, Post $post)
    {
        $data = $request->validate([
            'content' => 'required|string|max:1000'
        ]);

        $comment = Comment::create([
            'user_id' => auth()->id(),
            'post_id' => $post->id,
            'content' => $data['content']
        ]);

        if (request()->ajax()) {
            return response()->json([
                'comment' => $comment->load('user')
            ]);
        }

        return back()->with('success', 'Commentaire ajouté');
    }
}