@include('layout.header')
<h3>Edit Penerbit</h3>
<form action="{{ route('penerbit.update', $kategori->id) }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="nama_penerbit">Nama Penerbit</label>
        <input type="text" name="nama_penerbit" value="{{ $kategori->nama_penerbit }}">
    </div>
    <button class="tombol">
        <a href="{{ route('penerbit.index') }}">Kembali</a>
    </button>
    <button class="tombol" type="submit">
        Kirim
    </button>
</form>
@include('layout.footer')