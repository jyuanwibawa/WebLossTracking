<?php

namespace App\Http\Controllers;

use App\Models\ProductionOrder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductionOrdersImport;
use App\Exports\ProductionOrdersExport; // Ditambahkan untuk fungsi export
use Illuminate\Support\Facades\Log;

class ProductionOrderController extends Controller
{
    /**
     * Menampilkan daftar semua production order dengan fungsionalitas pencarian.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Ambil kata kunci pencarian dari request
        $search = $request->input('search');

        // Mulai membangun query
        $query = ProductionOrder::query();

        // Jika ada kata kunci pencarian, tambahkan kondisi WHERE
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('plant_code', 'like', "%{$search}%")
                    ->orWhere('trouble_category', 'like', "%{$search}%")
                    ->orWhere('trouble_description', 'like', "%{$search}%");
            });
        }

        // Ambil data, urutkan berdasarkan tanggal terbaru, lalu paginasi
        $productionOrders = $query->latest('basic_start_date')
            ->paginate(15)
            ->withQueryString();

        // Path view diubah ke direktori 'Produksi'
        return view('Produksi.index', compact('productionOrders'));
    }

    /**
     * Menampilkan form untuk membuat production order baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('Produksi.create');
    }

    /**
     * Menyimpan production order baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'basic_start_date' => 'required|date',
            'order_number' => 'required|string|max:255|unique:production_orders',
            'order_type' => 'nullable|string|max:100',
            'production_supervisor' => 'nullable|string|max:255',
            'material_code' => 'nullable|string|max:255',
            'plant_code' => 'nullable|string|max:100',
            'production_version' => 'nullable|string|max:50',
            'order_quantity' => 'required|numeric|min:0',
            'delivered_quantity' => 'nullable|numeric|min:0',
            'confirmed_yield_quantity' => 'nullable|numeric|min:0',
            'unit_of_measure' => 'nullable|string|max:50',
            'system_status' => 'nullable|string|max:100',
            'trouble_category' => 'nullable|string|max:255',
            'trouble_description' => 'nullable|string',
        ]);

        ProductionOrder::create($validatedData);

        return redirect()->route('production-orders.index')->with('success', 'Production Order berhasil dibuat.');
    }

    /**
     * Menampilkan detail satu production order.
     *
     * @param  \App\Models\ProductionOrder  $productionOrder
     * @return \Illuminate\View\View
     */
    public function show(ProductionOrder $productionOrder)
    {
        return view('Produksi.show', compact('productionOrder'));
    }

    /**
     * Menampilkan form untuk mengedit production order.
     *
     * @param  \App\Models\ProductionOrder  $productionOrder
     * @return \Illuminate\View\View
     */
    public function edit(ProductionOrder $productionOrder)
    {
        return view('Produksi.edit', compact('productionOrder'));
    }

    /**
     * Mengupdate production order di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ProductionOrder  $productionOrder
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, ProductionOrder $productionOrder)
    {
        $validatedData = $request->validate([
            'basic_start_date' => 'required|date',
            'order_number' => 'required|string|max:255|unique:production_orders,order_number,' . $productionOrder->id,
            'order_type' => 'nullable|string|max:100',
            'production_supervisor' => 'nullable|string|max:255',
            'material_code' => 'nullable|string|max:255',
            'plant_code' => 'nullable|string|max:100',
            'production_version' => 'nullable|string|max:50',
            'order_quantity' => 'required|numeric|min:0',
            'delivered_quantity' => 'nullable|numeric|min:0',
            'confirmed_yield_quantity' => 'nullable|numeric|min:0',
            'unit_of_measure' => 'nullable|string|max:50',
            'system_status' => 'nullable|string|max:100',
            'trouble_category' => 'nullable|string|max:255',
            'trouble_description' => 'nullable|string',
        ]);

        $productionOrder->update($validatedData);

        return redirect()->route('production-orders.index')->with('success', 'Production Order berhasil diperbarui.');
    }

    /**
     * Menghapus production order dari database.
     *
     * @param  \App\Models\ProductionOrder  $productionOrder
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(ProductionOrder $productionOrder)
    {
        $productionOrder->delete();
        return redirect()->route('production-orders.index')->with('success', 'Production Order berhasil dihapus.');
    }

    /**
     * Menjalankan proses impor dari file excel.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        try {
            Excel::import(new ProductionOrdersImport, $request->file('file'));
            return redirect()->route('production-orders.index')->with('success', 'Data berhasil diimpor!');
        } catch (\Exception $e) {
            Log::error('Gagal impor data produksi: ' . $e->getMessage());
            return redirect()->route('production-orders.index')->with('error', 'Gagal mengimpor data. Pastikan format file Anda sudah benar.');
        }
    }

    /**
     * Menangani ekspor data ke file Excel.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function export(Request $request)
    {
        $search = $request->input('search');
        $fileName = 'production-orders-' . date('Y-m-d-His') . '.xlsx';
        return Excel::download(new ProductionOrdersExport($search), $fileName);
    }
}
