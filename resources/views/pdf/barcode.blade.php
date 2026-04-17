<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Document</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Courier+Prime&family=Inter&display=swap');
    </style>
</head>
<body>
<div style="font-family: 'Courier Prime', monospace; font-family: 'Inter', sans-serif; width: 100%;">
    <div style="max-width: 370px">
        @php
            $imageUrl = $data->imageRelation ?
                \App\Services\Image\ImageService::getLink($data->imageRelation->image->child->url) : '';
        @endphp
        <div style="width: 67px; height: 67px; margin-right: 10px; background: #C4C4C4; float:left;">
            <img src="{{$imageUrl}}" style="width: 100%; height: 100%;" alt="barcode"/>
        </div>
        <div style="float:left; color: #212B36; font-size: 15px; line-height: 17px;">
           <div>SKU:&nbsp;{{ $data->sku }}</div>
            @if($data->model)
            <div>MODEL:&nbsp;{{ $data->model }}</div>
            @endif
            @if($data->upc)
                <div>UPC:&nbsp;{{ $data->upc }}</div>
            @endif
        </div>
    </div>
    @if($data->upc)
        @php
        try {
            $barcode = file_put_contents( public_path() . '/' . 'images/pdf/barcode' . $data->id . '.svg', (new Picqer\Barcode\BarcodeGeneratorSVG())->getBarcode($data->upc, Picqer\Barcode\BarcodeGeneratorSVG::TYPE_EAN_13));
        } catch (Exception $e) {
            $barcode = null;
        }
        @endphp
        @if($barcode)
            <div style="width: 350px; height: 60px;">
                <span style="visibility: hidden; line-height: 0">img:</span> <img src="{{ public_path() . '/' . 'images/pdf/barcode' . $data->id . '.svg' }}" style="width: 100%; height: 100%;" alt="barcode"/>
            </div>
        @endif
    @endif
</div>
</body>
</html>
