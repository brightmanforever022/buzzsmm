@extends('bootstrap.layouts.appWithoutLogin')
@section('content')

    <body class="body  body-public">
        <div class="wrapper  wrapper-navbar ">
            <div class="wrapper-content">
                <div class="wrapper-content__header">
                </div>
                <div class="wrapper-content__body">
                    <!-- Main variables *content* -->
                    <div id="block_82">
                        <div class="block-bg"></div>
                        <div class="container-fluid">
                            <div class="reset-password-form">
                                <div class="row reset-password-form__alignment">
                                    <div class="col-lg-4">
                                        <div class="component_card">
                                            <div class="card">
                                                <div class="login_errors"></div>
                                                <div class="login_success"></div>
                                                @if (session()->has('msg'))
                                                    <div class="alert alert-success">
                                                        {{ session()->get('msg') }}
                                                    </div>
                                                @endif
                                                @if ($errors->any())
                                                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                                                @endif
                                                <form method="post" action="{{ route('password.reset') }}">
                                                    @csrf
                                                    @method('POST')
                                                    <div class="component_form_group">
                                                        <div class="">
                                                            <div class="form-group">
                                                                <label for="username" class="control-label">Username</label>
                                                                <input type="text" class="form-control" id="username"
                                                                    name="username">
                                                            </div>
                                                        </div>
                                                        <div class="component_button_submit">
                                                            <div class="">
                                                                <button type="submit"
                                                                    class="btn btn-block btn-big-primary">Send</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
