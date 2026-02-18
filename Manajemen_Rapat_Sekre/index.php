<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Sekretaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <style>
        :root {
            --primary-dark: #1A3636;
            --accent-color: #0ea5e9;
            --soft-gray: #eff3f7;
            --text-muted: #232425;
        }

        body {
            padding: 100px 15px;
            font-family: 'Segoe UI', sans-serif;
        }

        .table-card {
            background: #fffefe;
            border-radius: 24px;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .card-header-custom {
            padding: 25px 30px;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .card-header-custom h5 {
            color: var(--primary-dark);
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .custom-table thead th {
            background: var(--soft-gray);
            color: var(--text-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 18px 25px;
            border: none;
        }

        .custom-table tbody td {
            padding: 20px 25px;
            vertical-align: middle;
            border-bottom: 1px solid #f8fafc;
        }

        /* Tombol Custom */
        .btn-detail {
            background: #e0f2fe;
            color: #0a470a;
            border: none;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-detail:hover {
            background: #bae6fd;
            color: #367c1a;
        }

        .btn-acc {
            background: var(--primary-dark);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-acc:hover {
            background: #2d4d4d;
            transform: translateY(-2px);
            color: white;
        }

        /* Responsive Logic */
        @media (max-width: 768px) {
            .custom-table thead {
                display: none;
            }

            .custom-table tbody tr {
                display: block;
                border-bottom: 8px solid #f1f5f9;
                padding: 15px;
            }

            .custom-table tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px 0;
                border: none;
            }

            .custom-table tbody td::before {
                content: attr(data-label);
                font-weight: 700;
                font-size: 11px;
                color: #64748b;
            }

            .custom-table tbody td:first-child {
                display: block;
                border-bottom: 1px solid #eee;
                margin-bottom: 10px;
            }

            .btn-acc,
            .btn-detail {
                width: 100%;
                justify-content: center;
            }
        }

        .icon-box {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .modal-custom-bg {
            background-color: #e3e8ee !important;
            border-radius: 15px !important;
        }

        .text-label {
            font-size: 1.1rem;
        }

        .btn-close {
            font-size: 1.5rem;
            opacity: 0.8;
        }
    </style>
</head>

<body>
    <?php
        include('sidebar.php');
    ?>

    <div class="container mt-4">
        <div class="card table-card animate__animated animate__fadeIn">
            <div class="card-header-custom">
                <h5><i class='bx bxs-bell-ring animate__animated animate__swing animate__infinite' style="color: #f59e0b;"></i> Persetujuan rapat</h5>
                <div class="badge bg-danger text-white px-3 py-2" style="border-radius: 10px; font-size: 11px;">
                    2 Pesan Baru
                </div>
            </div>

            <div class="table-responsive">
                <table class="table custom-table">
                    <thead>
                        <tr>
                            <th>Judul Rapat</th>
                            <th>Tanggal Pelaksanaan</th>
                            <th>Konfirmasi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td data-label="Judul Rapat">
                                <div class="d-flex align-items-center">
                                    <div class="icon-box me-3" style="background: #f0f9ff; color: #0ea5e9;">
                                        <i class='bx bx-envelope'></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Revisi Jadwal Audit</div>
                                        <div class="text-muted" style="font-size: 11px;">ID: #NOT-001</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Tanggal">
                                <div class="d-flex flex-column">
                                    <span class="fw-semibold">12 Februari 2026</span>
                                    <small class="text-muted">Dari: Malik Seksi BUMN</small>
                                </div>
                            </td>
                            <td data-label="Konfirmasi">
                                <button class="btn btn-detail" data-bs-toggle="modal" data-bs-target="#modalDetail">
                                    <i class='bx bx-search-alt-2 me-1'></i> Detail
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-acc mx-auto" onclick="accAction(this)">
                                    <i class='bx bx-check-double'></i> ACC Rapat
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td data-label="Judul Rapat">
                                <div class="d-flex align-items-center">
                                    <div class="icon-box me-3" style="background: #f0fdf4; color: #22c55e;">
                                        <i class='bx bx-calendar-event'></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Briefing Vendor Luar</div>
                                        <div class="text-muted" style="font-size: 11px;">ID: #NOT-002</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Tanggal">
                                <div class="d-flex flex-column">
                                    <span class="fw-semibold">15 Februari 2026</span>
                                    <small class="text-muted">Dari: Putri Seksi Keamanan</small>
                                </div>
                            </td>
                            <td data-label="Konfirmasi">
                                <button class="btn btn-detail" data-bs-toggle="modal" data-bs-target="#modalDetail">
                                    <i class='bx bx-search-alt-2 me-1'></i> Detail
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-acc mx-auto" onclick="accAction(this)">
                                    <i class='bx bx-check-double'></i> ACC Rapat
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <!--MODAL UNTUK DETAIL-->

    <div class="modal fade" id="modalDetail" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-custom-bg border-0 p-4">
                <h4 class="fw-bold">Detail Rapat</h4>
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-4 fw-semibold text-label">Judul Rapat</div>
                        <div class="col-8">: Rapat Sensus</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4 fw-semibold text-label">Tanggal Pelaksanaan</div>
                        <div class="col-8">: 13 May 2025, 08.00</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4 fw-semibold text-label">Jumlah peserta</div>
                        <div class="col-8">: 50</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4 fw-semibold text-label">Ruangan</div>
                        <div class="col-8">: Aula </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4 fw-semibold text-label">Id Notulen</div>
                        <div class="col-8">: 0081595971</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4 fw-semibold text-label">Fasilitas yang dibutuhkan</div>
                        <div class="col-8">: Colokan, Wifi, Sound</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--SELESAI-->

    <script>
        function accAction(btn) {
            if (confirm("Apakah Anda yakin ingin menyetujui (ACC) rapat ini?")) {
                btn.innerHTML = "<i class='bx bx-loader-alt bx-spin me-1'></i> Memproses...";
                btn.classList.replace('btn-acc', 'btn-light');
                btn.disabled = true;

                setTimeout(() => {
                    btn.innerHTML = "<i class='bx bx-check-circle text-success'></i> Berhasil di ACC";
                    btn.style.opacity = "1";
                }, 1000);
            }
        }
    </script>

</body>

</html>