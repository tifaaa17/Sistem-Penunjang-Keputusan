<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Perhitungan SAW - SLB Triasih</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #222;
            margin: 30px;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            margin-bottom: 5px;
            font-size: 18px;
        }

        .header p {
            margin: 3px 0;
        }

        .garis {
            border-top: 2px solid #222;
            margin: 15px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #555;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #e8edf5;
            text-align: center;
        }

        .center {
            text-align: center;
        }

        .signature {
            width: 230px;
            margin-left: auto;
            margin-top: 50px;
            text-align: center;
        }

        .signature .space {
            height: 65px;
        }

        .actions {
            margin-bottom: 20px;
            text-align: right;
        }

        .actions button {
            padding: 9px 16px;
            cursor: pointer;
        }

        @media print {
            body {
                margin: 15mm;
            }

            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="actions">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="header">
        <h2>SLB TRIASIH</h2>
        <p>LAPORAN HASIL SISTEM PENDUKUNG KEPUTUSAN</p>
        <p>Penentuan Kesiapan Kenaikan Kelas Murid</p>
        <p>Metode Simple Additive Weighting (SAW)</p>
    </div>

    <div class="garis"></div>

    <p>
        <strong>Tanggal laporan:</strong>
        {{ now()->format('d-m-Y') }}
    </p>

    <p>
        <strong>Jumlah murid:</strong>
        {{ $hasil->count() }} murid
    </p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>NIS</th>
                <th>Nama Murid</th>
                <th>Kelas</th>
                <th>Nilai Akhir</th>
                <th>Kategori Kesiapan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($hasil as $item)
                <tr>
                    <td class="center">{{ $item->ranking }}</td>
                    <td>{{ $item->murid->nis }}</td>
                    <td>{{ $item->murid->nama }}</td>
                    <td class="center">{{ $item->murid->kelas ?? '-' }}</td>
                    <td class="center">
                        {{ number_format($item->nilai_akhir, 4) }}
                    </td>
                    <td class="center">{{ $item->kategori }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Belum terdapat hasil perhitungan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature">
        <p>Mengetahui,</p>
        <p>Guru / Penanggung Jawab</p>
        <div class="space"></div>
        <p><strong>(....................................)</strong></p>
    </div>

    <script>
        // Tombol cetak dapat digunakan untuk mencetak atau menyimpan sebagai PDF.
    </script>

</body>
</html>