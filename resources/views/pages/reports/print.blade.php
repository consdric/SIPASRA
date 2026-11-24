<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengaduan Sarana dan Prasarana (SIPASRA)</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            margin: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0 0 5px 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header h2 {
            margin: 0;
            font-size: 14px;
            font-weight: normal;
        }
        .meta {
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
        }
        .summary-box {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }
        .box {
            flex: 1;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            border-radius: 4px;
        }
        .box .number {
            font-size: 16px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 7px 9px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }
        .signatures {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .sign-col {
            text-align: center;
            width: 250px;
        }
        .sign-space {
            height: 70px;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 16px; background-color: #009ef7; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="header">
        <h1>Sistem Informasi Pengaduan Sarana dan Prasarana (SIPASRA)</h1>
        <h2>Laporan Rekapitulasi Pengaduan Kerusakan Fasilitas Kampus</h2>
    </div>

    <div class="meta">
        <div><strong>Periode:</strong> {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</div>
        <div><strong>Dicetak pada:</strong> {{ date('d/m/Y H:i') }}</div>
    </div>

    <div class="summary-box">
        <div class="box">
            <div class="number">{{ $stats['total'] }}</div>
            <div>Total Pengaduan</div>
        </div>
        <div class="box">
            <div class="number">{{ $stats['pending'] }}</div>
            <div>Menunggu Verifikasi</div>
        </div>
        <div class="box">
            <div class="number">{{ $stats['processing'] }}</div>
            <div>Sedang Ditangani</div>
        </div>
        <div class="box">
            <div class="number">{{ $stats['completed'] }}</div>
            <div>Selesai</div>
        </div>
        <div class="box">
            <div class="number">{{ $stats['rejected'] }}</div>
            <div>Ditolak</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Nomor Tiket</th>
                <th>Pelapor</th>
                <th>Lokasi / Ruangan</th>
                <th>Fasilitas</th>
                <th>Prioritas</th>
                <th>Status</th>
                <th>Teknisi</th>
                <th>Tanggal Lapor</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $index => $ticket)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td><strong>{{ $ticket->ticket_number }}</strong></td>
                    <td>{{ $ticket->user?->name }}</td>
                    <td>{{ $ticket->building?->name }} - {{ $ticket->room?->name }}</td>
                    <td>{{ $ticket->facilityType?->name }}</td>
                    <td>{{ $ticket->priority }}</td>
                    <td>{{ $ticket->status }}</td>
                    <td>{{ $ticket->latestAssignment?->technician?->name ?? '-' }}</td>
                    <td>{{ $ticket->reported_at?->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 20px;">Tidak ada data pengaduan untuk periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signatures">
        <div class="sign-col">
            <div>Mengetahui,</div>
            <div>Kepala Bagian Sarana & Prasarana</div>
            <div class="sign-space"></div>
            <div>( ___________________________ )</div>
            <div>NIP. ........................................</div>
        </div>
        <div class="sign-col">
            <div>Petugas Helpdesk,</div>
            <div class="sign-space"></div>
            <div>( ___________________________ )</div>
            <div>NIP/NIM. ..................................</div>
        </div>
    </div>

</body>
</html>

