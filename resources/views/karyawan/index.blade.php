
<!DOCTYPE html>
<html>
<head>
    <title>Data Karyawan</title>
</head>
<body>

    <h2>Data Karyawan</h2>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <h3>Tambah Karyawan</h3>

    <form action="{{ route('karyawan.store') }}" method="POST">
        @csrf

        <input type="text" name="nama"
            placeholder="Nama Karyawan" required>

        <input type="text" name="jurusan"
            placeholder="Jurusan" required>

        <textarea name="alamat"
            placeholder="Alamat" required></textarea>

        <button type="submit">Simpan</button>
    </form>

    <hr>

    <h3>Daftar Karyawan</h3>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        @forelse($karyawans as $karyawan)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $karyawan->nama }}</td>
            <td>{{ $karyawan->jurusan }}</td>
            <td>{{ $karyawan->alamat }}</td>
            <td>
                <form action="{{ route('karyawan.destroy', $karyawan->id) }}"
                    method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        onclick="return confirm('Yakin ingin menghapus?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Belum ada data karyawan.</td>
        </tr>
        @endforelse

    </table>

</body>
</html>
