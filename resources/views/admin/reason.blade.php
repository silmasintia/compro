@extends('layouts.admin')
@section('title', 'Reason')
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Reason</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Admin</a></li>
                        <li class="breadcrumb-item active">Reason</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Reason Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row w-100">
                                <div class="col-6">
                                    <h3 class="card-title mb-0">Reason Table</h3>
                                </div>
                                <div class="col-6 text-right">
                                    <button type="button" class="btn btn-sm btn-primary" data-toggle="modal"
                                        data-target="#modalReason">
                                        <i class="fas fa-plus"></i> Add Reason
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Title</th>
                                        <th>Subtitle</th>
                                        <th>Description</th>
                                        <th>Icon</th>
                                        <th>Active</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reasons as $reason)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $reason->title }}</td>
                                            <td>{{ $reason->subtitle }}</td>
                                            <td>{!! htmlspecialchars_decode(Str::limit($reason->description, 100), ENT_QUOTES) !!}</td>
                                            <td>{{ $reason->icon }}</td>
                                            <td>
                                                @if ($reason->is_active)
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="#" class="btn btn-info btn-sm py-1 px-2 mr-1"
                                                        title="Edit" data-toggle="modal"
                                                        data-target="#modalEditReason{{ $reason->id }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.reason.destroy', $reason->id) }}"
                                                        method="POST" id="deleteForm{{ $reason->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button"
                                                            class="btn btn-danger btn-sm py-1 px-2 btn-delete"
                                                            data-type="reason" title="Delete"
                                                            onclick="confirmDelete(event, {{ $reason->id }})">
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

    <!-- Modal Add Reason -->
    <div class="modal fade" id="modalReason">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add New Reason</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.reason.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">Title</label>
                                    <input type="text" class="form-control" id="title" name="title"
                                        value="{{ old('title') }}" required placeholder="Example: Why Choose Us">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="subtitle">Subtitle</label>
                                    <input type="text" class="form-control" id="subtitle" name="subtitle"
                                        value="{{ old('subtitle') }}"
                                        placeholder="Example: Here's what sets our IT solutions apart">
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
                                    <label for="icon">Icon</label>
                                    <input type="text" class="form-control" id="icon" name="icon"
                                        value="{{ old('icon') }}" placeholder="Example: fas fa-star">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="order">Order</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="order" name="order"
                                            value="{{ old('order', $maxOrder + 1) }}" min="1">
                                        <div class="input-group-append">
                                            <span class="input-group-text">Auto: {{ $maxOrder + 1 }}</span>
                                        </div>
                                    </div>
                                    <small class="form-text text-muted">Kosongkan untuk menggunakan urutan otomatis</small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="is_active">Status</label>
                                    <select class="form-control" id="is_active" name="is_active" required>
                                        <option value="1" {{ old('is_active') == 1 ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Inactive
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fas fa-close"></i>
                            Close</button>
                        <button type="submit" class="btn btn-primary btn-submit">
                            <i class="fas fa-save"></i>
                            <span class="btn-text"> Save Reason</span>
                            <span class="spinner-border spinner-border-sm d-none ml-2"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Reason -->
    @foreach ($reasons as $reason)
        <div class="modal fade" id="modalEditReason{{ $reason->id }}">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Reason</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('admin.reason.update', $reason->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title{{ $reason->id }}">Title</label>
                                        <input type="text" class="form-control" id="title{{ $reason->id }}"
                                            name="title" value="{{ old('title', $reason->title) }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="subtitle{{ $reason->id }}">Subtitle</label>
                                        <input type="text" class="form-control" id="subtitle{{ $reason->id }}"
                                            name="subtitle" value="{{ old('subtitle', $reason->subtitle) }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description{{ $reason->id }}">Description</label>
                                        <textarea class="summernote" id="description{{ $reason->id }}" name="description" rows="4">{{ old('description', $reason->description) }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="icon{{ $reason->id }}">Icon</label>
                                        <input type="text" class="form-control" id="icon{{ $reason->id }}"
                                            name="icon" value="{{ old('icon', $reason->icon) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="order{{ $reason->id }}">Order</label>
                                        <input type="number" class="form-control" id="order{{ $reason->id }}"
                                            name="order" value="{{ old('order', $reason->order) }}" min="1">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="is_active{{ $reason->id }}">Status</label>
                                        <select class="form-control" id="is_active{{ $reason->id }}" name="is_active"
                                            required>
                                            <option value="1"
                                                {{ old('is_active', $reason->is_active) == 1 ? 'selected' : '' }}>Active
                                            </option>
                                            <option value="0"
                                                {{ old('is_active', $reason->is_active) == 0 ? 'selected' : '' }}>Inactive
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-default" data-dismiss="modal"><i
                                    class="fas fa-close"></i> Close</button>
                                    <button type="submit" class="btn btn-primary btn-submit">
                            <i class="fas fa-save"></i>
                            <span class="btn-text"> Update Reason</span>
                            <span class="spinner-border spinner-border-sm d-none ml-2"></span>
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
                        ['insert', ['link']],
                        ['view', ['fullscreen', 'codeview']]
                    ]
                });
            }

            // Add Reason
            initSummernote('#description', 'Type reason description here...');

            // Edit Reason
            @foreach ($reasons as $reason)
                $('#modalEditReason{{ $reason->id }}').on('shown.bs.modal', function() {
                    initSummernote('#description{{ $reason->id }}',
                        'Update description for {{ $reason->title }}...');
                });
            @endforeach
        });
    </script>
@endpush
