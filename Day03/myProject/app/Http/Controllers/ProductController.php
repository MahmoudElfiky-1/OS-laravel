<?php

namespace App\Http\Controllers;

use App\Models\ProductModel;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Products;
use Illuminate\Http\Request;

use function Ramsey\Uuid\v1;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $products=file_get_contents(database_path('products.json'));
        // $products=json_decode($products);
        // return view('welcome',['products'=>$products]);

        //ORM
        // $products=ProductModel::all();

        // qiery builder
        $products=DB::table('products')->get();
        return view('components.products.index',['products'=>$products]);
        // return view('components.products.index',compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('components.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Products $request)
    {
        $products=$request->validated();

        //ORM
        // ProductModel::create($products);


        // query builder
         DB::table('products')->insert($products);
        return redirect()->route('products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product=DB::table('products')->find($id);
        return view('components.products.show',['product'=>$product]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product=DB::table('products')->find($id);
        return view('components.products.edit',compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Products $request, string $id)
    {
        $products=$request->validated();

        //ORM
        // ProductModel::where('id',$id)->update($products)

        //query builder;
        DB::table('products')->where('id',$id)->update($products);
        return redirect()->route('products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //ORM
        // ProductModel::destroy($id);

        //query builder
        DB::table('products')->where('id',$id)->delete();
        return redirect()->route('products.index');
    }
}
