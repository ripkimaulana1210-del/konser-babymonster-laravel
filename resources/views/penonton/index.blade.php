<!DOCTYPE html>
<html>

<head>
    <title>Konser Babymonster</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #1f1c2c, #928dab);
            min-height: 100vh;
        }

        .banner {
            background: rgba(0, 0, 0, 0.85);
            color: white;
            padding: 50px;
            text-align: center;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .banner h1 {
            font-weight: bold;
        }

        .stats-card {
            color: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .vip {
            background: #ff4b2b;
        }

        .festival {
            background: #0072ff;
        }

        .regular {
            background: #00c9a7;
        }

        .card {
            border: none;
            border-radius: 12px;
        }
    </style>

</head>

<body>

    <div class="container mt-4">

        <!-- Banner -->

        <div class="banner">

            <h1>
                <i class="bi bi-mic-fill"></i> BABYMONSTER WORLD TOUR
            </h1>

            <p>Manajemen Data Penonton Konser</p>

        </div>


        <!-- Statistik Tiket -->

        <div class="row mb-4">

            <div class="col-md-4">
                <div class="stats-card vip">
                    <h5>VIP Ticket</h5>
                    <h3>{{ $penonton->where('tipe_tiket','VIP')->count() }}</h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stats-card festival">
                    <h5>Festival Ticket</h5>
                    <h3>{{ $penonton->where('tipe_tiket','Festival')->count() }}</h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stats-card regular">
                    <h5>Regular Ticket</h5>
                    <h3>{{ $penonton->where('tipe_tiket','Regular')->count() }}</h3>
                </div>
            </div>

        </div>


        <div class="card shadow">

            <div class="card-header bg-dark text-white">

                <h4 class="mb-0">
                    <i class="bi bi-people-fill"></i> Data Penonton
                </h4>

            </div>


            <div class="card-body">

                <a href="/penonton/create" class="btn btn-primary mb-3">
                    <i class="bi bi-ticket-perforated"></i> Tambah Penonton
                </a>


                <form action="/penonton" method="GET" class="mb-3">

                    <div class="row">

                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control"
                                placeholder="Cari nama penonton">
                        </div>

                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-search"></i> Cari
                            </button>
                        </div>

                    </div>

                </form>


                @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif


                <table class="table table-bordered table-striped">

                    <thead class="table-dark">

                        <tr>
                            <th><i class="bi bi-person"></i> Nama</th>
                            <th><i class="bi bi-phone"></i> No HP</th>
                            <th><i class="bi bi-ticket"></i> Tipe Tiket</th>
                            <th><i class="bi bi-123"></i> Jumlah Tiket</th>
                            <th><i class="bi bi-calendar"></i> Tanggal</th>
                            <th width="170">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($penonton as $p)

                        <tr>

                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->no_hp }}</td>
                            <td>{{ $p->tipe_tiket }}</td>
                            <td>{{ $p->jumlah_tiket }}</td>
                            <td>{{ $p->tanggal_pesan }}</td>

                            <td>

                                <a href="/penonton/edit/{{ $p->id }}" class="btn btn-warning btn-sm me-1">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <form action="/penonton/delete/{{$p->id}}" method="POST" style="display:inline">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">

                                        <i class="bi bi-trash"></i> Hapus

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada data penonton
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>