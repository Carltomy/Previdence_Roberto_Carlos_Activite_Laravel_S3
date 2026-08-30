@extends('layouts.app')

@section('content')

<div class="admin-page">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="mb-1">
                Administration des produits
            </h1>

            <p class="text-muted mb-0">
                Gérez vos produits depuis cette page.
            </p>
        </div>

        <a
            class="btn btn-primary admin-btn"
            href="{{ route('admin.produits.create', ['role' => 'admin']) }}"
        >
            + Ajouter un produit
        </a>

    </div>


    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    @if($produits->isEmpty())

        <div class="admin-box text-center py-5">

            <h4 class="mb-2">
                Aucun produit enregistré.
            </h4>

            <p class="text-muted mb-0">
                Commencez par ajouter votre premier produit.
            </p>

        </div>

    @else

        <div class="admin-box">

            <div class="table-responsive">

                <table class="table admin-table">

                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Visible</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($produits as $produit)

                            <tr>

                                <td>
                                    <strong>
                                        {{ $produit->nom }}
                                    </strong>
                                </td>

                                <td>
                                    {{ number_format($produit->prix, 2, ',', ' ') }} G
                                </td>

                                <td>
                                    {{ $produit->stock }}
                                </td>

                                <td>

                                    @if($produit->est_visible)

                                        <span class="badge bg-success">
                                            Oui
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            Non
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div class="admin-actions">

                                        <a
                                            class="btn btn-outline-primary admin-btn"
                                            href="{{ route('admin.produits.edit', [$produit, 'role' => 'admin']) }}"
                                        >
                                            Modifier
                                        </a>


                                        <form
                                            class="inline"
                                            method="POST"
                                            action="{{ route('admin.produits.destroy', [$produit, 'role' => 'admin']) }}"
                                            onsubmit="return confirm('Supprimer ce produit ?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger admin-btn"
                                            >
                                                Supprimer
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    @endif

</div>

@endsection