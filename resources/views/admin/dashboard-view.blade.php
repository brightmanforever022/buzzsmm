@extends('admin.layouts.app_header')

@section('content')
<?php

                      $access = Session::get('access');
                      $access = json_decode($access);
                      $usertype = Session::get('type');

                      ?>
@if(isset($access->dashboard) && $access->dashboard == 1)
<!--begin::Content wrapper-->
<div class="content d-flex flex-column flex-column-fluid pt-5" id="kt_content">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_content_container" class="container-fluid">
            <!--begin::Toolbar-->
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
                                <span class="fw-bold fs-3x text-gray-800 lh-1">{{ 111 }}</span>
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
                                <span class="fw-bold fs-3x text-gray-800 lh-1">{{ 111 }}</span>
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
                                <span class="fw-bold fs-3x text-gray-800 lh-1">{{ 111 }}</span>
                                <span class="fw-bold fs-6 text-danger">FAILED ORDERS</span>
                                <p class="text-gray-400">Total No. of failed orders on this panel.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Col-->
            </div>
            <!--end::Toolbar-->
        </div>
        <div id="kt_content_container" class="container-fluid">
            <!--begin::Toolbar-->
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
                            <h6 class="tx-normal tx-rubik mg-b-0"><?php echo 111 ?> <small class="tx-color-04"><?php echo 111 ?>%</small></h6>
                          </div>
                        </div><!-- col -->
                        <div class="col-6">
                          <p class="tx-10 tx-uppercase tx-medium tx-color-03 tx-spacing-1 mg-b-5">Failed Orders</p>
                          <div class="d-flex align-items-center">
                            <div class="wd-10 ht-10 rounded-circle bg-danger mg-r-5"></div>
                            <h6 class="tx-normal tx-rubik mg-b-0"><?php echo 111 ?> <small class="tx-color-04"><?php echo 111 ?>%</small></h6>
                          </div>
                        </div><!-- col -->
                        <div class="col-6 mg-t-20">
                          <p class="tx-10 tx-uppercase tx-medium tx-color-03 tx-spacing-1 mg-b-5">Pending Orders</p>
                          <div class="d-flex align-items-center">
                            <div class="wd-10 ht-10 rounded-circle bg-teal mg-r-5"></div>
                            <h6 class="tx-normal tx-rubik mg-b-0"><?php echo 111 ?> <small class="tx-color-04"><?php echo 111 ?>%</small></h6>
                          </div>
                        </div><!-- col -->
                        <div class="col-6 mg-t-20">
                          <p class="tx-10 tx-uppercase tx-medium tx-color-03 tx-spacing-1 mg-b-5">Partial Orders</p>
                          <div class="d-flex align-items-center">
                            <div class="wd-10 ht-10 rounded-circle bg-orange mg-r-5"></div>
                            <h6 class="tx-normal tx-rubik mg-b-0"><?php echo 111 ?> <small class="tx-color-04"><?php echo 111 ?>%</small></h6>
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
                                <span class="fw-bold fs-3x text-gray-800 lh-1">{{ 111 }}</span>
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
                                <span class="fw-bold fs-3x text-gray-800 lh-1">{{ 111 }}</span>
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
                                <span class="fw-bold fs-3x text-gray-800 lh-1">{{111 }}</span>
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
                                        <tr>
                                            <td>
                                            <i class="fa fa-check-circle text-info" aria-hidden="true"></i>
                                            </td>
                                            <td>
                                                <p class="fw-bold">Payment from {{ 111 }}</p>
                                                <p class="text-gray-400">{{ 111 }}</p>
                                            </td>
                                            <td>
                                                <p class="text-success fw-bold">+ {{ 111 }}</p>
                                                <p>{{ 111 }}</p>
                                            </td>
                                        </tr>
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
                                        <tr>
                                            <td>
                                                <p class="fw-bold">{{ 111 }}</p>
                                                <p class="text-gray-400">{{ 111 }}</p>
                                            </td>
                                            <td >
                                                <p class="fw-bold text-primary">#{{ 111 }}</p>
                                            </td>
                                        </tr>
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
                                {{ 111 }}
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded purposes-table">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <p class="fw-bold">{{ 111 }}</p>
                                                <p class="text-gray-400">{{ 111 }}</p>
                                            </td>
                                            <td>
                                                <p class="fw-bold text-info">#{{ 111 }}</p>
                                            </td>
                                        </tr>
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
                                        <tr>
                                            <td>{{ 1111 }}</td>
                                            <td>{{ 1111 }}</td>
                                            <td>{{ 1111 }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" class="text-center">No logs found</td>
                                        </tr>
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
                                        <tr>
                                            <td>{{ 1111 }}</td>
                                            <td>{{ 1111 }}</td>
                                            <td>{{ 1111 }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" class="text-center">No logs found</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('script')

@endsection
