<?php

namespace App\Http\Controllers;

use App\Models\categories;
use App\Models\product;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
        public function index()
{
   $products = Product::all();

   return view('product.index', compact('products'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {   
     // 
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
   $request->validate([
       'category_id' => 'required',
       'name' => 'required',
       'price' => 'required',
       'stock' => 'required'
   ]);

   Product::create([
       'category_id' => $request->category_id,
       'name' => $request->name,
       'price' => $request->price,
       'stock' => $request->stock
   ]);

   return redirect()->route('product.index')
                    ->with('success', 'Data berhasil ditambahkan');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
{
    $product->update([
        'name' => $request->name,
        'price' => $request->price,
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
