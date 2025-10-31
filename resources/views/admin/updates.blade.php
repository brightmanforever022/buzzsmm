@extends('admin.layouts.app')

@section('content')
    <!--begin::Content container-->
    <div id="kt_app_content_containe pt-5" class="app-container container-xxl" data-bs-backdrop='static'>
        
        <div class="card my-5 m-xl-10">
            
            <!--end::Card header-->
            <!--begin::Card body-->
            <div class="card-body py-4">
                <div class="card-body pd-y-15 pd-x-10">
                    <h3 style="color: blue;padding-left:10px;"><img style="height: 20px;" src="https://panel.aularental.com/public/images/4b6538a44a1dfdc2b83477cd76dee98e.png" /> - v2.1.1 (Latest) <span class="badge">31-05-24</span></h3>
                    <br>
                    <ul>
                        <li>Introduced Perfect-Money and Paypal payment gatways.</li>
                        <li>Edit service errors are fixed.</li>
                        <li>Affileate is working properly now. Users Can earn by affileating website to others.</li>
                        <li>Service Id Mis Matched Fixed.</li>
                        <li>Custom rate on services are showing now while selecting the services from drop-down menu and custom service price at service page.</li>
                    </ul>
                    <hr>
                    <h3 style="color: blue;padding-left:10px;"><img style="height: 20px;" src="https://panel.aularental.com/public/images/4b6538a44a1dfdc2b83477cd76dee98e.png" /> - v2.1</h3>
                    <ul>
                        <li>New H-Captcha introduced</li>
                        <li>Users can now change category in the last step of importing service</li>
                        <li>Dark theme added in Admin</li>
                        <li>New update history page to keep track of all the updates</li>
                        <li>New Maintenance page design</li>
                    </ul>
                    <hr>
                    <h3 style="color: blue;padding-left:10px;"><img style="height: 20px;" src="https://panel.aularental.com/public/images/4b6538a44a1dfdc2b83477cd76dee98e.png" /> - v2.0</h3>
                    <ul>
                        <li>New Dashboard design introduced</li>
                        <li>Users can now change category in the last step of importing service</li>
                        <li>Added bulktask option for doing task in bulk in background</li>
                    </ul>
                    <hr>
                    <h3 style="color: blue;padding-left:10px;"><img style="height: 20px;" src="https://panel.aularental.com/public/images/4b6538a44a1dfdc2b83477cd76dee98e.png" /> - v1.0</h3>
                    <ul>
                        <li>Initial Release</li>
                    </ul>
                </div><!-- table-responsive -->   
                <!--end::Table-->
            </div>
            <!--end::Card body-->
        </div>
        <!--end::Card-->
    </div>
    <!--end::Content container-->
@endsection