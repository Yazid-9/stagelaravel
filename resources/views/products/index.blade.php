@extends('layouts.app')

@section('title', 'Affichage de la liste des produits')

@section('content')
<div class="container mt-5">

    <hr>
        <a href="{{route('logout')}}" class="btn btn-danger mb-4">Se deconnecter</a>
    </hr>


    <h2 class="mb-4">Détails des produits</h2>
    <hr>
        <a href="{{route('product.create')}}" class="btn btn-primary mb-4">Ajouter un produit</a>
    </hr>

    <table class="table table-striped table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Nom</th>
                <th scope="col">Référence</th>
                <th scope="col">Marque</th>
                <th scope="col">Unité de mesure</th>
                <th scope="col">Prix</th>
                <th scope="col">Description</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @php
                $ide = 1;
            @endphp
            @foreach ($products as $product)
                <tr>

                    <th scope="row">{{$ide}}</th>
                    <td>{{$product->name}}</td>
                    <td>{{$product->references}}</td>
                    <td>{{$product->brand}}</td>
                    <td>{{$product->unit_measure}}</td>
                    <td>{{$product->price . ' '.$product->value}} </td>
                    <td>{{$product->description}}</td>
                    <td>{{$product->action}}
                        <a href="{{ route('product.edit', $product->id) }}" class="btn btn-sm btn-primary">Modifier</a>
                        <form action="{{ route('product.destroy', $product->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @php
                    $ide+=1;
                @endphp
            @endforeach
        </tbody>
    </table>
    {{ $products->links() }}
</div>
@endsection

