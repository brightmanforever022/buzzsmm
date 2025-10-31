@extends('admin.layouts.app')
@section('style')
<style>
    div#kt_app_toolbar {
        display: none;
    }
</style>
@endsection
@section('content')
    <!--begin::Content container-->
    <!--begin::Card-->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-2">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="card">
        <div class="card-body p-0 pt-4">
            <div class="table-responsive">
                @if (isset($themes))
                    @foreach ($themes as $theme)
                        @php
                            $theme_extras = json_decode($theme->theme_extras);
                        @endphp
                        <div class="row row-cols-1 row-cols-md-2 g-4">
                            @foreach ($theme_extras as $colours)
                                <div class="card" style="width: 18rem;">
                                    @php
                                        $colors = strtolower($colours);
                                        $themePath = url('/images')."/".$colors.".png";
                                    @endphp
                                    <img class="card-img-top"
                                            style="background-color:{{ strtolower($colors) }};"
                                            src="{{ $themePath }}"
                                            alt="{{ strtolower($colors) }}">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $theme->theme_name . ' ' . $colours }}</h5>

                                        @if ($settings->site_theme == $theme->theme_dirname && $settings->site_theme_alt == strtolower($colours))
                                            <a href="#" class="btn btn-primary">Activated</a>
                                        @else
                                            <form id="changeTheme" method="POST"
                                                action="{{ route('admin.theme.change') }}">
                                                @csrf
                                                <input type="hidden" name="theme"
                                                    value="{{ $theme->theme_dirname }}">
                                                    <input type="hidden" name="colour"
                                                        value="{{ $colours }}">
                                                <input type="submit" class="btn btn-primary" value="Activate">
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
@endsection
