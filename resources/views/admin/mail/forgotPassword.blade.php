<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />

    <style type="text/css" rel="stylesheet" media="all">
        /* Media Queries */
        @media only screen and (max-width: 500px) {
            .button {
                width: 100% !important;
            }
        }

        p {
            color: black;
        }
    </style>
</head>

<?php $fontFamily = 'font-family: Arial, \'Helvetica Neue\', Helvetica, sans-serif;';
$actionColor = 'button--blue'; ?>

<body>
    <div class="container">
        <div class="row">
            <p>Hi {{ $mailContent['name'] }},</p>
        </div>
        <div>
            <p>
                {{ $mailContent['message'] }}
            </p>
            <p>
                <b>Note: </b> If you dit not request for a password reset, please ignore this mail.
            </p>
        </div>
    </div>
</body>

</html>