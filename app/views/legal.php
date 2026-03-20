<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - <?= getSetting('site_name') ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fcfcfc;
            color: #333;
            line-height: 1.6;
        }

        .page-header {
            background: #f8f9fa;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            margin-bottom: 40px;
            text-align: center;
        }

        .page-header h1 {
            font-weight: 600;
            color: #2c3e50;
            margin-top: 0;
        }

        .page-header p {
            color: #7f8c8d;
            margin-bottom: 0;
        }

        .content-card {
            background: #fff;
            padding: 40px;
            border: 1px solid #eee;
            border-radius: 8px;
            margin-bottom: 60px;
        }

        .legal-content {
            font-size: 15px;
            color: #444;
        }

        .legal-content h2 {
            font-size: 20px;
            font-weight: 600;
            margin-top: 30px;
            color: #2c3e50;
        }

        .btn-back {
            margin-top: 20px;
            display: inline-block;
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-back:hover {
            text-decoration: underline;
        }

        /* Handle rich text imagery and tables */
        .legal-content img {
            max-width: 100%;
            height: auto;
        }

        .legal-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .legal-content td,
        .legal-content th {
            border: 1px solid #eee;
            padding: 10px;
        }
    </style>
</head>

<body>

    <?php
    if (file_exists('app/views/partials/header.php')) {
        include 'app/views/partials/header.php';
    }
    ?>

    <div class="page-header">
        <div class="container">
            <h1><?= (string)$title ?></h1>
            <p>Last updated: <?= date('F d, Y') ?></p>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-10 col-md-offset-1">
                <div class="content-card">
                    <div class="legal-content">
                        <?= !empty($content) ? htmlspecialchars_decode($content) : '<p class="text-muted">Content not yet available.</p>' ?>
                    </div>

                    <a href="<?= BASE_URL ?>/" class="btn-back">
                        <i class="glyphicon glyphicon-arrow-left"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php
    if (file_exists('app/views/partials/footer.php')) {
        include 'app/views/partials/footer.php';
    }
    ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>

</html>