<!doctype html>
<html lang="en" style="height: 100%;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Montserrat:wght@700&family=Roboto:wght@100&display=swap');
    </style>
</head>
@php
    $currentDate = \Carbon\Carbon::now()->format('m/d/Y');
@endphp

@foreach($items as $data)
    @include('pdf.checkContent', ['data' => $data])
@endforeach
</html>
