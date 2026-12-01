<h1>Daftar Jurusan</h1>

@if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<a href="{{ route('jurusan.create') }}">Tambah Jurusan</a>
<br><br>

<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Jurusan</th>
            <th>Dibuat</th>
            <th>Aksi</th>
            <th>Jenjang</th>
            <th>Akreditasi</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($jurusans as $j)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $j->kode }}</td>
            <td>{{ $j->nama }}</td>
            <td>{{ $j->created_at->format('d-m-Y H:i') }}</td>
            <td>{{ $j->jenjang ?? '-' }}</td>
            <td>{{ $j->akreditasi ?? '-' }}</td>
            <td>{{ Str::limit($j->keterangan, 50) ?: '-' }}</td>
            <td>
                <a href="{{ url('/jurusan/' . $j->id) }}">Detail</a>
                |
                <a href="{{ route('jurusan.edit', $j->id) }}">Ubah</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Belum ada data.</td>
        </tr>
        @endforelse
    </tbody>
</table>