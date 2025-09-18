@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Ajouter un produit</h2>
    <hr>

    <form action="{{route('product.store')}}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="Name" class="form-label">Nom du produit</label>
            <input type="text" name="name" id="name" class="form-control">
        </div>

        <div class="mb-3">
            <label for="References" class="form-label">References</label>
            <input type="text" name="references" id="references" class="form-control">
        </div>

        <div class="mb-3">
            <label for="Brand" class="form-label">Marque</label>
            <input type="text" name="brand" id="brand" class="form-control">
        </div>

        <div class="mb-3">
            <label for="UnitMeasure" class="form-label">Unite de mesure</label>
            <input type="text" name="unit_measure" id="unit_measure" class="form-control">
        </div>

        <div class="mb-3">
            <label for="Price" class="form-label">Prix</label>
            <input type="number" name="price" id="price" class="form-control">
        </div>

        <div class="mb-3">
            <label for="Value" class="form-label">Valeur</label>
            <input type="text" name="value" id="value" class="form-control">
        </div>

        <div class="mb-3">
            <label for="Description" class="form-label">Description</label>
            <input type="text" name="description" id="description" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Ajouter ce produit</button>
        <br></br>
        <a href="{{route('product.index')}}" class="btn btn-danger">Revenir a la liste</a>
        <br></br>
    </form>

</div>
@endsection
