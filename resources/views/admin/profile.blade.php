@extends('layouts.admin')
@section('title', 'Profile')
@push('styles')
    <style>
        /* Summernote */
        .note-editor.note-frame {
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }

        .note-editor .note-toolbar {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            border-radius: 0.25rem 0.25rem 0 0;
        }

        .note-editor .note-editable {
            min-height: 150px;
            padding: 12px;
            font-size: 14px;
            line-height: 1.5;
        }

        .note-editor .note-statusbar {
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
            border-radius: 0 0 0.25rem 0.25rem;
        }

        .custom-file-input:focus~.custom-file-label {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .custom-file-input:lang(en)~.custom-file-label::after {
            content: "Browse";
        }

        /* Image preview */
        .image-preview-container {
            display: flex;
            margin-top: 15px;
            gap: 20px;
        }

        .image-box {
            flex: 1;
            text-align: center;
            border-radius: 8px;
            padding: 12px;
            min-height: 140px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .image-label {
            font-size: 0.8rem;
            color: #495057;
            margin-bottom: 10px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .image-thumbnail {
            max-height: 80px;
            max-width: 100%;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            object-fit: contain;
            margin: 0 auto;
        }

        .no-image {
            color: #adb5bd;
            font-style: italic;
            font-size: 0.85rem;
            padding: 20px 0;
        }

        /* Spinner */
        .spinner-border {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            vertical-align: text-bottom;
            border: 0.2em solid currentColor;
            border-right-color: transparent;
            border-radius: 50%;
            animation: spinner-border .75s linear infinite;
        }

        @keyframes spinner-border {
            to {
                transform: rotate(360deg);
            }
        }

        .btn:disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }
    </style>
@endpush
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Profile</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Profile</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title">Edit Profile</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data"
                        class="profile-form">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="companyName">Company Name</label>
                                    <input type="text" class="form-control" id="companyName" name="company_name"
                                        placeholder="Enter company name"
                                        value="{{ old('company_name', $profile->company_name ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="logo">Profile Image</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="logo" name="logo">
                                        <label class="custom-file-label" for="logo">Choose file</label>
                                    </div>

                                    <div class="image-preview-container">
                                        <div class="image-box">
                                            <p class="image-label">Current Profile Image</p>
                                            @if ($profile && $profile->logo)
                                                <img src="{{ asset('storage/' . $profile->logo) }}" class="image-thumbnail"
                                                    alt="Logo">
                                            @else
                                                <div class="no-image">No Profile Image uploaded</div>
                                            @endif
                                        </div>

                                        <div class="image-box">
                                            <p class="image-label">New Profile Image Preview</p>
                                            <img id="logoPreview" src="#" alt="New Logo Preview"
                                                class="image-thumbnail" style="display: none;">
                                            <div id="logoNoPreview" class="no-image">No Profile Image selected</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="about">About</label>
                                    <textarea class="summernote" name="about">{{ old('about', $profile->about ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <input type="text" class="form-control" id="address" name="address"
                                        placeholder="Enter address" value="{{ old('address', $profile->address ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        placeholder="Enter email" value="{{ old('email', $profile->email ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="phone">Phone</label>
                                    <input type="number" class="form-control" id="phone" name="phone"
                                        placeholder="Enter phone number" value="{{ old('phone', $profile->phone ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-md-12 text-right">
                                <button type="submit" class="btn btn-primary btn-submit">
                                    <i class="fas fa-save"></i>
                                    <span class="btn-text"> Save Changes</span>
                                    <span class="spinner-border spinner-border-sm d-none ml-2" role="status"
                                        aria-hidden="true"></span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer">
                    Update company profile information.
                </div>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 200,
                minHeight: 150,
                maxHeight: 300,
                focus: false,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ],
                styleTags: ['p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'],
                placeholder: 'Write company description here...',
            });

            $('.custom-file-input').on('change', function() {
                var fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').html(fileName);
            });

            function previewImage(input, previewId, noPreviewId) {
                const preview = document.getElementById(previewId);
                const noPreview = document.getElementById(noPreviewId);

                if (input.files && input.files[0]) {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                        noPreview.style.display = 'none';
                    }

                    reader.readAsDataURL(input.files[0]);
                } else {
                    preview.style.display = 'none';
                    noPreview.style.display = 'block';
                }
            }

            $("#logo").change(function() {
                previewImage(this, 'logoPreview', 'logoNoPreview');
            });

            $('.profile-form').on('submit', function() {
                var submitButton = $(this).find('button[type="submit"]');
                var buttonText = submitButton.find('.btn-text');
                var buttonSpinner = submitButton.find('.spinner-border');

                buttonText.text(' Saving...');

                buttonSpinner.removeClass('d-none');

                submitButton.prop('disabled', true);
            });
        });
    </script>
@endpush
