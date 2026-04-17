<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS CDN -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.css">
    <!-- Bootstrap DateTimePicker CSS -->
    <link rel="stylesheet"
          href="https://monim67.github.io/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css">
    <title>Your Title Here</title>
</head>
<body>

<div class="container-fluid mt-5">
    <form method="GET" class="mb-12">
        <div class="row">
            <div class="col-md-1">
                <div class="form-group">
                    <label for="balance_user_id">Event User ID:</label>
                    <input type="text" name="balance_user_id" id="balance_user_id" class="form-control"
                           value="{{ request('balance_user_id') }}">
                </div>
            </div>

            <div class="col-md-2">
                <!-- DateTimePicker for 'created_at' from and to dates -->
                <div class="form-group" style="position: relative">
                    <label for="from_date">From Date:</label>
                    <input type="text" name="from_date" id="from_date" class="form-control datetimepicker-input"
                           data-toggle="datetimepicker" data-target="#from_date" value="{{ request('from_date') }}">
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group" style="position: relative">
                    <label for="to_date">To Date:</label>
                    <input type="text" name="to_date" id="to_date" class="form-control datetimepicker-input"
                           data-toggle="datetimepicker" data-target="#to_date" value="{{ request('to_date') }}">
                </div>
            </div>

            <div class="col-md-1">
                <input type="checkbox" id="show_response" name="show_response"
                       value="1"
                    <?= request('show_response') ? 'checked' : ''; ?>
                >
                <label for="show_response">Response</label>
                <br>
                <input type="checkbox" id="show_request_user" name="show_request_user"
                       value="1"
                    <?= request('show_request_user') ? 'checked' : ''; ?>
                >
                <label for="show_request_user">Request user</label>
            </div>

            <div class="col-md-3">
                <br>
                <button type="submit" class="btn btn-primary mt-2">
                    Filter
                </button>
            </div>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Id</th>
            <th>Url</th>
            <th>Request</th>
            <?php if (request('show_response')) { ?>
            <th>Response</th>
            <?php }//endif ?>
            <th>EventUsers(Balance)</th>
            <?php if (request('show_request_user')) { ?>
            <th>Request user</th>
            <?php }//endif ?>
            <th>Created at(UTC)</th>
        </tr>
        </thead>
        <tbody>
        @foreach($items as $item)
            <tr>
                <td>
                    {{ $item->id }}
                </td>
                <td>
                    <a href="/testutil/logs/requests/{{$item->id}}">
                        {{ $item->request_method }}
                        <br/>
                        <?php if (strpos($item->request_url, 'sellercloud') !== false) { ?>
                            {{ $item->request_url }}
                        <?php } else { ?>
                             {{ parse_url($item->request_url, PHP_URL_PATH) }}
                        <?php }//endif ?>

                    </a>
                </td>
                <td>
                        <?php dump(json_decode($item->request_body)); ?>
                </td>

                    <?php if (request('show_response')) { ?>
                <td> <?php dump(json_decode($item->entity_after_request)); ?></td>
                <?php }//endif ?>
                <td>
                    @foreach($item->logActionsBalances as $actionBalance)
                        @if($actionBalance->user_id)
                            Id: <?= $actionBalance->user_id; ?> <br>
                            Name: <?= $actionBalance->user->name; ?> <br>
                            Email: <?= $actionBalance->user->email; ?> <br>
                            Role: <?= $actionBalance->user->getRoleName(); ?> <br>

                            Before ${{ $actionBalance->balance_before }} <br/>
                            After ${{ $actionBalance->balance_after }} <br/>
                            ---------- <br/>
                        @endif
                    @endforeach
                </td>
                    <?php if (request('show_request_user')) { ?>
                <td>
                        <?php if ($item->request_user_id) { ?>
                    Id: <?= $item->request_user_id; ?> <br>
                    Name: <?= $item->requestUser->name; ?> <br>
                    Email: <?= $item->requestUser->email; ?> <br>
                    Role: <?= $item->requestUser->getRoleName(); ?>
                          <?php }//endif ?>
                </td>
                <?php }//endif ?>
                <td>{{ $item->created_at }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<!-- Pagination links -->
<div class="container mt-4">
    {{ $items->links() }}
</div>

<!-- Bootstrap JS, Popper.js, and jQuery CDN -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script
    src="https://monim67.github.io/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"></script>

<script>
    $(document).ready(function () {
        // Initialize DateTimePicker
        $('#from_date, #to_date').datetimepicker({
            "allowInputToggle": true,
            "showClose": true,
            "showClear": true,
            "showTodayButton": true,
            format: 'YYYY-MM-DD HH:mm:ss', // You can adjust the format as needed
        });
    });
</script>

</body>
</html>
