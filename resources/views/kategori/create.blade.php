@include('layout.header')
<h3>Buat Kategori</h3>
<form action="{{ route('kategori.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="nama_kategori">
            Nama kategori: 
        </label>
        <input type="text" name="nama_kategori" placeholder="Masukkan nama kategori">
    </div>
    <button class="tombol">
        <a href="{{ route('kategori.index') }}">
            Kembali
        </a>
    </button>
    <button class="tombol" type="submit">
        Kirim
    </button>
</form>
@include('layout.footer')