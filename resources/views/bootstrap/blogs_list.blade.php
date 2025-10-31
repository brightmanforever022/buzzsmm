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
    p.text-bold {
        font-size: 20px;
        color: #898989;
    }
    .img-thumbnail{
        border: none !important;
    }
    p.text-elipsis {
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .fs-5.fix-height-150 {
        min-height: 150px;
        max-height: 150px;
    }
    .fix-height-330 {
        height: 330px;     
        overflow: hidden;  
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between; 
    }
</style>
@section('content')
    <div class="wrapper-content">
        <div class="wrapper-content__body">
            <div class="container">
                @if(count($blogs) == 0)
                    <div class="card mb-3 notification_block">
                        <h1>No Data Here.....</h1>
                    </div>
                @endif
                <div class="row">
                    @if(count($blogs) > 0)
                        @foreach ($blogs as $blog)
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="card-xl-stretch me-md-6 mb-5 bg-white fix-height-330">
                                    <a class="d-block bgi-no-repeat bgi-size-cover bgi-position-center card-rounded position-relative min-h-175px mb-4" alt="{{ $blog->post_title }}" href="{{url('/blog'.$blog->post_url)}}">
                                        <img class="img-thumbnail" src="{{ asset('uploads/' . $blog->post_preview_image) }}" />
                                    </a>
                                    <div class="m-0">
                                        <a href="{{url('/blog/'.$blog->post_url)}}" class="fs-4 text-gray-900 text-bold text-hover-primary text-gray-900 lh-base">
                                            <h3 class="text-capitalize text-bold text-truncate">{{ $blog->post_title }}</h3>
                                        </a>
                                        <!-- <div class="fs-6 fw-bold">
                                            <span class="text-muted">
                                                on Dec 29, 2021
                                            </span>
                                        </div> -->
                                        <div class="fs-5 fix-height-150">
                                            <p class="text-bold text-truncate">{!! $blog->post_content_short !!}</p>
                                        </div>
                                        <!-- <div class="mt-2">
                                            <p class="text-elipsis">{!! $blog->post_content_full !!}</p>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
                <div class="pagination-wrapper">
                    {{ $blogs->links('pagination::bootstrap-5') }}
                </div>
                <!-- <div class="text-center mx-auto mt-10">
                    <ul class="pagination">
                        @if ($blogs->onFirstPage())
                            <li class="page-item previous disabled">
                                <span class="page-link page-text mx-1">Previous</span>
                            </li>
                        @else
                            <li class="page-item previous">
                                <a href="{{ $blogs->previousPageUrl() }}" class="page-link mx-1">Previous</a>
                            </li>
                        @endif
                        @foreach ($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
                            <li class="page-item {{ $page == $blogs->currentPage() ? 'active' : '' }}">
                                <a href="{{ $url }}" class="page-link mx-1">{{ $page }}</a>
                            </li>
                        @endforeach
                        @if ($blogs->hasMorePages())
                            <li class="page-item next">
                                <a href="{{ $blogs->nextPageUrl() }}" class="page-link mx-1">Next</a>
                            </li>
                        @else
                            <li class="page-item next disabled">
                                <span class="page-link page-text mx-1">Next</span>
                            </li>
                        @endif
                    </ul>
                </div> -->
            </div>
        </div>
    </div>
@endsection
