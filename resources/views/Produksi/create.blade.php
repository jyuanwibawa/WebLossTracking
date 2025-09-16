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
                        <option value="AB_PROBLEM_AIRBAG">AB_PROBLEM_AIRBAG</option>
                        <option value="BA_PROBLEM_BLADDER">BA_PROBLEM_BLADDER</option>
                        <option value="BL_DEVIASI_OUTPUT">BL_DEVIASI_OUTPUT</option>
                        <option value="MD_PROBLEM_MOULD">MD_PROBLEM_MOULD</option>
                        <option value="MD_SUPPLY_WIP">MD_SUPPLY_WIP</option>
                        <option value="MP_PROBLEM_MP">MP_PROBLEM_MP</option>
                        <option value="PE_PROBLEM_PROCESS">PE_PROBLEM_PROCESS</option>
                        <option value="QL_PROBLEM_QUALITY">QL_PROBLEM_QUALITY</option>
                        <option value="RD_PROBLEM_RISET">RD_PROBLEM_RISET</option>
                        <option value="TM_PROBLEM_MESIN">TM_PROBLEM_MESIN</option>
                        <option value="TM_PROBLEM_TOOLS">TM_PROBLEM_TOOLS</option>
                        <option value="TP_PROBLEM_PLANNING">TP_PROBLEM_PLANNING</option>
                        <option value="TQ_QUALITY_WIP">TQ_QUALITY_WIP</option>
                        <option value="TS_PROBLEM_SUPPORT">TS_PROBLEM_SUPPORT</option>
                        <option value="UT_PROBLEM_UTILITY">UT_PROBLEM_UTILITY</option>
                    </select>
                </div>

                {{-- Trouble Description --}}
                <div class="form-group full-width">
                    <label for="trouble_description" class="form-label">Trouble Description</label>
                    <select id="trouble_description" name="trouble_description" class="form-select">
                        <option value="">-- Pilih Deskripsi --</option>
                        <option value="MD_COMPOUND">MD_COMPOUND</option>
                        <option value="MD_CUACA">MD_CUACA</option>
                        <option value="MD_NYLON CORD">MD_NYLON CORD</option>
                        <option value="MD_NYLON CORD TA">MD_NYLON CORD TA</option>
                        <option value="MP_CUTI">MP_CUTI</option>
                        <option value="MP_HABIS KONTRAK">MP_HABIS KONTRAK</option>
                        <option value="MP_KURANG">MP_KURANG</option>
                        <option value="MP_OJT">MP_OJT</option>
                        <option value="MP_SAKIT">MP_SAKIT</option>
                        <option value="MP_SURPLUS">MP_SURPLUS</option>
                        <option value="MP_TANPA ALASAN">MP_TANPA ALASAN</option>
                        <option value="MP_TRAINING">MP_TRAINING</option>
                        <option value="PC_PENDING COMPLETION">PC_PENDING COMPLETION</option>
                        <option value="PP_CONSUME DATA">PP_CONSUME DATA</option>
                        <option value="PP_IMBAS TROUBLE MESIN">PP_IMBAS TROUBLE MESIN</option>
                        <option value="PP_PENGATURAN PRODUKSI">PP_PENGATURAN PRODUKSI</option>
                        <option value="PP_PERSIAPAN SETTING AWAL PRODUKSI">PP_PERSIAPAN SETTING AWAL PRODUKSI</option>
                        <option value="SY_SYSTEM MAINTENANCE">SY_SYSTEM MAINTENANCE</option>
                        <option value="TA_AREA STOCK PENUH">TA_AREA STOCK PENUH</option>
                        <option value="TA_DELAY DELIVERY KERETA">TA_DELAY DELIVERY KERETA</option>
                        <option value="TA_DELAY DELIVERY LINNER">TA_DELAY DELIVERY LINNER</option>
                        <option value="TA_KERETA">TA_KERETA</option>
                        <option value="TA_LINNER">TA_LINNER</option>
                        <option value="TG_BANJIR">TG_BANJIR</option>
                        <option value="TG_BOCOR">TG_BOCOR</option>
                        <option value="TG_TAMPYAS">TG_TAMPYAS</option>
                        <option value="TM_ACCUMULATOR">TM_ACCUMULATOR</option>
                        <option value="TM_CALENDER ROLL">TM_CALENDER ROLL</option>
                        <option value="TM_CONVEYOR">TM_CONVEYOR</option>
                        <option value="TM_COOLING ROLL">TM_COOLING ROLL</option>
                        <option value="TM_FINISHING ROLL 22"">TM_FINISHING ROLL 22" </option>
                        <option value="TM_HOP">TM_HOP</option>
                        <option value="TM_LET OFF">TM_LET OFF</option>
                        <option value="TM_PANEL MESIN">TM_PANEL MESIN</option>
                        <option value="TM_POST ACCUMULATOR">TM_POST ACCUMULATOR</option>
                        <option value="TM_PRE ACCUMULATOR">TM_PRE ACCUMULATOR</option>
                        <option value="TM_PREHEATING ROLL 26"">TM_PREHEATING ROLL 26" </option>
                        <option value="TM_PULL UNIT LET OFF">TM_PULL UNIT LET OFF</option>
                        <option value="TM_PULL UNIT WIND UP">TM_PULL UNIT WIND UP</option>
                        <option value="TM_TCU">TM_TCU</option>
                        <option value="TM_TOPPING">TM_TOPPING</option>
                        <option value="TM_WARMING UP ROLL">TM_WARMING UP ROLL</option>
                        <option value="TM_WIND UP">TM_WIND UP</option>
                        <option value="TP_GANTI SIZE">TP_GANTI SIZE</option>
                        <option value="TP_LAY OFF">TP_LAY OFF</option>
                        <option value="TP_MENGHABISKAN MATERIAL">TP_MENGHABISKAN MATERIAL</option>
                        <option value="TP_MENYESUAIKAN PANJANG LINNER">TP_MENYESUAIKAN PANJANG LINNER</option>
                        <option value="TP_PLANNING OVER">TP_PLANNING OVER</option>
                        <option value="TP_PLANNING TIDAK SINKRON">TP_PLANNING TIDAK SINKRON</option>
                        <option value="TP_PM MESIN BATAL">TP_PM MESIN BATAL</option>
                        <option value="TP_PM MESIN MAJU">TP_PM MESIN MAJU</option>
                        <option value="TP_PM MESIN MUNDUR">TP_PM MESIN MUNDUR</option>
                        <option value="TP_PM MESIN PINDAH">TP_PM MESIN PINDAH</option>
                        <option value="TP_PM MESIN TA">TP_PM MESIN TA</option>
                        <option value="TP_PROSES PRODUKSI">TP_PROSES PRODUKSI</option>
                        <option value="TP_REVISI PLANNING">TP_REVISI PLANNING</option>
                        <option value="TP_PANJANG METERAN TOPPING">TP_PANJANG METERAN TOPPING</option>
                        <option value="TP_SPEC BELUM DIDISTRIBUSI">TP_SPEC BELUM DIDISTRIBUSI</option>
                        <option value="TP_SPEC TA">TP_SPEC TA</option>
                        <option value="TP_TRIAL PE">TP_TRIAL PE</option>
                        <option value="TP_TRIAL RND">TP_TRIAL RND</option>
                        <option value="TP_AKURASI DATA">TP_AKURASI DATA</option>
                        <option value="TQ_FOREIGN MATERIAL">TQ_FOREIGN MATERIAL</option>
                        <option value="TQ_COMPOUND KERING">TQ_COMPOUND KERING</option>
                        <option value="TQ_COMPOUND YAKE">TQ_COMPOUND YAKE</option>
                        <option value="UT_ANGIN">UT_ANGIN</option>
                        <option value="UT_HOIST">UT_HOIST</option>
                        <option value="UT_LAMPU PENERANGAN MATI">UT_LAMPU PENERANGAN MATI</option>
                        <option value="UT_LISTRIK PADAM EXTERNAL">UT_LISTRIK PADAM EXTERNAL</option>
                        <option value="UT_LISTRIK PADAM INTERNAL">UT_LISTRIK PADAM INTERNAL</option>
                        <option value="UT_STEAM DROP">UT_STEAM DROP</option>
                        <option value="UT_WATER">UT_WATER</option>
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