<form action="{{ route('mahasiswa.update', $mahasiswa->nim) 
}}" method="POST">     @csrf 
    @method('PUT') 
 
    <input type="text" name="nama" value="{{ $mahasiswa->nama 
}}"> 
    <input type="text" name="kelas" value="{{ $mahasiswa-
>kelas }}"> 
    <input type="text" name="matakuliah" value="{{ $mahasiswa-
>matakuliah }}"> 
 
    <button type="submit">Update</button> 
</form> 
