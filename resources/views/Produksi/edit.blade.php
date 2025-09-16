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

                {{-- ============================================= --}}
                {{-- SECTION DROPDOWN YANG DIPERBARUI --}}
                {{-- ============================================= --}}

                {{-- Trouble Category --}}
                <div class="form-group full-width">
                    <label for="trouble_category" class="form-label">Trouble Category</label>
                    <select id="trouble_category" name="trouble_category" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        @php
                        $categories = [
                        'AB_PROBLEM_AIRBAG', 'BA_PROBLEM_BLADDER', 'BL_DEVIASI_OUTPUT',
                        'MD_PROBLEM_MOULD', 'MD_SUPPLY_WIP', 'MP_PROBLEM_MP',
                        'PE_PROBLEM_PROCESS', 'QL_PROBLEM_QUALITY', 'RD_PROBLEM_RISET',
                        'TM_PROBLEM_MESIN', 'TM_PROBLEM_TOOLS', 'TP_PROBLEM_PLANNING',
                        'TQ_QUALITY_WIP', 'TS_PROBLEM_SUPPORT', 'UT_PROBLEM_UTILITY'
                        ];
                        @endphp
                        @foreach ($categories as $category)
                        <option value="{{ $category }}"
                            {{ old('trouble_category', $productionOrder->trouble_category) == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Trouble Description --}}
                <div class="form-group full-width">
                    <label for="trouble_description" class="form-label">Trouble Description</label>
                    <select id="trouble_description" name="trouble_description" class="form-select">
                        <option value="">-- Pilih Deskripsi --</option>
                        @php
                        $descriptions = [
                        'MD_COMPOUND', 'MD_CUACA', 'MD_NYLON CORD', 'MD_NYLON CORD TA', 'MP_CUTI', 'MP_HABIS KONTRAK',
                        'MP_KURANG', 'MP_OJT', 'MP_SAKIT', 'MP_SURPLUS', 'MP_TANPA ALASAN', 'MP_TRAINING',
                        'PC_PENDING COMPLETION', 'PP_CONSUME DATA', 'PP_IMBAS TROUBLE MESIN', 'PP_PENGATURAN PRODUKSI',
                        'PP_PERSIAPAN SETTING AWAL PRODUKSI', 'SY_SYSTEM MAINTENANCE', 'TA_AREA STOCK PENUH',
                        'TA_DELAY DELIVERY KERETA', 'TA_DELAY DELIVERY LINNER', 'TA_KERETA', 'TA_LINNER', 'TG_BANJIR',
                        'TG_BOCOR', 'TG_TAMPYAS', 'TM_ACCUMULATOR', 'TM_CALENDER ROLL', 'TM_CONVEYOR', 'TM_COOLING
                        ROLL',
                        'TM_FINISHING ROLL 22"', 'TM_HOP', 'TM_LET OFF', 'TM_PANEL MESIN', 'TM_POST ACCUMULATOR',
                        'TM_PRE ACCUMULATOR', 'TM_PREHEATING ROLL 26"', 'TM_PULL UNIT LET OFF', 'TM_PULL UNIT WIND UP',
                        'TM_TCU', 'TM_TOPPING', 'TM_WARMING UP ROLL', 'TM_WIND UP', 'TP_GANTI SIZE', 'TP_LAY OFF',
                        'TP_MENGHABISKAN MATERIAL', 'TP_MENYESUAIKAN PANJANG LINNER', 'TP_PLANNING OVER',
                        'TP_PLANNING TIDAK SINKRON', 'TP_PM MESIN BATAL', 'TP_PM MESIN MAJU', 'TP_PM MESIN MUNDUR',
                        'TP_PM MESIN PINDAH', 'TP_PM MESIN TA', 'TP_PROSES PRODUKSI', 'TP_REVISI PLANNING',
                        'TP_PANJANG METERAN TOPPING', 'TP_SPEC BELUM DIDISTRIBUSI', 'TP_SPEC TA', 'TP_TRIAL PE',
                        'TP_TRIAL RND', 'TP_AKURASI DATA', 'TQ_FOREIGN MATERIAL', 'TQ_COMPOUND KERING', 'TQ_COMPOUND
                        YAKE',
                        'UT_ANGIN', 'UT_HOIST', 'UT_LAMPU PENERANGAN MATI', 'UT_LISTRIK PADAM EXTERNAL',
                        'UT_LISTRIK PADAM INTERNAL', 'UT_STEAM DROP', 'UT_WATER'
                        ];
                        @endphp
                        @foreach ($descriptions as $description)
                        <option value="{{ $description }}"
                            {{ old('trouble_description', $productionOrder->trouble_description) == $description ? 'selected' : '' }}>
                            {{ $description }}
                        </option>
                        @endforeach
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