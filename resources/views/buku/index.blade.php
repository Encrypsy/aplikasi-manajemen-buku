@include('layout.header')
<h3>
    Buku
</h3>
<a href="{{ route('buku.create') }}" class="tombol">Tambah data</a>
<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Tahun Terbit</th>
            <th>Kategori</th>
            <th>Penerbit</th>
            <th>Aksi</th>
        </tr>
    </thead>
    @foreach ($bukus as $key => $r)
        <tbody>
            <td>
                {{ $key + 1 }}
            </td>
            <td>
                {{ $r->judul }}
            </td>
            <td>
                {{ $r->pengarang }}
            </td>
            <td>
                {{ $r->tahun_terbit }}
            </td>
            <td>
                {{ $r->kategori->nama_kategori}}
            </td>
            <td>
                {{ $r->penerbit->nama_penerbit }}
            </td>
            <td>
                <button class="tombol">
                    <a href="{{ route('buku.edit', $r->id) }}">
                        Edit
                    </a>
                </button>
                <br> <br>
                <form action="{{ route('buku.destroy', $r->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="tombol" type="submit">
                        Hapus
                    </button>
                </form>
            </td>
        </tbody>
    @endforeach
</table>
@include('layout.footer')
</div>

</body>

</html>
