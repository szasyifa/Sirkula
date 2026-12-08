{{-- Template HTML khusus ekspor PDF laporan eco ledger murid (standalone tanpa layout app) --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Murid {{ $selectedUser->name }} — Sirkula</title>
    <style>
        @page {
            margin: 20mm 16mm 18mm 16mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.45;
            color: #1F2D27;
            margin: 0;
        }
        .header {
            border-bottom: 2px solid #2E5244;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .brand {
            font-size: 19px;
            font-weight: bold;
            color: #2E5244;
            letter-spacing: -0.3px;
        }
        .subtitle {
            font-size: 8.5px;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            color: #66736C;
            margin-top: 2px;
        }
        .title {
            font-size: 15px;
            font-weight: bold;
            color: #1F2D27;
            margin-top: 9px;
        }
        .meta-table {
            width: 100%;
            margin-top: 6px;
            border-collapse: collapse;
        }
        .meta-table td {
            font-size: 9px;
            color: #5D6B64;
            padding: 1.5px 0;
        }
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 16px -8px;
        }
        .kpi-card {
            width: 25%;
            background-color: #FCFBF7;
            border: 1px solid #DCD7C9;
            border-radius: 6px;
            padding: 9px 11px;
            vertical-align: top;
        }
        .kpi-label {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #66736C;
        }
        .kpi-value {
            font-size: 14px;
            font-weight: bold;
            color: #1F2D27;
            margin-top: 4px;
        }
        .kpi-note {
            font-size: 8px;
            color: #66736C;
            margin-top: 3px;
        }
        .section-title {
            font-size: 11.5px;
            font-weight: bold;
            color: #1F2D27;
            margin: 14px 0 8px 0;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        table.data-table th {
            background-color: #F2EDE0;
            color: #5D6B64;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
            padding: 7px 8px;
            border-top: 1px solid #DCD7C9;
            border-bottom: 1px solid #DCD7C9;
        }
        table.data-table td {
            padding: 7px 8px;
            border-bottom: 1px solid #ECE8DC;
            font-size: 9.5px;
            color: #1F2D27;
        }
        table.data-table tr.total-row td {
            background-color: #F6F2E7;
            font-weight: bold;
            border-top: 1px solid #DCD7C9;
            border-bottom: 1px solid #DCD7C9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .muted {
            color: #66736C;
        }
        .accent {
            color: #2E5244;
            font-weight: bold;
        }
        .danger {
            color: #8E3A32;
            font-weight: bold;
        }
        .footer {
            margin-top: 20px;
            padding-top: 8px;
            border-top: 1px solid #E5E1D5;
            font-size: 8.5px;
            color: #66736C;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">sirkula.</div>
        <div class="subtitle">Bank Sampah Rayon • SMK Wikrama Bogor</div>
        <div class="title">Laporan Eco Ledger &amp; Setoran Murid</div>
        <table class="meta-table">
            <tr>
                <td>Nama Murid: <strong>{{ $selectedUser->name }}</strong></td>
                <td class="text-right">NIS: <strong>{{ $selectedUser->nis ?? '—' }}</strong></td>
            </tr>
            <tr>
                <td>Rayon: <strong>{{ $selectedUser->rayon?->name ?? '—' }}</strong> (Pembimbing: {{ $selectedUser->rayon?->pembimbing?->name ?? '—' }})</td>
                <td class="text-right">Email: <strong>{{ $selectedUser->email }}</strong></td>
            </tr>
            <tr>
                <td>Dicetak oleh: <strong>{{ $printedBy }}</strong></td>
                <td class="text-right">Tanggal Cetak: <strong>{{ $generatedAt->translatedFormat('d F Y, H:i') }} WIB</strong></td>
            </tr>
        </table>
    </div>

    <table class="kpi-table">
        <tr>
            <td class="kpi-card">
                <div class="kpi-label">Total Poin</div>
                <div class="kpi-value">{{ number_format($selectedUser->total_points, 0, ',', '.') }} poin</div>
                <div class="kpi-note">Saldo eco ledger saat ini</div>
            </td>
            <td class="kpi-card">
                <div class="kpi-label">Jumlah Pengumpulan</div>
                <div class="kpi-value">{{ $activeTransactions->count() }} kali</div>
                <div class="kpi-note">Setoran aktif tercatat</div>
            </td>
            <td class="kpi-card">
                <div class="kpi-label">Sampah Terpilah</div>
                <div class="kpi-value">{{ number_format($totalKg, 2, ',', '.') }} kg</div>
                <div class="kpi-note">{{ number_format($totalLiter, 2, ',', '.') }} liter minyak</div>
            </td>
            <td class="kpi-card">
                <div class="kpi-label">Karbon Dihemat</div>
                <div class="kpi-value">{{ number_format($totalCarbon, 2, ',', '.') }} kg</div>
                <div class="kpi-note">Estimasi kg CO2e</div>
            </td>
        </tr>
    </table>

    {{-- Tabel rekap setoran yang dikelompokkan per kategori sampah --}}
    <div class="section-title">Rekap Setoran Per Kategori</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 30%;">Kategori Sampah</th>
                <th class="text-right" style="width: 16%;">Pengumpulan</th>
                <th class="text-right" style="width: 18%;">Total Jumlah</th>
                <th class="text-right" style="width: 18%;">Total Poin</th>
                <th class="text-right" style="width: 18%;">Karbon Dihemat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categoryBreakdown as $cat)
                <tr>
                    <td><strong>{{ $cat['name'] }}</strong></td>
                    <td class="text-right">{{ $cat['count'] }} kali</td>
                    <td class="text-right">{{ number_format($cat['weight'], 2, ',', '.') }} {{ $cat['unit'] }}</td>
                    <td class="text-right accent">{{ number_format($cat['points'], 0, ',', '.') }} poin</td>
                    <td class="text-right">{{ number_format($cat['carbon'], 2, ',', '.') }} kg</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center muted">Belum ada pengumpulan sampah yang tercatat.</td>
                </tr>
            @endforelse
            @if ($categoryBreakdown->isNotEmpty())
                <tr class="total-row">
                    <td>Total Keseluruhan</td>
                    <td class="text-right">{{ $activeTransactions->count() }} kali</td>
                    <td class="text-right">{{ number_format($totalKg, 2, ',', '.') }} kg / {{ number_format($totalLiter, 2, ',', '.') }} L</td>
                    <td class="text-right accent">{{ number_format($categoryBreakdown->sum('points'), 0, ',', '.') }} poin</td>
                    <td class="text-right">{{ number_format($totalCarbon, 2, ',', '.') }} kg</td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- Tabel daftar riwayat perubahan poin eco ledger murid --}}
    <div class="section-title">Riwayat Eco Ledger</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 18%;">Tanggal / Waktu</th>
                <th style="width: 12%;">Jenis</th>
                <th style="width: 36%;">Deskripsi</th>
                <th class="text-right" style="width: 17%;">Perubahan Poin</th>
                <th class="text-right" style="width: 17%;">Saldo Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ledgers as $entry)
                <tr>
                    <td class="muted">{{ $entry->created_at->translatedFormat('d M Y, H:i') }}</td>
                    <td>{{ ucfirst($entry->type) }}</td>
                    <td>{{ $entry->description }}</td>
                    <td class="text-right {{ $entry->points < 0 ? 'danger' : 'accent' }}">
                        {{ $entry->points >= 0 ? '+' : '' }}{{ number_format($entry->points, 0, ',', '.') }} poin
                    </td>
                    <td class="text-right">{{ number_format($entry->balance_after, 0, ',', '.') }} poin</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center muted">Belum ada catatan eco ledger.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>Sirkula • Bank Sampah Rayon SMK Wikrama Bogor</td>
                <td class="text-right">Tahun Ajaran 2026/2027</td>
            </tr>
        </table>
    </div>
</body>
</html>
