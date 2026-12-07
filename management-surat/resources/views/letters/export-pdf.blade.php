<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar {{ $type === 'masuk' ? 'Surat Masuk' : 'Surat Keluar' }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 10px;
            color: #1e293b;
        }
        .header {
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .brand { font-size: 16px; font-weight: bold; color: #4f46e5; margin: 0; }
        .subtitle { color: #64748b; font-size: 9px; margin: 2px 0 0; }
        h1 { font-size: 15px; margin: 12px 0 2px; }
        .meta { color: #64748b; font-size: 9px; margin: 0; }
        .meta span { margin-right: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th {
            background: #4f46e5;
            color: #ffffff;
            text-align: left;
            padding: 7px 6px;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }
        td { padding: 6px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        tr:nth-child(even) td { background: #f8fafc; }
        .nowrap { white-space: nowrap; }
        .muted { color: #64748b; }
        .footer { margin-top: 14px; font-size: 8px; color: #94a3b8; text-align: right; }
        .empty { padding: 24px; text-align: center; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <p class="brand">Management Surat</p>
        <p class="subtitle">Arsip digital surat keluar &amp; masuk perusahaan</p>
    </div>

    <h1>Daftar {{ $type === 'masuk' ? 'Surat Masuk' : 'Surat Keluar' }}</h1>
    <p class="meta">
        <span>Dicetak: {{ $generatedAt->locale('id')->translatedFormat('d F Y, H:i') }}</span>
        <span>Jumlah: {{ $letters->count() }} surat</span>
        @if (filled($filters['status']))
            <span>Status: {{ \App\Models\Letter::STATUSES[$filters['status']] ?? $filters['status'] }}</span>
        @endif
        @if (filled($filters['q']))
            <span>Pencarian: "{{ $filters['q'] }}"</span>
        @endif
    </p>

    <table>
        <thead>
            <tr>
                <th style="width: 26px;">No</th>
                <th style="width: 160px;">Nomor Surat</th>
                <th style="width: 62px;">Tanggal</th>
                <th>Perihal</th>
                <th style="width: 130px;">{{ $partyLabel }}</th>
                <th style="width: 120px;">Alamat</th>
                <th style="width: 64px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($letters as $index => $letter)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $letter->nomor_surat }}</td>
                    <td class="nowrap">{{ $letter->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $letter->perihal }}</td>
                    <td>{{ $letter->party() }}</td>
                    <td>{{ $letter->alamat ?: '—' }}</td>
                    <td>{{ $letter->statusLabel() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">Tidak ada surat yang sesuai dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Dokumen dibuat otomatis oleh Management Surat.</p>
</body>
</html>
