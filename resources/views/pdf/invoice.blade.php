<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Invoice Transaksi</title>

<style>
    body {
        font-family: DejaVu Sans;
        font-size: 12px;
        color: #000;
    }

    .container {
        width: 100%;
    }

    .header-table {
        width: 100%;
        margin-bottom: 20px;
    }

    .header-table td {
        padding: 4px 0;
    }

    .title {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .info-table th {
        background-color: #f2f2f2;
        border: 1px solid #000;
        padding: 8px;
        text-align: left;
    }

    .info-table td {
        border: 1px solid #000;
        padding: 8px;
    }

    .text-right {
        text-align: right;
    }

    .total-box {
        margin-top: 20px;
        width: 100%;
    }

    .total-box td {
        padding: 6px;
    }

    .grand-total {
        font-size: 16px;
        font-weight: bold;
    }

    .footer {
        margin-top: 50px;
        width: 100%;
    }

    .signature {
        text-align: right;
    }
</style>
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="title">INVOICE TRANSAKSI</div>

    <table class="header-table">
        <tr>
            <td width="15%"><strong>Kode</strong></td>
            <td width="85%">: {{ $transaction->transaction_code }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal</strong></td>
            <td>
                :   {{ now()->setTimezone('Asia/Jakarta')
                    ->translatedFormat('d F Y - H:i') }} WIB
            </td>
        </tr>
    </table>

    <hr>

    <!-- DETAIL TABLE -->
    <table class="info-table">
        <thead>
            <tr>
                <th width="30%">Name</th>
                <th width="40%">Kategori</th>
                <th width="30%" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $transaction->user?->name }}</td>
                <td>{{ $transaction->category?->name }}</td>
                <td class="text-right">
                    Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <!-- TOTAL SECTION -->
    <table class="total-box">
        <tr>
            <td width="70%"></td>
            <td width="30%" class="text-right grand-total">
                TOTAL: Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <!-- FOOTER -->
    <table class="footer">
        <tr>
            <td width="70%"></td>
            <td width="30%" class="signature">
                Hormat Kami,<br><br><br>
                ______________________
            </td>
        </tr>
    </table>

</div>

</body>
</html>