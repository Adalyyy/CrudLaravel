@extends('layouts.main')
@section("contenido")
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-7">
                <h2>Crear un nuevo producto</h2>
                <form action="{{ route("producto.store") }}" method="post">
                    @csrf
                    @method("post")
                    <div class="form-group col-md-3 ">
                        <label for="nombre">Nombre</label>
                        <input 
                            required
                            type="text" 
                            id="nombre" 
                            name="nombre" 
                            placeholder="Nombre del producto"
                            class="form-control text-center">
                    </div>

                    <div class="form-group col-md-3">
                        <label for="precio">Precio</label>
                        <input 
                            required
                            type="number" 
                            id="precio" 
                            name="precio" 
                            step="0.01"
                            placeholder="Precio del producto"
                            class="form-control">
                    </div>

                    <div class="form-group col-md-3">
                        <label for="stock">Stock</label>
                        <input 
                            required
                            type="number" 
                            id="stock" 
                            name="stock" 
                            placeholder="Cantidad del stock"
                            class="form-control">
                    </div>
                    <button class="btn btn-success mt-3">Guardar</button>
                    <a href="{{ route("producto.index") }}" class="btn btn-outline-success mt-3">Vover</a>
        
                </form>
            </div>
        </div>
    </div>
@endsection