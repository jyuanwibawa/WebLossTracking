@extends('layouts.app')

@section('content')
<style>
    /* General Styling from index */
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

    /* Header Styling */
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

    /* Form Specific Styles */
    .form-card {
        padding: 32px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        /* 2-column layout */
        gap: 24px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-label {
        margin-bottom: 8px;
        font-size: 0.875rem;
        /* 14px */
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
        /* Make an element span both columns */
    }

    .form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 16px;
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid #E5E7EB;
    }

    /* Responsive adjustment for smaller screens */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
            /* 1-column layout on smaller screens */
        }
    }
</style>

<main class="content-area">
    {{-- Header --}}
    <div class="header-container">
        <h1>Tambah Data Produksi Baru</h1>
        <a href="{{ route('data-management') }}" class="btn btn-gray">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Form Card --}}
    <div class="card">
        <form action="{{ route('production-orders.store') }}" method="POST" class="form-card">
            @csrf

            <div class="form-grid">
                {{-- Basic Start Date --}}
                <div class="form-group">
                    <label for="basic_start_date" class="form-label">Start Date</label>
                    <input type="date" id="basic_start_date" name="basic_start_date" class="form-input" required>
                </div>

                {{-- Order Number --}}
                <div class="form-group">
                    <label for="order_number" class="form-label">Order Number</label>
                    <input type="text" id="order_number" name="order_number" class="form-input"
                        placeholder="e.g., 1002345" required>
                </div>

                {{-- Order Type --}}
                <div class="form-group">
                    <label for="order_type" class="form-label">Order Type</label>
                    <input type="text" id="order_type" name="order_type" class="form-input" placeholder="e.g., ZP01">
                </div>

                {{-- Production Supervisor --}}
                <div class="form-group">
                    <label for="production_supervisor" class="form-label">Production Supervisor</label>
                    <input type="text" id="production_supervisor" name="production_supervisor" class="form-input"
                        placeholder="e.g., J. Doe">
                </div>

                {{-- Material Code --}}
                <div class="form-group">
                    <label for="material_code" class="form-label">Material Code</label>
                    <input type="text" id="material_code" name="material_code" class="form-input"
                        placeholder="e.g., RM-001">
                </div>

                {{-- Plant Code --}}
                <div class="form-group">
                    <label for="plant_code" class="form-label">Plant</label>
                    <input type="text" id="plant_code" name="plant_code" class="form-input" placeholder="e.g., 1100">
                </div>

                {{-- Production Version --}}
                <div class="form-group">
                    <label for="production_version" class="form-label">Production Version</label>
                    <input type="text" id="production_version" name="production_version" class="form-input"
                        placeholder="e.g., 0001">
                </div>

                {{-- System Status --}}
                <div class="form-group">
                    <label for="system_status" class="form-label">System Status</label>
                    <input type="text" id="system_status" name="system_status" class="form-input"
                        placeholder="e.g., REL">
                </div>

                {{-- Order Quantity --}}
                <div class="form-group">
                    <label for="order_quantity" class="form-label">Order Quantity</label>
                    <input type="number" step="0.01" id="order_quantity" name="order_quantity" class="form-input"
                        placeholder="e.g., 150.50">
                </div>

                {{-- Unit of Measure --}}
                <div class="form-group">
                    <label for="unit_of_measure" class="form-label">Unit of Measure</label>
                    <input type="text" id="unit_of_measure" name="unit_of_measure" class="form-input"
                        placeholder="e.g., KG">
                </div>

                {{-- Delivered Quantity --}}
                <div class="form-group">
                    <label for="delivered_quantity" class="form-label">Delivered Quantity</label>
                    <input type="number" step="0.01" id="delivered_quantity" name="delivered_quantity"
                        class="form-input" placeholder="e.g., 100.00">
                </div>

                {{-- Confirmed Yield Quantity --}}
                <div class="form-group">
                    <label for="confirmed_yield_quantity" class="form-label">Confirmed Yield</label>
                    <input type="number" step="0.01" id="confirmed_yield_quantity" name="confirmed_yield_quantity"
                        class="form-input" placeholder="e.g., 98.50">
                </div>

                {{-- Trouble Category --}}
                <div class="form-group full-width">
                    <label for="trouble_category" class="form-label">Trouble Category</label>
                    <select id="trouble_category" name="trouble_category" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Mesin">Mesin</option>
                        <option value="Material">Material</option>
                        <option value="Manpower">Manpower</option>
                        <option value="Metode">Metode</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                {{-- Trouble Description --}}
                <div class="form-group full-width">
                    <label for="trouble_description" class="form-label">Trouble Description</label>
                    <select id="trouble_description" name="trouble_description" class="form-select">
                        <option value="">-- Pilih Deskripsi --</option>
                        <option value="Mesin Rusak">Mesin Rusak</option>
                        <option value="Material Tidak Sesuai">Material Tidak Sesuai</option>
                        <option value="Kekurangan Operator">Kekurangan Operator</option>
                        <option value="Prosedur Salah">Prosedur Salah</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            <div class="form-footer">
                <a href="{{ route('data-management') }}" class="btn btn-gray">Batal</a>
                <button type="submit" class="btn btn-blue">
                    <i class="fas fa-save"></i> Simpan Data
                </button>
            </div>
        </form>
    </div>
</main>
@endsection