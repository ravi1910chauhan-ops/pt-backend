<body style="font-family: 'Courier Prime', monospace; height: 100%; margin: 0; padding: 14px 20px;">
@php
    $amount = number_format($data->amount, 2);
    $wholeAmount = floor($data->amount);
    $decimalAmount = (int)($data->amount - $wholeAmount)
    $geoService = new \App\Services\Geo\GeoService;
    $currentDate = date('m/d/Y', $geoService->getUserTimestamp(strtotime($currentDate)));
@endphp
<table style="width: 100%; margin-top: 25px;">
    <thead>
    <tr>
        <th colspan="2" style="text-align: right; font-size: 10px; font-weight: 400; padding: 5px 22px;">{{ $currentDate }}</th>
    </tr>
    <tr>
        <th style="padding: 18px 0 0 59px; font-size: 10px; text-align: left; font-weight: 400;">{{ $data->payto_fullname  }}</th>
        <th style="padding: 18px 8px 0 0; font-size: 10px; text-align: left; font-weight: 400;">**${{ $amount }}</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td style="font-size: 10px; padding: 9px 15px 60px;">
            @php
                $formatter = new NumberFormatter( locale_get_default(), NumberFormatter::SPELLOUT );
            @endphp
            {{ ucfirst($formatter->format($wholeAmount)) }} dollars and {{ $decimalAmount }}/100********
        </td>
    </tr>

    <tr>
        <td style="font-size: 10px; padding: 3px 28px 54px;">
            {{ $data->memo }}
        </td>
    </tr>
    <tr>
        <td style="font-size: 10px; text-align: right; padding: 12px 0 0; line-height: 0.6;">
            {{ $currentDate }}
        </td>
    </tr>
    <tr>
        <td style="font-size: 10px; padding: 0 32px;">
            1790 Swarthmore Ave Unit 8 <br>
            Lakewood, NJ 08701
        </td>
    </tr>

    <tr>
        <td colspan="2" style="font-size: 10px; text-align: right; padding: 0 12px 113px 0; line-height: 0.2;">
            {{ $amount }}
        </td>
    </tr>

    <tr>
        <td style="font-size: 10px; padding: 2px 53px 25px;">
            @php
                $apt = $data->apt ? ', ' . $data->apt : '';
                $city = $data->city ? ', ' . $data->city : '';
                $address2 = $data->address2 ? ', ' . $data->address2 : '';
            @endphp
            {{ $data->payto_fullname }} <br>
            {{ $data->address . $apt . $address2 . $city}} <br>
            {{ $data->state }} {{ $data->zip }}
        </td>
    </tr>

    <tr>
        <td style="font-size: 10px; padding-left: 42px; padding-bottom: 22px;">
            PointsMaker
        </td>
        <td style="font-size: 10px; text-align:right; padding-right: 12px; padding-bottom: 28px;">
            {{ $amount }}
        </td>
    </tr>

    <tr>
        <td colspan="2" style="font-size: 10px; text-align:right; padding-right: 100px; line-height: 0;">
            {{ $currentDate }}
        </td>
    </tr>

    <tr>
        <td style="font-size: 10px; padding-left: 42px; padding-bottom: 17px;">
            {{ $data->payto_fullname }}
        </td>
    </tr>

    <tr>
        <td colspan="2" style="font-size: 10px; text-align:right; padding-right: 12px;">
            {{ $amount }}
        </td>
    </tr>
    </tbody>
</table>
</body>
