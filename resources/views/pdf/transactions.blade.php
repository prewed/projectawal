<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Laporan Transaksi</title>

<style>
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 11px;
    }

    .header-table {
        width: 100%;
        margin-bottom: 15px;
    }

    .logo {
        width: 110px;
    }

    .company-info {
        text-align: right;
        font-size: 12px;
    }

    h2 {
        text-align: center;
        margin: 10px 0 15px 0;
    }

    table.report {
        width: 100%;
        border-collapse: collapse;
    }

    table.report th,
    table.report td {
        border: 1px solid #000;
        padding: 6px;
    }

    table.report thead th {
        background-color: #eaeaea;
    }

    .text-right { text-align: right; }
    .text-center { text-align: center; }

    .income {
        color: #008000;
        font-weight: bold;
    }

    .expense {
        color: #cc0000;
        font-weight: bold;
    }

    tfoot td {
        font-weight: bold;
        background-color: #f4f4f4;
    }
</style>
</head>
<body>

<!-- HEADER -->
<table class="header-table">
<tr>
<td width="50%">
    <img src="{{ public_path('lambang-2.png') }}" class="logo">
</td>
<td width="50%" class="company-info">
    <strong>Sinoman Pohwayang</strong><br>
    Dicetak: {{ now()->setTimezone('Asia/Jakarta')
                ->translatedFormat('d F Y - H:i') }} WIB
</td>
</tr>
</table>

<h2>LAPORAN TRANSAKSI</h2>

<!-- TABLE REPORT -->
<table class="report">

<thead>
<tr>
    <th width="15%">Kode</th>
    <th width="15%">User</th>
    <th width="20%">Kategori</th>
    <th width="10%">Tipe</th>
    <th width="20%">Total</th>
    <th width="20%">Tanggal</th>
</tr>
</thead>

<tbody>
@foreach($transactions as $trx)
<tr>
    <td>{{ $trx->transaction_code }}</td>
    <td>{{ $trx->user?->name ?? '-' }}</td>
    <td>{{ $trx->category?->name ?? '-' }}</td>

    <td class="text-center">
        @if($trx->category?->type === 'income')
            <span class="income">INCOME</span>
        @else
            <span class="expense">EXPENSE</span>
        @endif
    </td>

    <td class="text-right">
        @if($trx->category?->type === 'income')
            <span class="income">
                {{ number_format($trx->total_amount, 0, ',', '.') }}
            </span>
        @else
            <span class="expense">
                {{ number_format($trx->total_amount, 0, ',', '.') }}
            </span>
        @endif
    </td>

    <td class="text-center">
        {{ $trx->created_at->translatedFormat('d M Y H:i') }}
    </td>
</tr>
@endforeach
</tbody>

<tfoot>
<tr>
    <td colspan="4">TOTAL</td>
    <td class="text-right">
        {{ number_format($transactions->sum('total_amount'), 0, ',', '.') }}
    </td>
    <td></td>
</tr>
</tfoot>

</table>

</body>
</html>