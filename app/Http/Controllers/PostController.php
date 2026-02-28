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
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'video' => 'nullable|mimes:mp4,mov,avi,wmv|max:20480',
            'privacy' => 'in:public,friends,private'
        ]);

        $post = new Post();
        $post->user_id = auth()->id();
        $post->content = $data['content'];
        $post->privacy = $data['privacy'] ?? 'public';

        if ($request->hasFile('image')) {
            $post->image = $request->file('image')->store('posts/images', 'public');
        }

        if ($request->hasFile('video')) {
            $post->video = $request->file('video')->store('posts/videos', 'public');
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
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'video' => 'nullable|mimes:mp4,mov,avi,wmv|max:20480',
            'privacy' => 'in:public,friends,private',
            'delete_image' => 'nullable|boolean',
            'delete_video' => 'nullable|boolean'
        ]);

        $post->content = $data['content'];
        $post->privacy = $data['privacy'] ?? 'public';

        // Gestion de la suppression de l'image
        if ($request->has('delete_image') && $request->delete_image) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
                $post->image = null;
            }
        }

        // Gestion de la suppression de la vidéo
        if ($request->has('delete_video') && $request->delete_video) {
            if ($post->video) {
                Storage::disk('public')->delete($post->video);
                $post->video = null;
            }
        }

        // Upload nouvelle image (remplace l'ancienne)
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $post->image = $request->file('image')->store('posts/images', 'public');
        }

        // Upload nouvelle vidéo (remplace l'ancienne)
        if ($request->hasFile('video')) {
            // Supprimer l'ancienne vidéo si elle existe
            if ($post->video) {
                Storage::disk('public')->delete($post->video);
            }
            $post->video = $request->file('video')->store('posts/videos', 'public');
        }

        $post->save();

        return redirect()->route('posts.show', $post)->with('success', 'Publication mise à jour avec succès');
    }

   public function destroy(Post $post)
{
    if ($post->user_id != auth()->id()) {
        if (request()->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Non autorisé'
            ], 403);
        }
        return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à supprimer cette publication');
    }
    
    // Supprimer les fichiers associés
    if ($post->image) {
        Storage::disk('public')->delete($post->image);
    }
    
    if ($post->video) {
        Storage::disk('public')->delete($post->video);
    }
    
    $post->delete();

    // Pour les requêtes AJAX
    if (request()->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Publication supprimée'
        ]);
    }

    // Récupérer l'URL de référence (d'où vient la requête)
    $referer = request()->headers->get('referer');
    
    // Si on vient de la page profil, rediriger vers le profil
    if ($referer && str_contains($referer, '/profile')) {
        return redirect()->route('profile')->with('success', 'Publication supprimée avec succès');
    }
    
    // Sinon, rediriger vers la page d'accueil
    return redirect()->route('home')->with('success', 'Publication supprimée avec succès');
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

    // Toujours retourner du JSON pour les requêtes AJAX
    if (request()->ajax() || request()->wantsJson()) {
        return response()->json([
            'success' => true,
            'liked' => $liked,
            'count' => $post->likes()->count()
        ]);
    }

    // Fallback pour les requêtes normales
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

    // Charger la relation user
    $comment->load('user');

    if (request()->ajax() || $request->wantsJson()) {
        return response()->json([
            'success' => true,
            'comment' => $comment
        ]);
    }

    return back()->with('success', 'Commentaire ajouté');
}
}