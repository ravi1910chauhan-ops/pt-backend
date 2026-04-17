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

        @page {
            margin-bottom: 30px;
        }

        footer {
            position: fixed;
            bottom: 0;
            left: 0;
        }

        header {
            position: fixed;
            top: -30px;
            left: 0px;
            right: 0px;
            height: 90px;
        }

        .page-break {
            page-break-before: always;
        }

        span.page-number:before {
            content: counter(page);
        }
    </style>
</head>
<body style="font-family: 'Inter', Arial, sans-serif; max-width: 100%; height: 100%; margin: 0;">
@php
        $rowsCount = 26;
        $remainingRowsCount = 26;
        $pageCount = ceil(count($data->items) / $rowsCount);
        if((is_array($data->trackingNumbers) || $data->trackingNumbers instanceof \Illuminate\Database\Eloquent\Collection) && count($data->trackingNumbers) > 0) {
            $pageCount = $pageCount + 1;
        }
        $geoService = new \App\Services\Geo\GeoService;
@endphp
<footer style="width: 100%; font-size: 8px; text-align:right;">Page <span class="page-number"></span>
    from {{ $pageCount }}</footer>
<table style="border: none; border-collapse: collapse; width: 100%; height: 100%; word-wrap: break-word;"
       cellpadding="0">
    <tbody>
    <tr>
        <td style="border: none; height: 10px;">
            <div style="margin-bottom: 7px;">
                <table style="width: 100%; border: none; border-collapse: collapse;" cellpadding="0">
                    <tbody>
                    <tr>
                        <td style="border: none; vertical-align: middle; text-align: left;" colspan="2">
                            <img src="{{ Config('app.logoCompany') }}" alt="PointsMaker Logo" width="105" height="28">
                        </td>
                        <td style="border: none; vertical-align: middle; text-align: right" colspan="2">
                            <div><h1
                                    style="font-family: 'Montserrat', Arial, sans-serif; margin: 0; font-size: 24px; text-transform: uppercase;">
                                    Invoice</h1></div>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </td>
    </tr>
    <tr>
        <td style="border: none; height: 0;">
            <div style="overflow: hidden; word-break: break-word; margin: 0 -10px 7px;">
                <table style="width: 100%; padding: 0; border: none; border-spacing: 10px; border-collapse: separate;">
                    <tbody>
                    <tr>
                        <td style="padding: 0; vertical-align: top; border: 1px solid #212B36;">
                            <table style="width: 100%; border: none; border-collapse: collapse;">
                                <thead>
                                <tr>
                                    <td style="border-bottom: 1px solid #212B36; padding: 1px 3px; font-size: 9px; font-weight: 700;">
                                        BMI Traders
                                    </td>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td style="border: none; padding: 3px 3px 10px; font-size: 6px; line-height: 9px;">
                                        600 New Hampshire Avenue <br>
                                        Lakewood, NJ 08701 <br>
                                        United States of America <br>
                                        (732) 784-7990 <br>
                                        eli@bmitraders.com
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="padding: 0; vertical-align: top; border: 1px solid #212B36;">
                            <table style="width: 100%; border: none; border-collapse: collapse;">
                                <thead>
                                <tr>
                                    <td style="border-bottom: 1px solid #212B36; padding: 1px 3px; font-size: 9px; font-weight: 700;">
                                        BUYER ID: {{ !is_null($data->buyer) ? $data->buyer->uid : '' }}</td>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td style="border: none; padding: 3px 3px 10px; font-size: 6px; line-height: 9px;">
                                        @php
                                            $buyerApt = $data->buyer && $data->buyer->profile->apt ? ' ' . $data->buyer->profile->apt : '';
                                            $buyerAddress2 = $data->buyer && $data->buyer->profile->address2 ? ', ' . $data->buyer->profile->address2 : '';
                                        @endphp
                                        {!!  !is_null($data->buyer) && !empty($data->buyer->profile->first_name) ? $data->buyer->fullName() . ' <br>' : '' !!}
                                        {!!  !is_null($data->buyer) && !empty($data->buyer->profile->address) ? $data->buyer->profile->address . $buyerApt . $buyerAddress2 . ' <br>' : '' !!}
                                        {!!  !is_null($data->buyer) && !empty($data->buyer->profile->city) ? $data->buyer->profile->city . ', ' : '' !!}
                                        {!!  !is_null($data->buyer) && !empty($data->buyer->profile->state) ? $data->buyer->profile->state . ' ' : '' !!}
                                        {!!  !is_null($data->buyer) && !empty($data->buyer->profile->zip) ? $data->buyer->profile->zip . ' <br>' : '' !!}
                                        {!!  !is_null($data->buyer) && !empty($data->buyer->profile->country) ? \App\Services\Geo\GeoService::CONTRIES_LIST[$data->buyer->profile->country] . ' <br>' : '' !!}
                                        {!!  !is_null($data->buyer) && !empty($data->buyer->profile->cell_phone) ? $data->buyer->profile->cell_phone . ' <br>' : '' !!}
                                        {!!  !is_null($data->buyer) && !empty($data->buyer->email) ? $data->buyer->email . ' <br>' : '' !!}
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="padding: 0; vertical-align: top; border: 1px solid #212B36;">
                            <table style="width: 100%; border: none; border-collapse: collapse;">
                                <thead>
                                <tr>
                                    <td style="border-bottom: 1px solid #212B36; padding: 1px 3px; font-size: 9px; font-weight: 700;">
                                        SHIP TO
                                    </td>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td style="border: none; padding: 3px 3px 10px; font-size: 6px; line-height: 9px;">
                                        {!!  !is_null($data->buyer) && !empty($data->buyer->profile->address) ? $data->buyer->profile->address . $buyerApt . $buyerAddress2 . ' <br>' : '' !!}
                                        {!!  !is_null($data->buyer) && !empty($data->buyer->profile->city) ? $data->buyer->profile->city . ', ' : '' !!}
                                        {!!  !is_null($data->buyer) && !empty($data->buyer->profile->state) ? $data->buyer->profile->state . ' ' : '' !!}
                                        {!!  !is_null($data->buyer) && !empty($data->buyer->profile->zip) ? $data->buyer->profile->zip . ' <br>' : '' !!}
                                        {!!  !is_null($data->buyer) && !empty($data->buyer->profile->country) ? \App\Services\Geo\GeoService::CONTRIES_LIST[$data->buyer->profile->country] . ' <br>' : '' !!}
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="padding: 0; vertical-align: top; border: 1px solid #212B36;">
                            <table style="width: 100%; border: none; border-collapse: collapse;">
                                <thead>
                                <tr>
                                    <td style="border-bottom: 1px solid #212B36; padding: 1px 3px; font-size: 9px; font-weight: 700;">
                                        ID: {{ $data->id }}</td>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td style="border: none; padding: 3px 3px 10px; font-size: 6px; line-height: 9px;">
                                        Created: {{ !empty($data->created_at) ? date('m/d/Y h:i A', $geoService->getUserTimestamp(strtotime($data->created_at))) : '' }}
                                        <br>
                                        Modified: {{ !empty($data->updated_at) ? date('m/d/Y h:i A', $geoService->getUserTimestamp(strtotime($data->updated_at))) : '' }}
                                        <br>
                                        Status: {{ strtoupper($data->getStatusName()) }} <br>
                                        Due
                                        Date: {{ !empty($data->due_date) ? date('m/d/Y', $geoService->getUserTimestamp($data->due_date)) : '' }}
                                        <br>
                                        @if($data->status == \App\Models\Invoice\Invoice::STATUS_COMPLETE)
                                            <div style="text-align: right;">
                                                <img src="{{ storage_path() . '/' . 'images/pdf/complete.png' }}"
                                                     alt="completed" width="100" height="27"
                                                     style="margin: 6px 0 -10px;">
                                            </div>
                                        @endif
                                        @if($data->status == \App\Models\Invoice\Invoice::STATUS_SALES_ORDER)
                                            <div style="text-align: right;">
                                                <img src="{{ storage_path() . '/' . 'images/pdf/sales-order.png' }}"
                                                     alt="completed" width="100" height="27"
                                                     style="margin: 6px 0 -10px;">
                                            </div>
                                        @endif
                                        @if($data->status == \App\Models\Invoice\Invoice::STATUS_SHIPPING)
                                            <div style="text-align: right;">
                                                <img src="{{ storage_path() . '/' . 'images/pdf/shipping.png' }}"
                                                     alt="completed" width="100" height="27"
                                                     style="margin: 6px 0 -10px;">
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </td>
    </tr>
    <tr>
        <td style="vertical-align: top; border: none;">
            <div>
                <table style="width: 100%; border: 1px solid #212B36; border-collapse: collapse;">
                    <tr style="font-size: 7px; font-family: 'Montserrat', Arial, sans-serif;">
                        <th style="border: 1px solid #212B36; width: 4.8%; padding: 4px 2px;"></th>
                        <th style="border: 1px solid #212B36; width: 43.3%; padding: 4px 2px;">SKU</th>
                        <th style="border: 1px solid #212B36; width: 12.3%; padding: 4px 2px;">UPC</th>
                        <th style="border: 1px solid #212B36; width: 12.3%; padding: 4px 2px;">MODEL</th>
                        <th style="border: 1px solid #212B36; width: 7%; padding: 4px 2px;">QTY</th>
                        <th style="border: 1px solid #212B36; width: 8%; padding: 4px 2px;">PRICE</th>
                        <th style="border: 1px solid #212B36; width: 7%; padding: 4px 2px;">TOTAL</th>
                    </tr>
                    <tbody>
                    @php
                        $remainingRowsCount = 0;
                        $remainingRowsChecked = false;
                    @endphp
                    @foreach($data->items()->orderBy('id', 'DESC')->get() as $item)
                        @if($loop->count < $rowsCount && !$remainingRowsChecked)
                            @php
                                $remainingRowsCount = $rowsCount - $loop->count;
                            @endphp
                        @endif
                        @if($loop->index != 0 && $loop->index % $rowsCount === 0)
                            @if($loop->remaining < $rowsCount && !$remainingRowsChecked)
                                @php
                                    $remainingRowsCount = $remainingRowsCount - $loop->remaining;
                                    $remainingRowsChecked = true;
                                @endphp
                            @endif
                    </tbody>
                </table>
            </div>
        </td>
    </tr>
    <div class="page-break"></div>
    <img src="{{ Config('app.logoCompany') }}" alt="PointsMaker Logo" width="105" height="28"
         style="padding-bottom: 19px;">
    <tr>
        <td style="vertical-align: top; border: none;">
            <div>
                <table style="width: 100%; border: 1px solid #212B36; border-collapse: collapse;">
                    <tbody>
                    <tr style="font-size: 7px; font-family: 'Montserrat', Arial, sans-serif;">
                        <th style="border: 1px solid #212B36; width: 4.8%; padding: 4px 2px;"></th>
                        <th style="border: 1px solid #212B36; width: 43.3%; padding: 4px 2px;">SKU</th>
                        <th style="border: 1px solid #212B36; width: 12.3%; padding: 4px 2px;">UPC</th>
                        <th style="border: 1px solid #212B36; width: 12.3%; padding: 4px 2px;">MODEL</th>
                        <th style="border: 1px solid #212B36; width: 7%; padding: 4px 2px;">QTY</th>
                        <th style="border: 1px solid #212B36; width: 8%; padding: 4px 2px;">PRICE</th>
                        <th style="border: 1px solid #212B36; width: 7%; padding: 4px 2px;">TOTAL</th>
                    </tr>
                    @endif
                    <tr style="font-size: 7px; font-weight: 400;">
                        <td style="border: 1px solid #212B36; padding: 4px 3px; text-align:center; height: 18px;">{{ $loop->index + 1 }}</td>
                        <td style="border: 1px solid #212B36; padding: 4px 3px;">{{ $item->item->sku }}</td>
                        <td style="border: 1px solid #212B36; padding: 4px 3px; text-align:center;">
                            @php
                            try {
                                if ($item->item->upc) {
                                    file_put_contents( public_path() . '/' . 'images/pdf/barcode' . $loop->index . '.svg', (new Picqer\Barcode\BarcodeGeneratorSVG())->getBarcode($item->item->upc, Picqer\Barcode\BarcodeGeneratorSVG::TYPE_EAN_13));
                                }
                                if ($item->item->upc && is_readable(public_path() . '/' . 'images/pdf/barcode' . $loop->index . '.svg')) {
                                    @endphp
                                    <img src="{{ public_path() . '/' . 'images/pdf/barcode' . $loop->index . '.svg' }}"
                                     style="width: 50px; height: 10px; max-width: 50px; max-height: 10px;">
                                    @php
                                }
                            } catch (\Exception $ex) {
                                //
                            }
                            @endphp
                            {{ $item->item->upc }}
                        </td>
                        <td style="border: 1px solid #212B36; padding: 4px 3px; text-align:center;">{{ $item->item->model }}</td>
                        <td style="border: 1px solid #212B36; padding: 4px 3px; text-align:center;">{{ $item->quantity }}</td>
                        <td style="border: 1px solid #212B36; padding: 4px 3px; text-align:center;">
                            ${{ number_format($item->price, 2) }}</td>
                        <td style="border: 1px solid #212B36; padding: 4px 3px; text-align:center;">
                            ${{ number_format($item->quantity * $item->price, 2) }}</td>
                    </tr>
                    @if($loop->remaining == 0)
                        @php
                            $remainingFullLength = true;
                        @endphp
                    @endif
                    @endforeach
                    @foreach(range(0, $remainingRowsCount) as $row)
                        <tr style="font-size: 7px; font-weight: 400;">
                            <td style="border: none; padding: 4px 3px; text-align:center; height: 18px!important;"></td>
                            <td style="border: none; padding: 4px 3px; text-align:center; height: 18px!important;"></td>
                            <td style="border: none; padding: 4px 3px; text-align:center; height: 18px!important;"></td>
                            <td style="border: none; padding: 4px 3px; text-align:center; height: 18px!important;"></td>
                            <td style="border: none; padding: 4px 3px; text-align:center; height: 18px!important;"></td>
                            <td style="border: none; padding: 4px 3px; text-align:center; height: 18px!important;"></td>
                            <td style="border: none; padding: 4px 3px; text-align:center; height: 18px!important;"></td>
                        </tr>
                    @endforeach
                    <tr style="font-size: 7px; font-weight: bold;">
                        <td colspan="4"
                            style="padding: 4px 3px; text-align: left; text-transform: uppercase; border: 2px solid #212B36;">
                            Total
                        </td>
                        <td style="padding: 4px 3px; border: 2px solid #212B36; text-align:center;">{{ $data->getItemsQuantity() }}</td>
                        <td style="padding: 4px 3px; border: 2px solid #212B36; text-align:center;"></td>
                        <td style="padding: 4px 3px; border: 2px solid #212B36; text-align:center;">
                            ${{ number_format($data->getTotalPrice(), 2) }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </td>
    </tr>
    @if((is_array($data->trackingNumbers) || $data->trackingNumbers instanceof \Illuminate\Database\Eloquent\Collection) && count($data->trackingNumbers) > 0)
        <div class="page-break"></div>
        <img src="{{ Config('app.logoCompany') }}" alt="PointsMaker Logo" width="105" height="28"
             style="padding-bottom: 19px;">
        <h6 style="margin-bottom: 5px;">TRACKING NUMBERS</h6>
        <tr>
            <td style="vertical-align: top; border: none;">
                <div>
                    <table style="width: 100%; border: 1px solid #212B36; border-collapse: collapse;">
                        <thead>
                        <tr style="font-size: 7px; font-family: 'Montserrat', Arial, sans-serif;">
                            <th style="border: 1px solid #212B36; width: 4.8%; padding: 4px 2px;"></th>
                            <th style="border: 1px solid #212B36; width: 43.3%; padding: 4px 2px;">TRACKING NUMBER</th>
                            <th style="border: 1px solid #212B36; width: 12.3%; padding: 4px 2px;">DELIVERY COMPANY</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($data->trackingNumbers as $trackingNumber)
                            <tr style="font-size: 7px; font-weight: 400;">
                                <td style="border: 1px solid #212B36; padding: 4px 3px; text-align:center;">{{ $loop->index + 1 }}</td>
                                <td style="border: 1px solid #212B36; padding: 4px 3px;">{{ $trackingNumber->tracking_number }}</td>
                                <td style="border: 1px solid #212B36; padding: 4px 3px; text-align:center;">{{ $trackingNumber->courier ? ucfirst($trackingNumber->courier->name) : '' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>
    @endif
    </tbody>
</table>
</body>
</html>
