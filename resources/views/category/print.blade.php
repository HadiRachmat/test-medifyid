<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Kategori</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h1 { margin: 0 0 16px; font-size: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #777; padding: 7px; text-align: left; }
        th { background: #eee; }
        .category-table th { width: 30%; }
        .items-table { margin-top: 16px; font-size: 10px; }
        .printed-at { margin-top: 18px; text-align: right; color: #555; }
    </style>
</head>
<body>
    <h1>Detail Kategori</h1>

    <table class="category-table">
        <tr>
            <th>ID</th>
            <td>{{ $category->id }}</td>
        </tr>
        <tr>
            <th>Kode Kategori</th>
            <td>{{ $category->kode ?: '-' }}</td>
        </tr>
        <tr>
            <th>Nama Kategori</th>
            <td>{{ $category->name }}</td>
        </tr>
        <tr>
            <th>Deskripsi</th>
            <td>{{ $category->description ?: '-' }}</td>
        </tr>
        <tr>
            <th>Tipe</th>
            <td>
                @switch($category->type)
                    @case(1) Medical Tablet @break
                    @case(2) Medical Syrup @break
                    @case(3) Medical Injection @break
                    @default Unknown
                @endswitch
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 4%">No</th>
                <th style="width: 16%">Nama Kategori</th>
                <th>Nama Item</th>
                <th style="width: 16%">Supplier</th>
                <th style="width: 12%">Harga</th>
                <th style="width: 8%">Laba</th>
                <th style="width: 14%">Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @forelse($category->MasterItems as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->supplier }}</td>
                    <td>{{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                    <td>{{ $item->laba }}%</td>
                    <td>{{ number_format($item->harga_beli + ($item->harga_beli * $item->laba / 100), 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center">Belum ada Master Item pada kategori ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="printed-at">
        Dicetak pada: {{ $printedAt->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
