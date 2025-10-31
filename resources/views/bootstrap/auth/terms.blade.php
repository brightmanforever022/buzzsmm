@extends('bootstrap.layouts.appWithoutLogin')


@section('content')
    
@if (isset($pageContent) &&
        !is_null($pageContent) &&
        ($pageContent->content_place == 'both' || $pageContent->content_place == 'top'))
    <div class="my-4 well">
        {!! $pageContent->page_content_top !!}
    </div>
@endif


<br>
<hr>
<br>

@if (isset($pageContent) &&
        !is_null($pageContent) &&
        ($pageContent->content_place == 'both' || $pageContent->content_place == 'bottom'))
    <div class="my-4 well">
        {!! $pageContent->page_content_bottom !!}
    </div>
@endif

@endsection