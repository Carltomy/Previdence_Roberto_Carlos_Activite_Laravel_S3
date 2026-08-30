@extends('layouts.app')

@section('content')

<div class="container py-5">

    {{-- Hero --}}
    <div class="shop-hero">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <span class="badge bg-light text-primary mb-3 px-3 py-2">
                    Notre catalogue
                </span>

                <h1>Mini-catalogue de produits</h1>

                <p class="mb-0">
                    Découvrez notre sélection de produits disponibles.
                    Consultez les détails, les prix et les disponibilités
                    de chaque produit.
                </p>

            </div>

        </div>

    </div>


    {{-- Toolbar --}}
    <div class="catalog-toolbar">

        <form method="GET" action="{{ route('shop.index') }}">

            <div class="row align-items-end g-3">

                <div class="col-md-5">

                    <label class="form-label fw-bold">
                        Visibilité
                    </label>

                    <select name="visible" class="form-select">

                        <option value="">
                            Tous les produits
                        </option>

                        <option value="1"
                            {{ request('visible') == '1' ? 'selected' : '' }}>
                            Produits visibles
                        </option>

                        <option value="0"
                            {{ request('visible') == '0' ? 'selected' : '' }}>
                            Produits masqués
                        </option>

                    </select>

                </div>


                <div class="col-md-5">

                    <label class="form-label fw-bold">
                        Trier par
                    </label>

                    <select name="ordre" class="form-select">

                        <option value="">
                            Aucun tri
                        </option>

                        <option value="prix"
                            {{ request('ordre') == 'prix' ? 'selected' : '' }}>
                            Prix croissant
                        </option>

                    </select>

                </div>


                <div class="col-md-2">

                    <button class="btn btn-primary w-100 btn-product">
                        Filtrer
                    </button>

                </div>

            </div>

        </form>

    </div>


    {{-- Products --}}
    <div class="row g-4">

        @forelse($produits as $produit)

            <div class="col-md-6 col-lg-4">

                <div class="card product-card">

                    {{-- Product Image --}}
                    <div class="product-image">

                        @if($produit->image)

                            <img
                                src="{{ asset('storage/' . $produit->image) }}"
                                alt="{{ $produit->nom }}"
                                class="product-img"
                            >

                        @else

                            <div class="no-product-image">
                                <span>Image non disponible</span>
                            </div>

                        @endif

                    </div>


                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">

                            <h2 class="product-title mb-0">
                                {{ $produit->nom }}
                            </h2>

                            @if($produit->visible)

                                <span class="badge bg-success stock-badge">
                                    Visible
                                </span>

                            @else

                                <span class="badge bg-secondary stock-badge">
                                    Masqué
                                </span>

                            @endif

                        </div>


                        <p class="product-description">
                            {{ $produit->description }}
                        </p>


                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <span class="product-price">
                                {{ number_format($produit->prix, 0, ',', ' ') }} G
                            </span>

                            @if($produit->stock > 0)

                                <span class="badge bg-success-subtle text-success stock-badge">
                                    En stock : {{ $produit->stock }}
                                </span>

                            @else

                                <span class="badge bg-danger-subtle text-danger stock-badge">
                                    Rupture
                                </span>

                            @endif

                        </div>


                        <a
                            href="{{ route('shop.show', [
                                'slug' => $produit->slug,
                                'id' => $produit->id
                            ]) }}"
                            class="btn btn-primary btn-product w-100"
                        >
                            Voir le produit
                            →
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-info text-center p-5">

                    <h4>Aucun produit trouvé</h4>

                    <p class="mb-0">
                        Aucun produit ne correspond aux critères sélectionnés.
                    </p>

                </div>

            </div>

        @endforelse

    </div>

</div>

@endsection