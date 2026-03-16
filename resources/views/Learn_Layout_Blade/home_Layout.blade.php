@extends('Learn_Layout_Blade.layouts.app')

@section('title', 'Accueil - Mon Site')

@section('styles')
<style>
    .hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 80px 20px;
        text-align: center;
        border-radius: 10px;
        margin-bottom: 30px;
    }
    
    .hero h1 {
        font-size: 48px;
        margin-bottom: 20px;
    }
    
    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }
    
    .card {
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
</style>
@endsection

@section('content')
    <div class="hero">
        <h1>Bienvenue sur Mon Site</h1>
        <p style="font-size: 20px;">Découvrez nos services exceptionnels</p>
    </div>
    
    <h2 style="text-align: center; margin-bottom: 30px;">Nos Services</h2>
    
    <div class="cards">
        <div class="card">
            <h3>Service 1</h3>
            <p>Description du premier service que nous offrons.</p>
        </div>
        <div class="card">
            <h3>Service 2</h3>
            <p>Description du deuxième service que nous offrons.</p>
        </div>
        <div class="card">
            <h3>Service 3</h3>
            <p>Description du troisième service que nous offrons.</p>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    console.log('Page d\'accueil chargée');
</script>
@endsection