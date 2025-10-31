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
                                <label for="code" class="form-label">Post Content Breif</label>
                                <textarea type="text" rows="10" name="data[code]" id="code"
                                    class="form-control form-control-lg mb-3 mb-lg-0">{{ old('data.code', !empty($integrationsData) && !empty($integrationsData->data) ? $integrationsData->data['code'] : '') }}</textarea>
                                @error('data.code')
                                    <span class="error text-danger" aria-hidden="true">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group py-3">
                                <label for="visibility" class="form-label">Visibility</label>
                                <select name="data[visibility]" id="visibility" class="form-select">
                                    <option value="All"
                                        {{ old('data.visibility', !empty($integrationsData) && !empty($integrationsData->data['visibility']) ? $integrationsData->data['visibility'] : 'All') == 'All' ? 'selected' : '' }}>
                                        All
                                    </option>
                                    <option value="Public"
                                        {{ old('data.visibility', !empty($integrationsData) && !empty($integrationsData->data['visibility']) ? $integrationsData->data['visibility'] : 'Public') == 'Public' ? 'selected' : '' }}>
                                        Public
                                    </option>
                                    <option value="Internal"
                                        {{ old('data.visibility', !empty($integrationsData) && !empty($integrationsData->data['visibility']) ? $integrationsData->data['visibility'] : 'Internal') == 'Internal' ? 'selected' : '' }}>
                                        Internal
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
