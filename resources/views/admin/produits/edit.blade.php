@extends('layouts.app')

@section('content')

<div class="admin-page">

    <div class="admin-header">

        <div>
            <h1>Modifier le produit</h1>

            <p>
                Modifiez les informations de votre produit.
            </p>
        </div>

        <a
            href="{{ route('admin.produits.index', ['role' => 'admin']) }}"
            class="btn btn-outline-secondary admin-btn"
        >
            ← Retour
        </a>

    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Veuillez corriger les erreurs suivantes :</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-form-card">

        <form
            method="POST"
            action="{{ route('admin.produits.update', [$produit, 'role' => 'admin']) }}"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            <div class="row g-4">

                <div class="col-lg-8">

                    <div class="form-section">

                        <h3>Informations du produit</h3>

                        <p class="form-help">
                            Modifiez les informations principales du produit.
                        </p>

                        <div class="mb-3">

                            <label for="nom" class="form-label">
                                Nom du produit
                            </label>

                            <input
                                type="text"
                                id="nom"
                                name="nom"
                                class="form-control"
                                value="{{ old('nom', $produit->nom) }}"
                                required
                            >

                            @error('nom')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label for="description" class="form-label">
                                Description
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                rows="5"
                                class="form-control"
                                required
                            >{{ old('description', $produit->description) }}</textarea>

                            @error('description')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label for="prix" class="form-label">
                                    Prix
                                </label>

                                <div class="input-group">

                                    <input
                                        type="number"
                                        id="prix"
                                        name="prix"
                                        class="form-control"
                                        value="{{ old('prix', $produit->prix) }}"
                                        min="0"
                                        step="0.01"
                                        required
                                    >

                                    <span class="input-group-text">
                                        G
                                    </span>

                                </div>

                                @error('prix')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="col-md-6">

                                <label for="stock" class="form-label">
                                    Stock
                                </label>

                                <input
                                    type="number"
                                    id="stock"
                                    name="stock"
                                    class="form-control"
                                    value="{{ old('stock', $produit->stock) }}"
                                    min="0"
                                    required
                                >

                                @error('stock')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="form-section">

                        <h3>Image du produit</h3>

                        <p class="form-help">
                            Vous pouvez remplacer l'image actuelle.
                        </p>

                        @if($produit->image)

                            <div class="current-image">

                                <img
                                    src="{{ asset('storage/' . $produit->image) }}"
                                    alt="{{ $produit->nom }}"
                                >

                                <span>
                                    Image actuelle
                                </span>

                            </div>

                        @else

                            <div class="no-product-image mb-3">
                                Aucune image actuellement
                            </div>

                        @endif

                        <label
                            for="image"
                            class="image-upload"
                        >

                            <div class="upload-icon">
                                +
                            </div>

                            <strong>
                                Choisir une nouvelle image
                            </strong>

                            <span>
                                JPG, JPEG, PNG ou WEBP
                            </span>

                        </label>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            class="d-none"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <div
                            id="image-preview"
                            class="image-preview d-none"
                        >

                            <img
                                id="preview-image"
                                src=""
                                alt="Aperçu de la nouvelle image"
                            >

                        </div>

                        @error('image')
                            <div class="text-danger small mt-2">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="form-section mt-4">

                        <h3>Visibilité</h3>

                        <div class="form-check form-switch mt-3">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="est_visible"
                                value="1"
                                id="est_visible"
                                {{ old('est_visible', $produit->est_visible) ? 'checked' : '' }}
                            >

                            <label
                                class="form-check-label"
                                for="est_visible"
                            >
                                Produit visible
                            </label>

                        </div>

                    </div>

                </div>

            </div>

            <div class="form-footer">

                <a
                    href="{{ route('admin.produits.index', ['role' => 'admin']) }}"
                    class="btn btn-light admin-btn"
                >
                    Annuler
                </a>

                <button
                    type="submit"
                    class="btn btn-primary admin-btn"
                >
                    Enregistrer les modifications
                </button>

            </div>

        </form>

    </div>

</div>

<script>
document.getElementById('image').addEventListener('change', function(event) {

    const file = event.target.files[0];

    if (!file) {
        return;
    }

    const preview = document.getElementById('image-preview');
    const image = document.getElementById('preview-image');

    image.src = URL.createObjectURL(file);

    preview.classList.remove('d-none');

});
</script>

@endsection