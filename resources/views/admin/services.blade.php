@extends('layouts.admin')
@section('title', 'Services')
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
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
    </style>
@endpush
@section('content')
    <!-- Content Wrapper -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Services</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Admin</a></li>
                        <li class="breadcrumb-item active">Services</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row w-100">
                                <div class="col-6">
                                    <h3 class="card-title mb-0">Services Table</h3>
                                </div>
                                <div class="col-6 text-right">
                                    <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalService">
                                        <i class="fas fa-plus"></i> Add Service
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 5%">No</th>
                                        <th style="width: 20%">Title</th>
                                        <th style="width: 35%">Description</th>
                                        <th style="width: 15%">Image</th>
                                        <th style="width: 8%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($services as $service)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $service->title }}</td>
                                            <td title="{{ $service->description }}">{!! htmlspecialchars_decode(Str::limit($service->description, 100), ENT_QUOTES) !!}</td>
                                            <td>
                                                @if ($service->image)
                                                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}"
                                                        class="img-thumbnail"
                                                        style="max-width: 100px; height: auto; border-radius: 4px;"
                                                        onerror="this.src='https://via.placeholder.com/100';">
                                                @else
                                                    <span class="text-muted">No Image</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-around align-items-center gap-1">
                                                    <a href="#" class="btn btn-sm btn-info" title="Edit" data-toggle="modal" data-target="#modalEditService{{ $service->id }}">
                                                        <i class="fas fa-edit"></i> 
                                                    </a>
                                                    <form action="{{ route('admin.service.destroy', $service->id) }}" method="POST" id="deleteForm{{ $service->id }}" class="m-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-sm btn-danger btn-delete" data-type="service" title="Delete" onclick="confirmDelete(event, {{ $service->id }})">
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
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
    
    <!-- Modal Add Service -->
    <div class="modal fade" id="modalService">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add New Service</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.service.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required placeholder="Example: Enterprise IT Infrastructure Management">
                            @error('title')
                                <span class="invalid-feedback" role="alert" style="display: block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="summernote" id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                            @error('description')
                                <span class="invalid-feedback" role="alert" style="display: block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="image">Image</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="image" name="image">
                                <label class="custom-file-label" for="image">Choose file</label>
                            </div>
                            
                            <div class="single-image-preview">
                                <div class="image-box">
                                    <p class="image-label">Image Preview</p>
                                    <img id="imagePreview" src="#" alt="Image Preview" class="image-thumbnail"
                                         style="display: none;">
                                    <div id="imageNoPreview" class="no-image">No image selected</div>
                                </div>
                            </div>
                            @error('image')
                                <span class="invalid-feedback" role="alert" style="display: block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fas fa-close"></i> Close</button>
                        <button type="submit" class="btn btn-primary btn-submit">
                            <i class="fas fa-save"></i>
                            <span class="btn-text"> Save Service</span>
                            <span class="spinner-border spinner-border-sm d-none ml-2"></span>
                        </button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
    
    <!-- Modal Edit Service -->
    @foreach ($services as $service)
    <div class="modal fade" id="modalEditService{{ $service->id }}">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Service</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.service.update', $service->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" value="{{ $service->id }}">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="edit_title{{ $service->id }}">Title</label>
                            <input type="text" class="form-control" id="edit_title{{ $service->id }}" name="title" value="{{ old('title', $service->title) }}" required>
                            @error('title')
                                <span class="invalid-feedback" role="alert" style="display: block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="edit_description{{ $service->id }}">Description</label>
                            <textarea class="summernote" id="edit_description{{ $service->id }}" name="description" rows="5" required>{{ old('description', $service->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback" role="alert" style="display: block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="edit_image{{ $service->id }}">Image</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="edit_image{{ $service->id }}" name="image">
                                <label class="custom-file-label" for="edit_image{{ $service->id }}">Choose file</label>
                            </div>
                            
                            <div class="image-preview-container">
                                <div class="image-box">
                                    <p class="image-label">Current Image</p>
                                    @if ($service->image)
                                        <img src="{{ asset('storage/' . $service->image) }}" class="image-thumbnail"
                                             alt="Service Image">
                                    @else
                                        <div class="no-image">No image uploaded</div>
                                    @endif
                                </div>
                                
                                <div class="image-box">
                                    <p class="image-label">New Image Preview</p>
                                    <img id="editImagePreview{{ $service->id }}" src="#" alt="New Image Preview" class="image-thumbnail"
                                         style="display: none;">
                                    <div id="editImageNoPreview{{ $service->id }}" class="no-image">No image selected</div>
                                </div>
                            </div>
                            @error('image')
                                <span class="invalid-feedback" role="alert" style="display: block;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fas fa-close"></i> Close</button>
                        <button type="submit" class="btn btn-primary btn-submit">
                            <i class="fas fa-save"></i>
                            <span class="btn-text"> Update Service</span>
                            <span class="spinner-border spinner-border-sm d-none ml-2"></span>
                        </button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
    @endforeach
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        function initSummernote(selector, placeholderText) {
            $(selector).summernote({
                height: 200,
                placeholder: placeholderText,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });
        }

        initSummernote('#description', 'Type service description here...');

        $('.custom-file-input').on('change', function() {
            var fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').html(fileName);
        });

        $("#image").change(function() {
            previewImage(this, 'imagePreview', 'imageNoPreview');
        });

        @foreach ($services as $service)
        $("#edit_image{{ $service->id }}").change(function() {
            previewImage(this, 'editImagePreview{{ $service->id }}', 'editImageNoPreview{{ $service->id }}');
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

    $('.modal').on('shown.bs.modal', function () {
        $(this).find('.summernote').each(function() {
            if (!$(this).hasClass('summernote-initialized')) {
                const placeholder = $(this).closest('form').attr('id') === 'modalServiceForm'
                                    ? 'Type service description here...'
                                    : 'Update service description...';
                $(this).summernote({
                    height: 200,
                    placeholder: placeholder,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link']],
                        ['view', ['fullscreen', 'codeview']]
                    ]
                });
                $(this).addClass('summernote-initialized');
            }
        });
    });

    $('.modal').on('hidden.bs.modal', function () {
        $(this).find('.summernote').each(function() {
            if ($(this).hasClass('summernote-initialized')) {
                $(this).summernote('destroy');
                $(this).removeClass('summernote-initialized');
            }
        });
    });
</script>
@endpush