<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-4 fw-bold">Student Management System</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <!-- RINGKASAN STATISTIK -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <small class="text-muted">Total Mahasiswa</small>
                <h3 class="fw-bold text-primary mb-0">{{ $stats['total'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <small class="text-muted">Laki-laki</small>
                <h3 class="fw-bold text-info mb-0">{{ $stats['laki'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <small class="text-muted">Perempuan</small>
                <h3 class="fw-bold text-danger mb-0">{{ $stats['perempuan'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <small class="text-muted">Rata-rata IPK</small>
                <h3 class="fw-bold text-success mb-0">{{ $stats['rata_ipk'] }}</h3>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- FORM TAMBAH / EDIT -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <h5 id="form-title" class="fw-bold mb-3">Tambah Mahasiswa</h5>
                <form id="student-form" action="{{ route('students.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="form-method" value="POST">

                    <div class="mb-2">
                        <label class="form-label">NRP</label>
                        <input type="text" name="nrp" id="nrp" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Program Studi</label>
                        <select name="prodi" id="prodi" class="form-select" required>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Teknik Komputer">Teknik Komputer</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-select" required>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">IPK (0.00 - 4.00)</label>
                        <input type="number" step="0.01" min="0" max="4" name="ipk" id="ipk" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" id="btn-submit">Simpan</button>
                    <button type="button" class="btn btn-secondary w-100 mt-2 d-none" id="btn-cancel" onclick="resetForm()">Batal Edit</button>
                </form>
            </div>
        </div>

        <!-- TABEL DATA & PENCARIAN -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-3">
                <form action="{{ route('students.index') }}" method="GET" class="d-flex mb-3 gap-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari NRP, Nama, atau Prodi..." value="{{ $search }}">
                    <button class="btn btn-outline-primary" type="submit">Cari</button>
                    @if($search)
                        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>NRP</th>
                                <th>Nama</th>
                                <th>Prodi</th>
                                <th>JK</th>
                                <th>IPK</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $s)
                            <tr>
                                <td>{{ $s->nrp }}</td>
                                <td>{{ $s->nama }}</td>
                                <td>{{ $s->prodi }}</td>
                                <td>{{ $s->jenis_kelamin == 'Laki-laki' ? 'L' : 'P' }}</td>
                                <td>{{ number_format($s->ipk, 2) }}</td>
                                <td>
                                    <button class="btn btn-sm btn-warning"
                                        onclick="editStudent({{ $s->id }}, '{{ $s->nrp }}', '{{ addslashes($s->nama) }}', '{{ $s->prodi }}', '{{ $s->jenis_kelamin }}', '{{ $s->ipk }}')">
                                        Edit
                                    </button>
                                    <form action="{{ route('students.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">Belum ada data mahasiswa.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function editStudent(id, nrp, nama, prodi, jk, ipk) {
        document.getElementById('form-title').innerText = 'Edit Mahasiswa';
        document.getElementById('student-form').action = '/students/' + id;
        document.getElementById('form-method').value = 'PUT';
        document.getElementById('nrp').value = nrp;
        document.getElementById('nama').value = nama;
        document.getElementById('prodi').value = prodi;
        document.getElementById('jenis_kelamin').value = jk;
        document.getElementById('ipk').value = ipk;
        document.getElementById('btn-submit').innerText = 'Update';
        document.getElementById('btn-submit').classList.replace('btn-primary', 'btn-warning');
        document.getElementById('btn-cancel').classList.remove('d-none');
    }

    function resetForm() {
        document.getElementById('form-title').innerText = 'Tambah Mahasiswa';
        document.getElementById('student-form').action = "{{ route('students.store') }}";
        document.getElementById('form-method').value = 'POST';
        document.getElementById('student-form').reset();
        document.getElementById('btn-submit').innerText = 'Simpan';
        document.getElementById('btn-submit').classList.replace('btn-warning', 'btn-primary');
        document.getElementById('btn-cancel').classList.add('d-none');
    }
</script>
</body>
</html>