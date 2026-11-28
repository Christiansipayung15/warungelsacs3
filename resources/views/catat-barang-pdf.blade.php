<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Catat Barang — WarungCS</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #0f172a;
            background: #e2e8f0;
            margin: 0;
            padding: 28px;
        }
        .sheet {
            max-width: 820px;
            margin: 0 auto;
            background: #ffffff;
            border: 2px solid #4338ca;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 18px 36px -14px rgba(15, 23, 42, 0.2);
        }
        .top-accent {
            height: 8px;
            background: linear-gradient(90deg, #4f46e5, #0ea5e9, #10b981);
        }
        .toolbar {
            display: flex;
            justify-content: flex-end;
            padding: 12px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .btn-print {
            background: #4338ca;
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-print:hover {
            background: #3730a3;
        }
        .hero-header {
            background: linear-gradient(135deg, #4f46e5 0%, #312e81 100%);
            color: #ffffff;
            padding: 28px 24px;
            text-align: center;
            border-bottom: 4px solid #c7d2fe;
        }
        .brand-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.35);
            padding: 4px 14px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .brand-title {
            margin: 0;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        .brand-subtitle {
            margin: 6px 0 14px;
            font-size: 14px;
            color: #e0e7ff;
            font-weight: 500;
        }
        .datetime-pill {
            display: inline-block;
            background: #1e1b4b;
            border: 1px solid #818cf8;
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 12px;
            color: #f8fafc;
        }
        .content {
            padding: 24px;
        }
        .summary-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #eef2ff;
            border: 1.5px solid #818cf8;
            border-left: 5px solid #4338ca;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 13px;
            color: #1e1b4b;
        }
        .table-wrap {
            border: 1.5px solid #94a3b8;
            border-radius: 10px;
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }
        thead th {
            background: #e0e7ff;
            color: #1e1b4b;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11.5px;
            letter-spacing: 0.05em;
            padding: 12px 14px;
            border-bottom: 2px solid #4338ca;
            border-right: 1px solid #cbd5e1;
            text-align: left;
        }
        thead th:last-child {
            border-right: none;
        }
        tbody td {
            padding: 11px 14px;
            border-bottom: 1px solid #cbd5e1;
            border-right: 1px solid #e2e8f0;
            color: #0f172a;
        }
        tbody td:last-child {
            border-right: none;
        }
        tbody tr:last-child td {
            border-bottom: none;
        }
        tbody tr:nth-child(even) td {
            background: #f8faff;
        }
        .col-no {
            width: 72px;
            text-align: center !important;
            font-weight: 700;
            color: #312e81;
        }
        .empty-row {
            text-align: center !important;
            padding: 24px !important;
            color: #64748b !important;
        }
        .footer {
            padding: 14px 24px;
            background: #f1f5f9;
            border-top: 1.5px solid #cbd5e1;
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #475569;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .sheet {
                border: 1.5px solid #4338ca;
                border-radius: 10px;
                box-shadow: none;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
            .top-accent,
            .hero-header,
            .datetime-pill,
            .summary-bar,
            thead th,
            tbody tr:nth-child(even) td,
            .footer {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="sheet">
        <div class="top-accent"></div>

        <div class="toolbar no-print">
            <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>

        <div class="hero-header">
          
            <h1 class="brand-title">WarungCS</h1>
       
            <div class="datetime-pill">
                Tanggal &amp; Waktu: <strong>{{ now()->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</strong>
            </div>
        </div>

        <div class="content">
            <div class="summary-bar">
               
                <span>Total Barang: <strong>{{ $items->count() }}</strong></span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th>Nama Barang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $index => $item)
                            <tr>
                                <td class="col-no">{{ $index + 1 }}</td>
                                <td>{{ $item->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="empty-row">Belum ada nama barang yang dicatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="footer">
           
           
        </div>
    </div>

    <script>
        window.addEventListener('load', () => {
            setTimeout(() => window.print(), 250);
        });
    </script>
</body>
</html>