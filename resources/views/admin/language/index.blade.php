@extends('admin.layouts.datatable_master')
@section('datatable-title')
    Language
@endsection
@section('datatable-content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Language</h1>
                    </div>
                    <div class="col-sm-6 d-flex justify-content-end">
                        <a href="{{ route('admin.lang.create') }}" class="btn btn-primary">Add New</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa fa-check-circle" aria-hidden="true"></i>
                    <strong>Success!</strong> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
                <div class="row">
                    <div class="col-12">
                        <div class="card">

                            <div class="card-body">
                                <table id="SearchTable" class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>language Name</th>
                                            <th>code</th>
                                            <th>image</th>
                                            <th>Added</th>
                                            <th>updated_at</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($languages as $language)
                                            <tr>
                                                <td>{{ $language->name }}</td>
                                                <td>{{ $language->code }}</td>
                                                <td><img src="{{ $language->flag_url }}"
                                                     alt="{{ $language->name }}"
                                                     class="img-fluid rounded-circle border language-thumbnail"
                                                     style="width: 50px; height: 50px; object-fit: cover; cursor: pointer;"
                                                     loading="lazy"
                                                     data-bs-toggle="modal"
                                                     data-bs-target="#imageModal{{ $language->id }}"></td>
                                                <td class="text-nowrap">
                                                    <span class="badge bg-primary">
                                                        {{ $language->created_at->setTimezone('Asia/Karachi')->format('Y-m-d H:i:s') }}
                                                    </span>
                                                </td>
                                                <td class="text-nowrap">
                                                    <span class="badge bg-success">
                                                        {{ $language->updated_at->setTimezone('Asia/Karachi')->format('Y-m-d H:i:s') }}
                                                    </span>
                                                </td>




                                                <td>
                                                    <a href="{{ route('admin.lang.edit', $language->id) }}" class="btn btn-info btn-sm">Edit</a>
                                                    <a href="{{ route('admin.lang.delete', $language->id) }}" onclick="return confirm('Are you sure you want to delete this!')" class="btn btn-danger btn-sm">Delete</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Language Name</th>
                                            <th>code</th>
                                            {{-- <th>Status</th> --}}
                                            <th>Added</th>
                                            <th>updated_at</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                        </div>
                    </div>

                </div>

            </div>

        </section>

    </div>
@endsection
