@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Colonne de gauche : Profil et suggestions -->
        <div class="lg:col-span-1">
            <!-- Carte profil -->
            <div class="bg-white rounded-lg shadow p-6 sticky top-20">
                <div class="text-center">
                    <img src="{{ auth()->user()->avatar_url }}" 
                         alt="Avatar" 
                         class="w-24 h-24 rounded-full mx-auto mb-4 object-cover border-4 border-blue-500">
                    <h2 class="text-xl font-bold">{{ auth()->user()->name }}</h2>
                    <p class="text-gray-600 text-sm mb-4">{{ auth()->user()->email }}</p>
                    
                    <div class="flex justify-around py-4 border-t border-b">
                        <div class="text-center">
                            <div class="font-bold">{{ auth()->user()->friends()->count() }}</div>
                            <div class="text-sm text-gray-600">Amis</div>
                        </div>
                        <div class="text-center">
                            <div class="font-bold">{{ auth()->user()->posts()->count() }}</div>
                            <div class="text-sm text-gray-600">Publications</div>
                        </div>
                        <div class="text-center">
                            <div class="font-bold">{{ auth()->user()->photos_count ?? 0 }}</div>
                            <div class="text-sm text-gray-600">Photos</div>
                        </div>
                    </div>
                    
                    <a href="{{ route('profile') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-700">
                        Voir mon profil <i class="fas fa-arrow-left mr-1"></i>
                    </a>
                </div>
            </div>

            <!-- Suggestions d'amis avec gestion AJAX -->
         
        </div>

        <!-- Colonne du milieu : Fil d'actualité -->
        <div class="lg:col-span-2">
            <!-- Créer une publication -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex items-center mb-4">
                    <img src="{{ auth()->user()->avatar_url }}" 
                         alt="Avatar" 
                         class="w-10 h-10 rounded-full object-cover">
                    <span class="mr-3 font-medium">{{ auth()->user()->name }}</span>
                </div>
                
                <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <textarea name="content" rows="3" 
                              class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-none"
                              placeholder="Quoi de neuf, {{ auth()->user()->name }} ?">{{ old('content') }}</textarea>
                    
                    <!-- Prévisualisation des fichiers -->
                    <div id="preview-container" class="mt-4 hidden">
                        <div class="relative inline-block">
                            <img id="image-preview" src="#" alt="Aperçu" class="max-h-40 rounded-lg hidden">
                            <video id="video-preview" controls class="max-h-40 rounded-lg hidden"></video>
                            <button type="button" id="remove-preview" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600">
                                <i class="fas fa-times text-sm"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between mt-4">
                        <div class="flex items-center space-x-4">
                            <!-- Bouton Image -->
                            <label class="cursor-pointer text-gray-600 hover:text-blue-600 transition">
                                <i class="fas fa-image text-xl"></i>
                                <span class="mr-1 text-sm hidden sm:inline">Photo</span>
                                <input type="file" name="image" id="image-input" class="hidden" accept="image/*">
                            </label>
                            
                            <!-- Bouton Vidéo -->
                            <label class="cursor-pointer text-gray-600 hover:text-blue-600 transition">
                                <i class="fas fa-video text-xl"></i>
                                <span class="mr-1 text-sm hidden sm:inline">Vidéo</span>
                                <input type="file" name="video" id="video-input" class="hidden" accept="video/*">
                            </label>
                            
                            <!-- Sélecteur de confidentialité -->
                            <div class="relative" x-data="{ open: false, selected: 'public' }">
                                <button @click="open = !open" type="button" class="flex items-center text-gray-600 hover:text-blue-600 transition">
                                    <i class="fas fa-globe text-xl" x-show="selected === 'public'"></i>
                                    <i class="fas fa-user-friends text-xl" x-show="selected === 'friends'"></i>
                                    <i class="fas fa-lock text-xl" x-show="selected === 'private'"></i>
                                    <span class="mr-1 text-sm hidden sm:inline" x-text="selected === 'public' ? 'Public' : (selected === 'friends' ? 'Amis' : 'Privé')"></span>
                                </button>
                                <select name="privacy" x-ref="select" class="hidden">
                                    <option value="public" x-bind:selected="selected === 'public'">Public</option>
                                    <option value="friends" x-bind:selected="selected === 'friends'">Amis</option>
                                    <option value="private" x-bind:selected="selected === 'private'">Privé</option>
                                </select>
                                <div x-show="open" @click.away="open = false" 
                                     class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg py-1 z-10">
                                    <button @click="selected = 'public'; open = false; $refs.select.value = 'public'" type="button" 
                                            class="block w-full text-right px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-globe ml-2"></i> Public
                                    </button>
                                    <button @click="selected = 'friends'; open = false; $refs.select.value = 'friends'" type="button"
                                            class="block w-full text-right px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-user-friends ml-2"></i> Amis
                                    </button>
                                    <button @click="selected = 'private'; open = false; $refs.select.value = 'private'" type="button"
                                            class="block w-full text-right px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-lock ml-2"></i> Privé
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                            Publier
                        </button>
                    </div>
                </form>
            </div>

            <!-- Liste des publications -->
            @forelse($posts as $post)
            <div class="bg-white rounded-lg shadow p-6 mb-6" id="post-{{ $post->id }}">
                <!-- En-tête du post -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center">
                        <img src="{{ $post->user->avatar_url }}" 
                             alt="{{ $post->user->name }}" 
                             class="w-12 h-12 rounded-full object-cover">
                        <div class="mr-3">
                            <a href="{{ route('profile', $post->user) }}" class="font-bold hover:text-blue-600">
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
                        <button @click="open = !open" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        <div x-show="open" @click.away="open = false" 
                             class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
                            <a href="{{ route('posts.edit', $post) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-edit ml-2"></i> Modifier
                            </a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="block w-full text-right px-4 py-2 text-red-600 hover:bg-gray-100">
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
                                class="flex items-center justify-center w-full space-x-2 {{ $post->isLikedBy() ? 'text-blue-600' : 'text-gray-600 hover:text-blue-600' }} transition">
                            <i class="fas fa-thumbs-up"></i>
                            <span>J'aime</span>
                        </button>
                    </form>
                    
                    <button class="comment-toggle flex items-center justify-center w-1/3 space-x-2 text-gray-600 hover:text-blue-600 transition">
                        <i class="fas fa-comment"></i>
                        <span>Commenter</span>
                    </button>
                    
                    <button class="flex items-center justify-center w-1/3 space-x-2 text-gray-600 hover:text-blue-600 transition">
                        <i class="fas fa-share"></i>
                        <span>Partager</span>
                    </button>
                </div>

                <!-- Section commentaires -->
                <div class="mt-4 hidden comment-section">
                    <!-- Liste des commentaires -->
                    <div class="space-y-3 mb-4 max-h-60 overflow-y-auto">
                        @forelse($post->comments as $comment)
                        <div class="flex items-start">
                            <img src="{{ $comment->user->avatar_url }}" 
                                 alt="{{ $comment->user->name }}" 
                                 class="w-8 h-8 rounded-full object-cover">
                            <div class="mr-3 flex-1">
                                <div class="bg-gray-100 rounded-lg p-3">
                                    <a href="{{ route('profile', $comment->user) }}" class="font-bold text-sm hover:text-blue-600">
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

                    <!-- Ajouter un commentaire -->
                    <form action="{{ route('posts.comment', $post) }}" method="POST" class="comment-form">
                        @csrf
                        <div class="flex items-center">
                            <img src="{{ auth()->user()->avatar_url }}" 
                                 alt="Avatar" 
                                 class="w-8 h-8 rounded-full object-cover">
                            <div class="mr-3 flex-1">
                                <input type="text" name="content" 
                                       class="w-full px-4 py-2 bg-gray-100 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Écrire un commentaire..."
                                       autocomplete="off">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <div class="text-gray-400 mb-4">
                    <i class="fas fa-newspaper text-6xl"></i>
                </div>
                <h3 class="text-xl font-medium text-gray-700 mb-2">Aucune publication</h3>
                <p class="text-gray-500">Commencez à publier ou ajoutez des amis pour voir leurs publications</p>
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
        // Gestion des likes
        document.addEventListener('submit', function(e) {
            if (e.target.classList.contains('like-form')) {
                e.preventDefault();
                let form = e.target;
                let button = form.querySelector('button');
                let postDiv = form.closest('.bg-white');
                let likesSpan = postDiv.querySelector('.likes-count');

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: new FormData(form)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.liked) {
                        button.classList.remove('text-gray-600', 'hover:text-blue-600');
                        button.classList.add('text-blue-600');
                    } else {
                        button.classList.remove('text-blue-600');
                        button.classList.add('text-gray-600', 'hover:text-blue-600');
                    }
                    likesSpan.textContent = data.count;
                })
                .catch(error => console.error('Erreur like:', error));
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

        // Envoi des commentaires
        document.addEventListener('submit', function(e) {
            if (e.target.classList.contains('comment-form')) {
                e.preventDefault();
                let form = e.target;
                let input = form.querySelector('input[name="content"]');
                let content = input.value.trim();
                if (!content) return;

                let postDiv = form.closest('.bg-white');
                let commentsList = postDiv.querySelector('.space-y-3');
                let commentsCount = postDiv.querySelector('.comments-count');

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ content: content })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.comment) {
                        // Créer le nouvel élément de commentaire
                        let newComment = document.createElement('div');
                        newComment.className = 'flex items-start';
                        newComment.innerHTML = `
                            <img src="${data.comment.user.avatar_url}" alt="${data.comment.user.name}" class="w-8 h-8 rounded-full object-cover">
                            <div class="mr-3 flex-1">
                                <div class="bg-gray-100 rounded-lg p-3">
                                    <a href="/profile/${data.comment.user.id}" class="font-bold text-sm hover:text-blue-600">${data.comment.user.name}</a>
                                    <p class="text-gray-800 text-sm mt-1">${data.comment.content}</p>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">À l'instant</p>
                            </div>
                        `;

                        // Supprimer le message "aucun commentaire" s'il existe
                        if (commentsList.children.length === 1 && commentsList.children[0].tagName === 'P') {
                            commentsList.innerHTML = '';
                        }
                        commentsList.appendChild(newComment);
                        commentsCount.textContent = parseInt(commentsCount.textContent) + 1;
                        input.value = '';
                    }
                })
                .catch(error => console.error('Erreur commentaire:', error));
            }
        });
    });

    // ========== GESTION DES DEMANDES D'AMIS (AJAX) - VERSION FINALE ==========
    document.addEventListener('DOMContentLoaded', function() {
        // Récupérer le token CSRF une seule fois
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

                // Désactiver le bouton
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi...';

                // Construire la requête avec le bon token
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
                        // Remplacer par un bouton d'annulation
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

                // Désactiver le bouton
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Annulation...';

                // Construire la requête avec le bon token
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
                        // Remplacer par le bouton d'ajout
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
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    input[type="file"] { display: none; }
    .max-h-60::-webkit-scrollbar { width: 6px; }
    .max-h-60::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
    .max-h-60::-webkit-scrollbar-thumb { background: #888; border-radius: 10px; }
    .max-h-60::-webkit-scrollbar-thumb:hover { background: #555; }
    
    /* Styles pour les boutons désactivés */
    button:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
</style>
@endpush