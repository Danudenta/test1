<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student | laravel</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>
  <div class="container">
    <div class="container-fluid mt-4">
      <div class="card">
        <div class="card-header">
          data siswa
          <a href="/student/add" type="button" class="btn btn-primary float-right">tambah</a>
        </div>
        <div class="card-body">
          @if (session("notifikasi"))
            <div class="alert alert-{{ session('type') }}">
              {{ session('notifikasi') }}
            </div>
          @endif
        </div>
        <div class="table-responsive">
          <table class="table table-bordered table-hover">
            <thead>
              <td>no.</td>
              <td>NIM</td>
              <td>nama</td>
              <td>prodi</td>
              <td>#</td>
            </thead>
            <tbody>
              @forelse($students as $index => $data)
              <tr>
                <td>
                  {{$index+1}}
                </td>
                <td>
                  {{$data->nim}}
                </td>
                <td>
                  {{$data->nama}}
                </td>
                <td>{{$data->prodi}}</td>
                <td>
                  <a href="/student/edit/{{ $data->nim }}" class="btn btn-sm btn-warning mr-1"><i class="bi bi-search">Edit</i></a>
                  <form method="post" action="/student/delete/{{$data->nim}}">
                    @csrf @method('DELETE') 
                    <button type="submit" class="btn btn-sm btn-danger mr-1">
                      hapus
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td rowspan="100%">tidak ada data untuk di tampilkan !</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>