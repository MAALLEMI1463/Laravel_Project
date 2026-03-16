<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mon Application')</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Styles supplémentaires spécifiques à chaque page */
        @yield('styles')
    </style>
</head>
<body>
    <!-- Inclusion du header (navbar)
     @yield('nom') crée un "emplacement vide" que les pages enfants peuvent remplir
     @include('Learn_Layout_Blade.partials.navbar') insère le contenu du fichier navbar.blade.php -->
    @include('Learn_Layout_Blade.partials.navbar')
    
    <!-- Contenu principal de chaque page -->
    <main class="container">
        @yield('content')
    </main>
    
    <!-- Inclusion du footer -->
    @include('Learn_Layout_Blade.partials.footer')
    
    <!-- Scripts JavaScript spécifiques à chaque page -->
    @yield('scripts')
</body>
</html>