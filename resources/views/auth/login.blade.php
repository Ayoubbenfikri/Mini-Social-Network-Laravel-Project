@extends('layouts.guest')

@section('title', 'Connexion')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center p-4">
    <!-- Texte d'accueil à l'extérieur du formulaire avec le même dégradé -->
    <div class="text-center mb-8 max-w-2xl">
        <h1 class="text-5xl md:text-6xl font-bold text-gray-800 mb-4 animate-float">
            Bienvenue sur <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Flink</span>
        </h1>
        <p class="text-xl md:text-2xl text-gray-600 animate-slide-up delay-1">
            Connectez-vous pour accéder à votre espace personnel
        </p>
        <div class="w-24 h-1 bg-gradient-to-r from-green-600 to-blue-600 mx-auto mt-6 rounded-full animate-expand"></div>
    </div>

    <!-- Formulaire de connexion -->
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-8 animate-fade-in delay-2">
        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf
            
            <div class="space-y-2">
                <label class="block text-gray-700 font-medium mb-1">Email</label>
                <div class="relative group">
                    <div class="absolute inset-0 bg-gradient-to-r from-green-400 to-blue-400 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 blur-sm"></div>
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" 
                               class="w-full pl-10 pr-4 py-4 bg-gray-50 border-2 border-gray-200 rounded-xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-200 outline-none transition-all duration-300 text-base @error('email') border-red-500 @enderror"
                               placeholder="votre@email.com" required>
                    </div>
                </div>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-gray-700 font-medium mb-1">Mot de passe</label>
                <div class="relative group">
                    <div class="absolute inset-0 bg-gradient-to-r from-green-400 to-blue-400 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 blur-sm"></div>
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" name="password" 
                               class="w-full pl-10 pr-4 py-4 bg-gray-50 border-2 border-gray-200 rounded-xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-200 outline-none transition-all duration-300 text-base @error('password') border-red-500 @enderror"
                               placeholder="********" required>
                    </div>
                </div>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            

            <button type="submit" 
                    class="w-full bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white font-bold py-4 px-4 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                Se connecter
            </button>
        </form>

        <p class="text-center text-gray-600 mt-6">
            Pas encore de compte ?
            <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                S'inscrire
            </a>
        </p>
    </div>
</div>
@endsection