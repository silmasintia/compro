@extends('layouts.admin')
@section('title', 'Hero Slider')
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
                        <li class="breadcrumb-item active">Hero Slider</li>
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
                                    <h3 class="card-title mb-0">Hero Slider Table</h3>
                                </div>
                                <div class="col-6 text-right">
                                    <button type="button" class="btn btn-sm btn-primary" data-toggle="modal"
                                        data-target="#modalHeroSlider">
                                        <i class="fas fa-plus"></i> Add Hero Slider
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Preview</th>
                                        <th>Title</th>
                                        <th>Subtitle</th>
                                        <th>Button Text</th>
                                        <th>Order</th>
                                        <th>Active</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sliders as $slider)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                @if($slider->image)
                                                    <img src="{{ asset('storage/' . $slider->image) }}" alt="Slider" class="img-thumbnail" style="max-width: 100px; max-height: 60px; object-fit: cover;">
                                                @else
                                                    <span class="text-muted">No Image</span>
                                                @endif
                                            </td>
                                            <td>{{ $slider->title }}</td>
                                            <td>{{ $slider->subtitle ?? '-' }}</td>
                                            <td>{{ $slider->button_text ?? '-' }}</td>
                                            <td>{{ $slider->order }}</td>
                                            <td>
                                                @if ($slider->is_active)
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="#" class="btn btn-info btn-sm py-1 px-2 mr-1"
                                                        title="Edit" data-toggle="modal"
                                                        data-target="#modalEditHeroSlider{{ $slider->id }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.hero-slider.destroy', $slider->id) }}"
                                                        method="POST" id="deleteForm{{ $slider->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-sm py-1 px-2"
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
    <!-- Modal Add Hero Slider -->
    <div class="modal fade" id="modalHeroSlider">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add New Hero Slider</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.hero-slider.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">Title</label>
                                    <input type="text" class="form-control" id="title" name="title"
                                        value="{{ old('title') }}" required placeholder="Example: Transform Your Business">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="subtitle">Subtitle</label>
                                    <input type="text" class="form-control" id="subtitle" name="subtitle"
                                        value="{{ old('subtitle') }}"
                                        placeholder="Example: Innovative IT Solutions">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea class="summernote" id="description" name="description" rows="4">{{ old('description') }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="button_text">Button Text</label>
                                    <input type="text" class="form-control" id="button_text" name="button_text"
                                        value="{{ old('button_text') }}" placeholder="Example: Learn More">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="button_url">Button URL</label>
                                    <input type="text" class="form-control" id="button_url" name="button_url"
                                        value="{{ old('button_url') }}" placeholder="Example: /services">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="image">Background Image</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="image" name="image">
                                        <label class="custom-file-label" for="image">Choose file</label>
                                    </div>
                                    <small class="form-text text-muted">Recommended size: 1920x1080px (16:9)</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="order">Order</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="order" name="order"
                                            value="{{ old('order', $maxOrder + 1) }}" min="0">
                                        <div class="input-group-append">
                                            <span class="input-group-text">Auto: {{ $maxOrder + 1 }}</span>
                                        </div>
                                    </div>
                                    <small class="form-text text-muted">Kosongkan untuk menggunakan urutan otomatis</small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_active">Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fas fa-close"></i>
                            Close</button>
                        <button type="submit" class="btn btn-primary btn-submit"><span class="btn-text"><i
                                    class="fas fa-save"></i> Save Hero Slider</span><span
                                class="spinner-border spinner-border-sm d-none ml-2"></span></button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
    <!-- Modal Edit Hero Slider -->
    @foreach ($sliders as $slider)
        <div class="modal fade" id="modalEditHeroSlider{{ $slider->id }}">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Hero Slider</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('admin.hero-slider.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title{{ $slider->id }}">Title</label>
                                        <input type="text" class="form-control" id="title{{ $slider->id }}"
                                            name="title" value="{{ old('title', $slider->title) }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="subtitle{{ $slider->id }}">Subtitle</label>
                                        <input type="text" class="form-control" id="subtitle{{ $slider->id }}"
                                            name="subtitle" value="{{ old('subtitle', $slider->subtitle) }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description{{ $slider->id }}">Description</label>
                                        <textarea class="summernote" id="description{{ $slider->id }}" name="description" rows="4">{{ old('description', $slider->description) }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="button_text{{ $slider->id }}">Button Text</label>
                                        <input type="text" class="form-control" id="button_text{{ $slider->id }}"
                                            name="button_text" value="{{ old('button_text', $slider->button_text) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="button_url{{ $slider->id }}">Button URL</label>
                                        <input type="text" class="form-control" id="button_url{{ $slider->id }}"
                                            name="button_url" value="{{ old('button_url', $slider->button_url) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="image{{ $slider->id }}">Background Image</label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="image{{ $slider->id }}" name="image">
                                            <label class="custom-file-label" for="image{{ $slider->id }}">Choose file</label>
                                        </div>
                                        @if($slider->image)
                                            <small class="form-text text-muted">Current: {{ basename($slider->image) }}</small>
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/' . $slider->image) }}" alt="Current Image" class="img-thumbnail" style="max-width: 100%;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="order{{ $slider->id }}">Order</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="order{{ $slider->id }}"
                                                name="order" value="{{ old('order', $slider->order) }}"
                                                min="0">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" id="is_active{{ $slider->id }}" name="is_active" value="1" {{ old('is_active', $slider->is_active) ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="is_active{{ $slider->id }}">Active</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-default" data-dismiss="modal"><i
                                    class="fas fa-close"></i>
                                Close</button>
                            <button type="submit" class="btn btn-primary btn-submit"><span class="btn-text"><i
                                        class="fas fa-save"></i> Update Hero Slider</span><span
                                    class="spinner-border spinner-border-sm d-none ml-2"></span></button>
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
            $('.summernote').summernote({
                height: 200,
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
        });
        
        $('.modal').on('shown.bs.modal', function() {
            $(this).find('.summernote').each(function() {
                if (!$(this).hasClass('summernote-initialized')) {
                    $(this).summernote({
                        height: 200,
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
        
        $('.custom-file-input').on('change', function() {
            var fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').html(fileName);
        });
        
        $('.btn-submit').on('click', function() {
            var btn = $(this);
            var btnText = btn.find('.btn-text');
            var spinner = btn.find('.spinner-border');
            
            btn.prop('disabled', true);
            btnText.addClass('d-none');
            spinner.removeClass('d-none');
        });
        
        function confirmDelete(event, id) {
            event.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone. The hero slider will be permanently deleted.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteForm' + id).submit();
                }
            });
        }
    </script>
@endpush