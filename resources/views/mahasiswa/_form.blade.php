<div>
    <label for="nim">NIM</label>
    <input type="text" id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" @class(['salah'=> $errors->has('nim')])>
    @error('nim') <small class="galat">{{ $message }}</small> @enderror
</div>
<div>
    <label for="nama">Nama lengkap</label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" @class(['salah'=> $errors->has('nama')])>
    @error('nama') <small class="galat">{{ $message }}</small> @enderror
</div>
<div>
    <label for="angkatan">Angkatan</label>
    <input type="text" id="angkatan" name="angkatan" value="{{ old('angkatan', $mahasiswa->angkatan) }}" @class(['salah'=> $errors->has('angkatan')])>
    @error('angkatan') <small class="galat">{{ $message }}</small> @enderror
</div>
<div>
    <label for="prodi">Program studi</label>
    <select id="prodi" name="prodi" @class(['salah'=> $errors->has('prodi')])>
        <option value="">-- pilih --</option>
        @foreach ($prodis as $p)
        <option value="{{ $p }}" @selected(old('prodi', $mahasiswa->prodi) == $p)>{{ $p }}</option>
        @endforeach
    </select>
    @error('prodi') <small class="galat">{{ $message }}</small> @enderror
</div>  