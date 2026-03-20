<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Directory - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {}

        .client-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: #4f46e5 !important;
        }

        #clientSearch:focus {
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }
    </style>
</head>

<body>
    <?php require_once 'app/views/partials/header.php'; ?>

    <div class="container" style="max-width: 1200px; margin: 30px auto; padding-bottom: 50px;">

        <div
            style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px; margin-top: 0;">
            <div>
                <h1
                    style="font-weight: 800; font-size: 32px; color: #1e293b; margin-bottom: 8px; letter-spacing: -0.025em;">
                    Client Directory</h1>
            </div>
            <div
                style="background: #ffffff; padding: 10px 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 14px; font-weight: 500;">Total Clients:</span>
                <span
                    style="color: #4f46e5; font-size: 18px; font-weight: 700; margin-left: 8px;"><?= count($clients) ?></span>
            </div>
        </div>

        <!-- Client Search & Filter Bar -->
        <div
            style="background: #ffffff; padding: 20px; border-radius: 16px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); margin-bottom: 30px; border: 1px solid #f1f5f9; display: flex; gap: 15px;">
            <div style="flex: 1; position: relative;">
                <i class="glyphicon glyphicon-search"
                    style="position: absolute; left: 15px; top: 12px; color: #94a3b8;"></i>
                <input type="text" id="clientSearch" placeholder="Search by name, email or phone..."
                    style="width: 100%; padding: 10px 15px 10px 45px; border-radius: 10px; border: 1px solid #e2e8f0; outline: none; transition: border-color 0.2s;">
            </div>
        </div>

        <!-- Clients Table View -->
        <div
            style="background: #ffffff; border-radius: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; overflow: hidden;">
            <div class="table-responsive">
                <table class="table table-hover" style="margin-bottom: 0;">
                    <thead>
                        <tr style="background: #f8fafc;">
                            <th
                                style="padding: 20px; border: none; color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 11px; letter-spacing: 0.05em;">
                                Client Details</th>
                            <th
                                style="padding: 20px; border: none; color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 11px; letter-spacing: 0.05em;">
                                Phone Number</th>
                            <th
                                style="padding: 20px; border: none; color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 11px; letter-spacing: 0.05em;">
                                Email Address</th>
                            <th
                                style="padding: 20px; border: none; color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 11px; letter-spacing: 0.05em;">
                                Last Visited</th>
                            <th
                                style="padding: 20px; border: none; color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 11px; letter-spacing: 0.05em;text-align: right;">
                                Action</th>
                        </tr>
                    </thead>
                    <tbody id="clientsTableBody">
                        <?php if (empty($clients)): ?>
                            <tr>
                                <td colspan="5" style="padding: 80px 20px; text-align: center;">
                                    <i class="glyphicon glyphicon-user"
                                        style="font-size: 48px; color: #cbd5e1; margin-bottom: 20px; display: block;"></i>
                                    <h3 style="color: #475569; font-weight: 700;">No clients yet</h3>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($clients as $client): ?>
                                <tr class="client-row"
                                    onclick="window.location.href='<?= url('/provider/clientProfile/' . $client['id']) ?>'"
                                    style="cursor: pointer; border-top: 1px solid #f1f5f9; transition: background 0.2s;"
                                    data-search="<?= strtolower($client['full_name'] . ' ' . $client['email'] . ' ' . ($client['phone_number'] ?? '')) ?>">
                                    <td style="padding: 15px 20px; vertical-align: middle;">
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <div
                                                style="width: 40px; height: 40px; border-radius: 10px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                                                <?php if ($client['avatar']): ?>
                                                    <img src="<?= BASE_URL . '/' . $client['avatar'] ?>"
                                                        style="width: 100%; height: 100%; object-fit: cover;">
                                                <?php else: ?>
                                                    <span
                                                        style="font-weight: 700; color: #4f46e5; font-size: 16px;"><?= strtoupper(substr($client['full_name'], 0, 1)) ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <span
                                                style="font-weight: 700; color: #1e293b; font-size: 15px;"><?= htmlspecialchars($client['full_name']) ?></span>
                                        </div>
                                    </td>
                                    <td style="padding: 15px 20px; vertical-align: middle; color: #475569; font-weight: 500;">
                                        <?= !empty($client['phone_number']) ? htmlspecialchars($client['phone_number']) : '<span style="color: #cbd5e1; font-style: italic;">No Phone</span>' ?>
                                    </td>
                                    <td style="padding: 15px 20px; vertical-align: middle; color: #475569;">
                                        <?= htmlspecialchars($client['email']) ?>
                                    </td>
                                    <td style="padding: 15px 20px; vertical-align: middle;">
                                        <span
                                            style="font-weight: 600; color: #1e293b; font-size: 14px;"><?= date('d M, Y', strtotime($client['last_booking'])) ?></span>
                                    </td>
                                    <td style="padding: 15px 20px; vertical-align: middle; text-align: right;">
                                        <a href="<?= url('/provider/clientProfile/' . $client['id']) ?>" class="btn btn-sm"
                                            style="background: #f1f5f9; color: #4f46e5; font-weight: 700; border-radius: 8px; transition: all 0.2s;">
                                            View Profile
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script>
        document.getElementById('clientSearch').addEventListener('input', function (e) {
            const term = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('.client-row');

            rows.forEach(row => {
                const searchText = row.getAttribute('data-search');
                if (searchText.includes(term)) {
                    row.style.display = 'table-row';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>

</html>