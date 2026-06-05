<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Season;
use App\Http\Requests\ProductRequest;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(6);
        return view('products.index', compact('products'));
    }

    public function search(Request $request)
    {
        $query = Product::query();

        $keyword = $request->input('keyword');
        if (!empty($keyword)) {
            $query->where('name', 'like', '%' . $keyword . '%');
        }

        $sort = $request->input('sort');
        if ($sort === 'high') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'low') {
            $query->orderBy('price', 'asc');
        }

        $products = $query->paginate(6);
        $products->appends(['keyword' => $keyword, 'sort' => $sort]);
        return view('products.index', compact('products', 'keyword', 'sort'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $seasons = Season::all();
        return view('products.show', compact('product', 'seasons'));
    }

    public function update(ProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->name = $request->input('name');
        $product->price = $request->input('price');
        $product->description = $request->input('description');

        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products', 'public');
        }
        $product->save();

        $product->seasons()->sync($request->input('seasons'));

        return redirect('/products');
    }
    
    public function destroy($id)
    {
        $product =Product::findOrFail($id);
        $product->delete();
        return redirect('/products');
    }

    public function create()
    {
        $seasons = Season::all();
        return view('products.register', compact('seasons'));
    }

    public function store(ProductRequest $request)
    {
        $imagePath = $request->file('image')->store('products', 'public');

        $product = Product::create([
            'name' => $request->input('name'),
            'price' => $request->input('price'),
            'image' => $imagePath,
            'description' => $request->input('description'),
        ]);

        $product->seasons()->attach($request->input('seasons'));

        return redirect('/products');
    }
}
