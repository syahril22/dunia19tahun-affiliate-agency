<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        @page { margin: 28px 34px 50px 34px; }
        * { font-family: DejaVu Sans, Arial, sans-serif; }
        body { font-size: 10.5px; color: #20243a; margin: 0; }
        .kop { width: 100%; border-bottom: 3px solid #635bff; padding-bottom: 10px; margin-bottom: 14px; }
        .kop td { vertical-align: middle; }
        .logo { width: 46px; height: 46px; background: #635bff; color: #fff; font-size: 24px; font-weight: bold; text-align: center; line-height: 46px; border-radius: 10px; }
        .company { font-size: 17px; font-weight: bold; color: #20243a; }
        .tagline { color: #635bff; font-size: 10px; font-weight: bold; letter-spacing: .5px; }
        .contact { color: #6b7088; font-size: 9.5px; margin-top: 2px; }
        h1 { font-size: 15px; text-align: center; margin: 4px 0 2px; text-transform: uppercase; letter-spacing: .5px; }
        .subtitle { text-align: center; color: #6b7088; margin-bottom: 12px; }
        .meta { width: 100%; margin-bottom: 10px; color: #4a4f66; }
        .summary { width: 100%; border-collapse: separate; border-spacing: 6px 0; margin: 0 -6px 14px; }
        .summary td { background: #f3f2ff; border-radius: 6px; padding: 8px 10px; }
        .summary .label { color: #6b7088; font-size: 9px; }
        .summary .value { font-size: 13px; font-weight: bold; color: #635bff; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #635bff; color: #fff; font-size: 9.5px; text-align: left; padding: 7px 6px; }
        table.data td { padding: 6px; border-bottom: 1px solid #e6e8f0; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #fafbfe; }
        .center { text-align: center; }
        .right { text-align: right; }
        .muted { color: #8b90a5; }
        .badge { padding: 2px 7px; border-radius: 8px; font-size: 9px; font-weight: bold; }
        .b-green { background: #e5f8ee; color: #12a150; }
        .b-gray { background: #eef0f5; color: #6b7088; }
        .b-orange { background: #fff1e0; color: #c26a00; }
        .sign { width: 100%; margin-top: 30px; }
        .sign td { width: 50%; vertical-align: top; }
        .footer { position: fixed; bottom: -32px; left: 0; right: 0; font-size: 8.5px; color: #8b90a5; border-top: 1px solid #e6e8f0; padding-top: 5px; }
        .preview-bar { background: #20243a; color: #fff; padding: 10px 16px; font-size: 12px; margin: -28px -34px 18px; }
        .empty { text-align: center; padding: 20px; color: #8b90a5; }
        body.preview { padding: 28px 34px; max-width: 1100px; margin: 0 auto; }
    </style>
</head>
<body class="{{ ! empty($isPreview) ? 'preview' : '' }}">
    @if (! empty($isPreview))
        <div class="preview-bar">Mode preview HTML — gunakan tombol "Lihat PDF" untuk versi PDF.</div>
    @endif

    <div class="footer">
        <table width="100%"><tr>
            <td>{{ $profile->company_name ?? 'Dunia19Tahun' }} · {{ $title }}</td>
            <td class="right">Dicetak {{ $printedAt->translatedFormat('d F Y H:i') }} WIB oleh {{ $printedBy }}</td>
        </tr></table>
    </div>

    {{-- Kop laporan --}}
    <table class="kop">
        <tr>
            <td style="width:56px;"><div class="logo">A</div></td>
            <td>
                <div class="company">{{ $profile->company_name ?? 'Dunia19Tahun' }}</div>
                <div class="tagline">{{ strtoupper($profile->tagline ?? 'AFFILIATE AGENCY') }}</div>
                <div class="contact">
                    {{ $profile->address ?? '' }}
                    @if ($profile?->email) · {{ $profile->email }} @endif
                    @if ($profile?->phone) · {{ $profile->phone }} @endif
                </div>
            </td>
        </tr>
    </table>

    <h1>{{ $title }}</h1>
    <div class="subtitle">
        Per tanggal {{ $printedAt->translatedFormat('d F Y') }}
        @if (! empty($filters))
            · Filter:
            @foreach ($filters as $key => $value)
                {{ ['status' => 'Status', 'category' => 'Kategori', 'platform' => 'Platform', 'date_from' => 'Dari', 'date_to' => 'Sampai'][$key] ?? $key }}: <strong>{{ ucfirst($value) }}</strong>@if (! $loop->last), @endif
            @endforeach
        @endif
    </div>

    <table class="summary">
        <tr>
            @foreach ($summary as $label => $value)
                <td>
                    <div class="label">{{ $label }}</div>
                    <div class="value">{{ $value }}</div>
                </td>
            @endforeach
        </tr>
    </table>

    <table class="data">
        @if ($type === 'articles')
            <thead><tr>
                <th class="center" style="width:24px;">No</th><th>Judul Artikel</th><th>Kategori</th><th>Penulis</th><th>Status</th><th>Tgl. Publikasi</th><th class="right">Kata</th>
            </tr></thead>
            <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $row->title }}</strong><br><span class="muted">{{ \Illuminate\Support\Str::limit($row->excerpt, 110) }}</span></td>
                    <td>{{ $row->category }}</td>
                    <td>{{ $row->author }}</td>
                    <td><span class="badge {{ $row->status === 'Publish' ? 'b-green' : 'b-gray' }}">{{ $row->status }}</span></td>
                    <td>{{ optional($row->published_at)->format('d/m/Y H:i') ?? '-' }}</td>
                    <td class="right">{{ number_format(str_word_count(strip_tags($row->content)), 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">Tidak ada data.</td></tr>
            @endforelse
            </tbody>

        @elseif ($type === 'services')
            <thead><tr>
                <th class="center" style="width:24px;">No</th><th>Nama Layanan</th><th>Kategori</th><th class="right">Harga</th><th>Satuan</th><th>Status</th>
            </tr></thead>
            <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $row->name }}</strong><br><span class="muted">{{ $row->short_description }}</span></td>
                    <td>{{ $row->category }}</td>
                    <td class="right">{{ $row->formatted_price }}</td>
                    <td>{{ $row->price_unit }}</td>
                    <td><span class="badge {{ $row->is_active ? 'b-green' : 'b-gray' }}">{{ $row->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">Tidak ada data.</td></tr>
            @endforelse
            </tbody>

        @elseif ($type === 'affiliate-accounts')
            <thead><tr>
                <th class="center" style="width:24px;">No</th><th>Nama Akun</th><th>Username</th><th>Platform</th><th>Niche</th><th>Target Audiens</th><th>Penanggung Jawab</th><th class="right">Target/Bln</th><th>Status</th>
            </tr></thead>
            <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $row->account_name }}</strong></td>
                    <td>{{ $row->username }}</td>
                    <td>{{ $row->platform }}</td>
                    <td>{{ $row->niche }}</td>
                    <td>{{ $row->target_audience }}</td>
                    <td>{{ $row->responsible_person }}</td>
                    <td class="right">{{ number_format($row->monthly_target, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $row->status === 'Aktif' ? 'b-green' : 'b-orange' }}">{{ $row->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="9" class="empty">Tidak ada data.</td></tr>
            @endforelse
            </tbody>

        @elseif ($type === 'galleries')
            <thead><tr>
                <th class="center" style="width:24px;">No</th><th>Judul Foto</th><th>Kategori</th><th>Tanggal</th><th>Keterangan</th>
            </tr></thead>
            <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $row->title }}</strong></td>
                    <td>{{ $row->category }}</td>
                    <td>{{ optional($row->taken_at)->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($row->description, 120) ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">Tidak ada data.</td></tr>
            @endforelse
            </tbody>

        @elseif ($type === 'employees')
            <thead><tr>
                <th class="center" style="width:24px;">No</th><th>Nama</th><th>Jabatan</th><th>Email</th><th>Telepon</th><th>Bergabung</th><th class="center">Akun</th><th>Status</th>
            </tr></thead>
            <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $row->name }}</strong></td>
                    <td>{{ $row->position }}</td>
                    <td>{{ $row->email ?: '-' }}</td>
                    <td>{{ $row->phone ?: '-' }}</td>
                    <td>{{ optional($row->joined_at)->format('d/m/Y') ?? '-' }}</td>
                    <td class="center">{{ $row->affiliate_accounts_count }}</td>
                    <td><span class="badge {{ $row->status === 'Aktif' ? 'b-green' : 'b-gray' }}">{{ $row->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="8" class="empty">Tidak ada data.</td></tr>
            @endforelse
            </tbody>
        @endif
    </table>

    <table class="sign">
        <tr>
            <td></td>
            <td class="center">
                {{ \Illuminate\Support\Str::before($profile->address ?? 'Tangerang', ',') }}, {{ $printedAt->translatedFormat('d F Y') }}<br>
                Mengetahui,<br><br><br><br><br>
                <strong><u>{{ $profile->owner_name ?? $printedBy }}</u></strong><br>
                <span class="muted">Pemilik {{ $profile->company_name ?? 'Dunia19Tahun' }}</span>
            </td>
        </tr>
    </table>
</body>
</html>
