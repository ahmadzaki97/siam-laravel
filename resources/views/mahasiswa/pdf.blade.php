<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Mahasiswa</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
        }

        th {
            background-color: #e5e7eb;
            text-align: center;
        }

        td.center {
            text-align: center;
        }

        .tanggal {
            text-align: right;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA MAHASISWA</h2>
    <p>Sistem Informasi Administrasi Mahasiswa (SIAM)</p>

    <div class="tanggal">
        Tanggal Cetak: {{ date('d-m-Y') }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">NIM</th>
                <th width="35%">Nama Mahasiswa</th>
                <th width="40%">Program Studi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($mahasiswa as $mhs)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->nama }}</td>
                    <td>
                        {{ $mhs->programStudi->nama_prodi ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="center">
                        Data mahasiswa tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
