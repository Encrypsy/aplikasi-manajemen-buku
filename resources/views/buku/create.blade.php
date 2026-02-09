@include('layout.header')
<h3>Buat Data Buku</h3>
<form action="{{ route('buku.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="judul">
            Judul :
        </label>
        <input type="text" name="judul" placeholder="Masukkan judul buku">
    </div>
    <div class="form-group">
        <label for="pengarang">
            Pengarang :
        </label>
        <input type="text" name="pengarang" placeholder="Masukkan nama pengarang">
    </div>
    <div class="form-group">
        <label for="tahun_terbit">
            Tahun terbit :
        </label>
        <input type="text" name="tahun_terbit" placeholder="Masukkan tahun terbit">
    </div>
    <div class="form-group">
        <label for="kategori_id">Kategori</label>
        <select name="kategori_id" id="">
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="penerbit_id">Penerbit</label>
        <select name="penerbit_id" id="">
            @foreach ($penerbit as $p)
                <option value="{{ $p->id }}">{{ $p->nama_penerbit }}</option>
            @endforeach
        </select>
    </div>
    <button class="tombol">
        <a href="{{ route('buku.index') }}">
            Kembali
        </a>
    </button>
    <button class="tombol" type="submit">
        Kirim
    </button>
</form>
@include('layout.footer')