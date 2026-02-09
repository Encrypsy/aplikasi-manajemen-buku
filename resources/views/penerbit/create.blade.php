@include('layout.header')
<h3>Buat Penerbit</h3>
<form action="{{ route('penerbit.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="nama_penerbit">Nama Penerbit</label>
        <input type="text" name="nama_penerbit" placeholder="Masukkan nama penerbit">
    </div>
    <button class="tombol">
        <a href="{{ route('penerbit.index') }}">Kembali</a>
    </button>
    <button class="tombol" type="submit">
        Kirim
    </button>
</form>
@include('layout.footer')