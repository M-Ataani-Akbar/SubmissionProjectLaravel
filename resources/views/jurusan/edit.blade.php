<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Jurusan</title>
</head>
<body>
    <h1>Ubah Data Jurusan</h1>

    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Kode Jurusan</label><br>
            <input type="text" name="kode" value="{{ old('kode', $jurusan->kode) }}">
            @error('kode')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>

        <div>
            <label>Nama Jurusan</label><br>
            <input type="text" name="nama" value="{{ old('nama', $jurusan->nama) }}">
            @error('nama')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>

        <div>
            <label>Jenjang</label><br>
            <select name="jenjang">
                <option value="">-- Pilih Jenjang --</option>
                @foreach (['S1', 'S2', 'S3'] as $opsi)
                    <option value="{{ $opsi }}" {{ old('jenjang', $jurusan->jenjang) == $opsi ? 'selected' : '' }}>
                        {{ $opsi }}
                    </option>
                @endforeach
            </select>
            @error('jenjang')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>

        <div>
            <label>Akreditasi</label><br>
            <select name="akreditasi">
                <option value="">-- Pilih Akreditasi --</option>
                @foreach (['Unggul', 'Baik'] as $opsi)
                    <option value="{{ $opsi }}" {{ old('akreditasi', $jurusan->akreditasi) == $opsi ? 'selected' : '' }}>
                        {{ $opsi }}
                    </option>
                @endforeach
            </select>
            @error('akreditasi')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>

        <div>
            <label>Keterangan</label><br>
            <textarea name="keterangan" rows="4" cols="40">{{ old('keterangan', $jurusan->keterangan) }}</textarea>
            @error('keterangan')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('jurusan.index') }}">Batal</a>
    </form>
</body>
</html>