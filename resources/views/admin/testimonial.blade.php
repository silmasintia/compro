@extends('layouts.admin')
@section('title', 'Testimonial')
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
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #e9ecef;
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

        .single-image-preview {
            margin-top: 15px;
        }

        .message-cell {
            max-width: 300px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .photo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80px;
        }

        .btn-submit {
            position: relative;
        }

        .btn-submit .btn-text {
            display: inline-block;
        }

        .btn-submit .spinner-border {
            margin-left: 8px;
            vertical-align: middle;
        }

        .btn-submit.loading .btn-text {
            display: none;
        }

        .btn-submit.loading .spinner-text {
            display: inline-block;
        }

        .spinner-text {
            display: none;
        }

        /* Rating input */
        .rating-input {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .rating-star {
            margin-right: 5px;
            transition: all 0.2s;
        }

        .rating-star:hover,
        .rating-star.active {
            transform: scale(1.1);
        }

        .rating-text {
            font-size: 0.9rem;
            color: #6c757d;
        }

        .rating-display {
            display: flex;
            align-items: center;
        }
    </style>
@endpush
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Testimonial</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Admin</a></li>
                        <li class="breadcrumb-item active">Testimonial</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row w-100">
                                <div class="col-6">
                                    <h3 class="card-title mb-0">Testimonial Table</h3>
                                </div>
                                <div class="col-6 text-right">
                                    <button type="button" class="btn btn-sm btn-primary" data-toggle="modal"
                                        data-target="#modalTestimonial">
                                        <i class="fas fa-plus"></i> Add New Testimonial
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 5%">No</th>
                                        <th style="width: 20%">Name</th>
                                        <th style="width: 30%">Message</th>
                                        <th style="width: 10%">Photo</th>
                                        <th style="width: 10%">Rating</th>
                                        <th style="width: 10%">Active</th>
                                        <th style="width: 8%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($testimonial as $testi)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $testi->name }}</td>
                                            <td title="{{ htmlspecialchars($testi->message, ENT_QUOTES, 'UTF-8') }}" class="message-cell">
                                                @if(strlen(strip_tags($testi->message)) > 100)
                                                    {!! Str::limit($testi->message, 100, '...') !!}
                                                @else
                                                    {!! $testi->message !!}
                                                @endif
                                            </td>
                                            <td>
                                                <div class="photo-container">
                                                    @if ($testi->photo)
                                                        <img src="{{ asset('storage/' . $testi->photo) }}"
                                                            alt="{{ $testi->name }}" class="img-circle elevation-2"
                                                            style="width: 50px; height: 50px; object-fit: cover;"
                                                            onerror="this.src='https://via.placeholder.com/100';">
                                                    @else
                                                        <div class="img-circle elevation-2 d-flex justify-content-center align-items-center bg-gray-200"
                                                            style="width: 50px; height: 50px;">
                                                            <i class="fas fa-user text-gray-500"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div class="rating-display">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= $testi->rating)
                                                            <i class="fas fa-star text-warning"></i>
                                                        @else
                                                            <i class="far fa-star text-warning"></i>
                                                        @endif
                                                    @endfor
                                                    <span class="ml-1">({{ $testi->rating }}/5)</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $testi->is_active ? 'success' : 'danger' }}">
                                                    {{ $testi->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="#" class="btn btn-info btn-sm py-1 px-2 mr-1"
                                                        title="Edit" data-toggle="modal"
                                                        data-target="#modalEditTestimonial{{ $testi->id }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.testimonial.destroy', $testi->id) }}"
                                                        method="POST" id="deleteForm{{ $testi->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button"
                                                            class="btn btn-danger btn-sm py-1 px-2 btn-delete"
                                                            data-type="testimonial" title="Delete"
                                                            onclick="confirmDelete(event, {{ $testi->id }})">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="modalTestimonial">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add New Testimonial</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.testimonial.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name"
                                value="{{ old('name') }}" required placeholder="Enter name">
                            @error('name')
                                <span class="invalid-feedback" role="alert" style="display: block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="message">Message <span class="text-danger">*</span></label>
                            <textarea class="summernote" id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                            @error('message')
                                <span class="invalid-feedback" role="alert" style="display: block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="photo">Photo</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="photo" name="photo"
                                    accept="image/*">
                                <label class="custom-file-label" for="photo">Choose file</label>
                            </div>

                            <div class="single-image-preview">
                                <div class="image-box">
                                    <p class="image-label">Photo Preview</p>
                                    <img id="photoPreview" src="#" alt="Photo Preview" class="image-thumbnail"
                                        style="display: none;">
                                    <div id="photoNoPreview" class="no-image">No photo selected</div>
                                </div>
                            </div>
                            @error('photo')
                                <span class="invalid-feedback" role="alert" style="display: block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="rating">Rating <span class="text-danger">*</span></label>
                            <div class="rating-input" id="ratingInput">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="far fa-star fa-lg text-warning rating-star"
                                        data-rating="{{ $i }}"></i>
                                @endfor
                                <span class="ml-2 rating-text">Select a rating</span>
                            </div>
                            <input type="hidden" id="rating" name="rating" value="0" required>
                            @error('rating')
                                <span class="invalid-feedback" role="alert" style="display: block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="is_active">Status</label>
                            <select class="form-control" id="is_active" name="is_active" required>
                                <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active', 1) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fas fa-close"></i>
                            Close</button>
                        <button type="submit" class="btn btn-primary btn-submit">
                            <span class="btn-text"><i class="fas fa-save"></i> Save Testimonial</span>
                            <span class="spinner-text"><i class="fas fa-save"></i> Saving...</span>
                            <span class="spinner-border spinner-border-sm d-none"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @foreach ($testimonial as $testi)
        <div class="modal fade" id="modalEditTestimonial{{ $testi->id }}">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Testimonial</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('admin.testimonial.update', $testi->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" value="{{ $testi->id }}">
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="edit_name{{ $testi->id }}">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_name{{ $testi->id }}"
                                    name="name" value="{{ old('name', $testi->name) }}" required>
                                @error('name')
                                    <span class="invalid-feedback" role="alert" style="display: block;">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="edit_message{{ $testi->id }}">Message <span
                                        class="text-danger">*</span></label>
                                <textarea class="summernote" id="edit_message{{ $testi->id }}" name="message" rows="5" required>{!! htmlspecialchars_decode($testi->message, ENT_QUOTES) !!}</textarea>
                                @error('message')
                                    <span class="invalid-feedback" role="alert" style="display: block;">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="edit_photo{{ $testi->id }}">Photo</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="edit_photo{{ $testi->id }}"
                                        name="photo" accept="image/*">
                                    <label class="custom-file-label" for="edit_photo{{ $testi->id }}">Choose
                                        file</label>
                                </div>
                                <div class="form-group">
                                    <label for="edit_rating{{ $testi->id }}">Rating <span
                                            class="text-danger">*</span></label>
                                    <div class="rating-input" id="editRatingInput{{ $testi->id }}">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $testi->rating)
                                                <i class="fas fa-star fa-lg text-warning rating-star"
                                                    data-rating="{{ $i }}"></i>
                                            @else
                                                <i class="far fa-star fa-lg text-warning rating-star"
                                                    data-rating="{{ $i }}"></i>
                                            @endif
                                        @endfor
                                        <span class="ml-2 rating-text">{{ $testi->rating }}/5</span>
                                    </div>
                                    <input type="hidden" id="edit_rating{{ $testi->id }}" name="rating"
                                        value="{{ $testi->rating }}" required>
                                    @error('rating')
                                        <span class="invalid-feedback" role="alert" style="display: block;">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="image-preview-container">
                                    <div class="image-box">
                                        <p class="image-label">Current Photo</p>
                                        @if ($testi->photo)
                                            <img src="{{ asset('storage/' . $testi->photo) }}" class="image-thumbnail"
                                                alt="Testimonial Photo">
                                        @else
                                            <div class="no-image">No photo uploaded</div>
                                        @endif
                                    </div>

                                    <div class="image-box">
                                        <p class="image-label">New Photo Preview</p>
                                        <img id="editPhotoPreview{{ $testi->id }}" src="#"
                                            alt="New Photo Preview" class="image-thumbnail" style="display: none;">
                                        <div id="editPhotoNoPreview{{ $testi->id }}" class="no-image">No photo
                                            selected</div>
                                    </div>
                                </div>
                                @error('photo')
                                    <span class="invalid-feedback" role="alert" style="display: block;">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="edit_is_active{{ $testi->id }}">Status</label>
                                <select class="form-control" id="edit_is_active{{ $testi->id }}" name="is_active"
                                    required>
                                    <option value="1"
                                        {{ old('is_active', $testi->is_active) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0"
                                        {{ old('is_active', $testi->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-default" data-dismiss="modal"><i
                                    class="fas fa-close"></i> Close</button>
                            <button type="submit" class="btn btn-primary btn-submit">
                                <span class="btn-text"><i class="fas fa-save"></i> Update Testimonial</span>
                                <span class="spinner-text"><i class="fas fa-save"></i> Saving...</span>
                                <span class="spinner-border spinner-border-sm d-none"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            $('.custom-file-input').on('change', function() {
                var fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').html(fileName);
            });

            $("#photo").change(function() {
                previewImage(this, 'photoPreview', 'photoNoPreview');
            });

            @foreach ($testimonial as $testi)
                $("#edit_photo{{ $testi->id }}").change(function() {
                    previewImage(this, 'editPhotoPreview{{ $testi->id }}',
                        'editPhotoNoPreview{{ $testi->id }}');
                });
            @endforeach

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
        });

        $('.modal').on('shown.bs.modal', function() {
            $(this).find('.summernote').each(function() {
                if (!$(this).hasClass('summernote-initialized')) {
                    $(this).summernote({
                        height: 200,
                        toolbar: [
                            ['style', ['style']],
                            ['font', ['bold', 'italic', 'underline', 'clear']],
                            ['fontname', ['fontname']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['table', ['table']],
                            ['insert', ['link']],
                            ['view', ['fullscreen', 'codeview', 'help']]
                        ],
                        placeholder: 'Type testimonial description here...',
                        dialogsInBody: true,
                        dialogsFade: true
                    });
                    $(this).addClass('summernote-initialized');
                }
            });
        });

        $('.modal').on('hidden.bs.modal', function() {
            $(this).find('.summernote').each(function() {
                if ($(this).hasClass('summernote-initialized')) {
                    $(this).summernote('destroy');
                    $(this).removeClass('summernote-initialized');
                }
            });
        });

        $('form').on('submit', function(e) {
            const form = $(this);
            const btn = form.find('.btn-submit');

            if (btn.hasClass('loading')) {
                e.preventDefault();
                return;
            }

            form.find('.summernote').each(function() {
                $(this).summernote('code');
            });

            btn.addClass('loading');
            btn.find('.spinner-border').removeClass('d-none');
            btn.prop('disabled', true);
        });

        $(document).ready(function() {
            $('#ratingInput .rating-star').on('click', function() {
                const rating = $(this).data('rating');
                $('#rating').val(rating);

                $('#ratingInput .rating-star').each(function(index) {
                    if (index < rating) {
                        $(this).removeClass('far').addClass('fas active');
                    } else {
                        $(this).removeClass('fas active').addClass('far');
                    }
                });

                $('#ratingInput .rating-text').text(rating + '/5');
            });

            @foreach ($testimonial as $testi)
                $('#editRatingInput{{ $testi->id }} .rating-star').on('click', function() {
                    const rating = $(this).data('rating');
                    $('#edit_rating{{ $testi->id }}').val(rating);

                    $('#editRatingInput{{ $testi->id }} .rating-star').each(function(index) {
                        if (index < rating) {
                            $(this).removeClass('far').addClass('fas active');
                        } else {
                            $(this).removeClass('fas active').addClass('far');
                        }
                    });

                    $('#editRatingInput{{ $testi->id }} .rating-text').text(rating + '/5');
                });
            @endforeach
        });
    </script>
@endpush