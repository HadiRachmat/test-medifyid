<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MasterItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    
public function search(Request $request)
{
    $data_search = MasterItem::query();

    // Filter berdasarkan kode
    if ($request->filled('kode')) {
        $data_search->where('kode', $request->kode);
    }

    // Filter berdasarkan nama
    if ($request->filled('nama')) {
        $data_search->where(
            'nama',
            'LIKE',
            '%' . $request->nama . '%'
        );
    }

    // Filter harga minimum
    if ($request->filled('hargamin')) {
        $data_search->where(
            'harga_beli',
            '>=',
            $request->hargamin
        );
    }

    // Filter harga maksimum
    if ($request->filled('hargamax')) {
        $data_search->where(
            'harga_beli',
            '<=',
            $request->hargamax
        );
    }

    // Mengambil data untuk ditampilkan,
    $data_search = $data_search
        ->select(
            'kode',
            'nama',
            'jenis',
            'harga_beli',
            'laba',
            'supplier',
            'foto'
        )
        ->orderBy('id')
        ->get();

    return response()->json([
        'status' => 200,
        'data' => $data_search
    ]);
}


    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = MasterItem::with('categories')->findOrFail($id);
        }

        $data['item'] = $item;
        $data['method'] = $method;
        $data['categories'] = Category::orderBy('name')->get();

        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::with('categories')->where('kode', $kode)->firstOrFail();

        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'harga_beli' => 'required|integer',
            'laba' => 'required|integer',
            'supplier' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'categories' => 'nullable|array',
            'categories.*' => 'integer|exists:table_category,id',
        ]);

        if ($method == 'new') {
            $data_item = new MasterItem;

            $kode = MasterItem::count('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            sleep(3);
        } else {
            $data_item = MasterItem::findOrFail($id);
            $kode = $data_item->kode;
        }

        $data_item->nama = $validated['nama'];
        $data_item->harga_beli = $validated['harga_beli'];
        $data_item->laba = $validated['laba'];
        $data_item->kode = $kode;
        $data_item->supplier = $validated['supplier'];
        $data_item->jenis = $validated['jenis'];

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('items', 'public');

            if ($method != 'new' && $data_item->foto) {
                Storage::disk('public')->delete($data_item->foto);
            }

            $data_item->foto = $foto;
        }

        $data_item->save();
        $data_item->categories()->sync($request->input('categories', []));

        return redirect('master-items');
    }

    public function delete($id)
    {
        $item = MasterItem::findOrFail($id);

        if ($item->foto) {
            Storage::disk('public')->delete($item->foto);
        }

        $item->delete();

        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();

        foreach ($data as $item) {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'];

        $random = rand(0, 4);

        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'];

        $random = rand(0, 4);

        return $array[$random];
    }
}
