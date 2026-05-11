@extends("layouts.main")
@section("contenido")
<div class="container mt-5">
    <div class="row">
        <div class="col-md-5 border p-5">
            <h2 class="text-center">Detalles del producto a eliminar</h2>
            <h6 class="text-center">Una vez eliminado el producto no padra ser recuperado</h6>
            <hr>
            <p><strong>Nombre:</strong> {{ $producto->nombre }}</p>
            <p><strong>Precio:</strong> {{ $producto->precio}}</p>
            <p><strong>Stock:</strong> {{ $producto->stock }}</p>
            <form action="{{ route("producto.destroy", $producto->id) }}" method="post">
                @csrf
                @method("delete")
                <button class="btn btn-danger mt-3 ">ELiminar</button>
                <a href="{{ route("producto.index") }}" class="btn btn-outline-secondary mt-3">Cancelar</a>
            </form>
                     
        </div>
    </div>
</div>
@endsection