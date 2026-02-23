<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label>Nama Mahasiswa:</label>
        <input type="text" name="nama" class="form-control">
    </div>
    
    <div class="form-group">
        <label>Pilih Mata Kuliah:</label>
        <select name="matakuliah_id" class="form-control">
            @foreach($data_mk as $mk)
                <option value="{{ $mk->id }}">{{ $mk->nama_mk }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
