
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Kategori Items</h1>
        <div>
            <a href="{{ route('category.export.excel') }}" class="btn btn-success">Unduh Excel</a>
            <a href="{{ route('category.create') }}" class="btn btn-primary">Tambah Kategori</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('category.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="name" value="{{ request('name') }}" class="form-control" placeholder="Nama kategori">
        </div>
        <div class="col-md-5">
            <input type="text" name="kode" value="{{ request('kode') }}" class="form-control" placeholder="Kode kategori">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-secondary w-100">Filter</button>
        </div>
    </form>

    @if ($categories->isEmpty())
        <p class="text-muted">Belum ada data kategori.</p>
    @else
        <div class="row">
            @foreach ($categories as $category)
                <div class="col-md-4">
                    <div class="card mb-4 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $category->kode }} - {{ $category->name }}</h5>
                            <p class="card-text">{{ $category->description ?? '-' }}</p>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('category.show', $category->id) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('category.print', $category->id) }}" class="btn btn-success btn-sm" target="_blank">Cetak PDF</a>
                            <a href="{{ route('category.edit', $category->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('category.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah kamu yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
