<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Notifikasi Output ≤ 50%</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    /* Minimal CSS - safe untuk email (gunakan inline style juga untuk kompatibilitas) */
    body {
      margin: 0;
      padding: 0;
      background: #CFCFCFFF;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      color: #333;
    }

    .container {
      width: 100%;
      padding: 28px 16px;
    }

    .card {
      max-width: 680px;
      margin: 0 auto;
      background: #ffffff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 6px 18px rgba(16, 24, 40, 0.06);
    }

    .header {
      background: #0f172a;
      color: #fff;
      padding: 20px 24px;
      text-align: left;
    }

    .header h1 {
      margin: 0;
      font-size: 18px;
      font-weight: 600;
    }

    .content {
      padding: 20px 24px;
      font-size: 15px;
      line-height: 1.5;
      color: #1f2937;
    }

    .muted {
      color: #6b7280;
      font-size: 13px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 12px;
    }

    th,
    td {
      padding: 10px 12px;
      text-align: left;
      border-bottom: 1px solid #eef2f7;
      font-size: 14px;
    }

    th {
      background: #f8fafc;
      color: #111827;
      font-weight: 600;
    }

    .pct {
      font-weight: 700;
    }

    .danger {
      color: #b91c1c;
    }

    /* untuk persen rendah */
    .footer {
      background: #f8fafc;
      padding: 14px 20px;
      text-align: center;
      color: #6b7280;
      font-size: 13px;
    }

    @media only screen and (max-width:480px) {
      .card {
        border-radius: 6px;
      }

      th,
      td {
        padding: 10px 8px;
        font-size: 13px;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="card" role="article" aria-label="Notifikasi Output ≤ 50%">
      <div class="header">
        <h1>Notifikasi: Karyawan dengan Output ≤ 50%</h1>
      </div>

      <div class="content">
        <p>Halo,</p>

        <p class="muted">Berikut daftar karyawan dengan output mencapai 50% atau kurang dari target. Mohon tindak lanjut sesuai kebijakan perusahaan.</p>

        <!-- Table -->
        <table role="table" aria-label="Daftar Karyawan">
          <thead>
            <tr>
              <th style="width:6%;">NO</th>
              <th style="width:46%;">Nama Karyawan</th>
              <th style="width:24%;">Target</th>
              <th style="width:24%;">Output</th>
              <th style="width:20%;">Persentase</th>
            </tr>
          </thead>
          <tbody>
            @php
              $rows = [
                  ['no'=>2, 'nama'=>'Budi', 'target'=>1000000, 'output'=>420000, 'pct'=>42],
                  ['no'=>10,'nama'=>'Nopri','target'=>1000000,'output'=>300000,'pct'=>30],
                ];
            @endphp

            @if(!empty($rows) && count($rows) > 0)
            @php
            $i = 1;
            @endphp
            @foreach($rows as $r)
            
            <tr>
              <td style="padding-top:12px; padding-bottom:12px;">{{ $i }}</td>
              <td>{{ $r['nama'] }}</td>
              <td>Rp {{ number_format($r['target'],0,',','.') }}</td>
              <td>Rp {{ number_format($r['output'],0,',','.') }}</td>
              <td class="pct">
                <span class="{{ ($r['pct'] <= 50) ? 'danger' : '' }}">
                  {{ (is_numeric($r['pct'])) ? rtrim(rtrim(number_format($r['pct'],2,',','.'), '0'), ',') . '%' : $r['pct'] }}
                </span>
              </td>
            </tr>
            @php
            $i++;
            @endphp
            @endforeach
            @else
            <tr>
              <td colspan="5" style="padding:18px; text-align:center; color:#6b7280;">
                Tidak ada data yang memenuhi kriteria (≤ 50%).
              </td>
            </tr>
            @endif
          </tbody>
        </table>

        <p style="margin-top:18px;">Silakan <strong>cek & follow-up</strong> pada karyawan di atas. Terima kasih.</p>

        <p style="margin-top:6px;">Salam,<br><strong> Alfin Cahyo Wibisono, S.Kom.</strong></p>
      </div>

      <div class="footer">
        Notifikasi otomatis — Generated on {{ \Carbon\Carbon::now()->format('d M Y H:i') }}
        <hr>
        This email was sent automatically. Please do not reply.
        <br>
        copyright &copy; Alfin Cahyo Wibisono. All rights reserved.
      </div>
    </div>
  </div>
</body>

</html>