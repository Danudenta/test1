<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student | laravel</title>
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body>
  <div class="container">
    <div class="container-fluid mt-4">
      <div class="card">
        <div class="card-header">
          edit Siswa
          <a href="/student" type="button" class="btn btn-danger float-right">kembali</a>
        </div>
        <form action="/student/edit/{{ $student->nim }}" method="POST">
            @csrf @method('PUT')
            <input name="old_nim" hidden value="{{ $student->nim }}">
            <div class="card-body">
              @if (session('notifikasi'))
                <div class="form-group">
                  <div class="alert alert-{{ session('type') }}">
                    {{ session('notifikasi') }}
                  </div>
                </div>
              @endif
              <div class="form-group">
                <label for="nama">NIM <b class="text-danger">*</b></label>
                <input type="text" placeholder="masukkan NIM" id="mim" name="nim" class="form-control @error('nim') is-invalid 
                @enderror" value="{{ old('nim',$student->nim) }}">
                @error('nim')
                <div class="invalid-feedback">
                  {{ $message }}
                </div>
                @enderror
              </div>
              
              <div class="form-group">
                <label for="nama">nama <b class="text-danger">*</b></label>
                <input type="text" placeholder="masukkan nama" id="nama" name="nama" class="form-control @error('nama') is-invalid 
                @enderror" value="{{ old('nama',$student->nama) }}">
                @error('nama')
                <div class="invalid-feedback">
                  {{ $message }}
                </div>
                @enderror
              </div>

              <div class="form-group">
                <label for="nama">e-mail <b class="text-danger">*</b></label>
                <input type="text" placeholder="masukkan email" id="email" name="email" class="form-control @error('email') is-invalid 
                @enderror" value="{{ old('email',$student->email) }}">
                @error('email')
                <div class="invalid-feedback">
                  {{ $message }}
                </div>
                @enderror
              </div>

              <div class="form-group">
                <label for="nama">prodi <b class="text-danger">*</b></label>
                <select name="prodi" id="prodi" class="form-control @error('prodi') is-invalid 
                @enderror required">
                  <option value="">pilih prodi</option>
                  <option @if(old('prodi', $student->prodi) == 'teknik informatika'){{ 'selected' }} @endif> teknik Informatika</option>
                  <option @if(old('prodi', $student->prodi) == 'teknik rekayasa keamanan Siber'){{ 'selected' }} @endif> teknik reakyasa keamanan siber</option>
                  <option @if(old('prodi', $student->prodi) == 'teknik rekayasa Perangkat Lunak'){{ 'selected' }} @endif> teknik rekayasa perangkat lunak</option>
                </select>

                @error('prodi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="card-footer">
              <a href="/student" class="btn btn-danger">Batal</a>
              <button type="reset" class="btn btn-warning">Reset</button>
              <button type="submit" class="btn btn-success">Edit</button>
            </div>
        </form>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>