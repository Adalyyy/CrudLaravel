@extends("layouts.main")
@section("contenido")
<div class="container mt-5">
    <div class="row">
        <div class="col-md-7">
            <h2 class="text-center">Actualizar productos</h2>
            <form action="{{ route("producto.update", $producto->id) }}" method="post">
                @csrf
                @method("put")

                <div class="form-group col-md-3">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" required value="{{ $producto->nombre }}">
                </div>


                <div class="form-group col-md-3">
                    <label for="precio">Precio</label>
                    <input type="number" id="precio" name="precio" class="form-control" step="0.01" required value="{{ $producto->precio }}">
                </div>

                <div class="form-group col-md-3">
                    <label for="stock">Stock</label>
                    <input type="number" id="stock" name="stock" class="form-control" required value="{{ $producto->stock }}">
                </div>

                <button class="btn btn-success mt-3" >Actualizar</button>
                <a href="{{ route("producto.index") }}" class="btn btn-outline-success mt-3">Vover</a>

            </form>
        </div>
    </div>
</div>

@endsection