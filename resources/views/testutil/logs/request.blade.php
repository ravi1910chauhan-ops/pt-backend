<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS CDN -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <title>Your Title Here</title>
</head>
<body>

<div class="container-fluid mt-5">
    <table class="table table-bordered">
        <tr>
            <th>

            </th>
            <th>
              Current request
            </th>

            <?php if (!empty($prevItem)) { ?>
            <th>
                Prev request
            </th>

            <th>
                Diff request
            </th>
            <?php }//endif ?>
        </tr>

        <tbody>
        <tr>
            <td>
                URL
            </td>
            <td>
                <a href="/testutil/logs/requests/{{$item->id}}">
                    {{ $item->request_method }} {{ parse_url($item->request_url, PHP_URL_PATH) }}
                </a>
            </td>

            <?php if (!empty($prevItem)) { ?>
            <td>
                <a href="/testutil/logs/requests/{{$prevItem->id}}">
                    {{ $prevItem->request_method }} {{ parse_url($prevItem->request_url, PHP_URL_PATH) }}
                </a>
            </td>
            <td></td>
            <?php }//endif ?>
        </tr>
        <tr>
            <td>
                Request
            </td>
            <td>
                (use CTRL+Click to expand all)
                <?php $requestBody = json_decode($item->request_body, true); ?>
                <?php dump($requestBody); ?>
            </td>

            <?php if (!empty($prevItem)) { ?>
            <td>
                (use CTRL+Click to expand all)
                <?php $prevRequestBody = json_decode($prevItem->request_body, true); ?>
                <?php dump($prevRequestBody); ?>
            </td>
            <td>
                <?php
                if ($requestBody && $prevRequestBody) {
                    $diff = array_diff_multidimensional($requestBody, $prevRequestBody);
                    dump($diff);
                }
                ?>
            </td>
            <?php }//endif ?>
        </tr>
        <tr>
            <td>
                Response
            </td>
            <td>
                (use CTRL+Click to expand all)
                <?php $content = json_decode($item->entity_after_request, true); ?>
                <?php dump($content); ?>
            </td>

            <?php if (!empty($prevItem)) { ?>
                <td>
                    (use CTRL+Click to expand all)
                    <?php $contentPrev = json_decode($prevItem->entity_after_request, true); ?>
                    <?php dump($contentPrev); ?>
                </td>

                <td>
                    <pre>
                    <?php
                    if ($item->entity_after_request && $prevItem->entity_after_request) {
                        $diff = array_diff_multidimensional($content, $contentPrev);
                        dump($diff);
                    }
                    ?>
                    </pre>
                </td>
            <?php }//endif ?>
        </tr>

        </tbody>
    </table>
</div>

<!-- Bootstrap JS, Popper.js, and jQuery CDN -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
