@extends('layouts.admin')
@section('title', 'Hero Slider')
@push('styles')
    <style>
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
        
        .slider-thumbnail {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            transition: transform 0.2s;
        }
        
        .photo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80px;
        }
        
        .description-cell {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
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
    </style>
@endpush
@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Hero Slider</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Admin</a></li>
                    <li class="breadcrumb-item active">Slider</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<section class="content">
    <div class="container-fluid">
        <!-- Slider Table Card -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row w-100">
                            <div class="col-6">
                                <h3 class="card-title mb-0">Slider Table</h3>
                            </div>
                            <div class="col-6 text-right">
                                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalSlider">
                                    <i class="fas fa-plus"></i> Add Slider
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 10%">No</th>
                                    <th style="width: 10%">Title</th>
                                    <th style="width: 15%">Description</th>
                                    <th style="width: 15%">Button</th>
                                    <th style="width: 10%">Image</th>
                                    <th style="width: 10%">Status</th>
                                    <th style="width: 8%">Order</th>
                                    <th style="width: 12%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sliders as $slider)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $slider->title }}</td>
                                    <td title="{{ htmlspecialchars(strip_tags($slider->description), ENT_QUOTES, 'UTF-8') }}" class="description-cell">
                                        {!! htmlspecialchars_decode(Str::limit($slider->description, 50), ENT_QUOTES) !!}
                                    </td>
                                    <td>
                                        @if ($slider->button_text)
                                            <div>
                                                <strong>Text:</strong> {{ $slider->button_text }}<br>
                                                <strong>URL:</strong> <a href="{{ $slider->button_url }}" target="_blank">{{ $slider->button_url }}</a>
                                            </div>
                                        @else
                                            <span class="text-muted">No Button</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="photo-container">
                                            @if ($slider->image)
                                                <img src="{{ asset('storage/' . $slider->image) }}" alt="Slider Image" class="slider-thumbnail" onerror="this.src='https://via.placeholder.com/100x60';">
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if ($slider->is_active)
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ $slider->order }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="#" class="btn btn-info btn-sm py-1 px-2 mr-1"
                                                title="Edit" data-toggle="modal"
                                                data-target="#modalEditSlider{{ $slider->id }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" id="deleteForm{{ $slider->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-sm py-1 px-2 btn-delete" data-type="slider"
                                                    title="Delete"
                                                    onclick="confirmDelete(event, {{ $slider->id }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div> <!-- end card-body -->
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Add Slider -->
<div class="modal fade" id="modalSlider">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add New Slider</h4>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" class="form-control" name="title" value="{{ old('title') }}" placeholder="Example: Welcome to TechnoVision">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="summernote" name="description" rows="3">{{ old('description') }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Button Text</label>
                                <input type="text" class="form-control" name="button_text" value="{{ old('button_text') }}" placeholder="Example: Learn More">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Button URL</label>
                                <input type="text" class="form-control" name="button_url" value="{{ old('button_url') }}" placeholder="Example: /services">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Image <span class="text-danger">*</span></label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="image" name="image" accept="image/*" required>
                                    <label class="custom-file-label" for="image">Choose file</label>
                                </div>
                                <div class="single-image-preview">
                                    <div class="image-box">
                                        <p class="image-label">Image Preview</p>
                                        <img id="imagePreview" src="#" alt="Image Preview" class="image-thumbnail" style="display: none;">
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
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Order</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" name="order"
                                        value="{{ old('order', $maxOrder + 1) }}" min="1">
                                    <div class="input-group-append">
                                        <span class="input-group-text">Auto: {{ $maxOrder + 1 }}</span>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Kosongkan untuk menggunakan urutan otomatis</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select class="form-control" name="is_active">
                                    <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('is_active', 1) == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div> <!-- end modal-body -->
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fas fa-close"></i> Close</button>
                    <button type="submit" class="btn btn-primary btn-submit">
                        <span class="btn-text"><i class="fas fa-save"></i> Save Slider</span>
                        <span class="spinner-text"><i class="fas fa-save"></i> Saving...</span>
                        <span class="spinner-border spinner-border-sm d-none"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Slider -->
@foreach ($sliders as $slider)
<div class="modal fade" id="modalEditSlider{{ $slider->id }}">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Slider</h4>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" class="form-control" name="title" value="{{ old('title', $slider->title) }}">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="summernote" name="description">{{ old('description', $slider->description) }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Button Text</label>
                                <input type="text" class="form-control" name="button_text" value="{{ old('button_text', $slider->button_text) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Button URL</label>
                                <input type="text" class="form-control" name="button_url" value="{{ old('button_url', $slider->button_url) }}">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Replace Image</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="edit_image{{ $slider->id }}" name="image" accept="image/*">
                                    <label class="custom-file-label" for="edit_image{{ $slider->id }}">Choose file</label>
                                </div>
                                <div class="image-preview-container">
                                    <div class="image-box">
                                        <p class="image-label">Current Image</p>
                                        @if ($slider->image)
                                            <img src="{{ asset('storage/' . $slider->image) }}" class="image-thumbnail" alt="Current Image">
                                        @else
                                            <div class="no-image">No image uploaded</div>
                                        @endif
                                    </div>
                                    <div class="image-box">
                                        <p class="image-label">New Image Preview</p>
                                        <img id="editImagePreview{{ $slider->id }}" src="#" alt="New Image Preview" class="image-thumbnail" style="display: none;">
                                        <div id="editImageNoPreview{{ $slider->id }}" class="no-image">No image selected</div>
                                    </div>
                                </div>
                                <small class="text-muted">Leave blank if not changing</small>
                                @error('image')
                                    <span class="invalid-feedback" role="alert" style="display: block;">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Order</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" name="order"
                                        value="{{ old('order', $slider->order) }}" min="1">
                                    <div class="input-group-append">
                                        <span class="input-group-text">Current: {{ $slider->order }}</span>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Ubah nilai untuk mengubah urutan</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select class="form-control" name="is_active">
                                    <option value="1" {{ old('is_active', $slider->is_active) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('is_active', $slider->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div> <!-- end modal-body -->
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fas fa-close"></i> Close</button>
                    <button type="submit" class="btn btn-primary btn-submit">
                        <span class="btn-text"><i class="fas fa-save"></i> Update Slider</span>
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
    
    $("#image").change(function() {
        previewImage(this, 'imagePreview', 'imageNoPreview');
    });
    
    @foreach ($sliders as $slider)
        $("#edit_image{{ $slider->id }}").change(function() {
            previewImage(this, 'editImagePreview{{ $slider->id }}', 'editImageNoPreview{{ $slider->id }}');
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
    
    // Initialize Summernote
    function initSummernote(selector, placeholderText) {
        $(selector).summernote({
            height: 150,
            placeholder: placeholderText,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear', 'fontsize', 'color']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link']],
                ['view', ['fullscreen', 'codeview']]
            ],
            fontSizes: ['8', '10', '12', '14', '16', '18', '20', '22', '24', '28', '36']
        });
    }
    
    // Add form
    initSummernote('#modalSlider textarea[name="description"]', 'Type slider description here...');
    
    // Edit form
    @foreach ($sliders as $slider)
        $('#modalEditSlider{{ $slider->id }}').on('shown.bs.modal', function () {
            initSummernote('#modalEditSlider{{ $slider->id }} textarea[name="description"]', 'Update description...');
        });
    @endforeach
    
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
});
</script>
@endpush