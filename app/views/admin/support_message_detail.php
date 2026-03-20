<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Message Detail | Admin</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            padding-top: 80px;
        }

        .page-header {
            border: none;
            margin-bottom: 20px;
        }

        .page-header h2 {
            font-weight: 800;
            font-size: 28px;
            color: #1e1b4b;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 30px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
        }

        .msg-title {
            font-size: 14px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .msg-text {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            font-size: 15px;
            color: #334155;
            line-height: 1.6;
            border: 1px solid #e2e8f0;
        }

        .btn-primary {
            background-color: #4f46e5;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-primary:hover {
            background-color: #4338ca;
            transform: translateY(-1px);
        }

        .info-label {
            font-size: 12px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            margin-bottom: 4px;
            display: block;
        }

        .info-data {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 20px;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: none;
            padding: 12px;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        @media (max-width: 767px) {
            body {
                padding-top: 70px;
            }

            .page-header h2 {
                font-size: 22px;
            }

            .card {
                padding: 20px;
                margin-bottom: 20px;
            }

            .info-data {
                font-size: 14px;
            }

            .msg-text {
                padding: 15px;
                font-size: 14px;
            }

            .container {
                padding-left: 10px;
                padding-right: 10px;
            }
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>
    <div class="container pb-5">
        <a href="<?= BASE_URL ?>/support/admin" class="btn btn-default"
            style="margin-bottom: 25px; border-radius: 12px; font-weight: 700; color: #64748b; border: 1px solid #e2e8f0; background: #ffffff;">
            <i class="glyphicon glyphicon-arrow-left"></i> Back to Messages
        </a>

        <div class="page-header"
            style="margin-top: 0; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0; margin-bottom: 30px;">
            <h2 style="font-weight: 800; font-size: 28px; color: #1e1b4b; margin: 0; letter-spacing: -0.025em;">Support
                Message Detail</h2>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card"
                    style="padding: 0; overflow: hidden; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.08); background: #ffffff;">
                    <div style="background: #1e1b4b; padding: 40px 30px; text-align: center;">
                        <div
                            style="width: 90px; height: 90px; margin: 0 auto 20px; border-radius: 24px; overflow: hidden; border: 2px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center;">
                            <?php if (!empty($message['avatar'])): ?>
                                <img src="<?= BASE_URL ?>/<?= htmlspecialchars($message['avatar']) ?>"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <span
                                    style="color: white; font-size: 36px; font-weight: 800; text-transform: uppercase;"><?= substr($message['name'], 0, 1) ?></span>
                            <?php endif; ?>
                        </div>
                        <h4
                            style="color: white; font-weight: 800; margin: 0 0 8px 0; font-size: 22px; letter-spacing: -0.02em;">
                            <?= htmlspecialchars($message['name']) ?>
                        </h4>
                        <div style="display: flex; flex-direction: column; align-items: center; gap: 10px;">
                            <?php if (!empty($message['user_id'])): ?>
                                <?php if ($message['user_role'] == 'provider'): ?>
                                    <a href="<?= BASE_URL ?>/admin/provider_profile/<?= $message['user_id'] ?>"
                                        class="btn btn-xs"
                                        style="background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.3); border-radius: 6px; font-weight: 600; padding: 4px 12px; transition: 0.2s;">
                                        <i class="glyphicon glyphicon-user" style="font-size: 10px; margin-right: 5px;"></i>
                                        View Profile
                                    </a>
                                <?php elseif ($message['user_role'] == 'customer'): ?>
                                    <a href="<?= BASE_URL ?>/admin/customer_profile/<?= $message['user_id'] ?>"
                                        class="btn btn-xs"
                                        style="background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.3); border-radius: 6px; font-weight: 600; padding: 4px 12px; transition: 0.2s;">
                                        <i class="glyphicon glyphicon-user" style="font-size: 10px; margin-right: 5px;"></i>
                                        View Profile
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div style="padding: 30px;">
                        <div style="margin-bottom: 25px;">
                            <label class="info-label" style="color: #64748b; margin-bottom: 8px;">Direct Contact</label>
                            <div style="font-weight: 700; color: #1e1b4b; font-size: 15px; word-break: break-all;">
                                <?= htmlspecialchars($message['email']) ?>
                            </div>
                        </div>

                        <div style="margin-bottom: 25px;">
                            <label class="info-label" style="color: #64748b; margin-bottom: 8px;">Received</label>
                            <div style="font-weight: 700; color: #1e1b4b; font-size: 15px;">
                                <?= date('M d, Y', strtotime($message['created_at'])) ?> <span
                                    style="color: #94a3b8; font-weight: 500; margin-left: 5px;"><?= date('g:i A', strtotime($message['created_at'])) ?></span>
                            </div>
                        </div>

                        <div style="padding-top: 10px;">
                            <a href="mailto:<?= htmlspecialchars($message['email']) ?>" class="btn btn-default block"
                                style="width: 100%; border-radius: 12px; font-weight: 700; color: #1e1b4b; padding: 12px; background: #f1f5f9; border: none;">
                                <i class="glyphicon glyphicon-new-window" style="margin-right: 8px;"></i> Open in Mail
                                Client
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card"
                    style="border: none; box-shadow: 0 4px 25px rgba(0,0,0,0.06); background: #ffffff; padding: 45px; min-height: 480px; display: flex; flex-direction: column;">
                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; border-bottom: 1px solid #f1f5f9; padding-bottom: 25px;">
                        <div>
                            <span
                                style="font-size: 11px; font-weight: 800; color: #4f46e5; text-transform: uppercase; letter-spacing: 0.15em; display: block; margin-bottom: 10px;">Primary
                                Inquiry</span>
                            <h3 style="margin: 0; font-weight: 800; color: #1e1b4b; font-size: 24px;">Message Content
                            </h3>
                        </div>
                        <div style="text-align: right;">
                            <span
                                style="font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase;">Support   
                                Reference</span>
                            <div style="font-family: monospace; font-size: 14px; font-weight: 700; color: #1e1b4b;">
                                #<?= str_pad($message['id'], 5, '0', STR_PAD_LEFT) ?></div>
                        </div>
                    </div>
                    <div style="color: #334155; font-size: 18px; line-height: 1.8; font-weight: 400; flex-grow: 1;">
                        <?= nl2br(htmlspecialchars($message['message'])) ?>
                    </div>
                </div>
            </div>


        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>

</html>