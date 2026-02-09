@include('layout.header')
<h3>Edit Kategori</h3>
<form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label for="nama_kategori">
            Nama kategori: 
        </label>
        <input type="text" name="nama_kategori" placeholder="Masukkan nama kategori"
        value="{{ $kategori->nama_kategori }}">
    </div>
    <button class="tombol">
        <a href="{{ route('kategori.index') }}">
            Kembali
        </a>
    </button>
    <button class="tombol" type="submit">
        Update
    </button>
</form>
@include('layout.footer')