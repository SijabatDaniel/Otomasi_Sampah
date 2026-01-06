<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Dashboard Sensor</title>
    <link rel="icon" type="png" href="{{ asset('logo.png') }}">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="{{ asset('template/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- ADMINLTE CSS -->
    <link rel="stylesheet" href="{{ asset('template/css/adminlte.min.css') }}">
</head>

<body class="hold-transition layout-top-nav">

<div class="wrapper">
    <div class="content-wrapper">
        <div class="container">

            <!-- ===== JUDUL ===== -->
            <h3 class="mt-4 text-center font-weight-bold">
                Dashboard Monitoring Sensor
            </h3>
            <p class="text-center text-muted">
                Monitoring real-time sensor logam & ultrasonik berbasis Raspberry Pi
            </p>

            <!-- ===== INFO BOX ===== -->
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fas fa-magnet"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Status Logam</span>
                            <span class="info-box-number" id="statusLogam">-</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-box bg-success">
                        <span class="info-box-icon"><i class="fas fa-ruler"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Jarak Terakhir</span>
                            <span class="info-box-number" id="jarakTerakhir">- cm</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-box bg-warning">
                        <span class="info-box-icon"><i class="fas fa-clock"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Update Terakhir</span>
                            <span class="info-box-number" id="lastUpdate">-</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== GRAFIK ===== -->
            <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Grafik Deteksi Logam & Jarak</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="lineChart"
                                style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;">
                            </canvas>
                        </div>
                    </div>
                </div>

            <!-- ===== TABEL ===== -->
            <div class="card card-success mt-3">
                <div class="card-header">
                    <h3 class="card-title">Data Sensor</h3>
                    <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-center">
                        <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Status Logam</th>
                            <th>Jarak (cm)</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($data as $d)
                            <tr class="{{ $d->logam ? 'table-warning' : '' }}">
                                <td>{{ $d->created_at }}</td>
                                <td>
                                    @if ($d->logam)
                                        <span class="badge badge-success">Terdeteksi</span>
                                    @else
                                        <span class="badge badge-danger">Tidak</span>
                                    @endif
                                </td>
                                <td>{{ $d->jarak }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ===== JS ===== -->
<script src="{{ asset('template/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('template/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('template/js/adminlte.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('lineChart').getContext('2d');

    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [
                {
                    label: 'Logam (50 = terdeteksi)',
                    data: [],
                    borderColor: 'blue',
                    borderWidth: 2
                },
                {
                    label: 'Jarak (cm)',
                    data: [],
                    borderColor: 'green',
                    borderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            tension: 0.3,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    function loadData() {
        fetch("{{ url('sensor-data') }}")
            .then(res => res.json())
            .then(res => {
                chart.data.labels = res.labels;
                chart.data.datasets[0].data = res.logam;
                chart.data.datasets[1].data = res.jarak;
                chart.update();

                // ===== INFO BOX =====
                const lastIndex = res.logam.length - 1;
                if (lastIndex >= 0) {
                    document.getElementById('statusLogam').innerText =
                        res.logam[lastIndex] == 50 ? "TERDETEKSI" : "TIDAK";

                    document.getElementById('jarakTerakhir').innerText =
                        res.jarak[lastIndex] + " cm";

                    document.getElementById('lastUpdate').innerText =
                        new Date().toLocaleTimeString();
                }
            });
    }

    loadData();
    setInterval(loadData, 2000);
</script>

</body>
</html>