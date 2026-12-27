<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public const PRESET_IMAGES = [
        'images/products/ayam-original.jpg' => 'Ayam Original',
        'images/products/ayam-crispy.jpg' => 'Ayam Crispy (Paha)',
        'images/products/ayam-dada.jpg' => 'Ayam Goreng Dada/Paha',
        'images/products/ayam-fillet.jpg' => 'Ayam Fillet / Katsu',
        'images/products/kulit-crispy.jpg' => 'Kulit Crispy',
        'images/products/nasi-putih.jpg' => 'Nasi Putih',
    ];

    public function index(Request $request)
    {
        $query = Product::with('category')
            ->when($request->search, fn ($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->when($request->category_id, fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->stock === 'low', fn ($q) => $q->where('stock', '<=', 10))
            ->when($request->stock === 'out', fn ($q) => $q->where('stock', 0))
            ->when($request->status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($request->status === 'inactive', fn ($q) => $q->where('is_active', false));

        match ($request->sort) {
            'price' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'stock' => $query->orderBy('stock'),
            default => $query->latest(),
        };

        $products = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $presetImages = self::PRESET_IMAGES;

        return view('products.form', compact('categories', 'presetImages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_preset' => 'nullable|string',
        ]);

        $imagePath = $this->resolveImage($request);

        Product::create([
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock' => $data['stock'],
            'is_active' => $request->boolean('is_active'),
            'image' => $imagePath,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $presetImages = self::PRESET_IMAGES;

        return view('products.form', compact('product', 'categories', 'presetImages'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_preset' => 'nullable|string',
            'remove_image' => 'nullable|boolean',
        ]);

        $imagePath = $this->resolveImage($request, $product->image);

        $product->update([
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock' => $data['stock'],
            'is_active' => $request->boolean('is_active'),
            'image' => $imagePath,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->saleItems()->exists()) {
            return back()->with('error', 'Produk memiliki riwayat transaksi dan tidak dapat dihapus. Nonaktifkan produk sebagai gantinya.');
        }

        $this->deleteUploadedImage($product->image);
        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    private function resolveImage(Request $request, ?string $currentImage = null): ?string
    {
        if ($request->boolean('remove_image')) {
            $this->deleteUploadedImage($currentImage);

            return null;
        }

        if ($request->hasFile('image_file')) {
            $this->deleteUploadedImage($currentImage);
            $dir = public_path('images/products/uploads');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('image_file');
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);

            return 'images/products/uploads/' . $filename;
        }

        $preset = $request->input('image_preset');
        if ($preset && array_key_exists($preset, self::PRESET_IMAGES)) {
            if ($currentImage && $currentImage !== $preset) {
                $this->deleteUploadedImage($currentImage);
            }

            return $preset;
        }

        return $currentImage;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'images/products/uploads/')) {
            $fullPath = public_path($path);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }
}
