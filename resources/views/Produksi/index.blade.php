@extends('layouts.app')

@section('content')
<style>
    /* General Styling */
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

    /* Page Header */
    .page-header {
        margin-bottom: 24px;
    }

    .page-header h1 {
        font-size: 1.875rem;
        /* 30px */
        font-weight: 700;
        color: #1F2937;
    }

    /* Card Header for Actions */
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 16px 24px;
        border-bottom: 1px solid #E5E7EB;
        flex-wrap: wrap;
        /* Helps with responsiveness */
    }

    /* Search Bar */
    .header-search {
        flex-grow: 1;
        max-width: 400px;
    }

    .search-form {
        display: flex;
        align-items: center;
        width: 100%;
        position: relative;
    }

    .search-form input[type="search"] {
        width: 100%;
        padding: 8px 16px 8px 40px;
        border-radius: 8px;
        border: 1px solid #D1D5DB;
        background-color: #fff;
        font-size: 0.875rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .search-form input[type="search"]:focus {
        outline: none;
        border-color: #2563EB;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
    }

    .search-form .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #9CA3AF;
        pointer-events: none;
    }

    /* Header Actions */
    .header-actions {
        display: flex;
        gap: 16px;
        align-items: center;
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
        white-space: nowrap;
    }

    .btn i {
        margin-right: 8px;
    }

    .btn-green {
        background-color: #16A34A;
    }

    .btn-green:hover {
        background-color: #15803D;
    }

    .btn-blue {
        background-color: #2563EB;
    }

    .btn-blue:hover {
        background-color: #1D4ED8;
    }

    .btn-gray {
        background-color: #6B7280;
    }

    .btn-gray:hover {
        background-color: #4B5563;
    }

    /* Session Messages */
    .alert {
        padding: 12px 16px;
        margin-bottom: 16px;
        border-radius: 4px;
        border: 1px solid transparent;
    }

    .alert-success {
        color: #155724;
        background-color: #D4EDDA;
        border-color: #C3E6CB;
    }

    .alert-error {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
    }

    /* Data Table */
    .table-container {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        overflow-wrap: break-word;
    }

    .data-table thead {
        background-color: #F3F4F6;
        border-bottom: 1px solid #E5E7EB;
    }

    .data-table th,
    .data-table td {
        padding: 12px 24px;
        text-align: left;
    }

    .data-table th {
        font-size: 0.75rem;
        font-weight: 600;
        color: #4B5563;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .data-table tbody tr {
        border-bottom: 1px solid #E5E7EB;
    }

    .data-table tbody tr:hover {
        background-color: #F9FAFB;
    }

    /* Table Actions */
    .actions-cell {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .actions-cell a,
    .actions-cell button {
        text-decoration: none;
        font-size: 1.1rem;
        transition: color 0.2s ease;
        color: #6B7280;
        cursor: pointer;
    }

    .actions-cell a:hover {
        color: #3B82F6;
    }

    .actions-cell form {
        display: inline-block;
        margin: 0;
        padding: 0;
    }

    .actions-cell button {
        border: none;
        background: none;
        cursor: pointer;
        padding: 0;
        color: #6B7280;
    }

    .actions-cell button:hover {
        color: #EF4444;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 40px 0;
        color: #6B7280;
    }

    .empty-state-content i {
        font-size: 2.25rem;
        margin-bottom: 8px;
    }

    /* Modal Styles */
    .modal-overlay {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.6);
        animation: fadeIn 0.3s;
    }

    .modal-content {
        background-color: #fff;
        margin: 5% auto;
        padding: 24px 32px;
        border-radius: 8px;
        width: 90%;
        max-width: 700px;
        position: relative;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, .1), 0 10px 10px -5px rgba(0, 0, 0, .04);
        animation: slideIn 0.3s;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #E5E7EB;
        padding-bottom: 16px;
        margin-bottom: 24px;
    }

    .modal-header h2 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1F2937;
        margin: 0;
    }

    .close-button {
        color: #9CA3AF;
        font-size: 1.5rem;
        font-weight: bold;
        cursor: pointer;
    }

    .close-button:hover {
        color: #1F2937;
    }

    .modal-body .detail-grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 12px 24px;
    }

    .modal-body .detail-label {
        font-weight: 500;
        color: #6B7280;
        white-space: nowrap;
    }

    .modal-body .detail-value {
        font-weight: 500;
        color: #1F2937;
    }

    /* Animation Keyframes */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes slideIn {
        from {
            transform: translateY(-30px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* Pagination Styles */
    .pagination-container {
        padding: 16px 24px;
        border-top: 1px solid #E5E7EB;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .pagination-summary {
        font-size: 0.875rem;
        color: #6B7280;
    }

    .custom-pagination {
        list-style: none;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0;
        margin: 0;
    }

    .custom-pagination li a,
    .custom-pagination li span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 1rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .custom-pagination li a {
        color: #6B7280;
    }

    .custom-pagination li a:hover {
        background-color: #E5E7EB;
        color: #1F2937;
    }

    .custom-pagination li.active span {
        background-color: #2563EB;
        color: #FFFFFF;
        border-radius: 50%;
        box-shadow: 0 4px 14px -4px rgba(37, 99, 235, 0.5);
    }

    .custom-pagination li.disabled span {
        color: #D1D5DB;
        cursor: not-allowed;
    }

    .custom-pagination svg {
        width: 20px;
        height: 20px;
    }
</style>

<main class="content-area">
    {{-- Page Header --}}
    <div class="page-header">
        <h1>Manajemen Data Produksi</h1>
    </div>

    {{-- Session Messages --}}
    @if (session('success'))
    <div class="alert alert-success" role="alert"><span>{{ session('success') }}</span></div>
    @endif
    @if (session('error'))
    <div class="alert alert-error" role="alert"><span>{{ session('error') }}</span></div>
    @endif

    {{-- Data Table Card --}}
    <div class="card">
        {{-- Card Header with Actions --}}
        <div class="card-header">
            <div class="header-search">
                <form action="{{ route('production-orders.index') }}" method="GET" class="search-form">
                    <i class="fas fa-search search-icon"></i>
                    <input type="search" name="search" placeholder="Cari berdasarkan No. Order, Plant, Kategori..."
                        value="{{ request('search') }}">
                </form>
            </div>
            <div class="header-actions">
                <a href="{{ route('production-orders.export', request()->query()) }}" class="btn btn-gray">
                    <i class="fas fa-file-export"></i> Export Data
                </a>
                <form action="{{ route('production-orders.import') }}" method="POST" enctype="multipart/form-data"
                    style="margin: 0;">
                    @csrf
                    <label for="file-upload" class="btn btn-green" style="cursor: pointer;">
                        <i class="fas fa-file-excel"></i> Import Data
                    </label>
                    <input id="file-upload" name="file" type="file" style="display: none;"
                        onchange="this.form.submit()">
                </form>
                <a href="{{ route('production-orders.create') }}" class="btn btn-blue">
                    <i class="fas fa-plus"></i> Tambah Data
                </a>
            </div>
        </div>

        {{-- Table Container --}}
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Start Date</th>
                        <th>Order Number</th>
                        <th>Plant</th>
                        <th>Order Quantity</th>
                        <th>Trouble Category</th>
                        <th>Trouble Description</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productionOrders as $order)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($order->basic_start_date)->format('d M Y') }}</td>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->plant_code }}</td>
                        <td>{{ number_format($order->order_quantity, 2) }} {{ $order->unit_of_measure }}</td>
                        <td>{{ $order->trouble_category ?? '-' }}</td>
                        <td>{{ Str::limit($order->trouble_description, 50) ?? '-' }}</td>
                        <td class="actions-cell">
                            <a class="view-order-btn" title="Lihat"
                                data-start_date="{{ \Carbon\Carbon::parse($order->basic_start_date)->format('d F Y') }}"
                                data-order_number="{{ $order->order_number ?? '-' }}"
                                data-order_type="{{ $order->order_type ?? '-' }}"
                                data-system_status="{{ $order->system_status ?? '-' }}"
                                data-material_code="{{ $order->material_code ?? '-' }}"
                                data-plant_code="{{ $order->plant_code ?? '-' }}"
                                data-production_supervisor="{{ $order->production_supervisor ?? '-' }}"
                                data-production_version="{{ $order->production_version ?? '-' }}"
                                data-order_quantity="{{ number_format($order->order_quantity, 2) }} {{ $order->unit_of_measure }}"
                                data-delivered_quantity="{{ number_format($order->delivered_quantity, 2) }} {{ $order->unit_of_measure }}"
                                data-confirmed_yield_quantity="{{ number_format($order->confirmed_yield_quantity, 2) }} {{ $order->unit_of_measure }}"
                                data-trouble_category="{{ $order->trouble_category ?? '-' }}"
                                data-trouble_description="{{ $order->trouble_description ?? '-' }}">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('production-orders.edit', $order->id) }}" title="Edit"><i
                                    class="fas fa-pencil-alt"></i></a>
                            <form action="{{ route('production-orders.destroy', $order->id) }}" method="POST"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            <div class="empty-state-content">
                                <i class="fas fa-box-open"></i>
                                @if(request('search'))
                                <span>Tidak ada data produksi yang cocok dengan pencarian
                                    "{{ request('search') }}".</span>
                                @else
                                <span>Tidak ada data produksi yang ditemukan.</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($productionOrders->hasPages())
        <div class="pagination-container">
            <div class="pagination-summary">
                Menampilkan <b>{{ $productionOrders->firstItem() }}</b> sampai
                <b>{{ $productionOrders->lastItem() }}</b> dari <b>{{ $productionOrders->total() }}</b> hasil
            </div>
            @php
            $arrowLeftSVG = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                    d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z"
                    clip-rule="evenodd" />
            </svg>';
            $arrowRightSVG = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                    d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z"
                    clip-rule="evenodd" />
            </svg>';
            @endphp
            <ul class="custom-pagination">
                {{-- Previous Page Link --}}
                <li class="prev-next {{ ($productionOrders->onFirstPage()) ? 'disabled' : '' }}">
                    @if ($productionOrders->onFirstPage()) <span>{!! $arrowLeftSVG !!}</span>
                    @else <a href="{{ $productionOrders->previousPageUrl() }}" rel="prev">{!! $arrowLeftSVG !!}</a>
                    @endif
                </li>
                {{-- Pagination Elements --}}
                @foreach ($productionOrders->links()->elements as $element)
                @if (is_string($element)) <li class="disabled"><span>{{ $element }}</span></li> @endif
                @if (is_array($element))
                @foreach ($element as $page => $url)
                <li class="{{ ($page == $productionOrders->currentPage()) ? 'active' : '' }}">
                    @if ($page == $productionOrders->currentPage()) <span>{{ $page }}</span>
                    @else <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                </li>
                @endforeach
                @endif
                @endforeach
                {{-- Next Page Link --}}
                <li class="prev-next {{ $productionOrders->hasMorePages() ? '' : 'disabled' }}">
                    @if ($productionOrders->hasMorePages()) <a href="{{ $productionOrders->nextPageUrl() }}"
                        rel="next">{!! $arrowRightSVG !!}</a>
                    @else <span>{!! $arrowRightSVG !!}</span>
                    @endif
                </li>
            </ul>
        </div>
        @endif
    </div>
</main>

{{-- Detail Modal --}}
<div id="detailModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Detail Order Produksi</h2>
            <span class="close-button">&times;</span>
        </div>
        <div class="modal-body">
            <div class="detail-grid">
                <div class="detail-label">Start Date</div>
                <div id="modalStartDate" class="detail-value"></div>
                <div class="detail-label">Order Number</div>
                <div id="modalOrderNumber" class="detail-value"></div>
                <div class="detail-label">Order Type</div>
                <div id="modalOrderType" class="detail-value"></div>
                <div class="detail-label">System Status</div>
                <div id="modalSystemStatus" class="detail-value"></div>
                <div class="detail-label">Material Code</div>
                <div id="modalMaterialCode" class="detail-value"></div>
                <div class="detail-label">Plant</div>
                <div id="modalPlantCode" class="detail-value"></div>
                <div class="detail-label">Production Supervisor</div>
                <div id="modalProductionSupervisor" class="detail-value"></div>
                <div class="detail-label">Production Version</div>
                <div id="modalProductionVersion" class="detail-value"></div>
                <div class="detail-label">Order Quantity</div>
                <div id="modalOrderQuantity" class="detail-value"></div>
                <div class="detail-label">Delivered Quantity</div>
                <div id="modalDeliveredQuantity" class="detail-value"></div>
                <div class="detail-label">Confirmed Yield</div>
                <div id="modalConfirmedYield" class="detail-value"></div>
                <div class="detail-label">Trouble Category</div>
                <div id="modalTroubleCategory" class="detail-value"></div>
                <div class="detail-label">Trouble Description</div>
                <div id="modalTroubleDescription" class="detail-value"></div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('detailModal');
        const closeButton = modal.querySelector('.close-button');
        const viewButtons = document.querySelectorAll('.view-order-btn');

        viewButtons.forEach(button => {
            button.addEventListener('click', function(event) {
                event.preventDefault();

                // Populate modal with data from data-* attributes
                document.getElementById('modalStartDate').textContent = this.dataset.start_date;
                document.getElementById('modalOrderNumber').textContent = this.dataset.order_number;
                document.getElementById('modalOrderType').textContent = this.dataset.order_type;
                document.getElementById('modalSystemStatus').textContent = this.dataset
                    .system_status;
                document.getElementById('modalMaterialCode').textContent = this.dataset
                    .material_code;
                document.getElementById('modalPlantCode').textContent = this.dataset.plant_code;
                document.getElementById('modalProductionSupervisor').textContent = this.dataset
                    .production_supervisor;
                document.getElementById('modalProductionVersion').textContent = this.dataset
                    .production_version;
                document.getElementById('modalOrderQuantity').textContent = this.dataset
                    .order_quantity;
                document.getElementById('modalDeliveredQuantity').textContent = this.dataset
                    .delivered_quantity;
                document.getElementById('modalConfirmedYield').textContent = this.dataset
                    .confirmed_yield_quantity;
                document.getElementById('modalTroubleCategory').textContent = this.dataset
                    .trouble_category;
                document.getElementById('modalTroubleDescription').textContent = this.dataset
                    .trouble_description;

                modal.style.display = 'block';
            });
        });

        function closeModal() {
            modal.style.display = 'none';
        }

        closeButton.addEventListener('click', closeModal);
        window.addEventListener('click', function(event) {
            if (event.target == modal) {
                closeModal();
            }
        });
        window.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    });
</script>
@endpush