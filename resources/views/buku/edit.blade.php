@include('layout.header')
<h3>Edit Buku</h3>
<form action="{{ route('buku.update', $buku->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label for="judul">
            Judul :
        </label>
        <input type="text" name="judul" placeholder="Masukkan judul buku" value="{{ $buku->judul }}">
    </div>
    <div class="form-group">
        <label for="pengarang">
            Pengarang :
        </label>
        <input type="text" name="pengarang" placeholder="Masukkan nama pengarang" value="{{ $buku->pengarang }}">
    </div>
    <div class="form-group">
        <label for="tahun_terbit">
            Tahun terbit :
        </label>
        <input type="text" name="tahun_terbit" placeholder="Masukkan tahun terbit" value="{{ $buku->tahun_terbit }}">
    </div>
    <div class="form-group">
        <label>Kategori</label>
        <select name="kategori_id" required>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" {{ $k->id == $buku->kategori_id ? 'selected' : '' }}>
                    {{ $k->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label>Penerbit</label>
        <select name="penerbit_id" required>
            @foreach ($penerbit as $p)
                <option value="{{ $p->id }}" {{ $p->id == $buku->penerbit_id ? 'selected' : '' }}>
                    {{ $p->nama_penerbit }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="tombol">
        <a href="{{ route('buku.index') }}">
            Kembali
        </a>
    </button>
    <button class="tombol" type="submit">
        Update
    </button>
</form>
@include('layout.footer')
