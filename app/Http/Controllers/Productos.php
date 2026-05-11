<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\Routing\Matcher\RedirectableUrlMatcher;

class Productos extends Controller
{
    
    public function index()
    {
        $productos=Producto::paginate(2);
        return view("crud.index",compact("productos"));
    }

    public function create()
    {
        return view("crud.create");
    }

    public function store(Request $request)
    {
        //Modelo
        Producto::create($request->all());
        return redirect()->route("producto.index")->with('success','Producto creado exitosamente');
    }

    public function show(string $id)
    {
        $producto = Producto::findOrFail($id);
        return view("crud.show",compact("producto"));
    }

    public function edit(string $id)
    {
        $producto = Producto::findOrFail($id);
        return view("crud.edit",compact("producto"));
    }

    public function update(Request $request, string $id)
    {
        $producto = Producto::findOrFail($id);
        $producto->update($request->all());
        return redirect()->route("producto.index")->with('success','Producto actualizado exitosamente');    
    }

    public function destroy(string $id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();
        return redirect()->route("producto.index")->with('success','Producto eliminado exitosamente');
    }
}
