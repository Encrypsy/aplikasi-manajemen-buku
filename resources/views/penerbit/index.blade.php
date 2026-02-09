@include('layout.header')
<h3>Penerbit</h3>
<a href="{{ route('penerbit.create') }}" class="tombol">Tambah data</a>
<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Nama Penerbit</th>
            <th>Aksi</th>
        </tr>
    </thead>
    @foreach ($penerbits as $nomor => $kolom)
    <tbody>
        <td>
            {{ $nomor + 1 }}
        </td>
        <td>
            {{ $kolom->nama_penerbit }}
        </td>
        <td>
            <button class="tombol">
                <a href="{{ route('penerbit.edit', $kolom->id) }}">
                    Edit
                </a>
            </button>
            <br><br>
            <form action="{{ route('penerbit.destroy', $kolom->id) }}" method="post">
                @csrf
                @method('DELETE')
                <button class="tombol" type="submit">Hapus</button>
            </form>
        </td>
    </tbody>
    @endforeach
</table>
@include('layout.footer')