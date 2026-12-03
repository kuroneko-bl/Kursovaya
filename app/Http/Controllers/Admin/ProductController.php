<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Platform;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()->with(['category', 'brand', 'platform'])->latest()->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.products.form', $this->formData(new Product));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $validated['slug'] = Str::slug($validated['name']).'-'.Str::lower(Str::random(5));
        $validated['is_active'] = $request->boolean('is_active');

        // Laravel сохраняет загруженный файл автоматически в storage/app/public/products.
        // Имя файла генерируется автоматически — администратору не нужно переименовывать его.
        $imagePath = $request->file('image')->store('products', 'public');
        if ($imagePath === false) {
            return back()->withInput()->withErrors(['image' => 'Не удалось сохранить изображение. Проверьте права на папку storage.']);
        }
        $validated['image_path'] = $imagePath;
        unset($validated['image']);

        Product::query()->create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Товар добавлен.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', $this->formData($product));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            // Сначала сохраняем новое изображение. Старое удаляем только после успешной записи.
            $newImagePath = $request->file('image')->store('products', 'public');
            if ($newImagePath === false) {
                return back()->withInput()->withErrors(['image' => 'Не удалось сохранить изображение. Проверьте права на папку storage.']);
            }

            $oldImagePath = $product->image_path;
            $validated['image_path'] = $newImagePath;
            if ($oldImagePath) {
                Storage::disk('public')->delete($oldImagePath);
            }
        }
        unset($validated['image']);

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Изменения сохранены.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        $product->delete();

        return back()->with('success', 'Товар удалён из каталога.');
    }

     
    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
            'brands' => Brand::query()->orderBy('name')->get(),
            'platforms' => Platform::query()->orderBy('name')->get(),
        ];
    }

     
    private function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'sku' => ['required', 'string', 'max:80', Rule::unique('products', 'sku')->ignore($product?->id)],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'brand_id' => ['required', 'integer', 'exists:brands,id'],
            'platform_id' => ['nullable', 'integer', 'exists:platforms,id'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            // При создании фото обязательно; при редактировании можно оставить старое.
            'image' => [$product ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }
}
