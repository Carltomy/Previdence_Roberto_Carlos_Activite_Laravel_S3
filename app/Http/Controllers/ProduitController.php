<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProduitController extends Controller
{
    // Catalogue
    public function index(Request $request)
    {
        $query = Produit::query();

        if ($request->has('visible')) {
            $query->where(
                'est_visible',
                $request->boolean('visible')
            );
        }

        if ($request->get('ordre') === 'prix') {
            $query->orderBy('prix', 'asc');
        } else {
            $query->latest();
        }

        $produits = $query->get();

        return view('shop.index', compact('produits'));
    }


    // Detail d'un produit
    public function show(string $slug, int $id)
    {
        // On cherche d'abord le produit avec son ID
        $produit = Produit::findOrFail($id);

        // On vérifie ensuite que le slug correspond
        if ($produit->slug !== $slug) {
            abort(404);
        }

        return view('shop.show', compact('produit'));
    }


    // Administration
    public function adminIndex()
    {
        $produits = Produit::latest()->get();

        return view(
            'admin.produits.index',
            compact('produits')
        );
    }


    // Page ajouter produit
    public function create()
    {
        return view('admin.produits.create');
    }


    // Enregistrer un nouveau produit
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:255'
            ],

            'slug' => [
                'nullable',
                'string',
                'max:255'
            ],

            'description' => [
                'required',
                'string'
            ],

            'prix' => [
                'required',
                'numeric',
                'min:0'
            ],

            'stock' => [
                'required',
                'integer',
                'min:0'
            ],

            'est_visible' => [
                'nullable',
                'boolean'
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
        ]);


        // Création automatique du slug
        $data['slug'] = Str::slug(
            $data['slug'] ?? $data['nom']
        );

        // Checkbox visibilité
        $data['est_visible'] = $request->boolean(
            'est_visible'
        );


        // Enregistrer l'image
        if ($request->hasFile('image')) {
            $data['image'] = $request
                ->file('image')
                ->store('produits', 'public');
        }


        Produit::create($data);


        return redirect()
            ->route(
                'admin.produits.index',
                ['role' => 'admin']
            )
            ->with(
                'success',
                'Produit ajouté avec succès.'
            );
    }


    // Page modifier produit
    public function edit(Produit $produit)
    {
        return view(
            'admin.produits.edit',
            compact('produit')
        );
    }


    // Modifier un produit
    public function update(
        Request $request,
        Produit $produit
    ) {
        $data = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:255'
            ],

            'slug' => [
                'nullable',
                'string',
                'max:255'
            ],

            'description' => [
                'required',
                'string'
            ],

            'prix' => [
                'required',
                'numeric',
                'min:0'
            ],

            'stock' => [
                'required',
                'integer',
                'min:0'
            ],

            'est_visible' => [
                'nullable',
                'boolean'
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
        ]);


        // Slug
        $data['slug'] = Str::slug(
            $data['slug'] ?? $data['nom']
        );

        // Visibilité
        $data['est_visible'] = $request->boolean(
            'est_visible'
        );


        // Si une nouvelle image est envoyée
        if ($request->hasFile('image')) {

            // Supprimer l'ancienne image
            if ($produit->image) {
                Storage::disk('public')->delete(
                    $produit->image
                );
            }

            // Enregistrer la nouvelle image
            $data['image'] = $request
                ->file('image')
                ->store('produits', 'public');
        }


        $produit->update($data);


        return redirect()
            ->route(
                'admin.produits.index',
                ['role' => 'admin']
            )
            ->with(
                'success',
                'Produit modifié avec succès.'
            );
    }


    // Supprimer un produit
    public function destroy(Produit $produit)
    {
        // Supprimer l'image associée
        if ($produit->image) {
            Storage::disk('public')->delete(
                $produit->image
            );
        }

        $produit->delete();


        return redirect()
            ->route(
                'admin.produits.index',
                ['role' => 'admin']
            )
            ->with(
                'success',
                'Produit supprimé avec succès.'
            );
    }
}