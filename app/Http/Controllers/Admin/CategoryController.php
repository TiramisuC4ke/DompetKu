<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'groups' => Category::ordered()->withCount('transactions')->get()->groupBy('type'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('category', [
            'type' => ['required', Rule::in(['income', 'expense'])],
            ...$this->rules($request->input('type')),
        ]);

        Category::create([...$data, 'position' => Category::max('position') + 1]);

        return redirect()->route('admin.categories.index')->with('status', "Kategori {$data['name']} ditambahkan.");
    }

    /** Jenis tidak bisa diubah karena transaksi lama akan berpindah dari pengeluaran ke pemasukan. */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($request->validateWithBag("category{$category->id}", $this->rules($category->type, $category)));

        return redirect()->route('admin.categories.index')->with('status', 'Kategori diperbarui.');
    }

    public function toggle(Category $category): RedirectResponse
    {
        if ($category->is_active && Category::active()->where('type', $category->type)->count() === 1) {
            return redirect()->route('admin.categories.index')
                ->with('warning', 'Minimal satu kategori harus aktif untuk setiap jenis.');
        }

        $category->update(['is_active' => ! $category->is_active]);

        return redirect()->route('admin.categories.index')->with('status', $category->is_active
            ? "Kategori {$category->name} aktif kembali."
            : "Kategori {$category->name} disembunyikan dari form. Catatan lama tetap ada.");
    }

    private function rules(mixed $type, ?Category $category = null): array
    {
        return [
            'name' => ['required', 'string', 'max:40', Rule::unique('categories')->where('type', $type)->ignore($category)],
            'icon' => ['required', Rule::in(Category::ICONS)],
            'color' => ['required', Rule::in(array_keys(Category::COLORS))],
        ];
    }
}
