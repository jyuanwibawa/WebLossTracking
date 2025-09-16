<?php

namespace App\Exports;

use App\Models\ProductionOrder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class ProductionOrdersExport implements FromCollection, WithHeadings, WithMapping
{
    protected $search;

    public function __construct($search)
    {
        $this->search = $search;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Logika query ini menyalin logika dari controller
        // untuk memastikan data yang diekspor sesuai dengan yang dicari.
        $query = ProductionOrder::query();
        $search = $this->search;

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('plant_code', 'like', "%{$search}%")
                    ->orWhere('trouble_category', 'like', "%{$search}%")
                    ->orWhere('trouble_description', 'like', "%{$search}%");
            });
        }

        return $query->latest('basic_start_date')->get();
    }

    /**
     * Menentukan header untuk file Excel.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Basic Start Date',
            'Order Number',
            'Order Type',
            'System Status',
            'Material Code',
            'Plant',
            'Production Supervisor',
            'Production Version',
            'Order Quantity',
            'Delivered Quantity',
            'Confirmed Yield',
            'Unit',
            'Trouble Category',
            'Trouble Description',
        ];
    }

    /**
     * Memetakan data dari setiap baris.
     *
     * @param mixed $order
     * @return array
     */
    public function map($order): array
    {
        return [
            Carbon::parse($order->basic_start_date)->format('Y-m-d'),
            $order->order_number,
            $order->order_type,
            $order->system_status,
            $order->material_code,
            $order->plant_code,
            $order->production_supervisor,
            $order->production_version,
            $order->order_quantity,
            $order->delivered_quantity,
            $order->confirmed_yield_quantity,
            $order->unit_of_measure,
            $order->trouble_category,
            $order->trouble_description,
        ];
    }
}
