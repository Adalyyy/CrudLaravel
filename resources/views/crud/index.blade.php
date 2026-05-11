@extends("layouts.main")
@section("contenido")
<div class="container mt-5">
    <div class="row">
        <div class="col-md-7">
            <h2 class="text-center">Mi crud de productos</h2>
            @if (session('success'))
                <div class="alert alert-success">
                    {{ (session('success')) }}
                </div>
                
            @endif
            <hr>
            <a href="{{ route("producto.create") }}" class="btn btn-outline-info">Agregar Producto</a>
            

            <table class="table table-bordered text-center mt-3">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Editar</th>
                        <th>Eliminar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($productos as $item)
                    <tr>
                        <td>{{ $item->nombre }}</td>
                        <td>{{ $item->precio }}</td>
                        <td>{{ $item->stock }}</td>
                        <td>
                            <a href="{{ route("producto.edit", $item->id) }}" class="btn btn-outline-warning">Editar</a>
                        </td> 
                        <td>
                            <a href="{{ route("producto.show", $item->id) }}" class="btn btn-outline-danger">x</a>
                        </td>
                         
                    </tr>
                </tbody>
                @endforeach
            </table>
            {{ $productos->links() }}
        </div>
    </div>
</div>

@endsection