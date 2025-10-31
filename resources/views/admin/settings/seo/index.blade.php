@extends('admin.layouts.app')

@section('style')
<style>
    div#kt_app_toolbar {
        display: none;
    }

    /* Wrapper */
    .form-wrapper {
        max-width: 600px;
        margin: 30px auto;
        padding: 15px;
        border: 1px solid var(--bs-border-color) !important;
        border-radius: 6px;
        background: var(--bs-body-bg) !important;   /* ✅ adapts */
        font-size: 0.9rem;
        color: var(--bs-body-color) !important;     /* ✅ adapts */
    }

    /* Labels */
    .form-label {
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 0.4rem;
        color: var(--bs-body-color) !important;     /* ✅ adapts */
    }

    /* Inputs + Selects */
    .form-control,
    .form-select.form-select-solid,
    .form-control.form-control-solid {
        font-size: 0.85rem;
        padding: 0.4rem 0.6rem;
        border-radius: 4px;
        background-color: var(--bs-body-bg) !important;   /* ✅ adapts */
        border: 1px solid var(--bs-border-color) !important;
        color: var(--bs-body-color) !important;
        box-shadow: none;
        transition: all 0.25s ease-in-out;
    }

    /* Focus state */
    .form-control:focus,
    .form-select:focus {
        border-color: #03a0e0 !important;
        box-shadow: 0 4px 12px rgba(3, 160, 224, 0.25) !important;
        outline: none;
    }

    /* Textarea */
    textarea.form-control {
        min-height: 120px;
    }

    /* Buttons */
    .btn-primary {
        padding: 8px 18px;
        font-size: 14px;
        font-weight: 500;
        border-radius: 5px;
    }

    /* Alerts */
    .alert {
        max-width: 500px;
        margin: 10px auto;
    }

    @media (max-width: 576px) {
        .form-wrapper {
            padding: 10px;
            margin: 20px auto;
        }

        .btn-primary {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="form-wrapper">
        <form action="{{ route('admin.updateSEOSetting') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('POST')

            <div class="mb-3">
                <label for="site_seo" class="form-label">Title you want the site to appear on Google</label>
                <input type="text" value="{{ old('site_seo', $settingModel->site_seo) }}" name="site_seo" id="site_seo" class="form-control">
            </div>

            <div class="mb-3">
                <label for="general_site_title" class="form-label">Site title</label>
                <input type="text" value="{{ old('site_title', $settingModel->site_title) }}" name="site_title" id="general_site_title" class="form-control">
            </div>

            <div class="mb-3">
                <label for="general_site_keywords" class="form-label">Site keywords</label>
                <input type="text" value="{{ old('site_keywords', $settingModel->site_keywords) }}" name="site_keywords" id="general_site_keywords" class="form-control">
            </div>

            <div class="mb-3">
                <label for="site_description" class="form-label">Site description</label>
                <textarea id="site_description" name="site_description" class="form-control">{{ trim($settingModel->site_description) }}</textarea>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-sm btn-primary">Update Settings</button>
            </div>
        </form>
    </div>
@endsection

@section('script')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const textarea = document.getElementById('site_description');
        textarea.value = textarea.value.trim();
    });
</script>
@endsection
