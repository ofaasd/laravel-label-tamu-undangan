<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Nama Tamu BKMI</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            background: #fff;
            color: #222;
            margin: 8px;
            padding: 0;
        }

        /* ── Grid stiker: 2 kolom, 5 baris per halaman ── */
        .sticker-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }

        .sticker-row {
            display: table-row;
        }

        .sticker-cell {
            display: table-cell;
            width: 50%;
            padding: 3px 4px;
            vertical-align: top;
        }

        /* ── Satu kotak stiker ── */
        .sticker {
            width: 9cm;
            height: 3cm;
            border: 1.5px solid #1a5276;
            border-radius: 3px;
            padding: 4px 5px;
            position: relative;
            background: #fff;
            overflow: hidden;
            display: inline-block;
            vertical-align: middle;
        }

        .sticker-number {
            position: absolute;
            top: 6px;
            right: 8px;
            font-size: 8pt;
            color: #aaa;
        }

        .sticker-name {
            font-size: 18pt;
            font-weight: bold;
            color: #1a5276;
            margin-bottom: 1px;
            line-height: 1.0;
        }

        .sticker-name span {
            font-size: 20pt;
            font-weight: normal;
            color: #555;
        }

        .sticker-sub {
            font-size: 8pt;
            color: #555;
            font-style: italic;
        }

        .sticker-divider {
            border: none;
            border-top: 1px dashed #ccc;
            margin: 5px 0;
        }

        .sticker-meta {
            font-size: 18pt;
            color: #777;
            line-height: 1.0;
        }

        /* kosong ketika no_induk/alamat tidak ada */
        .meta-label { font-weight: bold; color: #555; }

        /* ── Header halaman ── */
        .page-header {
            text-align: center;
            margin-bottom: 6px;
            padding-bottom: 4px;
            border-bottom: 2px solid #1a5276;
        }

        .page-header h1 {
            font-size: 18pt;
            font-weight: bold;
            color: #1a5276;
            letter-spacing: 1px;
        }

        .page-header p {
            font-size: 9pt;
            color: #777;
            margin-top: 3px;
        }

        /* ── Footer ── */
        .page-footer {
            text-align: center;
            font-size: 8pt;
            color: #aaa;
            margin-top: 6px;
            border-top: 1px solid #ddd;
            padding-top: 3px;
        }

        /* ── Empty state ── */
        .empty-state {
            text-align: center;
            padding: 60px 0;
            color: #aaa;
            font-size: 12pt;
        }
    </style>
</head>
<body>

    {{-- Header --}}
    <!-- <div class="page-header">
        <h1>DAFTAR NAMA TAMU</h1>
        <p>BKMI &mdash; Dicetak: {{ now()->isoFormat('D MMMM Y') }}</p>
    </div> -->

    @if($tamus->isEmpty())
        <div class="empty-state">Belum ada data tamu.</div>
    @else

        {{-- Chunk menjadi pasangan 2 per baris --}}
        @php $chunks = $tamus->chunk(2); @endphp

        <table style="width:100%; border-collapse:collapse;">
            @foreach($chunks as $row)
            <tr>
                @foreach($row as $tamu)
                <td style="width:50%; padding:2px 2px; vertical-align:top; text-align:center;">
                    <div class="sticker" style="text-align:center;">
                        <!-- <span class="sticker-number">#{{ $tamu->id }}</span> -->

                        <div class="sticker-name" style="text-align:center;">
                            @php
                                $words = explode(' ', trim($tamu->nama));
                                if (count($words) > 4) {
                                    $firstFour = array_slice($words, 0, 4);
                                    $remaining = array_slice($words, 4);
                                    $initials = array_map(fn($word) => substr($word, 0, 1) . '.', $remaining);
                                    $displayName = implode(' ', array_merge($firstFour, $initials));
                                } else {
                                    $displayName = $tamu->nama;
                                }
                            @endphp
                            {{ $displayName }} <br />
                            @if($tamu->kelas)
                                <div style="font-weight:normal; font-size:11pt; color:#555; margin-top:2px;">({{ $tamu->kelas }})</div>
                            @endif
                        </div>
                        

                        @if($tamu->alamat)
                        <hr class="sticker-divider">
                        <div class="sticker-meta" style="font-size:18pt; text-align:center;">
                            @if($tamu->alamat)
                                {{ $tamu->alamat }}
                            @endif
                        </div>
                        @endif
                    </div>
                </td>
                @endforeach

                {{-- Jika baris ganjil, isi sel kosong agar rapi --}}
                @if($row->count() === 1)
                <td style="width:50%;"></td>
                @endif
            </tr>
            @endforeach
        </table>

    @endif

    {{-- Footer --}}
    <div class="page-footer">
        Total: {{ $tamus->count() }} tamu &mdash; {{ config('app.name') }}
    </div>

</body>
</html>
