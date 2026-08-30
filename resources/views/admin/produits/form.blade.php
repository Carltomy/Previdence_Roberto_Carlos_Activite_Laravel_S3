@if($errors->any())
<div style="background:#fee2e2;padding:15px;border-radius:7px;margin-bottom:20px">
    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif

<form method="POST" action="{{ $action }}">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <label>Nom</label>
    <input type="text" name="nom" value="{{ old('nom', $produit->nom ?? '') }}" required>

    <label>Slug</label>
    <input type="text" name="slug" value="{{ old('slug', $produit->slug ?? '') }}" placeholder="Ex: produit-exemple">

    <label>Description</label>
    <textarea name="description" rows="5" required>{{ old('description', $produit->description ?? '') }}</textarea>

    <label>Prix (G)</label>
    <input type="number" step="0.01" min="0" name="prix" value="{{ old('prix', $produit->prix ?? '') }}" required>

    <label>Stock</label>
    <input type="number" min="0" name="stock" value="{{ old('stock', $produit->stock ?? 0) }}" required>

    <label>
        <input type="checkbox" name="est_visible" value="1" style="width:auto"
            {{ old('est_visible', $produit->est_visible ?? true) ? 'checked' : '' }}>
        Produit visible
    </label>
    <br><br>

    <button class="btn">{{ $submit }}</button>
    <a class="btn btn-secondary" href="{{ route('admin.produits.index', ['role'=>'admin']) }}">Annuler</a>
</form>