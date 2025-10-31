@extends('bootstrap.layouts.appWithoutLogin')
<style>
    img.img-thumbnail {
        height: 150px;
        width: 100%;
    }
    .card-xl-stretch {
        border: 1px solid var(--color-id-95);
        padding: 10px;
        border-radius: 8px;
    }
    .text-bold {
        font-weight: 600 !important;
    }
    span.text-bold {
        font-size: 20px;
        color: #898989;
    }
    .img-thumbnail{
        border: none !important;
    }
</style>
@section('content')
    <section class="container-fluid">
        <div class="row">
            <div class="col-lg-1"></div>
            <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12">
                <section class="section__article mb-5 text-center">
                    <div class="card-xl-stretch me-md-6 mb-5 bg-white">    
                        <div class="mx-auto">
                            <div class="text-start">
                                <h1 class="app-title text-primary text-capitalize">
                                    {{ $blog->post_title }}
                                </h1>
                            </div>
                            <div class="article__content">
                                <div class="article__content_block">
                                    <div class="content__img text-center mx-auto">
                                        <img class="img-fluid w-100 h-auto" src="{{ asset('uploads/' . $blog->post_preview_image) }}" alt="{{ $blog->post_title }}" />
                                    </div>
                                    <!-- <div class="content__data my-4 d-flex justify-content-between align-items-center px-2">
                                        <div class="data__author">
                                        </div>
                                        <div class="data__date">
                                            Dec 29, 2021
                                        </div>
                                    </div> -->
                                    <div class="fw-600">
                                        <h4 class="sub_title">{!! $blog->post_content_short !!}</h4>
                                    </div>
                                    <div>
                                        {!! $blog->post_content_full !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <div class="col-lg-1"></div>
        </div>
    </section>
@endsection
