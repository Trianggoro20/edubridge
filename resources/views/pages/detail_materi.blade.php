<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $materi->judul }}</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f5f7fb;
            margin:0;
            padding:30px;
        }

        .container{
            max-width:1000px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,.08);
        }

        h1{
            margin-bottom:15px;
        }

        p{
            color:#555;
            line-height:1.7;
        }

        iframe{
            width:100%;
            height:500px;
            border:none;
            border-radius:10px;
            margin-top:20px;
        }

        .btn{
            display:inline-block;
            margin-top:20px;
            padding:12px 20px;
            background:#2563eb;
            color:white;
            text-decoration:none;
            border-radius:8px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>{{ $materi->judul }}</h1>

    <p>
        {{ $materi->deskripsi }}
    </p>

    @php
        $videoId = '';

        if ($materi->youtube_link) {

            if (str_contains($materi->youtube_link, 'youtu.be/')) {

                $videoId = explode(
                    '?',
                    explode(
                        'youtu.be/',
                        $materi->youtube_link
                    )[1]
                )[0];

            } elseif (str_contains($materi->youtube_link, 'watch?v=')) {

                $videoId = explode(
                    '&',
                    explode(
                        'watch?v=',
                        $materi->youtube_link
                    )[1]
                )[0];
            }
        }
    @endphp

    @if($videoId)

        <iframe
            src="https://www.youtube.com/embed/{{ $videoId }}"
            allowfullscreen>
        </iframe>
        

    @endif

@if($materi->file_modul)

    <br><br>

    <a
        href="{{ asset('storage/' . $materi->file_modul) }}"
        target="_blank"
        class="btn"
    >
        📄 Download Modul PDF
    </a>

@endif

    <a href="{{ route('materi.index') }}" class="btn">
        ← Kembali ke Materi
    </a>

</div>

</body>
</html>