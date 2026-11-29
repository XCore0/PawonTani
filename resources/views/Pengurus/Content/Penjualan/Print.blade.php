<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Penjualan {{ $kelompok?->nama_kelompok ?? 'Kelompok Tani' }} - PawonTani</title>
  <style>
    *{box-sizing:border-box}
    body{font-family:Arial,Helvetica,sans-serif;color:#1A2D10;margin:0;padding:28px;background:#fff;font-size:11px}
    h1{font-size:22px;margin:0 0 5px}
    h2{font-size:14px;margin:20px 0 9px;color:#1A2D10}
    p{margin:0;color:#526647;line-height:1.5}
    .brand{display:flex;align-items:center;gap:12px;border-bottom:2px solid #4D9830;padding-bottom:14px;margin-bottom:16px}
    .brand img{width:54px;height:54px;object-fit:contain}
    .meta{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin:12px 0 18px}
    .meta div{background:#F5F8F1;border:1px solid #E4F0D6;border-radius:8px;padding:9px}
    .meta strong{display:block;font-size:10px;color:#6B7F5B;margin-bottom:4px}
    .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin:12px 0 18px}
    .stat{border:1px solid #E4F0D6;border-radius:8px;padding:10px}
    .stat span{display:block;color:#6B7F5B;font-size:9px;margin-bottom:5px;text-transform:uppercase}
    .stat b{font-size:15px}
    table{width:100%;border-collapse:collapse;margin:7px 0 16px;page-break-inside:auto}
    thead{display:table-header-group}
    tr{page-break-inside:avoid;page-break-after:auto}
    th{background:#EBF6E0;color:#365A27;text-transform:uppercase;font-size:9px;letter-spacing:.04em;text-align:left}
    th,td{border:1px solid #DDE9D2;padding:7px 8px;vertical-align:top}
    td{color:#3E5234}
    tfoot td{background:#F5F8F1;font-weight:bold;color:#1A2D10}
    .text-right{text-align:right}
    .muted{color:#6B7F5B;font-size:9px}
    .footer{margin-top:24px;padding-top:10px;border-top:1px solid #E4F0D6;color:#839676;font-size:9px;text-align:right}
    .no-print{margin-bottom:15px;display:flex;justify-content:flex-end;gap:8px}
    .no-print button{border:0;border-radius:8px;padding:9px 13px;background:#4D9830;color:#fff;font-weight:bold;cursor:pointer}
    .no-print a{border:1px solid #C5DFB0;border-radius:8px;padding:8px 13px;color:#365A27;text-decoration:none}
    @media print{body{padding:0 6mm}.no-print{display:none}@page{size:A4 landscape;margin:12mm}}
  </style>
</head>
<body>
  <div class="no-print"><a href="javascript:window.close()">Tutup</a><button type="button" onclick="window.print()">Cetak / Simpan PDF</button></div>
  <div class="brand">
    <img src="{{ asset('images/Logo2.png') }}" alt="PawonTani">
    <div>
      <h1>Laporan Penjualan Kelompok Tani</h1>
      <p><strong>{{ $kelompok?->nama_kelompok ?? 'Kelompok Tani' }}</strong> · PawonTani</p>
      <p class="muted">Periode {{ $tanggalMulai->translatedFormat('d F Y') }} sampai {{ $tanggalSelesai->translatedFormat('d F Y') }}@if($searchQuery !== '') · Filter pencarian: "{{ $searchQuery }}"@endif</p>
    </div>
  </div>

  <div class="meta">
    <div><strong>Alamat Kelompok</strong>{{ $kelompok?->alamat ?: '-' }}</div>
    <div><strong>Dicetak Oleh</strong>{{ $pengurus->nama }} · {{ now()->translatedFormat('d F Y, H:i') }}</div>
  </div>

  <div class="stats">
    <div class="stat">
      <span>Total Transaksi</span>
      <b>{{ number_format($stats['transaksi'], 0, ',', '.') }}</b>
      <p class="muted">{{ number_format($stats['lunas_count'], 0, ',', '.') }} lunas · {{ number_format($stats['belum_lunas_count'], 0, ',', '.') }} belum lunas</p>
    </div>
    <div class="stat">
      <span>Berat Terjual (Satuan kg)</span>
      <b>{{ number_format($stats['berat_kg'], 2, ',', '.') }} kg</b>
      <p class="muted">Tidak termasuk transaksi dibatalkan</p>
    </div>
    <div class="stat">
      <span>Total Nilai Penjualan</span>
      <b>Rp{{ number_format($stats['total_penjualan'], 0, ',', '.') }}</b>
      <p class="muted">Akumulasi nilai transaksi</p>
    </div>
    <div class="stat">
      <span>Sudah Dibayar / Sisa</span>
      <b>Rp{{ number_format($stats['total_dibayar'], 0, ',', '.') }}</b>
      <p class="muted">Sisa tagihan: Rp{{ number_format($stats['sisa_pembayaran'], 0, ',', '.') }}</p>
    </div>
  </div>

  <h2>Rincian Transaksi Penjualan ({{ $penjualan->count() }})</h2>
  <table>
    <thead>
      <tr>
        <th style="width:28px">No</th>
        <th>Tanggal</th>
        <th>Kode Transaksi</th>
        <th>Pembeli</th>
        <th>Komoditas & Sumber</th>
        <th>Pencatat / Penjual</th>
        <th class="text-right">Jumlah</th>
        <th class="text-right">Harga / Satuan</th>
        <th class="text-right">Total</th>
        <th class="text-right">Terbayar</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse($penjualan as $item)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $item->tanggal_transaksi?->translatedFormat('d M Y') ?? '-' }}</td>
          <td>{{ $item->kode_transaksi ?: $item->id_penjualan }}</td>
          <td>{{ $item->nama_pembeli ?: '-' }}</td>
          <td>
            <strong>{{ $item->komoditas?->nama_komoditas ?: $item->nama_produk }}</strong>
            <div class="muted">{{ $item->panen?->kode_panen ?? ($item->id_produk ? 'Marketplace' : 'Transaksi Mobile') }}</div>
          </td>
          <td>{{ $item->pencatat?->nama ?? $item->penjual?->nama ?? '-' }}</td>
          <td class="text-right">{{ number_format((float) $item->jumlah, 2, ',', '.') }} {{ $item->satuan }}</td>
          <td class="text-right">Rp{{ number_format((float) $item->harga_satuan, 0, ',', '.') }}</td>
          <td class="text-right">Rp{{ number_format((float) $item->total_harga, 0, ',', '.') }}</td>
          <td class="text-right">Rp{{ number_format((float) $item->total_dibayar, 0, ',', '.') }}</td>
          <td>{{ $item->status_label }}</td>
        </tr>
      @empty
        <tr><td colspan="11">Belum ada transaksi penjualan pada periode dan filter ini.</td></tr>
      @endforelse
    </tbody>
    @if($penjualan->isNotEmpty())
      <tfoot>
        <tr>
          <td colspan="6" class="text-right">Total Keseluruhan</td>
          <td class="text-right">{{ number_format($stats['berat_kg'], 2, ',', '.') }} kg</td>
          <td></td>
          <td class="text-right">Rp{{ number_format($stats['total_penjualan'], 0, ',', '.') }}</td>
          <td class="text-right">Rp{{ number_format($stats['total_dibayar'], 0, ',', '.') }}</td>
          <td>Sisa: Rp{{ number_format($stats['sisa_pembayaran'], 0, ',', '.') }}</td>
        </tr>
      </tfoot>
    @endif
  </table>

  <div class="footer">Dokumen Penjualan dihasilkan oleh PawonTani · {{ now()->translatedFormat('d F Y H:i') }}</div>
  <script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 400); });</script>
</body>
</html>
