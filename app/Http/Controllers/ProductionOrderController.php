<?php

namespace App\Http\Controllers;

use App\Models\ProductionOrder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductionOrdersImport; // Pastikan class import ini sudah Anda buat

class ProductionOrderController extends Controller
{
    /**
     * Menampilkan daftar semua production order.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $productionOrders = ProductionOrder::latest()->paginate(15);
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
        // Path view diubah ke direktori 'Produksi'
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
        // Path view diubah ke direktori 'Produksi' (asumsi ada file show.blade.php)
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
        // Path view diubah ke direktori 'Produksi'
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

    // --- FUNGSI UNTUK IMPORT EXCEL ---

    /**
     * Menampilkan form untuk upload file excel.
     *
     * @return \Illuminate\View\View
     */
    public function showImportForm()
    {
        // Path view diubah ke direktori 'Produksi' (asumsi ada file import.blade.php)
        return view('Produksi.import');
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
            // Tangani error, misalnya format excel tidak sesuai atau error lainnya
            return back()->withErrors(['error' => 'Terjadi kesalahan saat mengimpor data: ' . $e->getMessage()]);
        }
    }
}
