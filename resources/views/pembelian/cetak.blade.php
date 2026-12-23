<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $pembelian->nomor_pembelian }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #111;
            margin: 0;
            padding: 20px;
            background: #f3f4f6;
        }

        .struk {
            max-width: 800px;
            margin: auto;
            padding: 25px;
            background: white;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #111;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 24px;
            margin: 0 0 8px;
        }

        .header h2 {
            font-size: 18px;
            margin: 0;
        }

        .info p {
            margin: 5px 0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 13px;
        }

        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }

        .kanan {
            text-align: right;
        }

        .total {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            margin-top: 15px;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
        }

        .aksi {
            max-width: 800px;
            margin: 0 auto 15px;
            display: flex;
            gap: 10px;
        }

        .aksi button, .aksi a {
            padding: 10px 16px;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .cetak {
            background: #16a34a;
            color: white;
        }

        .kembali {
            background: #e5e7eb;
            color: #111;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .aksi {
                display: none;
            }

            .struk {
                max-width: none;
                margin: 0;
                padding: 0;
            }

            tr {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <div class="aksi">
        <button class="cetak" onclick="window.print()">
            Cetak Struk
        </button>

        <a class="kembali" href="{{ route('pembelian.index') }}">
            Kembali
        </a>
    </div>

    <div class="struk">
        <div class="header">
            <h1>APOTEK</h1>
            <h2>STRUK PEMBELIAN OBAT</h2>
        </div>

        <div class="info">
            <p>
                <strong>Nomor:</strong>
                {{ $pembelian->nomor_pembelian }}
            </p>

            <p>
                <strong>Tanggal:</strong>
                {{ \Carbon\Carbon::parse($pembelian->tanggal_pembelian)->format('d-m-Y') }}
                <p>
                <strong>Jam transaksi:</strong>
                {{ $pembelian->created_at?->format('H:i:s') ?? '-' }}
                </p>
            </p>

            <p>
                <strong>Supplier:</strong>
                {{ $supplier->nama_supplier }}
            </p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Obat / Batch</th>
                    <th>Kedaluwarsa</th>
                    <th>Jumlah</th>
                    <th class="kanan">Harga Beli</th>
                    <th class="kanan">Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($detail as $d)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $obat->get($d->obat_id)?->nama_obat ?? '-' }}
                            <br>
                            Batch: {{ $batch->get($d->id)?->nomor_batch ?? '-' }}
                        </td>

                        <td>
                            {{ $batch->get($d->id)?->tanggal_kedaluwarsa ?? '-' }}
                        </td>

                        <td>{{ $d->jumlah }}</td>

                        <td class="kanan">
                            Rp {{ number_format($d->harga_beli, 2, ',', '.') }}
                        </td>

                        <td class="kanan">
                            Rp {{ number_format($d->subtotal, 2, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            Total: Rp {{ number_format($pembelian->total_harga, 2, ',', '.') }}
        </div>

        @if($pembelian->keterangan)
            <p>
                <strong>Keterangan:</strong>
                {{ $pembelian->keterangan }}
            </p>
        @endif

        <div class="footer">
            Bukti transaksi pembelian obat
        </div>
    </div>

</body>
</html>