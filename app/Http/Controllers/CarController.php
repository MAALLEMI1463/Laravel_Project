<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarController extends Controller
{
    /**
     * Display a listing of the resource (Home page avec les cars).
     */
    public function index()
    {
        $cars = Car::with('user')->get();
        return view('home', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Vérifier que l'utilisateur est connecté
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour ajouter une voiture.');
        }
        
        return view('cars.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Vérifier que l'utilisateur est connecté
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour ajouter une voiture.');
        }
        
        // Validation
        $validated = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0|max:100',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'brand.required' => 'La marque est obligatoire.',
            'model.required' => 'Le modèle est obligatoire.',
            'price.required' => 'Le prix est obligatoire.',
            'price.numeric' => 'Le prix doit être un nombre.',
            'discount.required' => 'Le discount est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'image.required' => 'L\'image est obligatoire.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être au format: jpeg, png, jpg, gif.',
            'image.max' => 'L\'image ne doit pas dépasser 2 Mo.',
        ]);
        
        // Gérer l'upload de l'image
        $imageName = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('Image'), $imageName);
        }
        
        // Créer la voiture
        Car::create([
            'user_id' => Auth::id(),
            'brand' => $validated['brand'],
            'model' => $validated['model'],
            'price' => $validated['price'],
            'discount' => $validated['discount'],
            'description' => $validated['description'],
            'image' => $imageName,
        ]);
        
        return redirect()->route('home')->with('success', 'Voiture ajoutée avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $car = Car::with('user')->where('id_car', $id)->firstOrFail();
        return view('cars.show', compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $car = Car::where('id_car', $id)->firstOrFail();
        
        // Vérifier que l'utilisateur connecté est le propriétaire
        if (Auth::id() !== $car->user_id) {
            return redirect()->route('home')->with('error', 'Vous n\'avez pas le droit de modifier cette voiture.');
        }
        
        return view('cars.edit', compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $car = Car::where('id_car', $id)->firstOrFail();
        
        // Vérifier que l'utilisateur connecté est le propriétaire
        if (Auth::id() !== $car->user_id) {
            return redirect()->route('home')->with('error', 'Vous n\'avez pas le droit de modifier cette voiture.');
        }
        
        // Validation
        $validated = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'brand.required' => 'La marque est obligatoire.',
            'model.required' => 'Le modèle est obligatoire.',
            'price.required' => 'Le prix est obligatoire.',
            'price.numeric' => 'Le prix doit être un nombre.',
            'description.required' => 'La description est obligatoire.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être au format: jpeg, png, jpg, gif.',
            'image.max' => 'L\'image ne doit pas dépasser 2 Mo.',
        ]);
        
        // Mettre à jour les données
        $car->brand = $validated['brand'];
        $car->model = $validated['model'];
        $car->price = $validated['price'];
        $car->discount = $validated['discount'] ?? 0;
        $car->description = $validated['description'];
        
        // Gérer l'upload de l'image si une nouvelle image est fournie
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($car->image && file_exists(public_path('Image/' . $car->image))) {
                unlink(public_path('Image/' . $car->image));
            }
            
            // Sauvegarder la nouvelle image
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('Image'), $imageName);
            $car->image = $imageName;
        }
        
        $car->save();
        
        return redirect()->route('home')->with('success', 'Voiture modifiée avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $car = Car::where('id_car', $id)->firstOrFail();
        
        // Vérifier que l'utilisateur connecté est le propriétaire
        if (Auth::id() !== $car->user_id) {
            return redirect()->route('home')->with('error', 'Vous n\'avez pas le droit de supprimer cette voiture.');
        }
        
        $car->delete();
        
        return redirect()->route('home')->with('success', 'Voiture supprimée avec succès!');
    }

    /**
     * Search cars (méthode alternative si vous voulez une route séparée)
     */
    public function search(Request $request)
    {
        $searchTerm = $request->input('search', '');
        
        if ($searchTerm == '') {
            return redirect()->route('home');
        }
        
        $cars = Car::with('user')
            ->where('brand', 'LIKE', '%' . $searchTerm . '%')
            ->orWhere('model', 'LIKE', '%' . $searchTerm . '%')
            ->get();
        
        return view('client.home2', compact('cars'));
    }
}