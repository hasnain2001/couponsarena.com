@extends('admin.layouts.master')
@section('title')
    Update
@endsection
@section('main-content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Update Language</h1>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">

            @if(session('success'))
                <div class="alert alert-success alert-dismissable">
                    <i class="fa fa-ban"></i>
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <b>{{ session('success') }}</b>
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

            <form name="UpdateLanguage" id="UpdateLanguage" method="POST"
                  action="{{ route('admin.lang.update', $language->id) }}"
                  enctype="multipart/form-data">
                @csrf
                {{-- Uncomment the next line ONLY if your route is Route::put / Route::patch --}}
                {{-- @method('PUT') --}}

                <div class="row">
                    <div class="col-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="name">Language Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" id="name"
                                           value="{{ old('name', $language->name) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="code">Language Code /en /fr /es /de/ <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="code" id="code"
                                           value="{{ old('code', $language->code) }}" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="flag">Flag Image</label>
                                    <input type="file" class="form-control" name="flag" id="flag"
                                           accept="image/*">
                                    <small class="text-muted">Leave empty to keep the current flag.</small>

                                    <div class="col-md-6 mt-3">
                                        <div class="current-image-container">
                                            <label class="form-label fw-semibold">Current Flag</label>
                                            @if ($language->flag)
                                                <div class="border rounded p-3 text-center bg-light">
                                                    <img src="{{ $language->flag_url }}"
                                                         alt="Current Flag"
                                                         class="img-fluid rounded mb-2"
                                                         style="max-height: 150px;">
                                                    <p class="text-muted mb-0">Current Flag</p>
                                                </div>
                                            @else
                                                <div class="border rounded p-4 text-center bg-light">
                                                    <i class="fas fa-image fa-3x text-muted mb-3"></i>
                                                    <p class="text-muted mb-0">No flag uploaded</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ route('admin.lang.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection