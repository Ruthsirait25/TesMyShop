<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $page = (int) $request->get('page', 1);
        $perPage = 10;

        $query = Product::orderBy('created_at', 'desc');

        if ($q) {
            $query->where('name', 'like', "%{$q}%");
        }

        $total = $query->count();
        $products = $query->skip(($page-1)*$perPage)->take($perPage)->get();

        // load categories
        $categories = Category::all(['_id','name']);

        return Inertia::render('Products/Index', [
            'products' => $products,
            'categories' => $categories,
            'pagination' => [
                'page' => $page,
                'perPage' => $perPage,
                'total' => $total,
            ]
        ]);
    }

    public function create()
    {
        $categories = Category::all();
        return Inertia::render('Products/Form', [
            'product' => null,
            'categories' => $categories,
            'mode' => 'create'
        ]);
    }

    public function store(Request $request)
    {
        $this->validateRequest($request);

        $payload = $request->only([
            'name','sku','category_id','stock','price','price_special','cost_price','type','variants','status','images'
        ]);

        $payload['created_at'] = now();
        $payload['updated_at'] = now();

        Product::create($payload);

        return redirect()->route('products.index')->with('success','Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return Inertia::render('Products/Form', [
            'product' => $product,
            'categories' => $categories,
            'mode' => 'edit'
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->validateRequest($request, $id);

        $product = Product::findOrFail($id);
        $payload = $request->only([
            'name','sku','category_id','stock','price','price_special','cost_price','type','variants','status','images'
        ]);
        $payload['updated_at'] = now();
        $product->update($payload);

        return redirect()->route('products.index')->with('success','Produk berhasil diupdate');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('products.index')->with('success','Produk berhasil dihapus');
    }

    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);
        $product->status = !$product->status;
        $product->save();
        return response()->json(['status' => $product->status]);
    }

    protected function validateRequest(Request $request, $id = null)
    {
        $rules = [
            'name' => 'required|string|min:3|max:255',
            'sku' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products','sku')->ignore($id ? $id : null)
            ],
            'category_id' => 'required',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'price_special' => 'nullable|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'type' => 'required|in:Digital,Fisik',
            'status' => 'nullable|boolean'
        ];

        $request->validate($rules);
    }
}
