<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name') }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        strong {
            font-weight: 700;
        }

        .content {
            font-family: 'Inter', sans-serif;
            max-width: 700px;
            margin: 0 auto;
            padding: 56px 48px;
            color: #3C4651;
            font-size: 14px;
            line-height: 24px;
            background: #fff;
        }

        p,
        ul,
        h2,
        .linkAsText {
            color: #3C4651;
        }

        .linkAsText {
            text-decoration: none;
        }

        .header {
            margin-bottom: 50px;
        }

        .name {
            color: #212b36;
        }

        p {
            margin-top: 0;
            margin-bottom: 18px;
        }

        ul {
            margin-bottom: 18px;
            padding-left: 28px;
        }

        li {
            margin-bottom: 10px;
        }

        a {
            color: #6658FF;
            word-break: break-word;
        }

        h2 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 14px;
            line-height: 24px;
            font-weight: 600;
        }

        .marker {
            display: list-item;
            margin-left: 20px;
        }

        .italic-bold {
            font-weight: 500;
            font-style: italic;
        }

        .accent {
            color: #6658FF;
        }

        .code {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 16px;
            color: #212b36;
            font-weight: 500;
            background: #F4F6FA;
            border-radius: 8px;
        }
    </style>
</head>
<body>
<div class="wrapper" style="background:#F4F6FA; padding: 56px 0;">
<div class="content">
    {{ $header ?? '' }}
    <div>
        {{ Illuminate\Mail\Markdown::parse($slot) }}
        {{ $subcopy ?? '' }}
        {{ $footer ?? '' }}
    </div>
</div>
</div>
</body>
</html>
