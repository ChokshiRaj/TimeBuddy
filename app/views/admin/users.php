<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= getSetting('site_name') ?: 'TimeBuddy' ?> - Customer Management</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .container {
            padding-top: 30px;
            padding-bottom: 50px;
        }

        .page-header {
            margin-bottom: 30px;
            padding-bottom: 0;
            border: none;
        }

        .page-header h2 {
            font-weight: 800;
            font-size: 28px;
            letter-spacing: -0.025em;
            color: #1e1b4b;
            margin: 0 0 5px 0;
        }

        .page-header p {
            color: #64748b;
            margin: 0;
            font-size: 14px;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px 0 rgba(0, 0, 0, 0.03);
            margin-bottom: 24px;
            transition: all 0.2s ease;
        }

        .card:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 10px 12px;
            height: auto;
            box-shadow: none;
            transition: all 0.2s;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            outline: none;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f8fafc;
            color: #4f46e5;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 16px;
            border: none;
            border-bottom: 1px solid #e2e8f0;
        }

        .table tbody td {
            padding: 16px;
            vertical-align: middle;
            border-top: 1px solid #f1f5f9;
            color: #475569;
            font-size: 14px;
        }

        .table-hover tbody tr:hover {
            background-color: #f8fafc;
            transition: background-color 0.2s ease;
        }

        .clickable-name {
            color: #4f46e5;
            font-weight: 600;
            cursor: pointer;
            transition: color 0.2s;
            text-decoration: none;
        }

        .clickable-name:hover {
            color: #4338ca;
            text-decoration: none;
        }

        .status-badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
        }

        .label-success {
            background-color: #dcfce7;
            color: #15803d;
        }

        .label-danger {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .label-primary {
            background-color: #e0e7ff;
            color: #4f46e5;
        }

        .btn {
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-warning {
            background-color: #fef3c7;
            color: #92400e;
        }

        .btn-warning:hover {
            background-color: #fde68a;
            color: #92400e;
        }

        .btn-success {
            background-color: #10b981;
            color: #ffffff;
        }

        .btn-success:hover {
            background-color: #059669;
            color: #ffffff;
        }

        .btn-danger {
            background-color: #ef4444;
            color: #ffffff;
        }

        .btn-danger:hover {
            background-color: #dc2626;
            color: #ffffff;
        }

        .btn-default {
            background-color: #f1f5f9;
            color: #475569;
        }

        .btn-default:hover {
            background-color: #e2e8f0;
            color: #475569;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 6px;
        }

        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .modal-header {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            color: #ffffff;
            border-bottom: none;
            padding: 24px;
            border-radius: 16px 16px 0 0;
        }

        .modal-title {
            font-weight: 800;
            font-size: 20px;
            color: #ffffff;
            margin: 0;
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            border-top: 1px solid #f1f5f9;
            padding: 16px 24px;
        }

        .detail-label {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 4px;
            margin-top: 20px;
        }

        .detail-label:first-child {
            margin-top: 0;
        }

        .detail-value {
            font-size: 15px;
            font-weight: 600;
            color: #1e293b;
        }

        /* Responsive Design */
        @media (max-width: 767px) {
            .container {
                padding-top: 20px;
                padding-bottom: 40px;
            }

            .page-header h2 {
                font-size: 24px;
            }

            .card {
                padding: 16px;
            }

            .table thead th,
            .table tbody td {
                padding: 12px 8px;
                font-size: 13px;
            }

            .modal-dialog.modal-lg {
                width: 95%;
                margin: 10px auto;
            }
        }

        @media (max-width: 576px) {
            .btn-sm {
                padding: 4px 8px;
                font-size: 11px;
            }

            .status-badge {
                font-size: 10px;
                padding: 3px 6px;
            }
        }
    </style>
</head>

<body>

    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <h2>Customer Management</h2>
        </div>

        <div class="card">
            <div class="row" style="margin-bottom: 20px;">
                <div class="col-md-4">
                    <input type="text" id="customerSearch" class="form-control"
                        placeholder="Search by name or email...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th>Email Address</th>
                            <th>Status</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody id="customerTable">
                        <?php foreach ($users as $u): ?>
                            <?php
                            // Skip Admins and Providers: Focus only on Customers/Guests
                            if ($u['role'] === 'admin' || $u['role'] === 'provider')
                                continue;
                            ?>
                            <tr>
                                <td>
                                    <a href="<?= BASE_URL ?>/admin/customerProfile/<?= $u['id'] ?>" class="clickable-name">
                                        <?= htmlspecialchars($u['full_name']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td>
                                    <span
                                        class="status-badge <?= $u['status'] == 'active' ? 'label-success' : 'label-danger' ?>">
                                        <?= $u['status'] ?>
                                    </span>
                                </td>
                                <td class="text-right">
                                    <form action="<?= BASE_URL ?>/admin/toggleUserStatus" method="POST" style="display:inline;">
                                        <?= csrfTokenInput() ?>
                                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                        <input type="hidden" name="status" value="<?= $u['status'] ?>">
                                        <button type="submit" class="btn btn-<?= $u['status'] == 'active' ? 'warning' : 'success' ?> btn-sm">
                                            <?= $u['status'] == 'active' ? 'Suspend' : 'Unsuspend' ?>
                                        </button>
                                    </form>
                                    <form action="<?= BASE_URL ?>/admin/deleteUser" method="POST" style="display:inline;" onsubmit="return confirm('Delete user permanently?')">
                                        <?= csrfTokenInput() ?>
                                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="glyphicon glyphicon-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function () {
            // Search filter
            $("#customerSearch").on("keyup", function () {
                var value = $(this).val().toLowerCase();
                $("#customerTable tr").filter(function () {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
</body>

</html>