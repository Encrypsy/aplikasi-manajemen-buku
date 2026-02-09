@include('layout.header')
<h3>
    
</h3>
<a href="{{ route('kategori.create') }}" class="tombol">Tambah data</a>
<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    @foreach ($kategoris as $key => $r)
        <tbody>
            <td>
                {{ $key + 1 }}
            </td>
            <td>
                {{ $r->nama_kategori }}
            </td>
            <td>
                <button class="tombol">
                    <a href="{{ route('kategori.edit', $r->id) }}">
                        Edit
                    </a>
                </button>
                <br> <br>
                <form action="{{ route('kategori.destroy', $r->id) }}" method="post">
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
