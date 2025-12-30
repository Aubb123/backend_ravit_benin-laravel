@extends('backend/layouts/app')

@section('title')
    dashboard/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row g-6">
            <!-- Table Orders -->
            <div class="col-md-12 col-xxl-6">
                <div class="card">
                    <div class="d-flex align-items-end row">
                        <canvas id="myChartOrder"></canvas>
                    </div>
                </div>
            </div>
            <!--/ Table Orders -->
            <!-- Table OrderDeliveries -->
            <div class="col-md-12 col-xxl-6">
                <div class="card">
                    <div class="d-flex align-items-end row">
                        <canvas id="myChartDelivery"></canvas>
                    </div>
                </div>
            </div>
            <!--/ Table Orders -->
            <!-- Table Users -->
            <div class="col-md-12 col-xxl-6">
                <div class="card">
                    <div class="d-flex align-items-end row">
                        <canvas id="myChartUser"></canvas>
                    </div>
                </div>
            </div>
            <!--/ Table Users -->

        </div>
    </div>
    <!-- / Content -->
@endsection()


@section('script')


    <!-- <script src="{{ asset(getEnvFolder() . 'backend/chart/chart_4_4_1.js') }}"></script> -->
    <script src="{{ asset(getEnvFolder() . 'backend/chart/chart.js') }}"></script> 

    <script>
        // Table Orders
        var ctx = document.getElementById('myChartOrder').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {!! json_encode($chartDataOrder) !!},
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            }
        });

        // Table Deliveries
        var ctx = document.getElementById('myChartDelivery').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {!! json_encode($chartDataDelivery) !!},
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            }
        });

        // Table Users
        var ctx = document.getElementById('myChartUser').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {!! json_encode($chartDataUser) !!},
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            }
        });

    </script>

@endsection