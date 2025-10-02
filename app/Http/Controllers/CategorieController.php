<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use DateTime;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        return view('categories.index');
    }

    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'name' => ['required', 'min:3'],
            'price' => ['required', 'min:1'],
            'description' => ['required', 'min:5', 'max:255'],
        ], [
            'name.required' => 'Le nom est obligatoire',
            'name.min' => 'Le nom doit faire au moins 3 caractères',
            'price.required' => 'Le prix est obligatoire',
            'price.min' => 'Le prix doit être supérieur à 0',
            'description.required' => 'La description est obligatoire',
            'description.min' => 'La description doit faire au moins 5 caractères',
            'description.max' => 'La description ne doit pas dépasser 255 caractères',
        ]);
        $name = $validatedData['name'];
        $price = $validatedData['price'];
        $description = $validatedData['description'];

        // Categorie::create([
        //     'name' => $name,
        //     'price' => $price,
        //     'description' => $description
        // ]);
        // create pour créer un element du tableau
        Categorie::insert([
            'name' => $name,
            'price' => $price,
            'description' => $description,
        ], [
            'name' => $name,
            'price' => $price,
            'description' => $description,
        ]); // pour créer un element du tableau

        return redirect('index');
    }

    public function list()
    {
        $categories = Categorie::all();
        $time = new DateTime;

        return view('categories.liste', [
            'categories' => $categories,
            'time' => $time,
        ]);
    }
}
