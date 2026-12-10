
@use('App\Constants\constant')

@foreach ($categories as $category)

    <div class="col-md-4">

        <div class="card mb-4 shadow-sm">

            <div class="card-body">

                <h5 class="card-title">
                    {{ $category->name }}
                </h5>

                <p class="card-text">
                    {{ $category->description ?? '-' }}
                </p>

                @if ($category->type == constant::CATEGORY_MEDICAL_TABLET)

                    <span class="badge bg-primary">
                        Tablet
                    </span>

                @elseif ($category->type == constant::CATEGORY_MEDICAL_SYRUP)

                    <span class="badge bg-success">
                        Syrup
                    </span>

                @elseif ($category->type == constant::CATEGORY_MEDICAL_INJECTION)

                    <span class="badge bg-danger">
                        Injection
                    </span>

                @else

                    <span class="badge bg-secondary">
                        Unknown
                    </span>

                @endif

            </div>

            {{-- Tombol CRUD --}}
            <div class="card-footer">

                {{-- Detail --}}
                <a href="{{ route('category.show', $category->id) }}"
                   class="btn btn-info btn-sm">
                    Detail
                </a>

                {{-- Edit --}}
                <a href="{{ route('category.edit', $category->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                {{-- Delete --}}
                <form
                    action="{{ route('category.destroy', $category->id) }}"
                    method="POST"
                    style="display: inline;"
                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus Category ini?')"
                >

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm">
                        Hapus
                    </button>

                </form>

            </div>

        </div>

    </div>

@endforeach
