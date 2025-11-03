@extends('layouts.admin')

@section('title', 'FAQ Management')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Frequently Asked Questions</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Admin</a></li>
                        <li class="breadcrumb-item active">FAQ</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- FAQ Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">FAQ Table</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                    data-target="#modalFaq">
                                    <i class="fas fa-plus"></i> Add New FAQ
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 10px;">#</th>
                                        <th>Question</th>
                                        <th>Answer</th>
                                        <th style="width: 8%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($faq as $f)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td title="{{ $f->question }}">{{ Str::limit($f->question, 50) }}</td>
                                            <td>{!! htmlspecialchars_decode(Str::limit($f->answer, 100)) !!}</td>
                                            <td>
                                                <div class="d-inline-flex">
                                                    <button class="btn btn-sm btn-info mr-1" data-toggle="modal"
                                                        data-target="#modalEditFaq{{ $f->id }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('admin.faq.destroy', $f->id) }}" method="POST"
                                                        id="deleteForm{{ $f->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button"
                                                            class="btn btn-danger btn-sm py-1 px-2 btn-delete"
                                                            data-type="FAQ" title="Delete"
                                                            onclick="confirmDelete(event, {{ $f->id }})">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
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

    <!-- Modal Add FAQ -->
    <div class="modal fade" id="modalFaq" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add New FAQ</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('admin.faq.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="question">Question</label>
                            <input type="text" class="form-control" name="question" required
                                placeholder="Example: How do you manage cloud data security?">
                        </div>
                        <div class="form-group">
                            <label for="answer">Answer</label>
                            <textarea class="summernote-add" name="answer"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-submit">
                            <i class="fas fa-save"></i>
                            <span class="btn-text"> Save FAQ</span>
                            <span class="spinner-border spinner-border-sm d-none ml-2"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit FAQ -->
    @foreach ($faq as $f)
        <div class="modal fade" id="modalEditFaq{{ $f->id }}" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit FAQ</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{ route('admin.faq.update', $f->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="question{{ $f->id }}">Question</label>
                                <input type="text" class="form-control" id="question{{ $f->id }}" name="question"
                                    value="{{ old('question', $f->question) }}" required>
                            </div>
                            <div class="form-group">
                                <label for="answer{{ $f->id }}">Answer</label>
                                <textarea class="summernote-edit" id="answer{{ $f->id }}" name="answer">{{ old('answer', $f->answer) }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary btn-submit">
                                <i class="fas fa-save"></i>
                                <span class="btn-text"> Update FAQ</span>
                                <span class="spinner-border spinner-border-sm d-none ml-2"></span>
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
        function initSummernote(selector, placeholderText = '') {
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

        $(document).ready(function() {
            initSummernote('.summernote-add', 'Type answer here...');

            @foreach ($faq as $f)
                $('#modalEditFaq{{ $f->id }}').on('shown.bs.modal', function() {
                    initSummernote('#answer{{ $f->id }}', 'Edit answer for FAQ...');
                });
            @endforeach
        });
    </script>
@endpush
