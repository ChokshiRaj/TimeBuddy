<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Messages | Admin</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; padding-top: 80px; }
        .page-header { border: none; margin-bottom: 30px; }
        .page-header h2 { font-weight: 800; font-size: 28px; color: #1e1b4b; }
        .card { background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .table thead th { background: #f8fafc; color: #4f46e5; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 700; text-transform: uppercase; }
        .table tbody td { padding: 16px; border-bottom: 1px solid #f1f5f9; color: #475569; vertical-align: middle; cursor: pointer; }
        .table-hover tbody tr:hover { background-color: #f8fafc; }
        .status-new { color: #f59e0b; background: #fef3c7; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; }
        .status-read { color: #3b82f6; background: #eff6ff; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; }
        .status-replied { color: #10b981; background: #dcfce7; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; }
        .role-badge { font-size: 11px; font-weight: 600; padding: 2px 6px; border-radius: 4px; margin-left: 8px; }
        .role-provider { background: #e0e7ff; color: #4338ca; }
        .role-customer { background: #f1f5f9; color: #475569; }
        
        /* Filter Styles */
        .filter-bar { display: flex; gap: 15px; margin-bottom: 20px; align-items: center; background: #ffffff; padding: 15px; border-radius: 12px; border: 1px solid #e2e8f0; }
        .search-wrapper { position: relative; flex: 1; }
        .search-wrapper i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        .search-wrapper input { padding-left: 35px; border-radius: 8px; border: 1px solid #e2e8f0; height: 40px; width: 100%; transition: all 0.2s; }
        .search-wrapper input:focus { border-color: #4f46e5; outline: none; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
        .status-filter { width: 180px; height: 40px; border-radius: 8px; border: 1px solid #e2e8f0; padding: 0 10px; cursor: pointer; }

        @media (max-width: 767px) {
            body { padding-top: 70px; }
            .page-header h2 { font-size: 22px; }
            .card { padding: 15px; }
            .filter-bar { flex-direction: column; align-items: stretch; gap: 10px; padding: 10px; }
            .status-filter { width: 100%; }
            .table thead th:nth-child(2), .table thead th:nth-child(3), .table thead th:nth-child(4),
            .table tbody td:nth-child(2), .table tbody td:nth-child(3), .table tbody td:nth-child(4) { display: none; }
        }
    </style>
</head>
<body>
    <?php include 'app/views/partials/header.php'; ?>
    <div class="container pb-5">
        <div class="page-header">
            <h2>Support & Inquiry Messages</h2>
        </div>

        <div class="filter-bar">
            <div class="search-wrapper">
                <i class="glyphicon glyphicon-search"></i>
                <input type="text" id="messageSearch" placeholder="Search by name, email or message content...">
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Sender Name</th>
                            <th>Email Address</th>
                            <th>Message Preview</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($messages)): ?>
                            <tr><td colspan="4" class="text-center text-muted" style="padding: 40px;">No support messages found.</td></tr>
                        <?php else: ?>
                            <?php foreach($messages as $msg): ?>
                            <tr onclick="window.location.href='<?= BASE_URL ?>/support/viewMessage/<?= $msg['id'] ?>'">
                                <td>
                                    <strong><?= htmlspecialchars($msg['name']) ?></strong>
                                    <?php if ($msg['user_role'] == 'provider'): ?>
                                        <span class="role-badge role-provider">Provider</span>
                                    <?php elseif ($msg['user_role'] == 'customer'): ?>
                                        <span class="role-badge role-customer">Customer</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($msg['email']) ?></td>
                                <td><?= htmlspecialchars(substr($msg['message'], 0, 50)) ?>...</td>
                                <td style="font-size: 12px;"><?= date('M j, Y h:i A', strtotime($msg['created_at'])) ?></td>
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
        $(document).ready(function() {
            function filterMessages() {
                var searchText = $('#messageSearch').val().toLowerCase();

                $('tbody tr').each(function() {
                    var row = $(this);
                    if (row.find('td').length === 1) return; // Skip "No messages found" row

                    var content = row.text().toLowerCase();
                    var matchesSearch = content.indexOf(searchText) > -1;

                    if (matchesSearch) {
                        row.show();
                    } else {
                        row.hide();
                    }
                });

                // Show "No matches" if everything hidden
                var visibleRows = $('tbody tr:visible').not('.no-matches-row').length;
                $('.no-matches-row').remove();
                if (visibleRows === 0) {
                    $('tbody').append('<tr class="no-matches-row"><td colspan="4" class="text-center text-muted" style="padding: 40px;">No messages match your filters.</td></tr>');
                }
            }

            $('#messageSearch').on('keyup', filterMessages);
            $('#statusFilter').on('change', filterMessages);
        });
    </script>
</body>
</html>
