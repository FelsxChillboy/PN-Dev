<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sertifikat Anggota</title>
    <style>
        @page {
            margin: 20px;
            padding: 0;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 0;
        }
        .certificate-wrapper {
            width: 100%;
            height: 100%;
            border: 8px solid #1a56db;
            box-sizing: border-box;
            padding: 30px;
            text-align: center;
            position: relative;
        }
        .certificate-wrapper::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            bottom: 10px;
            border: 2px solid #1a56db;
            pointer-events: none;
        }
        h1 {
            font-size: 28px;
            color: #1a56db;
            margin-bottom: 5px;
            margin-top: 10px;
        }
        .subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 30px;
        }
        .content {
            font-size: 14px;
            line-height: 1.8;
            margin: 30px 0;
        }
        .name {
            font-size: 28px;
            font-weight: bold;
            color: #000;
            margin: 20px 0;
            text-transform: uppercase;
        }
        .member-number {
            font-size: 16px;
            color: #1a56db;
            font-weight: bold;
            margin: 10px 0;
        }
        .details {
            font-size: 13px;
            color: #555;
            margin: 20px 0;
        }
        .footer {
            margin-top: 50px;
            font-size: 12px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="certificate-wrapper">
        <h1>SERTIFIKAT KEPESERTAAN</h1>
        <div class="subtitle">PAC PAGAR NUSA KEMANG</div>

        <div class="content">
            Diberikan kepada:
        </div>

        <div class="name">{{ $member->name }}</div>

        <div class="member-number">
            Nomor Anggota: {{ $member->member_number }}
        </div>

        <div class="details">
            @if($member->birth_place || $member->birth_date)
                Tempat/Tgl Lahir: {{ $member->birth_place ?: '-' }}{{ $member->birth_date ? ', ' . $member->birth_date->format('d/m/Y') : '' }}<br>
            @endif
            @if($member->position)
                {{ $member->position }}<br>
            @endif
            @if($member->join_date)
                Bergabung sejak: {{ $member->join_date->format('d F Y') }}
            @endif
        </div>

        <div class="footer">
            Sertifikat ini diterbitkan oleh sistem PAC PAGAR NUSA KEMANG<br>
            Dokumen ini telah terverifikasi secara elektronik.
        </div>
    </div>
</body>
</html>
