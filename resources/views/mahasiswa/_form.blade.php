<div>
    <label for="nim">NIM</label>
    <input  maxlength="8" type="text" id="nim" name="nim" value="{{ old('nim') }}" @class(['salah'=> $errors->has('nim')])>
    @error('nim') <span class="galat">{{ $message }}</span> @enderror
</div>
<div>
    <label for="nama">Nama lengkap</label>
    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" @class(['salah'=> $errors->has('nama')])>
    @error('nama') <span class="galat">{{ $message }}</span> @enderror
</div>
<div>
    <label for="angkatan">Angkatan</label>
    <input type="text" id="angkatan" name="angkatan" value="{{ old('angkatan') }}" @class(['salah'=> $errors->has('angkatan')])>
    @error('angkatan') <span class="galat">{{ $message }}</span> @enderror
</div>
<div>
    <label for="prodi">Program studi</label>
    <select id="prodi" name="prodi" @class(['salah'=> $errors->has('prodi')])>
        <option value="">-- pilih --</option>
        @foreach ($prodis as $p)
        <option value="{{ $p }}" @selected(old('prodi')===$p)>{{ $p }}</option>
        @endforeach
    </select>
    @error('prodi') <span class="galat">{{ $message }}</span> @enderror
</div>