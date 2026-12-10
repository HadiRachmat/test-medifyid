
<form method="POST" enctype="multipart/form-data">
    @csrf

    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Barang</label>
        <input
            type="text"
            class="form-control"
            name="kode_barang"
            required
            readonly
            value="{{ $item->kode ?? '' }}"
        >
    </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input
            type="text"
            class="form-control"
            name="nama"
            required
            value="{{ $item->nama ?? '' }}"
        >
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input
            type="number"
            class="form-control"
            name="harga_beli"
            required
            value="{{ $item->harga_beli ?? '' }}"
        >
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input
            type="number"
            class="form-control"
            name="laba"
            required
            value="{{ $item->laba ?? '' }}"
        >
    </div>

    @php $selected = $item->supplier ?? ''; @endphp

    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option value="" @if($selected == '') selected @endif>--Pilih--</option>
            <option value="Tokopaedi" @if($selected == 'Tokopaedi') selected @endif>Tokopaedi</option>
            <option value="Bukulapuk" @if($selected == 'Bukulapuk') selected @endif>Bukulapuk</option>
            <option value="TokoBagas" @if($selected == 'TokoBagas') selected @endif>TokoBagas</option>
            <option value="TokoBagas" @if($selected == 'TokoBagas') selected @endif>TokoBagas</option>
            <option value="E Commurz" @if($selected == 'E Commurz') selected @endif>E Commurz</option>
            <option value="Blublu" @if($selected == 'Blublu') selected @endif>Blublu</option>
        </select>
    </div>

    @php $selected = $item->jenis ?? ''; @endphp

    <div class="form-group">
        <label>Kategori</label>
        @php
            $selectedCategories = isset($item->categories)
                ? $item->categories->pluck('id')->all()
                : [];
        @endphp
        <select class="form-control" name="categories[]" multiple>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ in_array($category->id, $selectedCategories) ? 'selected' : '' }}>
                    {{ $category->kode }} - {{ $category->name }}
                </option>
            @endforeach
        </select>
        <small class="text-muted">Tekan Ctrl atau Cmd untuk memilih lebih dari satu kategori.</small>
    </div>

    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option value="" @if($selected == '') selected @endif>--Pilih--</option>
            <option value="Obat" @if($selected == 'Obat') selected @endif>Obat</option>
            <option value="Alkes" @if($selected == 'Alkes') selected @endif>Alkes</option>
            <option value="Matkes" @if($selected == 'Matkes') selected @endif>Matkes</option>
            <option value="Umum" @if($selected == 'Umum') selected @endif>Umum</option>
            <option value="ATK" @if($selected == 'ATK') selected @endif>ATK</option>
        </select>
    </div>

    <!-- Upload Foto -->
    <div class="form-group mt-3">
        <label for="foto">Foto Barang</label>

        @if($method == 'edit' && !empty($item->foto))
            <div class="mb-2">
                <img
                    src="{{ asset('storage/' . $item->foto) }}"
                    alt="Foto {{ $item->nama }}"
                    width="120"
                    height="120"
                    style="object-fit: cover;"
                >
            </div>
        @endif

        <input
            type="file"
            class="form-control"
            name="foto"
            id="foto"
            accept="image/jpeg,image/png,image/webp"
        >

        @error('foto')
            <small class="text-danger">{{ $message }}</small>
        @enderror

        <small class="text-muted">
            Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
        </small>
    </div>

    <button class="btn btn-primary mt-3">Submit</button>
</form>
