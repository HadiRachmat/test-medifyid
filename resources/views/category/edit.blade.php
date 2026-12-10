
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Category</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header">
            <h3>Edit Category</h3>
        </div>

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

            <form
                action="{{ route('category.update', $category->id) }}"
                method="POST"
            >

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label for="name" class="form-label">
                        Category Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $category->name) }}"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label for="kode" class="form-label">
                        Kode Kategori
                    </label>

                    <input
                        type="text"
                        id="kode"
                        name="kode"
                        class="form-control"
                        value="{{ old('kode', $category->kode) }}"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label for="description" class="form-label">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        class="form-control"
                        rows="3"
                    >{{ old('description', $category->description) }}</textarea>

                </div>

                <div class="mb-3">

                    <label for="type" class="form-label">
                        Category Type
                    </label>

                    <select
                        id="type"
                        name="type"
                        class="form-select"
                        required
                    >

                        <option value="">
                            Pilih Category
                        </option>

                        <option value="1"
                            {{ old('type', $category->type) == 1 ? 'selected' : '' }}>
                            Medical Tablet
                        </option>

                        <option value="2"
                            {{ old('type', $category->type) == 2 ? 'selected' : '' }}>
                            Medical Syrup
                        </option>

                        <option value="3"
                            {{ old('type', $category->type) == 3 ? 'selected' : '' }}>
                            Medical Injection
                        </option>

                    </select>

                </div>

                <button type="submit" class="btn btn-warning">
                    Update
                </button>

                <a href="{{ route('category.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>
