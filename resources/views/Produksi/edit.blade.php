@extends('layouts.app')

@section('content')
<style>
    /* Styles are inherited from create.blade.php for consistency */
    .content-area {
        flex: 1;
        padding: 32px;
        background-color: #F9FAFB;
        font-family: 'Inter', sans-serif;
    }

    .card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .header-container h1 {
        font-size: 1.875rem;
        font-weight: 700;
        color: #1F2937;
    }

    .btn {
        padding: 8px 16px;
        color: #ffffff;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.2s ease;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        display: inline-flex;
        align-items: center;
        border: none;
        cursor: pointer;
    }

    .btn i {
        margin-right: 8px;
    }

    .btn-gray {
        background-color: #6B7280;
    }

    .btn-gray:hover {
        background-color: #4B5563;
    }

    .btn-blue {
        background-color: #2563EB;
    }

    .btn-blue:hover {
        background-color: #1D4ED8;
    }

    .form-card {
        padding: 32px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-label {
        margin-bottom: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151;
    }

    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #D1D5DB;
        border-radius: 6px;
        font-size: 1rem;
        color: #1F2937;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #2563EB;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
    }

    .form-textarea {
        resize: vertical;
        min-height: 120px;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 16px;
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid #E5E7EB;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<main class="content-area">
    {{-- Header --}}
    <div class="header-container">
        <h1>Edit Data Produksi</h1>
        <a href="{{ route('data-management') }}" class="btn btn-gray">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Form Card --}}
    <div class="card">
        <form action="{{ route('production-orders.update', $productionOrder->id) }}" method="POST" class="form-card">
            @csrf
            @method('PUT') {{-- Use PUT method for updating --}}

            <div class="form-grid">
                {{-- Basic Start Date --}}
                <div class="form-group">
                    <label for="basic_start_date" class="form-label">Start Date</label>
                    <input type="date" id="basic_start_date" name="basic_start_date" class="form-input"
                        value="{{ old('basic_start_date', \Carbon\Carbon::parse($productionOrder->basic_start_date)->format('Y-m-d')) }}"
                        required>
                </div>

                {{-- Order Number --}}
                <div class="form-group">
                    <label for="order_number" class="form-label">Order Number</label>
                    <input type="text" id="order_number" name="order_number" class="form-input"
                        placeholder="e.g., 1002345" value="{{ old('order_number', $productionOrder->order_number) }}"
                        required>
                </div>

                {{-- Order Type --}}
                <div class="form-group">
                    <label for="order_type" class="form-label">Order Type</label>
                    <input type="text" id="order_type" name="order_type" class="form-input" placeholder="e.g., ZP01"
                        value="{{ old('order_type', $productionOrder->order_type) }}">
                </div>

                {{-- Production Supervisor --}}
                <div class="form-group">
                    <label for="production_supervisor" class="form-label">Production Supervisor</label>
                    <input type="text" id="production_supervisor" name="production_supervisor" class="form-input"
                        placeholder="e.g., J. Doe"
                        value="{{ old('production_supervisor', $productionOrder->production_supervisor) }}">
                </div>

                {{-- Material Code --}}
                <div class="form-group">
                    <label for="material_code" class="form-label">Material Code</label>
                    <input type="text" id="material_code" name="material_code" class="form-input"
                        placeholder="e.g., RM-001" value="{{ old('material_code', $productionOrder->material_code) }}">
                </div>

                {{-- Plant Code --}}
                <div class="form-group">
                    <label for="plant_code" class="form-label">Plant</label>
                    <input type="text" id="plant_code" name="plant_code" class="form-input" placeholder="e.g., 1100"
                        value="{{ old('plant_code', $productionOrder->plant_code) }}">
                </div>

                {{-- Production Version --}}
                <div class="form-group">
                    <label for="production_version" class="form-label">Production Version</label>
                    <input type="text" id="production_version" name="production_version" class="form-input"
                        placeholder="e.g., 0001"
                        value="{{ old('production_version', $productionOrder->production_version) }}">
                </div>

                {{-- System Status --}}
                <div class="form-group">
                    <label for="system_status" class="form-label">System Status</label>
                    <input type="text" id="system_status" name="system_status" class="form-input"
                        placeholder="e.g., REL" value="{{ old('system_status', $productionOrder->system_status) }}">
                </div>

                {{-- Order Quantity --}}
                <div class="form-group">
                    <label for="order_quantity" class="form-label">Order Quantity</label>
                    <input type="number" step="0.01" id="order_quantity" name="order_quantity" class="form-input"
                        placeholder="e.g., 150.50"
                        value="{{ old('order_quantity', $productionOrder->order_quantity) }}">
                </div>

                {{-- Unit of Measure --}}
                <div class="form-group">
                    <label for="unit_of_measure" class="form-label">Unit of Measure</label>
                    <input type="text" id="unit_of_measure" name="unit_of_measure" class="form-input"
                        placeholder="e.g., KG" value="{{ old('unit_of_measure', $productionOrder->unit_of_measure) }}">
                </div>

                {{-- Delivered Quantity --}}
                <div class="form-group">
                    <label for="delivered_quantity" class="form-label">Delivered Quantity</label>
                    <input type="number" step="0.01" id="delivered_quantity" name="delivered_quantity"
                        class="form-input" placeholder="e.g., 100.00"
                        value="{{ old('delivered_quantity', $productionOrder->delivered_quantity) }}">
                </div>

                {{-- Confirmed Yield Quantity --}}
                <div class="form-group">
                    <label for="confirmed_yield_quantity" class="form-label">Confirmed Yield</label>
                    <input type="number" step="0.01" id="confirmed_yield_quantity" name="confirmed_yield_quantity"
                        class="form-input" placeholder="e.g., 98.50"
                        value="{{ old('confirmed_yield_quantity', $productionOrder->confirmed_yield_quantity) }}">
                </div>

                {{-- Trouble Category --}}
                <div class="form-group full-width">
                    <label for="trouble_category" class="form-label">Trouble Category</label>
                    <select id="trouble_category" name="trouble_category" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Mesin"
                            {{ old('trouble_category', $productionOrder->trouble_category) == 'Mesin' ? 'selected' : '' }}>
                            Mesin</option>
                        <option value="Material"
                            {{ old('trouble_category', $productionOrder->trouble_category) == 'Material' ? 'selected' : '' }}>
                            Material</option>
                        <option value="Manpower"
                            {{ old('trouble_category', $productionOrder->trouble_category) == 'Manpower' ? 'selected' : '' }}>
                            Manpower</option>
                        <option value="Metode"
                            {{ old('trouble_category', $productionOrder->trouble_category) == 'Metode' ? 'selected' : '' }}>
                            Metode</option>
                        <option value="Lainnya"
                            {{ old('trouble_category', $productionOrder->trouble_category) == 'Lainnya' ? 'selected' : '' }}>
                            Lainnya</option>
                    </select>
                </div>

                {{-- Trouble Description --}}
                <div class="form-group full-width">
                    <label for="trouble_description" class="form-label">Trouble Description</label>
                    <select id="trouble_description" name="trouble_description" class="form-select">
                        <option value="">-- Pilih Deskripsi --</option>
                        <option value="Mesin Rusak"
                            {{ old('trouble_description', $productionOrder->trouble_description) == 'Mesin Rusak' ? 'selected' : '' }}>
                            Mesin Rusak</option>
                        <option value="Material Tidak Sesuai"
                            {{ old('trouble_description', $productionOrder->trouble_description) == 'Material Tidak Sesuai' ? 'selected' : '' }}>
                            Material Tidak Sesuai</option>
                        <option value="Kekurangan Operator"
                            {{ old('trouble_description', $productionOrder->trouble_description) == 'Kekurangan Operator' ? 'selected' : '' }}>
                            Kekurangan Operator</option>
                        <option value="Prosedur Salah"
                            {{ old('trouble_description', $productionOrder->trouble_description) == 'Prosedur Salah' ? 'selected' : '' }}>
                            Prosedur Salah</option>
                        <option value="Lainnya"
                            {{ old('trouble_description', $productionOrder->trouble_description) == 'Lainnya' ? 'selected' : '' }}>
                            Lainnya</option>
                    </select>
                </div>
            </div>

            <div class="form-footer">
                <a href="{{ route('data-management') }}" class="btn btn-gray">Batal</a>
                <button type="submit" class="btn btn-blue">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</main>
@endsection