
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header"><h3 class="h5 mb-0">Tambah Category</h3></div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('category.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Kategori</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label for="kode" class="form-label">Kode Kategori</label>
                    <input type="text" id="kode" name="kode" class="form-control" value="{{ old('kode') }}" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="type" class="form-label">Category Type</label>
                    <select id="type" name="type" class="form-select" required>
                        <option value="">Pilih Category</option>
                        <option value="1" {{ old('type') == 1 ? 'selected' : '' }}>Medical Tablet</option>
                        <option value="2" {{ old('type') == 2 ? 'selected' : '' }}>Medical Syrup</option>
                        <option value="3" {{ old('type') == 3 ? 'selected' : '' }}>Medical Injection</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('category.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
