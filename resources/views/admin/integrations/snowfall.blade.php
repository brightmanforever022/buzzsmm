@extends('admin.layouts.app')

@section('content')
    <!--begin::Content container-->
    <div id="kt_app_content_containe pt-5" class="app-container container-xxl" data-bs-backdrop='static'>
        <!--begin::Card-->
        <div class="card my-5 m-xl-10">
            <!--begin::Card body-->
            <div class="card-body py-4">
                <form class="kt-form" action="{{ route('admin.' . $route . '.update', [$route => $integration->int_id]) }}"
                    name="tawkto_form" id="tawkto_form" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group py-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="data[status]" id="status" class="form-select">
                                    <option value="0"
                                        {{ old('data.status', !empty($integrationsData) && !empty($integrationsData->data) ? $integrationsData->data['status'] : 0) == 0 ? 'selected' : '' }}>
                                        Disable
                                    </option>
                                    <option value="1"
                                        {{ old('data.status', !empty($integrationsData) && !empty($integrationsData->data) ? $integrationsData->data['status'] : 1) == 1 ? 'selected' : '' }}>
                                        Enable
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group py-3">
                                <label for="color" class="form-label">Snow Color (Default : #99ccff)</label>
                                <input type="color" name="data[color]" id="color"
                                    class="form-control form-control-lg mb-3 mb-lg-0 update_seo"
                                    value="{{ old('data.color', !empty($integrationsData) && !empty($integrationsData->data) ? $integrationsData->data['color'] : '#99ccff') }}" required />
                                @error('data.color')
                                    <span class="error text-danger" aria-hidden="true">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group py-3">
                                <label for="max" class="form-label">Max Active Snow Flax at a Time (Default : 56)</label>
                                <input type="text" name="data[max]" id="max"
                                    class="form-control form-control-lg mb-3 mb-lg-0 update_seo"
                                    value="{{ old('data.max', !empty($integrationsData) && !empty($integrationsData->data) ? $integrationsData->data['max'] : '56') }}" required />
                                @error('data.max')
                                    <span class="error text-danger" aria-hidden="true">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group py-3">
                                <label for="character" class="form-label">Snow Character(Default : •)</label>
                                <input type="text" name="data[character]" id="character"
                                    class="form-control form-control-lg mb-3 mb-lg-0 update_seo"
                                    value="{{ old('data.character', !empty($integrationsData) && !empty($integrationsData->data) ? $integrationsData->data['character'] : '•') }}" required />
                                @error('data.character')
                                    <span class="error text-danger" aria-hidden="true">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group py-3">
                                <label for="speed" class="form-label">Snow Speed in miliseconds(Default : 30)</label>
                                <input type="text" name="data[speed]" id="speed"
                                    class="form-control form-control-lg mb-3 mb-lg-0 update_seo"
                                    value="{{ old('data.speed', !empty($integrationsData) && !empty($integrationsData->data) ? $integrationsData->data['speed'] : '30') }}" required />
                                @error('data.speed')
                                    <span class="error text-danger" aria-hidden="true">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group py-3">
                                <label for="follow" class="form-label">Snow follows mouse?</label>
                                <select name="data[follow]" id="follow" class="form-select">
                                    <option value="false"
                                        {{ old('data.follow', !empty($integrationsData) && !empty($integrationsData->data) ? $integrationsData->data['follow'] : 'false') == 'false' ? 'selected' : '' }}>
                                        false
                                    </option>
                                    <option value="true"
                                        {{ old('data.follow', !empty($integrationsData) && !empty($integrationsData->data) ? $integrationsData->data['follow'] : 'true') == 'true' ? 'selected' : '' }}>
                                        true
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('admin.' . $route . '.index') }}" class="btn btn-secondary">Close</a>
                </form>
            </div>
        </div>
        <!--end::Card body-->
    </div>
    <!--end::Card-->
    </div>
    <!--end::Content container-->
@endsection

@section('script')
@endsection
