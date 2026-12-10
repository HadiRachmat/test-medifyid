<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Constants\constant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\MasterItem;

class CategoryController extends Controller
{
    /**
     * READ - Menampilkan semua Category.
     */
    public function index(Request $request)
    {
        $categories = Category::query()
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->when($request->filled('kode'), function ($query) use ($request) {
                $query->where('kode', 'like', '%' . $request->kode . '%');
            })
            ->latest()
            ->get();

        return view('category.index', compact('categories')); 
    }

    /**
     * CREATE - Menampilkan form tambah Category.
     */
    public function create()
    {
        return view('category.create');
    }

    /**
     * CREATE - Menyimpan Category baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'kode' => 'required|string|max:255|unique:table_category,kode',

            'description' => 'nullable|string|max:255',

            'type' => [
                'required',
                'integer',
                Rule::in([
                    constant::CATEGORY_MEDICAL_TABLET,
                    constant::CATEGORY_MEDICAL_SYRUP,
                    constant::CATEGORY_MEDICAL_INJECTION,
                ]),
            ],
        ]);

        Category::create($validated);

        return redirect()
            ->route('category.index')
            ->with('success', 'Category berhasil ditambahkan.');
    }

    /**
     * READ - Menampilkan detail Category.
     */
    public function show(Category $category)
    {
        $category->load('MasterItems.categories');

        return view('category.show', compact('category'));
    }

    /**
     * UPDATE - Menampilkan form edit Category.
     */
    public function edit(Category $category)
    {
        return view('category.edit', compact('category'));
    }

    /**
     * UPDATE - Memperbarui Category.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'kode' => 'required|string|max:255|unique:table_category,kode,' . $category->id,

            'description' => 'nullable|string|max:255',

            'type' => [
                'required',
                'integer',
                Rule::in([
                    constant::CATEGORY_MEDICAL_TABLET,
                    constant::CATEGORY_MEDICAL_SYRUP,
                    constant::CATEGORY_MEDICAL_INJECTION,
                ]),
            ],
        ]);

        $category->update($validated);

        return redirect()
            ->route('category.index')
            ->with('success', 'Category berhasil diperbarui.');
    }

    /**
     * DELETE - Menghapus Category.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('category.index')
            ->with('success', 'Category berhasil dihapus.');
    }

    public function print(Category $category)
    {
        $category->load('MasterItems');

        $pdf = Pdf::loadView('category.print', [
            'category' => $category,
            'printedAt' => now(),
        ]);

        $filename = 'kategori-' . ($category->kode ?: $category->id) . '.pdf';

        return $pdf->stream($filename);
    }

    public function exportExcel()
    {
        $items = MasterItem::with('categories')->orderBy('kode')->get();
        $filename = 'master-items-' . now()->format('Ymd-His') . '.xls';

        return response()->streamDownload(function () use ($items) {
            echo "\xEF\xBB\xBF";

            $output = fopen('php://output', 'w');

            fputcsv($output, ['No', 'Nama kategori (terpisah koma)', 'Nama items', 'Nama supplier', 'Harga', 'Laba', 'Harga jual'], "\t");

            foreach ($items as $index => $item) {
                $categoryNames = $item->categories
                    ->pluck('name')
                    ->filter()
                    ->implode(', ');

                fputcsv($output, [
                    $index + 1,
                    $categoryNames ?: '-',
                    $item->nama,
                    $item->supplier,
                    $item->harga_beli,
                    $item->laba,
                    round($item->harga_beli + ($item->harga_beli * $item->laba / 100)),
                ], "\t");
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }
}
