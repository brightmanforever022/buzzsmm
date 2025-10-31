@extends('admin.layouts.app')
@section('style')
<style>
    [data-bs-theme=light] body, [data-bs-theme=light] .app-default {
        background-color: #f5f8fa !important;
    }
    [data-bs-theme=dark] body, [data-bs-theme=dark] .app-default {
        background-color: #151521 !important;
    }
    
</style>
@endsection
@section('content')
<?php

$access = Session::get('access');
$access = json_decode($access);
$usertype = Session::get('type');
?>
@if(isset($access->dashboard) && $access->dashboard == 1)
<!--begin::Content wrapper-->

<div class="row gy-5 g-xl-10">
    <!--begin::Col-->
    <div class="col-sm-4 col-xl-4 mb-xl-10">
        <!--begin::Card widget 2-->
        <div class="card h-lg-100">
            <!--begin::Body-->
            <div class="card-body d-flex justify-content-between flex-column">
                <!--begin::Icon-->
                <img src="{{asset('assets/media/graph-demo.png')}}" class="w-65px" alt="">
                <div class="d-flex flex-column my-7">
                    <span class="fw-bold fs-3x text-gray-800 lh-1">{{ $totalUsers }}</span>
                    <span class="fw-bold fs-6 text-primary">USERS</span>
                    <p class="text-gray-400">No. of users registered on this panel.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4 col-xl-4 mb-xl-10">
        <div class="card h-lg-100">
            <div class="card-body d-flex justify-content-between flex-column">
                <img src="{{asset('assets/media/graph-demo.png')}}" class="w-65px" alt="">
                <div class="d-flex flex-column my-7">
                    <span class="fw-bold fs-3x text-gray-800 lh-1">{{ $totalOrders }}</span>
                    <span class="fw-bold fs-6 text-success">TOTAL ORDERS</span>
                    <p class="text-gray-400">Total No. of orders on this panel.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4 col-xl-4 mb-xl-10">
        <div class="card h-lg-100">
            <div class="card-body d-flex justify-content-between flex-column">
                <img src="{{asset('assets/media/graph-demo.png')}}" class="w-65px" alt="">
                <div class="d-flex flex-column my-7">
                    <span class="fw-bold fs-3x text-gray-800 lh-1">{{ $failCount }}</span>
                    <span class="fw-bold fs-6 text-danger">FAILED ORDERS</span>
                    <p class="text-gray-400">Total No. of failed orders on this panel.</p>
                </div>
            </div>
        </div>
    </div>
    <!--end::Col-->
</div>
<div class="row gy-5 g-xl-10">
    <!--begin::Col-->
    <div class="col-sm-8 col-xl-8 mb-xl-10">

        <div class="card h-lg-100">
            <div class="card-header">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder text-gray-800">Panel Performance Metrics</span>
                </h3>
            </div>

            <div class="chart-six py-7"><div class="chartjs-size-monitor" style="position: absolute; inset: 0px; overflow: hidden; pointer-events: none; visibility: hidden; z-index: -1;"><div class="chartjs-size-monitor-expand" style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;"><div style="position:absolute;width:1000000px;height:1000000px;left:0;top:0"></div></div><div class="chartjs-size-monitor-shrink" style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;"><div style="position:absolute;width:200%;height:200%;left:0; top:0"></div></div></div><canvas id="chartBar1" style="display: block; height: 300px; width: 667px;" width="667" height="300" class="chartjs-render-monitor"></canvas></div>
        </div>
    </div>
    <div class="col-sm-4 col-xl-4 mb-xl-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bolder text-gray-800">Orders By Type</span>
            </h3>
        </div><!-- card-header -->
        <div class="card-body pd-lg-25">
        <div class="chart-seven"><div class="chartjs-size-monitor" style="position: absolute; inset: 0px; overflow: hidden; pointer-events: none; visibility: hidden; z-index: -1;"><div class="chartjs-size-monitor-expand" style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;"><div style="position:absolute;width:1000000px;height:1000000px;left:0;top:0"></div></div><div class="chartjs-size-monitor-shrink" style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;"><div style="position:absolute;width:200%;height:200%;left:0; top:0"></div></div></div><canvas id="chartDonut" style="display: block; width: 226px; height: 188px;" width="226" height="188" class="chartjs-render-monitor"></canvas></div>
        </div><!-- card-body -->
        <div class="card-footer pd-20">
        <div class="row">
            <div class="col-6">
            <p class="tx-10 tx-uppercase tx-medium tx-color-03 tx-spacing-1 tx-nowrap mg-b-5">Completed Orders</p>
            <div class="d-flex align-items-center">
                <div class="wd-10 ht-10 rounded-circle bg-primary mg-r-5"></div>
                <h6 class="tx-normal tx-rubik mg-b-0"><?php echo $completeCount ?> <small class="tx-color-04"><?php echo $completePercent ?>%</small></h6>
            </div>
            </div><!-- col -->
            <div class="col-6">
            <p class="tx-10 tx-uppercase tx-medium tx-color-03 tx-spacing-1 mg-b-5">Failed Orders</p>
            <div class="d-flex align-items-center">
                <div class="wd-10 ht-10 rounded-circle bg-danger mg-r-5"></div>
                <h6 class="tx-normal tx-rubik mg-b-0"><?php echo $failCount ?> <small class="tx-color-04"><?php echo $failPercent ?>%</small></h6>
            </div>
            </div><!-- col -->
            <div class="col-6 mg-t-20">
            <p class="tx-10 tx-uppercase tx-medium tx-color-03 tx-spacing-1 mg-b-5">Pending Orders</p>
            <div class="d-flex align-items-center">
                <div class="wd-10 ht-10 rounded-circle bg-teal mg-r-5"></div>
                <h6 class="tx-normal tx-rubik mg-b-0"><?php echo $pendingCount ?> <small class="tx-color-04"><?php echo $pendingPercent ?>%</small></h6>
            </div>
            </div><!-- col -->
            <div class="col-6 mg-t-20">
            <p class="tx-10 tx-uppercase tx-medium tx-color-03 tx-spacing-1 mg-b-5">Partial Orders</p>
            <div class="d-flex align-items-center">
                <div class="wd-10 ht-10 rounded-circle bg-orange mg-r-5"></div>
                <h6 class="tx-normal tx-rubik mg-b-0"><?php echo $partialCount ?> <small class="tx-color-04"><?php echo $partialPercent ?>%</small></h6>
            </div>
            </div><!-- col -->
        </div><!-- row -->
        </div><!-- card-footer -->
    </div><!-- card -->
    </div>
</div>
<div class="row gy-5 g-xl-10">
    <!--begin::Col-->
    <div class="col-sm-4 col-xl-4 mb-xl-10">
        <!--begin::Card widget 2-->
        <div class="card h-lg-100">
            <!--begin::Body-->
            <div class="card-body d-flex justify-content-between flex-column">
                <!--begin::Icon-->
                <img src="{{asset('assets/media/graph-demo.png')}}" class="w-65px" alt="">
                <div class="d-flex flex-column my-7">
                    <span class="fw-bold fs-3x text-gray-800 lh-1">{{ $totalPayments }}</span>
                    <span class="fw-bold fs-6 text-primary">TOTAL PAYMENTS</span>
                    <p class="text-gray-400">Total No. of transaction on this panel.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4 col-xl-4 mb-xl-10">
        <div class="card h-lg-100">
            <div class="card-body d-flex justify-content-between flex-column">
                <img src="{{asset('assets/media/graph-demo.png')}}" class="w-65px" alt="">
                <div class="d-flex flex-column my-7">
                    <span class="fw-bold fs-3x text-gray-800 lh-1">{{ $totalPendingTickets }}</span>
                    <span class="fw-bold fs-6 text-success">PENDING TICKETS</span>
                    <p class="text-gray-400">New Pending tickets on this panel.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4 col-xl-4 mb-xl-10">
        <div class="card h-lg-100">
            <div class="card-body d-flex justify-content-between flex-column">
                <img src="{{asset('assets/media/graph-demo.png')}}" class="w-65px" alt="">
                <div class="d-flex flex-column my-7">
                    <span class="fw-bold fs-3x text-gray-800 lh-1">{{ $conversionRate }}</span>
                    <span class="fw-bold fs-6 text-danger">TOTAL CONVERSIONS</span>
                    <p class="text-gray-400">Estimated total conversions of users with funds by all users.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row gy-5 g-xl-10">
    <div class="col-xl-4 mb-xl-10">
        <div class="card card-flush h-xl-100">
            <div class="card-header pt-7">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder text-gray-800">Transaction History</span>
                </h3>
                <div class="card-toolbar">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-light"><i class="fa fa-refresh"></i></a>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded purposes-table">
                        <tbody>
                            @foreach($latestPayments as $payment)
                            <tr>
                                <td>
                                <i class="fa fa-check-circle text-info" aria-hidden="true"></i>
                                </td>
                                <td>
                                    <p class="fw-bold">Payment from {{ $payment->username }}</p>
                                    <p class="text-gray-400">{{ $payment->payment_create_date }}</p>
                                </td>
                                <td>
                                    <p class="text-success fw-bold">+ {{ $payment->payment_amount }}</p>
                                    <p>{{ $payment->method_name }}</p>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="separator separator-dashed my-4"></div>
                    <a href="{{ route('admin.payments') }}" class="text-center btn btn-sm btn-light">View All Transactions</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 mb-xl-10">
        <div class="card card-flush h-xl-100">
            <div class="card-header pt-7">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder text-gray-800">Recent Users</span>
                </h3>
                <div class="card-toolbar">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-light"><i class="fa fa-refresh"></i></a>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded purposes-table">
                        <tbody>
                            @foreach($latestUsers as $client)
                            <tr>
                                <td>
                                    <p class="fw-bold">{{ $client->username }}</p>
                                    <p class="text-gray-400">{{ $client->register_date }}</p>
                                </td>
                                <td >
                                    <p class="fw-bold text-primary">#{{ $client->client_id }}</p>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="separator separator-dashed my-4"></div>
                    <a href="{{ route('admin.users') }}" class="text-center btn btn-sm btn-light">View More Users</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 mb-xl-10">
        <div class="card card-flush h-xl-100">
            <div class="card-header pt-7">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder text-gray-800">Recently Active Users</span>
                </h3>
                <div class="card-toolbar">
                    {{ $recentUsers->count() }}
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded purposes-table">
                        <tbody>
                            @foreach($recentUsers as $client)
                            <tr>
                                <td>
                                    <p class="fw-bold">{{ $client->username }}</p>
                                    <p class="text-gray-400">{{ $client->register_date }}</p>
                                </td>
                                <td>
                                    <p class="fw-bold text-info">#{{ $client->client_id }}</p>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- <div class="row gy-5 g-xl-10">
    <div class="col-xl-12 mb-xl-12">
        <div class="card card-flush h-xl-100">
            <div class="card-header pt-7">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder text-gray-800">Admin login Logs</span>
                </h3>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded purposes-table">
                        <thead>
                            <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                <th>Name</th>
                                <th>Username</th>
                                <th>Login Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($recentAdminUsers) > 0)
                            @foreach($recentAdminUsers as $log)
                            <tr>
                                <td>{{ $log->name }}</td>
                                <td>{{ $log->username }}</td>
                                <td>{{ $log->login_date }}</td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="4" class="text-center">No logs found</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row gy-5 g-xl-10">
    <div class="col-xl-12 mb-xl-12">
        <div class="card card-flush h-xl-100">
            <div class="card-header pt-7">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder text-gray-800">Provider Logs</span>
                </h3>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded purposes-table">
                        <thead>
                            <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                <th></th>
                                <th>Event</th>
                                <th>History</th>
                                <th>Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($serviceApiLogs) > 0)
                            @foreach($serviceApiLogs as $log)
                            <tr>
                                <td>{{ $log->serviceapi_alert }}</td>
                                <td>{{ \Carbon\Carbon::parse($log->servicealert_date)->format('H:i:s d.m.Y') }}</td>
                                <td>{{ "Old Value: ".$log->extra['old']." / New Value: ".$log->extra['new'] }}</td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="4" class="text-center">No logs found</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div> -->
@endif
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Initial time interval
    let timeInterval = 'week';

    // Variable to store the Chart.js instance
    let PerformanceMetrics;

    // Function to update the chart based on the selected time interval
    function updateChart() {
        // Destroy existing chart if it exists
        if (PerformanceMetrics) {
            PerformanceMetrics.destroy();
        }

        // Fetch data from the server using AJAX
        // Fetch data from the server using AJAX
        fetch(`{{ route('admin.chartdata') }}?interval=${timeInterval}`)
                .then(response => response.json())
                .then(data => {
                    // Create a new chart
                    var ctx1 = document.getElementById('chartBar1').getContext('2d');
                    PerformanceMetrics = new Chart(ctx1, {
                        type: 'bar',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                            datasets: [{
                                    label: 'Users',
                                    data: data.userData,
                                    backgroundColor: '#66a4fb'
                                }, {
                                    label: 'Orders',
                                    data: data.orderData,
                                    backgroundColor: '#65e0e0'
                                }]
                        },
                        options: {
                            maintainAspectRatio: false,
                            legend: {
                                display: false,
                                labels: {
                                    display: false
                                }
                            },
                            scales: {
                                xAxes: [
                                    {
                                        display: false,
                                        barPercentage: 0.5
                                    }
                                ],
                                yAxes: [
                                    {
                                        gridLines: {
                                            color: '#ebeef3'
                                        },
                                        ticks: {
                                            fontColor: '#8392a5',
                                            fontSize: 10
                                        }
                                    }
                                ]
                            }
                        }
                    });
                })
                .catch(error => console.error('Error fetching data:', error));
    }

    // Initial chart rendering
    updateChart();


    /** PIE CHART **/
    var datapie = {
        labels: ['Completed Orders', 'Failed Orders', 'Pending Orders', 'Partial Orders'],
        datasets: [{
        data: [<?php echo $completeCount ?>,<?php echo $failCount ?>,<?php echo $pendingCount ?>,<?php echo $partialCount ?>],
        backgroundColor: ['#7ebcff', '#f77eb9','#7ee5e5','#fdbd88']
        }]
    };

    var optionpie = {
        maintainAspectRatio: false,
        responsive: true,
        legend: {
        display: false,
        },
        animation: {
        animateScale: true,
        animateRotate: true
        }
    };

    // For a pie chart
    var ctx2 = document.getElementById('chartDonut');
    var myDonutChart = new Chart(ctx2, {
        type: 'doughnut',
        data: datapie,
        options: optionpie
    });

</script>
@endsection
