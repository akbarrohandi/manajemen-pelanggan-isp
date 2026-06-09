@extends('layouts.app')

@section('content')

    <!-- HEADER -->
    <div class="mb-4">

        <h1 class="page-title">
            Selamat Datang, {{ Auth::user()->nama }}! 👋
        </h1>

        <p class="page-subtitle">
            Akses akun ini digunakan untuk mengelola Manajemen Pelanggan ISP.
        </p>

    </div>

    <!-- STATISTIC -->
    <div class="row g-4">

        <!-- TOTAL PELANGGAN -->
        <div class="col-lg-4">

            <div class="stat-card card-blue">

                <div class="stat-icon icon-blue">
                    <i class="bi bi-people"></i>
                </div>

                <div class="stat-info">

                    <div class="stat-title">
                        Total Pelanggan
                    </div>

                    <div class="stat-value">
                        {{ $totalPelanggan ?? 0 }}
                    </div>

                    <div class="stat-desc">
                        Semua pelanggan terdaftar
                    </div>

                </div>

            </div>

        </div>

        <!-- AKTIF -->
        <div class="col-lg-4">

            <div class="stat-card card-green">

                <div class="stat-icon icon-green">
                    <i class="bi bi-person-check"></i>
                </div>

                <div class="stat-info">

                    <div class="stat-title">
                        Pelanggan Aktif
                    </div>

                    <div class="stat-value">
                        {{ $pelangganAktif ?? 0 }}
                    </div>

                    <div class="stat-desc">
                        Pelanggan aktif saat ini
                    </div>

                </div>

            </div>

        </div>

        <!-- SUSPEND -->
        <div class="col-lg-4">

            <div class="stat-card card-orange">

                <div class="stat-icon icon-orange">
                    <i class="bi bi-pause-circle"></i>
                </div>

                <div class="stat-info">

                    <div class="stat-title">
                        Suspend
                    </div>

                    <div class="stat-value">
                        {{ $pelangganSuspend ?? 0 }}
                    </div>

                    <div class="stat-desc">
                        Akun pelanggan disuspend
                    </div>

                </div>

            </div>

        </div>

        <!-- PUTUS -->
        <div class="col-lg-6">

            <div class="stat-card card-red">

                <div class="stat-icon icon-red">
                    <i class="bi bi-power"></i>
                </div>

                <div class="stat-info">

                    <div class="stat-title">
                        Putus
                    </div>

                    <div class="stat-value">
                        {{ $pelangganPutus ?? 0}}
                    </div>

                    <div class="stat-desc">
                        Pelanggan telah putus layanan
                    </div>

                </div>

            </div>

        </div>

        <!-- BELUM BAYAR -->
        <div class="col-lg-6">

            <div class="stat-card card-purple">

                <div class="stat-icon icon-purple">
                    <i class="bi bi-receipt"></i>
                </div>

                <div class="stat-info">

                    <div class="stat-title">
                        Belum Bayar
                    </div>

                    <div class="stat-value">
                        {{ $tagihanBelumBayar ?? 0 }}
                    </div>

                    <div class="stat-desc">
                        Tagihan menunggu pembayaran
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- CHART -->
    <div class="chart-card">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h5 class="chart-title">
                    Grafik Tagihan Bulanan per Bulan
                </h5>

                <p class="chart-subtitle mb-0">
                    Ringkasan jumlah tagihan dalam 12 bulan terakhir
                </p>

            </div>

        </div>

        <div class="chart-container">

            <canvas id="billingChart"></canvas>

        </div>

    </div>

@endsection


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function(){

    const ctx = document.getElementById('billingChart');

    if(!ctx) return;

    new Chart(ctx, {

        type: 'line',

        data: {

            labels: @json($labels),

            datasets: [{

                label: 'Jumlah Tagihan',

                data: @json($data),

                borderColor:'#121B6B',

                backgroundColor:'rgba(18,27,107,0.15)',

                borderWidth:3,

                tension:.4,

                fill:true

            }]

        },

        options: {

            responsive:true,

            maintainAspectRatio:false,

            plugins:{
                legend:{
                    display:true
                }
            },

            scales:{
                y:{
                    beginAtZero:true
                }
            }

        }

    });

});

</script>

@endpush
