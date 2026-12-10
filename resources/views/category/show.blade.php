
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Category</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header">
            <h3>Detail Category</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="30%">ID</th>
                    <td>{{ $category->id }}</td>
                </tr>

                <tr>
                    <th>Category Name</th>
                    <td>{{ $category->name }}</td>
                </tr>

                <tr>
                    <th>Category Code</th>
                    <td>{{ $category->kode }}</td>
                </tr>

                <tr>
                    <th>Description</th>
                    <td>{{ $category->description ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Category Type</th>

                    <td>

                        @switch($category->type)

                            @case(1)
                                <span class="badge bg-primary">
                                    Medical Tablet
                                </span>
                                @break

                            @case(2)
                                <span class="badge bg-success">
                                    Medical Syrup
                                </span>
                                @break

                            @case(3)
                                <span class="badge bg-danger">
                                    Medical Injection
                                </span>
                                @break

                            @default
                                <span class="badge bg-secondary">
                                    Unknown
                                </span>

                        @endswitch

                    </td>
                </tr>

            </table>

            <h4 class="h5 mt-4">Master Items</h4>
            @if($category->MasterItems->isEmpty())
                <p class="text-muted">Belum ada Master Item pada kategori ini.</p>
            @else
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($category->MasterItems as $item)
                            <tr>
                                <td>{{ $item->kode }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>
                                    <a href="{{ url('master-items/view/' . $item->kode) }}" class="btn btn-primary btn-sm">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <a href="{{ route('category.export.excel') }}"
               class="btn btn-success">
                Unduh Excel
            </a>

            <a href="{{ route('category.print', $category->id) }}"
               class="btn btn-primary"
               target="_blank">
                Cetak PDF
            </a>

            <a href="{{ route('category.edit', $category->id) }}"
               class="btn btn-warning">
                Edit
            </a>

            <a href="{{ route('category.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </div>

</div>

</body>
</html>
