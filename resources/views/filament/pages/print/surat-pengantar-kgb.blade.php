<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Pengantar KGB</title>
    <style>
        @page {
            size: A4;
            margin: 2cm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
        }

        .header-left table {
            width: 100%;
        }

        .header-left td {
            vertical-align: top;
        }

        .title {
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .content {
            margin-top: 1cm;
        }

        .data-table {
            width: 100%;
            margin-left: 1cm;
        }

        .data-table td {
            vertical-align: top;
            padding: 2px 0;
        }

        .label-col {
            width: 180px;
        }

        .colon-col {
            width: 20px;
            text-align: center;
        }

        .currency {
            font-weight: bold;
        }

        .signature {
            margin-top: 2cm;
            margin-left: auto;
            width: 300px;
            text-align: center;
        }

        .signature-name {
            margin-top: 2.5cm;
            font-weight: bold;
            text-decoration: underline;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <!-- Print Controls -->
    <div class="no-print"
        style="position: fixed; top: 10px; right: 10px; background: #eee; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
        <button onclick="window.print()" style="cursor: pointer; padding: 5px 10px; font-weight: bold;">🖨️ Cetak
            Surat</button>
        <button onclick="window.close()" style="cursor: pointer; padding: 5px 10px;">❌ Tutup</button>
    </div>

    <div class="header">
        <div class="header-left">
            <table>
                <tr>
                    <td>Nomor</td>
                    <td>:</td>
                    <td>{{ $nomor_surat }}</td>
                </tr>
                <tr>
                    <td>Lampiran</td>
                    <td>:</td>
                    <td>1 Berkas</td>
                </tr>
                <tr>
                    <td>Perihal</td>
                    <td>:</td>
                    <td><span class="title">PENETAPAN GAJI BERKALA</span><br>Atas Nama {{ $submission->user->name }}
                    </td>
                </tr>
            </table>
        </div>
        <div class="header-right">
            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </div>
    </div>

    <div class="recipient" style="margin-bottom: 1cm;">
        KEPADA &nbsp;&nbsp;&nbsp;&nbsp;: &nbsp;<strong>Yth. Rektor Universitas Gajayana</strong><br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Di</strong><br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong
            style="text-decoration: underline;">Malang</strong>
    </div>

    <div class="content">
        <p>Dengan hormat,</p>
        <p>Dengan ini diberitahukan bahwa berdasarkan hasil penilaian pelaksanaan pekerjaan dan dipenuhinya masa kerja
            dan syarat-syarat lainnya kepada :</p>

        <table class="data-table">
            <tr>
                <td class="label-col">01. N a m a</td>
                <td class="colon-col">:</td>
                <td style="text-transform: uppercase;">{{ $submission->user->name }}</td>
            </tr>
            <tr>
                <td class="label-col">02. Nomor Induk Staf</td>
                <td class="colon-col">:</td>
                <td>{{ $submission->user->nip }}</td>
            </tr>
            <tr>
                <td class="label-col">03. Pangkat / Golongan</td>
                <td class="colon-col">:</td>
                <td style="text-transform: uppercase;">{{ $submission->user->currentGrade?->grade ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label-col">04. Tahun Masuk</td>
                <td class="colon-col">:</td>
                <td>{{ $submission->user->join_date ? \Carbon\Carbon::parse($submission->user->join_date)->isoFormat('DD MMMM Y') : '-' }}
                </td>
            </tr>
            <tr>
                <td class="label-col">05. Status</td>
                <td class="colon-col">:</td>
                <td style="text-transform: uppercase;">PEGAWAI TETAP YAYASAN</td>
            </tr>
            <tr>
                <td class="label-col">06. Masa Kerja</td>
                <td class="colon-col">:</td>
                <td style="text-transform: uppercase;">{{ $submission->user->currentGrade?->years ?? 0 }} TAHUN 00 BULAN
                </td>
            </tr>
            <tr>
                <td class="label-col">07. Unit Kerja</td>
                <td class="colon-col">:</td>
                <td style="text-transform: uppercase;">{{ $submission->user->unit_kerja }}</td>
            </tr>
            <tr>
                <td class="label-col">08. Gaji Pokok Lama</td>
                <td class="colon-col">:</td>
                <td class="currency">Rp. {{ number_format($submission->old_salary, 0, ',', '.') }}</td>
            </tr>
        </table>

        <p style="margin: 1cm 0 1cm 1cm;">
            (Berdasarkan Surat Keputusan Penyesuaian Gaji Pokok Pegawai Nomor : 081/P4KG/XI/2002,tanggal 29 Nopember
            2002)
        </p>

        <p>Dapat diberikan kenaikan gaji berkala hingga memperoleh :</p>

        <table class="data-table">
            <tr>
                <td class="label-col">09. Gaji Pokok Baru</td>
                <td class="colon-col">:</td>
                <td class="currency">Rp. {{ number_format($submission->new_salary, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label-col">10. Berdasarkan masa kerja</td>
                <td class="colon-col">:</td>
                <td style="text-transform: uppercase;">{{ (($submission->user->currentGrade?->years ?? 0) + 2) }} TAHUN
                    00
                    BULAN</td>
            </tr>
            <tr>
                <td class="label-col">11. Dalam Pangkat/Gol.</td>
                <td class="colon-col">:</td>
                <td style="text-transform: uppercase;">{{ $submission->user->currentGrade?->grade ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label-col">12. Mulai tanggal</td>
                <td class="colon-col">:</td>
                <td style="text-transform: uppercase; font-weight: bold;">
                    {{ \Carbon\Carbon::parse($submission->tmt_target)->isoFormat('DD MMMM Y') }}
                </td>
            </tr>
        </table>

        <p>Demikian atas perhatiannya, kami ucapkan terima kasih.</p>

        <div class="signature">
            <p>Ketua,</p>
            <div class="signature-name">Prof. Dr. MOHAMMAD SALEH, SE, MM.</div>
        </div>
    </div>
</body>

</html>