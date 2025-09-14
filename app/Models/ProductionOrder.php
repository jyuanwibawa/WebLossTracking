<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductionOrder
 *
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $basic_start_date
 * @property string|null $order_number
 * @property string|null $order_type
 * @property string|null $production_supervisor
 * @property string|null $material_code
 * @property string|null $plant_code
 * @property string|null $production_version
 * @property float|null $order_quantity
 * @property float|null $delivered_quantity
 * @property float|null $confirmed_yield_quantity
 * @property string|null $unit_of_measure
 * @property string|null $system_status
 * @property string|null $trouble_category
 * @property string|null $trouble_description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class ProductionOrder extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     *
     * @var string
     */
    protected $table = 'production_orders';

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'basic_start_date',
        'order_number',
        'order_type',
        'production_supervisor',
        'material_code',
        'plant_code',
        'production_version',
        'order_quantity',
        'delivered_quantity',
        'confirmed_yield_quantity',
        'unit_of_measure',
        'system_status',
        'trouble_category',
        'trouble_description',
    ];

    /**
     * Tipe data native untuk atribut-atribut model.
     * Berguna untuk mengubah tipe data saat mengambil atau menyimpan.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'basic_start_date' => 'date',
        'order_quantity' => 'decimal:4',
        'delivered_quantity' => 'decimal:4',
        'confirmed_yield_quantity' => 'decimal:4',
    ];
}
