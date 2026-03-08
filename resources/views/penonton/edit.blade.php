<!DOCTYPE html>
<html>

<head>

    <title>Edit Penonton</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: #f4f6f9;
        }

        .banner {
            background: #000;
            color: white;
            text-align: center;
            padding: 35px;
        }

        .banner h2 {
            font-weight: bold;
        }
    </style>

</head>

<body>

    <!-- Banner -->

    <div class="banner">

        <h2>
            <i class="bi bi-mic-fill"></i> BABYMONSTER WORLD TOUR
        </h2>

        <p>Form Edit Data Penonton</p>

    </div>


    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header bg-dark text-white">

                <h4 class="mb-0">
                    <i class="bi bi-pencil-square"></i> Edit Data Penonton
                </h4>

            </div>


            <div class="card-body">

                <form action="/penonton/update/{{$penonton->id}}" method="POST">

                    @csrf


                    <div class="mb-3">

                        <label class="form-label">
                            <i class="bi bi-person"></i> Nama
                        </label>

                        <input type="text" name="nama"
                            value="{{$penonton->nama}}"
                            class="form-control">

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            <i class="bi bi-phone"></i> No HP
                        </label>

                        <input type="text" name="no_hp"
                            value="{{$penonton->no_hp}}"
                            class="form-control">

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            <i class="bi bi-ticket"></i> Tipe Tiket
                        </label>

                        <select name="tipe_tiket" class="form-select">

                            <option value="VIP" {{ $penonton->tipe_tiket == 'VIP' ? 'selected' : '' }}>VIP</option>

                            <option value="Festival" {{ $penonton->tipe_tiket == 'Festival' ? 'selected' : '' }}>Festival</option>

                            <option value="Regular" {{ $penonton->tipe_tiket == 'Regular' ? 'selected' : '' }}>Regular</option>

                        </select>

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            <i class="bi bi-123"></i> Jumlah Tiket
                        </label>

                        <input type="number"
                            name="jumlah_tiket"
                            value="{{$penonton->jumlah_tiket}}"
                            class="form-control">

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            <i class="bi bi-calendar"></i> Tanggal Pesan
                        </label>

                        <input type="date"
                            name="tanggal_pesan"
                            value="{{$penonton->tanggal_pesan}}"
                            class="form-control">

                    </div>


                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Update
                    </button>

                    <a href="/penonton" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                </form>

            </div>

        </div>

    </div>

</body>

</html>