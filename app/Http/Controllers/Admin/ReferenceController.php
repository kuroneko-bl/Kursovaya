<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Platform;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReferenceController extends Controller
{
    public function index(): View
    {
        return view('admin.references.index', [
            'categories' => Category::query()->orderBy('name')->get(),
            'brands' => Brand::query()->orderBy('name')->get(),
            'platforms' => Platform::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $model = $this->modelFor($type);
        $validated = $request->validate(['name' => ['required', 'string', 'max:100']]);
        $model::query()->create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return back()->with('success', 'Раздел справочника добавлен.');
    }

    public function destroy(string $type, int $reference): RedirectResponse
    {
        $model = $this->modelFor($type);
        $record = $model::query()->findOrFail($reference);

        if ($record->products()->exists()) {
            return back()->withErrors(['reference' => 'Нельзя удалить значение, которое используется в товарах.']);
        }

        $record->delete();

        return back()->with('success', 'Значение удалено.');
    }

     
    private function modelFor(string $type): string
    {
        return match ($type) {
            'categories' => Category::class,
            'brands' => Brand::class,
            'platforms' => Platform::class,
            default => abort(404),
        };
    }
}
