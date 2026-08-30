@extends('layouts.app')

@section('content')

<div class="container py-5">

    <a
        href="{{ route('shop.index') }}"
        class="btn btn-outline-secondary mb-4"
    >
        ← Retour au catalogue
    </a>

    <div class="product-detail">

        <div class="row g-5 align-items-center">

            <div class="col-lg-6">

                @if($produit->image)

                    <div class="detail-image">
                        <img
                            src="{{ asset('storage/' . $produit->image) }}"
                            alt="{{ $produit->nom }}"
                        >
                    </div>

                @else

                    <div class="detail-image no-detail-image">
                        Aucune image disponible
                    </div>

                @endif

            </div>


            <div class="col-lg-6">

                <span class="badge bg-primary mb-3">
                    Produit
                </span>

                <h1 class="detail-title">
                    {{ $produit->nom }}
                </h1>

                <p class="detail-description">
                    {{ $produit->description }}
                </p>

                <div class="detail-price">
                    {{ number_format($produit->prix, 2, ',', ' ') }} G
                </div>

                <div class="mt-3">

                    @if($produit->stock > 0)

                        <span class="badge bg-success">
                            En stock : {{ $produit->stock }}
                        </span>

                    @else

                        <span class="badge bg-danger">
                            Rupture de stock
                        </span>

                    @endif

                </div>

                <div class="mt-4">

                    <a
                        href="{{ route('shop.index') }}"
                        class="btn btn-primary btn-product"
                    >
                        Voir les autres produits
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection