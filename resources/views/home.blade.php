@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Colonne de gauche : Profil et suggestions -->
        <div class="lg:col-span-1">
            <!-- Carte profil avec animation fadeInLeft -->
            <div class="bg-white rounded-lg shadow-sm p-6 sticky top-20 animate-fade-in-left">
                <div class="text-center">
                    <div class="relative inline-block animate-rotate-in">
                        <div class="absolute inset-0 bg-gradient-to-r from-green-600 to-blue-600 rounded-full blur-md opacity-75 animate-pulse"></div>
                        <img src="{{ auth()->user()->avatar_url }}" 
                             alt="Avatar" 
                             class="relative w-24 h-24 rounded-full mx-auto mb-4 object-cover border-4 border-white">
                    </div>
                    <h2 class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 animate-fade-in-up delay-100">{{ auth()->user()->name }}</h2>
                    <p class="text-gray-600 text-sm mb-4 animate-fade-in-up delay-200">{{ auth()->user()->email }}</p>
                    
                    <div class="flex justify-around py-4 border-t border-b">
                        <div class="text-center animate-fade-in-up delay-300">
                            <div class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">{{ auth()->user()->getFriendsCount() }}</div> 
                            <div class="text-sm text-gray-600">Amis</div>
                        </div>
                        <div class="text-center animate-fade-in-up delay-400">
                            <div class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">{{ auth()->user()->posts()->count() }}</div>
                            <div class="text-sm text-gray-600">Publications</div>
                        </div>
                    </div>
                    
                    <a href="{{ route('profile') }}" class="mt-4 inline-flex items-center text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-500 hover:to-blue-500 font-medium transition-all duration-300 animate-fade-in-up delay-500">
                        Voir mon profil <i class="fas fa-arrow-left mr-1"></i>
                    </a>
                </div>
            </div>

            <!-- Suggestions d'amis avec gestion AJAX -->
        </div>

        <!-- Colonne du milieu : Fil d'actualité -->
        <div class="lg:col-span-2">
            <!-- Créer une publication avec animation fadeInRight -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6 border-t-4 border-transparent border-t-green-600 animate-fade-in-right">
                <div class="flex items-center mb-4">
                    <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600 mr-3 animate-scale-in">
                        <img src="{{ auth()->user()->avatar_url }}" 
                             alt="Avatar" 
                             class="w-10 h-10 rounded-full object-cover border-2 border-white">
                    </div>
                    <span class="font-medium text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">{{ auth()->user()->name }}</span>
                </div>
                
                <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <textarea name="content" rows="3" 
                              class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none resize-none"
                              placeholder="Quoi de neuf, {{ auth()->user()->name }} ?">{{ old('content') }}</textarea>
                    
                    <!-- Prévisualisation des fichiers -->
                    <div id="preview-container" class="mt-4 hidden">
                        <div class="relative inline-block">
                            <img id="image-preview" src="#" alt="Aperçu" class="max-h-40 rounded-lg hidden">
                            <video id="video-preview" controls class="max-h-40 rounded-lg hidden"></video>
                            <button type="button" id="remove-preview" class="absolute -top-2 -right-2 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center hover:from-green-700 hover:to-blue-700">
                                <i class="fas fa-times text-sm"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between mt-4">
                        <div class="flex items-center space-x-4">
                            <!-- Bouton Image -->
                            <label class="cursor-pointer text-gray-600 hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r hover:from-green-600 hover:to-blue-600 transition">
                                <i class="fas fa-image text-xl"></i>
                                <span class="mr-1 text-sm hidden sm:inline">Photo</span>
                                <input type="file" name="image" id="image-input" class="hidden" accept="image/*">
                            </label>
                            
                            <!-- Bouton Vidéo -->
                            <label class="cursor-pointer text-gray-600 hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r hover:from-green-600 hover:to-blue-600 transition">
                                <i class="fas fa-video text-xl"></i>
                                <span class="mr-1 text-sm hidden sm:inline">Vidéo</span>
                                <input type="file" name="video" id="video-input" class="hidden" accept="video/*">
                            </label>
                            
                            <!-- Input caché pour la confidentialité (toujours public) -->
                            <input type="hidden" name="privacy" value="public">
                        </div>
                        
                        <button type="submit" class="bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white px-6 py-2 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg">
                            Publier
                        </button>
                    </div>
                </form>
            </div>

            <!-- Liste des publications avec animations en cascade -->
            @forelse($posts as $index => $post)
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6 hover:shadow transition-all duration-300 {{ $index == 0 ? 'animate-scale-in' : 'animate-fade-in-up' }} delay-{{ min($index * 100, 800) }}" id="post-{{ $post->id }}">
                <!-- En-tête du post -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center">
                        <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600 mr-3">
                            <img src="{{ $post->user->avatar_url }}" 
                                 alt="{{ $post->user->name }}" 
                                 class="w-12 h-12 rounded-full object-cover border-2 border-white">
                        </div>
                        <div>
                            <a href="{{ route('profile', $post->user) }}" class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-500 hover:to-blue-500 transition-all duration-300">
                                {{ $post->user->name }}
                            </a>
                            <div class="flex items-center text-xs text-gray-500">
                                <span>{{ $post->time_ago }}</span>
                                <span class="mx-2">•</span>
                                @if($post->privacy == 'public')
                                    <i class="fas fa-globe"></i>
                                @elseif($post->privacy == 'friends')
                                    <i class="fas fa-user-friends"></i>
                                @else
                                    <i class="fas fa-lock"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    @if($post->user_id == auth()->id())
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="text-gray-500 hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r hover:from-green-600 hover:to-blue-600">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        <div x-show="open" @click.away="open = false" 
                             class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10 border-t-4 border-transparent border-t-green-600">
                            <a href="{{ route('posts.edit', $post) }}" class="block px-4 py-2 text-gray-700 hover:text-green-600 hover:bg-green-50 transition">
                                <i class="fas fa-edit ml-2"></i> Modifier
                            </a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="delete-post-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 transition">
                                    <i class="fas fa-trash ml-2"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Contenu du post -->
                <div class="mb-4">
                    <p class="text-gray-800 whitespace-pre-line">{{ $post->content }}</p>
                    
                    @if($post->image)
                    <div class="mt-4">
                        <img src="{{ asset('storage/' . $post->image) }}" 
                             alt="Post image" 
                             class="rounded-lg max-h-96 w-full object-cover cursor-pointer hover:opacity-95 transition"
                             onclick="openImageModal('{{ asset('storage/' . $post->image) }}')">
                    </div>
                    @endif
                    
                    @if($post->video)
                    <div class="mt-4">
                        <video controls class="rounded-lg max-h-96 w-full bg-black">
                            <source src="{{ asset('storage/' . $post->video) }}" type="video/mp4">
                            Votre navigateur ne supporte pas la lecture de vidéos.
                        </video>
                    </div>
                    @endif
                </div>

                <!-- Statistiques -->
                <div class="flex items-center justify-between py-3 border-t border-b text-gray-600 text-sm">
                    <div>
                        <i class="fas fa-heart text-red-500 ml-1"></i>
                        <span class="likes-count">{{ $post->likes->count() }}</span> j'aime
                    </div>
                    <div>
                        <span class="comments-count">{{ $post->comments->count() }}</span> commentaire(s)
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-around py-3">
                    <form action="{{ route('posts.like', $post) }}" method="POST" class="like-form w-1/3">
                        @csrf
                      <button type="submit" 
                            class="flex items-center justify-center w-full space-x-2 transition-all duration-300 {{ $post->isLikedBy() ? 'text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600' : 'text-gray-600 hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r hover:from-green-600 hover:to-blue-600' }}">
                        <i class="fas fa-thumbs-up"></i>
                        <span>J'aime</span>
                    </button>
                    </form>
                                        
                    <button class="comment-toggle flex items-center justify-center w-1/3 space-x-2 text-gray-600 hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r hover:from-green-600 hover:to-blue-600 transition">
                        <i class="fas fa-comment"></i>
                        <span>Commenter</span>
                    </button>
                </div>

                <!-- Section commentaires -->
                <div class="mt-4 hidden comment-section">
                    <!-- Liste des commentaires -->
                    <div class="space-y-3 mb-4 max-h-60 overflow-y-auto">
                        @forelse($post->comments as $comment)
                        <div class="flex items-start">
                            <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600 mr-3 flex-shrink-0">
                                <img src="{{ $comment->user->avatar_url }}" 
                                     alt="{{ $comment->user->name }}" 
                                     class="w-8 h-8 rounded-full object-cover border-2 border-white">
                            </div>
                            <div class="flex-1">
                                <div class="bg-gray-100 rounded-lg p-3">
                                    <a href="{{ route('profile', $comment->user) }}" class="font-bold text-sm text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-500 hover:to-blue-500">
                                        {{ $comment->user->name }}
                                    </a>
                                    <p class="text-gray-800 text-sm mt-1">{{ $comment->content }}</p>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">{{ $comment->time_ago }}</p>
                            </div>
                        </div>
                        @empty
                        <p class="text-gray-500 text-sm text-center">Aucun commentaire pour le moment</p>
                        @endforelse
                    </div>

                    <!-- Ajouter un commentaire avec bouton -->
                    <form action="{{ route('posts.comment', $post) }}" method="POST" class="comment-form">
                        @csrf
                        <div class="flex items-center gap-2">
                            <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600 flex-shrink-0">
                                <img src="{{ auth()->user()->avatar_url }}" 
                                    alt="Avatar" 
                                    class="w-8 h-8 rounded-full object-cover border-2 border-white">
                            </div>
                            <div class="flex-1 flex items-center gap-2">
                                <input type="text" name="content" 
                                    class="flex-1 px-4 py-2 bg-gray-100 rounded-full focus:outline-none focus:ring-2 focus:ring-green-500"
                                    placeholder="Écrire un commentaire..."
                                    autocomplete="off">
                                <button type="submit" 
                                        class="bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg flex-shrink-0">
                                    Commenter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @empty
            <!-- Message vide avec animation -->
            <div class="bg-white rounded-lg shadow-sm p-8 text-center border-t-4 border-transparent border-t-green-600 animate-scale-in">
                <div class="text-gray-400 mb-4">
                    <i class="fas fa-newspaper text-6xl"></i>
                </div>
                <h3 class="text-xl font-medium text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 mb-2 animate-fade-in-up delay-200">Aucune publication</h3>
                <p class="text-gray-500 animate-fade-in-up delay-400">Commencez à publier ou ajoutez des amis pour voir leurs publications</p>
            </div>
            @endforelse

            <!-- Pagination -->
            <div class="mt-6">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal pour afficher les images en grand -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden items-center justify-center" onclick="closeImageModal()">
    <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300">&times;</button>
    <img id="modalImage" src="" alt="Image agrandie" class="max-h-screen max-w-screen p-4">
</div>
@endsection

@push('scripts')
<script>
// ===== SUPPRESSION DE PUBLICATION AVEC AJAX =====
document.addEventListener('submit', function(e) {
    if (e.target.classList.contains('delete-post-form')) {
        e.preventDefault();
        
        if (!confirm('Êtes-vous sûr de vouloir supprimer cette publication ?')) return;
        
        let form = e.target;
        let button = form.querySelector('button[type="submit"]');
        let postContainer = form.closest('.bg-white'); // Le conteneur du post
        
        // Sauvegarder le texte original
        let originalText = button.innerHTML;
        
        // Désactiver le bouton
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Suppression...';

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new FormData(form)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Animation de suppression
                postContainer.style.transition = 'all 0.3s ease';
                postContainer.style.opacity = '0';
                postContainer.style.transform = 'scale(0.8)';
                
                setTimeout(() => {
                    postContainer.remove();
                    
                    // Vérifier s'il reste des posts
                    let postsContainer = document.querySelector('.posts-container');
                    if (postsContainer && postsContainer.children.length === 0) {
                        postsContainer.innerHTML = '<p class="text-gray-500 text-center py-8">Aucune publication pour le moment</p>';
                    }
                }, 300);
            } else {
                alert('Erreur: ' + data.message);
                button.disabled = false;
                button.innerHTML = originalText;
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur de connexion');
            button.disabled = false;
            button.innerHTML = originalText;
        });
    }
});

    // ========== PRÉVISUALISATION IMAGE/VIDÉO ==========
    const imageInput = document.getElementById('image-input');
    const videoInput = document.getElementById('video-input');
    const imagePreview = document.getElementById('image-preview');
    const videoPreview = document.getElementById('video-preview');
    const previewContainer = document.getElementById('preview-container');
    const removePreview = document.getElementById('remove-preview');

    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.classList.remove('hidden');
                    videoPreview.classList.add('hidden');
                    videoInput.value = '';
                    previewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        });
    }

    if (videoInput) {
        videoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const url = URL.createObjectURL(file);
                videoPreview.src = url;
                videoPreview.classList.remove('hidden');
                imagePreview.classList.add('hidden');
                imageInput.value = '';
                previewContainer.classList.remove('hidden');
                
                videoPreview.onload = function() {
                    URL.revokeObjectURL(url);
                }
            }
        });
    }

    if (removePreview) {
        removePreview.addEventListener('click', function() {
            imageInput.value = '';
            videoInput.value = '';
            imagePreview.src = '#';
            videoPreview.src = '';
            imagePreview.classList.add('hidden');
            videoPreview.classList.add('hidden');
            previewContainer.classList.add('hidden');
        });
    }

    // ========== GESTION DES LIKES ET COMMENTAIRES (AJAX) ==========
    document.addEventListener('DOMContentLoaded', function() {
        // Gestion des likes - CORRIGÉ
        document.addEventListener('submit', function(e) {
            if (e.target.classList.contains('like-form')) {
                e.preventDefault();
                let form = e.target;
                let button = form.querySelector('button');
                let postDiv = form.closest('.bg-white');
                let likesSpan = postDiv.querySelector('.likes-count');

                // Désactiver le bouton pendant le traitement
                button.disabled = true;
                
                // Changer l'icône temporairement
                let originalHtml = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(form)
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Erreur réseau');
                    }
                    return response.json();
                })
                .then(data => {
                    // Mettre à jour le compteur
                    likesSpan.textContent = data.count;
                    
                    // Mettre à jour le style du bouton
                    if (data.liked) {
                        button.classList.remove('text-gray-600', 'hover:text-transparent', 'hover:bg-clip-text', 'hover:bg-gradient-to-r', 'hover:from-green-600', 'hover:to-blue-600');
                        button.classList.add('text-transparent', 'bg-clip-text', 'bg-gradient-to-r', 'from-green-600', 'to-blue-600');
                    } else {
                        button.classList.remove('text-transparent', 'bg-clip-text', 'bg-gradient-to-r', 'from-green-600', 'to-blue-600');
                        button.classList.add('text-gray-600', 'hover:text-transparent', 'hover:bg-clip-text', 'hover:bg-gradient-to-r', 'hover:from-green-600', 'hover:to-blue-600');
                    }
                    
                    // Remettre le texte original
                    button.innerHTML = '<i class="fas fa-thumbs-up"></i> <span>J\'aime</span>';
                })
                .catch(error => {
                    console.error('Erreur like:', error);
                    // Restaurer le bouton en cas d'erreur
                    button.innerHTML = originalHtml;
                })
                .finally(() => {
                    // Réactiver le bouton
                    button.disabled = false;
                });
            }
        });

        // Toggle commentaires
        document.addEventListener('click', function(e) {
            if (e.target.closest('.comment-toggle')) {
                e.preventDefault();
                let btn = e.target.closest('.comment-toggle');
                let commentSection = btn.closest('.bg-white').querySelector('.comment-section');
                if (commentSection) {
                    commentSection.classList.toggle('hidden');
                }
            }
        });

        // ===== ENVOI DES COMMENTAIRES AVEC SPINNER, SCROLL AUTO ET ANIMATION =====
        document.addEventListener('submit', function(e) {
            if (e.target.classList.contains('comment-form')) {
                e.preventDefault();
                
                let form = e.target;
                let input = form.querySelector('input[name="content"]');
                let button = form.querySelector('button[type="submit"]');
                let content = input.value.trim();
                
                if (!content) return;

                // Sauvegarder le texte original du bouton
                let originalButtonText = button.innerHTML;
                
                // Désactiver le bouton et afficher le spinner
                button.disabled = true;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi...';

                let postDiv = form.closest('.bg-white');
                let commentsContainer = postDiv.querySelector('.comment-section');
                let commentsList = postDiv.querySelector('.space-y-3');
                let commentsCount = postDiv.querySelector('.comments-count');

                // Ouvrir la section des commentaires si elle est fermée
                if (commentsContainer.classList.contains('hidden')) {
                    commentsContainer.classList.remove('hidden');
                }

                // Récupérer l'URL de l'action
                let actionUrl = form.action;

                fetch(actionUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ content: content })
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => {
                            throw new Error(err.message || 'Erreur serveur');
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.comment) {
                        // Créer le nouvel élément de commentaire avec animation
                        let newComment = document.createElement('div');
                        newComment.className = 'flex items-start comment-item';
                        newComment.style.opacity = '0';
                        newComment.style.transform = 'translateY(20px)';
                        newComment.style.transition = 'all 0.3s ease';

                        // S'assurer que l'URL de l'avatar est correcte
                        let avatarUrl = data.comment.user.avatar_url;
                        
                        // Si l'avatar est null ou undefined, utiliser un avatar par défaut
                        if (!avatarUrl) {
                            avatarUrl = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(data.comment.user.name) + '&color=7F9CF5&background=EBF4FF';
                        }

                        newComment.innerHTML = `
                            <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600 mr-3 flex-shrink-0">
                                <img src="${avatarUrl}" 
                                     alt="${data.comment.user.name}" 
                                     class="w-8 h-8 rounded-full object-cover border-2 border-white"
                                     onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(data.comment.user.name)}&color=7F9CF5&background=EBF4FF'">
                            </div>
                            <div class="flex-1">
                                <div class="bg-gray-100 rounded-lg p-3">
                                    <a href="/profile/${data.comment.user.id}" class="font-bold text-sm text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-500 hover:to-blue-500">${data.comment.user.name}</a>
                                    <p class="text-gray-800 text-sm mt-1">${data.comment.content}</p>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">À l'instant</p>
                            </div>
                        `;

                        // Supprimer le message "aucun commentaire" s'il existe
                        if (commentsList.children.length === 1 && commentsList.children[0].tagName === 'P') {
                            commentsList.innerHTML = '';
                        }
                        
                        // Ajouter le nouveau commentaire
                        commentsList.appendChild(newComment);
                        
                        // Animation d'apparition
                        setTimeout(() => {
                            newComment.style.opacity = '1';
                            newComment.style.transform = 'translateY(0)';
                        }, 10);
                        
                        // Scroller automatiquement vers le bas avec animation
                        setTimeout(() => {
                            commentsList.scrollTo({
                                top: commentsList.scrollHeight,
                                behavior: 'smooth'
                            });
                        }, 100);
                        
                        // Mettre à jour le compteur
                        let currentCount = parseInt(commentsCount.textContent) || 0;
                        commentsCount.textContent = currentCount + 1;
                        
                        // Vider l'input
                        input.value = '';
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur: ' + error.message);
                })
                .finally(() => {
                    // Réactiver le bouton et remettre le texte original
                    button.disabled = false;
                    button.innerHTML = originalButtonText;
                    input.focus();
                });
            }
        });
    });

    // ========== GESTION DES DEMANDES D'AMIS (AJAX) ==========
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        // Ajouter un ami
        document.addEventListener('click', function(e) {
            const addBtn = e.target.closest('.add-friend-btn');
            if (addBtn) {
                e.preventDefault();
                e.stopPropagation();
                
                let btn = addBtn;
                let actionDiv = btn.closest('.friend-action');
                let userId = actionDiv.dataset.userId;

                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi...';

                fetch(`/friends/${userId}/add`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    if (!response.ok) {
                        return response.text().then(text => {
                            throw new Error('Réponse non JSON: ' + text.substring(0, 100));
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        actionDiv.innerHTML = `
                            <button class="cancel-request-btn text-yellow-600 hover:text-yellow-700 text-sm" title="Annuler la demande">
                                <i class="fas fa-times"></i> Annuler
                            </button>
                        `;
                    } else {
                        alert('Erreur: ' + data.message);
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-user-plus"></i> Ajouter';
                    }
                })
                .catch(error => {
                    console.error('Erreur détaillée:', error);
                    alert('Erreur de connexion: ' + error.message);
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-user-plus"></i> Ajouter';
                });
            }
        });

        // Annuler une demande
        document.addEventListener('click', function(e) {
            const cancelBtn = e.target.closest('.cancel-request-btn');
            if (cancelBtn) {
                e.preventDefault();
                e.stopPropagation();
                
                let btn = cancelBtn;
                let actionDiv = btn.closest('.friend-action');
                let userId = actionDiv.dataset.userId;

                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Annulation...';

                fetch(`/friends/${userId}/reject`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    if (!response.ok) {
                        return response.text().then(text => {
                            throw new Error('Réponse non JSON: ' + text.substring(0, 100));
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        actionDiv.innerHTML = `
                            <button class="add-friend-btn text-blue-600 hover:text-blue-700 text-sm" title="Ajouter en ami">
                                <i class="fas fa-user-plus"></i> Ajouter
                            </button>
                        `;
                    } else {
                        alert('Erreur: ' + data.message);
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-times"></i> Annuler';
                    }
                })
                .catch(error => {
                    console.error('Erreur détaillée:', error);
                    alert('Erreur de connexion: ' + error.message);
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-times"></i> Annuler';
                });
            }
        });
    });

    // ========== MODAL POUR LES IMAGES ==========
    function openImageModal(src) {
        document.getElementById('modalImage').src = src;
        document.getElementById('imageModal').classList.remove('hidden');
        document.getElementById('imageModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeImageModal() {
        document.getElementById('imageModal').classList.add('hidden');
        document.getElementById('imageModal').classList.remove('flex');
        document.body.style.overflow = 'auto';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageModal();
        }
    });
</script>

<style>
    #imageModal {
        transition: opacity 0.3s ease;
    }
    
    #preview-container {
        animation: slideDown 0.3s ease;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .post-container {
        transition: all 0.3s ease;
    }
    
    input[type="file"] {
        display: none;
    }
    
    .max-h-60::-webkit-scrollbar {
        width: 6px;
    }
    
    .max-h-60::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .max-h-60::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }
    
    .max-h-60::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
    
    /* Animation pour les commentaires */
    .comment-item {
        transition: all 0.3s ease;
    }
    
    /* Scroll en douceur */
    .space-y-3 {
        scroll-behavior: smooth;
    }
    
    button:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    /* Style pour les avatars */
    .rounded-full {
        border-radius: 9999px;
    }
    
    .object-cover {
        object-fit: cover;
    }

    /* Classes de dégradé personnalisées */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #10b981 0%, #3b82f6 100%);
    }

    .text-gradient-primary {
        background: linear-gradient(135deg, #10b981 0%, #3b82f6 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* ===== NOUVELLES ANIMATIONS ===== */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes fadeInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes rotateIn {
        from {
            opacity: 0;
            transform: rotate(-5deg) scale(0.9);
        }
        to {
            opacity: 1;
            transform: rotate(0) scale(1);
        }
    }

    /* Classes d'animation */
    .animate-fade-in-up {
        animation: fadeInUp 0.8s ease-out forwards;
    }

    .animate-fade-in-left {
        animation: fadeInLeft 0.8s ease-out forwards;
    }

    .animate-fade-in-right {
        animation: fadeInRight 0.8s ease-out forwards;
    }

    .animate-scale-in {
        animation: scaleIn 0.6s ease-out forwards;
    }

    .animate-rotate-in {
        animation: rotateIn 0.7s ease-out forwards;
    }

    /* Délais d'animation */
    .delay-100 {
        animation-delay: 0.1s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .delay-200 {
        animation-delay: 0.2s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .delay-300 {
        animation-delay: 0.3s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .delay-400 {
        animation-delay: 0.4s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .delay-500 {
        animation-delay: 0.5s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .delay-600 {
        animation-delay: 0.6s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .delay-700 {
        animation-delay: 0.7s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .delay-800 {
        animation-delay: 0.8s;
        opacity: 0;
        animation-fill-mode: forwards;
    }
</style>
@endpush