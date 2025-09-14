<?php

namespace App\Imports;

use App\Models\ProductionOrder;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ProductionOrdersImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Kunci array di bawah ini ('basic_start_date', 'order', 'material', dll.)
        // sekarang sudah disesuaikan agar cocok dengan header di file Excel Anda
        // setelah diubah secara otomatis oleh Maatwebsite/Excel.
        return new ProductionOrder([
            'basic_start_date'        => isset($row['basic_start_date']) ? Date::excelToDateTimeObject($row['basic_start_date']) : null,
            'order_number'            => $row['order'] ?? null,
            'order_type'              => $row['order_type'] ?? null,
            'production_supervisor'   => $row['production_supervisor'] ?? null,
            'material_code'           => $row['material'] ?? null,
            'plant_code'              => $row['plant'] ?? null,
            'production_version'      => $row['production_version'] ?? null,
            'order_quantity'          => $row['order_quantity_gmein'] ?? null,
            'delivered_quantity'      => $row['delivered_quantity_gmein'] ?? null,
            'confirmed_yield_quantity' => $row['confirmed_yield_quantity_gmein'] ?? null,
            'unit_of_measure'         => $row['unit_of_measure_gmein'] ?? null,
            'system_status'           => $row['system_status'] ?? null,

            // Kolom-kolom ini akan diimpor jika ada di file Excel Anda.
            // Pastikan headernya adalah 'trouble_category' dan 'trouble_description'.
            'trouble_category'        => $row['trouble_category'] ?? null,
            'trouble_description'     => $row['trouble_description'] ?? null,
        ]);
    }
}
