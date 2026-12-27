<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan DompetKu {{ $month->translatedFormat('F Y') }}</title>
    <style>
        @page { margin: 36px 42px 48px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #14213d; line-height: 1.45; }
        h1 { font-size: 19px; margin: 0; color: #1455b8; }
        h2 { font-size: 12px; margin: 22px 0 8px; color: #1455b8; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 9px; color: #55658a; border-bottom: 1px solid #7fb2ff; padding: 4px 6px 4px 0; }
        td { padding: 5px 6px 5px 0; border-bottom: 1px solid #ebf2ff; vertical-align: middle; }
        tr { page-break-inside: avoid; }
        .r { text-align: right; padding-right: 0; }
        .muted { color: #55658a; }
        .head td { border: 0; border-bottom: 3px solid #1455b8; padding-bottom: 10px; }
        .sum { margin-top: 14px; }
        .sum td { background: #ebf2ff; border: 0; padding: 9px 10px; width: 25%; }
        .sum strong { font-size: 13px; display: block; }
        .bar { height: 8px; }
        .foot { position: fixed; bottom: -28px; left: 0; right: 0; font-size: 8px; color: #55658a; }
    </style>
</head>
<body>
    <div class="foot">Dibuat dengan DompetKu pada {{ now()->translatedFormat('j F Y, H.i') }}</div>
    <table class="head"><tr>
        <td><h1>Laporan {{ $month->translatedFormat('F Y') }}</h1><span class="muted">DompetKu, pencatat keuangan mahasiswa</span></td>
        <td class="r"><strong>{{ $user->name }}</strong><br><span class="muted">{{ collect([$user->major, $user->campus])->filter()->implode(', ') }}</span></td>
    </tr></table>

    <table class="sum"><tr>
        @foreach (['Pemasukan' => 'income', 'Pengeluaran' => 'expense', 'Ditabung' => 'saved', 'Sisa' => 'left'] as $label => $key)<td><span class="muted">{{ $label }}</span><strong>{{ rupiah($totals[$key]) }}</strong></td>@endforeach
    </tr></table>

    <h2>Pengeluaran per kategori</h2>
    @if ($report['rows']->isEmpty())
        <p class="muted">Belum ada pengeluaran.</p>
    @else
        <table>
            <tr><th style="width: 18%">Kategori</th><th style="width: 36%"></th><th class="r">Porsi</th><th class="r">Nominal</th><th class="r">Dibanding {{ $report['compared_to'] }}</th></tr>
            @foreach ($report['rows'] as $row)
                <tr>
                    <td>{{ $row->category->name }}</td>
                    <td><div class="bar" style="width: {{ max(1, $row->amount / $report['rows']->first()->amount * 100) }}%; background: {{ $row->category->color }}"></div></td>
                    <td class="r">{{ $row->share }}%</td><td class="r">{{ rupiah($row->amount) }}</td>
                    <td class="r">{{ match (true) { $row->change === null => 'Baru', $row->change === 0 => 'Tetap', $row->change > 0 => "Naik {$row->change}%", default => 'Turun '.abs($row->change).'%' } }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    <h2>Tiga bulan terakhir</h2>
    <table>
        <tr><th>Bulan</th><th class="r">Pemasukan</th><th class="r">Pengeluaran</th><th class="r">Selisih</th></tr>
        @foreach ($trend as $item)<tr><td>{{ $item->month->translatedFormat('F Y') }}</td><td class="r">{{ rupiah($item->income) }}</td><td class="r">{{ rupiah($item->expense) }}</td><td class="r">{{ rupiah($item->income - $item->expense) }}</td></tr>@endforeach
    </table>

    <h2>Daftar transaksi ({{ $transactions->count() }})</h2>
    @if ($transactions->isNotEmpty())
        <table>
            <thead><tr><th style="width: 12%">Tanggal</th><th style="width: 18%">Kategori</th><th>Catatan</th><th style="width: 15%">Dompet</th><th class="r" style="width: 18%">Nominal</th></tr></thead>
            <tbody>
                @foreach ($transactions as $transaction)<tr><td>{{ $transaction->date->translatedFormat('j M') }}</td><td>{{ $transaction->category->name }}</td><td>{{ $transaction->note }}</td><td>{{ $transaction->wallet->name }}</td><td class="r">{{ $transaction->isIncome() ? '+' : '−' }}{{ rupiah($transaction->amount) }}</td></tr>@endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
