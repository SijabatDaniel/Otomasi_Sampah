<!DOCTYPE html>
<html>

<head>
    <link rel="icon" type="png" href="{{ asset('logo.png') }}">
    <title>Dashboard Sensor</title>
    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="{{ asset('template/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- ADMINLTE CSS -->
    <link rel="stylesheet" href="{{ asset('template/css/adminlte.min.css') }}">
</head>

<body class="hold-transition layout-top-nav">

    <div class="wrapper">
        <div class="content-wrapper">
            <div class="container">
                <h3 class="mt-4 text-center">Grafik Sensor</h3>
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Grafik Deteksi Logam & Jarak</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                            {{-- <button type="button" class="btn btn-tool" data-card-widget="remove">
                                <i class="fas fa-times"></i>
                            </button> --}}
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
                <!-- TABLE -->
                <h3 class="mt-4 text-center">Data Sensor</h3>
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Data Sensor</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Logam</th>
                                    <th>Jarak (cm)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $d)
                                    <tr>
                                        <td>{{ $d->created_at }}</td>
                                        <td>
                                            @if ($d->logam)
                                                <span class="badge badge-success text-center">Terdeteksi</span>
                                            @else
                                                <span class="badge badge-danger text-center">Tidak</span>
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

    <!-- JS -->
    <script src="{{ asset('template/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/js/adminlte.min.js') }}"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('lineChart').getContext('2d');

        let chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                        label: 'Logam Terdeteksi (50/0)',
                        data: [],
                        borderWidth: 2,
                        borderColor: 'blue'
                    },
                    {
                        label: 'Jarak (cm)',
                        data: [],
                        borderWidth: 2,
                        borderColor: 'green'
                    }
                ]
            },
            options: {
                responsive: true,
                tension: 0.3,
                scales: {
                    y: {
                        beginAtZero: true
                    }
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
                });
        }

        // auto reload tiap 2 detik
        setInterval(loadData, 2000);
        loadData();
    </script>

</body>
</html>
