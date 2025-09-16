@extends('layouts.app')

@section('content')
<style>
    /* * General Styling & Variables 
     * Menggunakan variabel untuk konsistensi warna dan kemudahan kustomisasi.
     */
    :root {
        --bg-main: #F9FAFB;
        --bg-card: #FFFFFF;
        --border-color: #E5E7EB;
        --text-primary: #1F2937;
        --text-secondary: #6B7280;
        --brand-blue: #2563EB;
        --brand-green: #059669;
        --brand-red: #DC2626;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
        --font-sans: 'Inter', sans-serif;
        /* Pastikan font ini di-load di layout utama */
    }

    .content-area {
        flex: 1;
        padding: 32px;
        background-color: var(--bg-main);
        font-family: var(--font-sans);
    }

    .card {
        background-color: var(--bg-card);
        border-radius: 12px;
        /* Rounded corners lebih halus */
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
        overflow: hidden;
    }

    /* Header and Filters */
    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        /* Agar responsif */
        gap: 16px;
    }

    .header-container h1 {
        font-size: 1.875rem;
        /* 30px */
        font-weight: 700;
        color: var(--text-primary);
    }

    .search-container {
        position: relative;
    }

    .search-container .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #9CA3AF;
    }

    #searchInput {
        width: 300px;
        padding: 8px 12px 8px 36px;
        border: 1px solid #D1D5DB;
        border-radius: 8px;
        font-size: 0.875rem;
        transition: all 0.2s ease-in-out;
    }

    #searchInput:focus {
        outline: none;
        border-color: var(--brand-blue);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
    }

    .filter-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 16px;
        margin-bottom: 32px;
        background-color: var(--bg-card);
        padding: 16px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
    }

    .filter-form label {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-secondary);
    }

    .filter-form input[type="date"] {
        border: 1px solid #D1D5DB;
        border-radius: 6px;
        padding: 6px 10px;
        font-size: 0.875rem;
    }

    .filter-form button {
        background-color: var(--brand-blue);
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .filter-form button:hover {
        background-color: #1D4ED8;
    }

    /* Dashboard Grid Layout */
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    /* KPI Cards */
    .kpi-card {
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .kpi-icon.bg-blue {
        background-color: #DBEAFE;
        color: #2563EB;
    }

    .kpi-icon.bg-green {
        background-color: #D1FAE5;
        color: #059669;
    }

    .kpi-icon.bg-red {
        background-color: #FEE2E2;
        color: #DC2626;
    }

    .kpi-info h3 {
        margin: 0;
        font-size: 1.75rem;
        /* 28px */
        font-weight: 700;
        color: var(--text-primary);
    }

    .kpi-info p {
        margin: 4px 0 0 0;
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    /* Chart and Table Cards */
    .main-chart-card {
        grid-column: 1 / 4;
        padding: 24px;
        height: 400px;
    }

    .secondary-chart-card {
        grid-column: 1 / 2;
        padding: 24px;
        height: 400px;
    }

    .recent-activity-card {
        grid-column: 2 / 4;
    }

    .card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-color);
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .recent-activity-table {
        width: 100%;
        border-collapse: collapse;
    }

    .recent-activity-table th,
    .recent-activity-table td {
        padding: 16px 24px;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
    }

    .recent-activity-table thead {
        background-color: #F9FAFB;
    }

    .recent-activity-table thead th {
        font-size: 0.75rem;
        font-weight: 600;
        color: #4B5563;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .recent-activity-table tbody tr {
        transition: background-color 0.15s ease-in-out;
    }

    .recent-activity-table tbody tr:hover {
        background-color: #F9FAFB;
    }

    .recent-activity-table tbody tr:last-child td {
        border-bottom: none;
    }

    .variance-plus {
        color: var(--brand-green);
        font-weight: 600;
    }

    .variance-minus {
        color: var(--brand-red);
        font-weight: 600;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .dashboard-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .main-chart-card,
        .secondary-chart-card,
        .recent-activity-card {
            grid-column: 1 / 3;
        }
    }

    @media (max-width: 768px) {
        .content-area {
            padding: 16px;
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .main-chart-card,
        .secondary-chart-card,
        .recent-activity-card {
            grid-column: 1 / 2;
        }

        .header-container {
            flex-direction: column;
            align-items: flex-start;
        }

        #searchInput {
            width: 100%;
        }

        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>

<main class="content-area">
    <div class="header-container">
        <h1>Dashboard</h1>
        <div class="search-container">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="searchInput" placeholder="Cari berdasarkan Order Number...">
        </div>
    </div>

    <form method="GET" action="{{ route('dashboard') }}" class="filter-form">
        <label for="start_date">Dari:</label>
        <input type="date" id="start_date" name="start_date" value="{{ $startDate->format('Y-m-d') }}">

        <label for="end_date">Sampai:</label>
        <input type="date" id="end_date" name="end_date" value="{{ $endDate->format('Y-m-d') }}">

        <button type="submit">Filter</button>
    </form>

    <div class="dashboard-grid">
        <div class="card kpi-card">
            <div class="kpi-icon bg-blue"><i class="fas fa-box"></i></div>
            <div class="kpi-info">
                <h3>{{ number_format($totalProductionToday, 0, ',', '.') }} KG</h3>
                <p>Total Produksi Hari Ini</p>
            </div>
        </div>

        <div class="card kpi-card">
            <div class="kpi-icon bg-green"><i class="fas fa-chart-line"></i></div>
            <div class="kpi-info">
                <h3 class="{{ $averageVariance >= 0 ? 'variance-plus' : 'variance-minus' }}">
                    {{ $averageVariance > 0 ? '+' : '' }}{{ number_format($averageVariance, 0, ',', '.') }} KG
                </h3>
                <p>Rata-rata Selisih Produksi</p>
            </div>
        </div>

        {{-- KODE YANG DIPERBARUI --}}
        <div class="card kpi-card">
            <div class="kpi-icon bg-red"><i class="fas fa-cogs"></i></div>
            <div class="kpi-info">
                {{-- Variabel diubah menjadi $totalIssuesCount --}}
                <h3>{{ $totalIssuesCount }} Kasus</h3>
                {{-- Teks diubah agar lebih sesuai --}}
                <p>Total Masalah Tercatat</p>
            </div>
        </div>
        {{-- AKHIR KODE YANG DIPERBARUI --}}


        <div class="card main-chart-card">
            <canvas id="dailyProductionChart"></canvas>
        </div>

        <div class="card secondary-chart-card">
            <canvas id="troubleCategoryChart"></canvas>
        </div>

        <div class="card recent-activity-card">
            <div class="card-header">Aktivitas Terbaru (Selisih Terbesar)</div>
            <table class="recent-activity-table">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Tanggal</th>
                        <th>Selisih (KG)</th>
                    </tr>
                </thead>
                <tbody id="activityTableBody">
                    @forelse ($recentActivities as $activity)
                    <tr>
                        <td>{{ $activity->order_number }}</td>
                        <td>{{ \Carbon\Carbon::parse($activity->basic_start_date)->format('d M Y') }}</td>
                        <td class="{{ $activity->variance >= 0 ? 'variance-plus' : 'variance-minus' }}">
                            {{ $activity->variance >= 0 ? '+' : '' }}{{ number_format($activity->variance, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 24px; color: var(--text-secondary);">
                            Tidak ada aktivitas terbaru untuk ditampilkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection

@push('scripts')
{{-- JavaScript di bawah ini tidak diubah karena tidak bergantung pada CSS framework --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- DATA FROM BLADE ---
        const varianceChartData = @json($varianceChartData);
        const troubleChartData = @json($troubleChartData);
        const startDate = '{{ $startDate->format("d M Y") }}';
        const endDate = '{{ $endDate->format("d M Y") }}';

        // --- MAIN BAR CHART: PRODUCTION VARIANCE ---
        const dailyProductionChartEl = document.getElementById('dailyProductionChart');
        if (dailyProductionChartEl) {
            const varianceCtx = dailyProductionChartEl.getContext('2d');
            const backgroundColors = varianceChartData.data.map(value => value >= 0 ? 'rgba(34, 197, 94, 0.6)' :
                'rgba(239, 68, 68, 0.6)');
            const borderColors = varianceChartData.data.map(value => value >= 0 ? 'rgba(22, 163, 74, 1)' :
                'rgba(220, 38, 38, 1)');

            new Chart(varianceCtx, {
                type: 'bar',
                data: {
                    labels: varianceChartData.labels,
                    datasets: [{
                        label: 'Selisih Produksi (KG)',
                        data: varianceChartData.data,
                        backgroundColor: backgroundColors,
                        borderColor: borderColors,
                        borderWidth: 1.5,
                        borderRadius: 5,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: `Selisih Produksi | ${startDate} - ${endDate}`,
                            font: {
                                size: 16,
                                weight: '600'
                            },
                            color: '#374151',
                            padding: {
                                bottom: 20
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const value = context.parsed.y;
                                    return ` Selisih: ${value >= 0 ? '+' : ''}${value.toLocaleString('id-ID')} KG`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            title: {
                                display: true,
                                text: 'Selisih Quantity (KG)',
                                font: {
                                    weight: '500'
                                }
                            },
                            grid: {
                                color: '#E5E7EB'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Tanggal',
                                font: {
                                    weight: '500'
                                }
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }

        // --- DOUGHNUT CHART: TROUBLE CATEGORIES ---
        const troubleCategoryChartEl = document.getElementById('troubleCategoryChart');
        if (troubleCategoryChartEl) {
            const troubleCtx = troubleCategoryChartEl.getContext('2d');
            new Chart(troubleCtx, {
                type: 'doughnut',
                data: {
                    labels: troubleChartData.labels,
                    datasets: [{
                        label: 'Jumlah Kasus',
                        data: troubleChartData.data,
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.8)', 'rgba(239, 68, 68, 0.8)',
                            'rgba(245, 158, 11, 0.8)', 'rgba(16, 185, 129, 0.8)',
                            'rgba(139, 92, 246, 0.8)', 'rgba(236, 72, 153, 0.8)'
                        ],
                        borderColor: '#FFFFFF',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 8
                            }
                        },
                        title: {
                            display: true,
                            text: 'Analisis Kategori Masalah',
                            font: {
                                size: 16,
                                weight: '600'
                            },
                            color: '#374151',
                            padding: {
                                bottom: 20
                            }
                        }
                    },
                    cutout: '60%'
                }
            });
        }

        // --- LIVE SEARCH FOR RECENT ACTIVITY TABLE ---
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            const tableBody = document.getElementById('activityTableBody');
            const tableRows = tableBody.querySelectorAll('tr');

            searchInput.addEventListener('keyup', (event) => {
                const searchText = event.target.value.toLowerCase();
                tableRows.forEach(row => {
                    // Pastikan tidak menyembunyikan baris "empty"
                    if (row.cells.length > 1) {
                        const orderNumberCell = row.cells[0];
                        const cellText = orderNumberCell.textContent.toLowerCase();
                        row.style.display = cellText.includes(searchText) ? '' : 'none';
                    }
                });
            });
        }
    });
</script>
@endpush