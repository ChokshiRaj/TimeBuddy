<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= getSetting('site_name') ?: 'TimeBuddy' ?> - Manage Providers</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .container {
            padding-bottom: 50px;
        }

        .page-header {
            border: none;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 0px;
        }

        .page-header h2 {
            font-weight: 800;
            color: #1e1b4b;
            margin: 0;
            font-size: 28px;
            letter-spacing: -0.025em;
        }

        .page-header p {
            color: #64748b;
            margin-top: 5px;
            font-size: 14px;
            font-weight: 500;
        }

        /* Stats Cards */
        .stat-card {
            margin-bottom: 24px;
        }

        .stat-card .card {
            text-align: left;
            position: relative;
            overflow: hidden;
            border: none;
            padding: 24px;
            min-height: 120px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .stat-card .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .stat-card .stat-number {
            font-size: 32px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 4px;
            line-height: 1;
        }

        .stat-card p {
            font-size: 13px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.9);
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .bg-indigo {
            background-color: #4f46e5 !important;
        }

        .bg-emerald {
            background-color: #10b981 !important;
        }

        .bg-amber {
            background-color: #f59e0b !important;
        }

        .bg-sky {
            background-color: #0ea5e9 !important;
        }

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid #e2e8f0;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .filter-section label {
            font-size: 12px;
            font-weight: 700;
            color: #4f46e5;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #ddd;
            height: 46px;
            box-shadow: none;
            font-size: 14px;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        /* Table Card */
        .card {
            background: white;
            border-radius: 16px;
            border: 1px solid #eee;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            margin-bottom: 40px;
        }

        .table th {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0 !important;
            color: #4f46e5;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.1em;
            padding: 18px 24px !important;
        }

        .table td {
            vertical-align: middle !important;
            padding: 18px 24px !important;
            border-bottom: 1px solid #f9f9f9;
            color: #475569;
            font-size: 14px;
        }

        .table tbody tr:hover {
            background-color: #fbfcfc;
        }

        .clickable-name {
            color: #4f46e5;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            font-size: 15px;
        }

        .clickable-name:hover {
            color: #4338ca;
            text-decoration: underline;
        }

        .label {
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: inline-block;
            border: none;
        }

        .label-primary {
            background: #ecfdf5;
            color: #059669;
        }

        .label-danger {
            background: #fff1f2;
            color: #e11d48;
        }

        .btn {
            border-radius: 10px;
            font-weight: 700;
            transition: all 0.2s;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.05em;
            padding: 8px 16px;
            border: none;
        }

        .btn-warning {
            background: #fffbeb;
            color: #92400e;
            border: 1px solid #fef3c7;
        }

        .btn-warning:hover {
            background: #fef3c7;
            transform: translateY(-1px);
        }

        .btn-success {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #d1fae5;
        }

        .btn-success:hover {
            background: #d1fae5;
            transform: translateY(-1px);
        }

        .business-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #4f46e5;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            margin-right: 15px;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <div>
                <h2>Service Providers</h2>
            </div>
            <div class="text-right">
                <span class="text-muted" style="font-size: 14px; font-weight: 600;">Network Strength: <strong
                        style="color: #4f46e5;"><?= count($active) + count($suspended) ?> Providers</strong></span>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row">
            <div class="col-md-6 stat-card">
                <div class="card bg-emerald">
                    <div class="stat-number"><?= count($active) ?></div>
                    <p>Active Providers</p>
                </div>
            </div>
            <div class="col-md-6 stat-card">
                <div class="card bg-sky">
                    <div class="stat-number"><?= count($suspended) ?></div>
                    <p>Suspended Providers</p>
                </div>
            </div>
        </div>

        <div class="filter-section">
            <div class="row">
                <div class="col-md-4">
                    <label>Filter by Category</label>
                    <select id="categoryFilter" class="form-control">
                        <option value="all">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat['name']) ?>"><?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-8">
                    <label>Search</label>
                    <input type="text" id="providerSearch" class="form-control"
                        placeholder="Search by Business Name, Owner, or Phone...">
                </div>
            </div>
        </div>

        <!-- Active Providers Table -->
        <h4
            style="font-weight: 800; color: #1e293b; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <span style="width: 10px; height: 10px; background: #10b981; border-radius: 50%;"></span> Active Verified
            Providers
        </h4>
        <div class="card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Business / Owner</th>
                            <th>Category</th>
                            <th>Contact Details</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody id="activeProviderTable">
                        <?php if (!empty($active)):
                            foreach ($active as $a): ?>
                                <tr class="provider-row"
                                    data-category="<?= htmlspecialchars($a['category_name'] ?? 'Unassigned') ?>">
                                    <td>
                                        <div style="display: flex; align-items: center;">
                                            <div class="business-avatar"><?= substr($a['business_name'], 0, 1) ?></div>
                                            <div>
                                                <a class="clickable-name view-details"
                                                    data-info='<?= htmlspecialchars(json_encode($a), ENT_QUOTES, 'UTF-8') ?>'>
                                                    <?= htmlspecialchars($a['business_name']) ?>
                                                </a>
                                                <div style="font-size: 12px; color: #64748b; font-weight: 500;">
                                                    <?= htmlspecialchars($a['full_name']) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span
                                            class="label label-primary"><?= htmlspecialchars($a['category_name'] ?? 'Unassigned') ?></span>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: #475569; font-size: 13px;"><i
                                                class="fa fa-envelope" style="color: #64748b; width: 15px;"></i>
                                            <?= htmlspecialchars($a['email']) ?></div>
                                        <div style="font-weight: 500; color: #64748b; font-size: 12px;"><i class="fa fa-phone"
                                                style="color: #64748b; width: 15px;"></i>
                                            <?= htmlspecialchars($a['phone_number'] ?? 'N/A') ?></div>
                                    </td>
                                    <td class="text-right" style="white-space: nowrap;">
                                        <a href="<?= BASE_URL ?>/admin/providerProfile/<?= $a['id'] ?>"
                                            class="btn btn-info btn-sm" style="background:#4f46e5; color:white;"><i
                                                class="fa fa-user"></i> Profile</a>
                                        <form action="<?= BASE_URL ?>/admin/suspendProvider" method="POST" style="display:inline;">
                                            <?= csrfTokenInput() ?>
                                            <input type="hidden" name="id" value="<?= $a['id'] ?>">
                                            <button type="submit" class="btn btn-warning btn-sm" onclick="return confirm('Suspend this provider?')">
                                                <i class="fa fa-ban"></i> Suspend
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                            <tr>
                                <td colspan="4" class="text-center"
                                    style="padding: 50px !important; color: #64748b; font-weight: 600;">No active verified
                                    Providers in the directory.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Suspended Providers Table -->
        <?php if (!empty($suspended)): ?>
            <h4
                style="font-weight: 800; color: #1e293b; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <span style="width: 10px; height: 10px; background: #ef4444; border-radius: 50%;"></span> Suspended Accounts
            </h4>
            <div class="card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Business / Owner</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($suspended as $s): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center;">
                                            <div class="business-avatar" style="background: #ef4444;">
                                                <?= substr($s['business_name'], 0, 1) ?>
                                            </div>
                                            <div>
                                                <a class="clickable-name view-details"
                                                    data-info='<?= htmlspecialchars(json_encode($s), ENT_QUOTES, 'UTF-8') ?>'>
                                                    <?= htmlspecialchars($s['business_name']) ?>
                                                </a>
                                                <div style="font-size: 12px; color: #64748b;">
                                                    <?= htmlspecialchars($s['full_name']) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="label label-danger">Suspended</span></td>
                                    <td class="text-right" style="white-space: nowrap;">
                                        <a href="<?= BASE_URL ?>/admin/providerProfile/<?= $s['id'] ?>"
                                            class="btn btn-info btn-sm" style="background:#4f46e5; color:white;"><i
                                                class="fa fa-user"></i> Profile</a>
                                        <form action="<?= BASE_URL ?>/admin/reactivateProvider" method="POST" style="display:inline;">
                                            <?= csrfTokenInput() ?>
                                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="fa fa-check"></i> Unsuspend
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Details Modal -->
    <div class="modal fade" id="detailsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 16px; border: none;">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); color: white; border-radius: 16px 16px 0 0;">
                    <button type="button" class="close" data-dismiss="modal"
                        style="color:white; opacity: 1;">&times;</button>
                    <h4 class="modal-title" style="font-weight: 700; color: white;"><i class="fa fa-info-circle"></i>
                        Provider Details</h4>
                </div>
                <div class="modal-body" style="padding: 24px;">
                    <div class="row">
                        <div class="col-sm-6">
                            <label
                                style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em;">Business
                                Name</label>
                            <h4 id="view-business" style="margin-top: 4px; color: #1e1b4b; font-weight: 800;"></h4>
                        </div>
                        <div class="col-sm-6 text-right">
                            <label
                                style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; display: block;">Category</label>
                            <span id="view-category" class="label label-primary" style="margin-top: 4px;"></span>
                        </div>
                    </div>
                    <hr style="margin: 20px 0; border-top: 1px solid #f1f5f9;">
                    <div class="row">
                        <div class="col-sm-6">
                            <div style="margin-bottom: 20px;">
                                <label
                                    style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Contact
                                    Person</label>
                                <p id="view-owner" style="font-weight: 600; color: #334155; margin-bottom: 0;"></p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div style="margin-bottom: 20px;">
                                <label
                                    style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Phone
                                    Number</label>
                                <p id="view-phone" style="font-weight: 600; color: #334155; margin-bottom: 0;"></p>
                            </div>
                        </div>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label
                            style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Email
                            Address</label>
                        <p id="view-email" style="font-weight: 600; color: #334155; margin-bottom: 0;"></p>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label
                            style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Location</label>
                        <div id="view-address"
                            style="background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0; color: #475569; font-size: 14px;">
                        </div>
                    </div>
                    <div>
                        <label
                            style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">About
                            Business</label>
                        <p id="view-desc" style="color: #64748b; font-size: 14px; line-height: 1.6;"></p>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 16px 24px;">
                    <button type="button" class="btn btn-default" data-dismiss="modal"
                        style="background: #f1f5f9; border: none; padding: 10px 20px; font-size: 12px;">Close</button>
                    <a id="btn-view-profile" href="#" class="btn btn-primary"
                        style="background: #4f46e5; padding: 10px 20px; font-size: 12px;">View Full Profile</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function () {
            // Directory Filter
            function filterProviders() {
                var selectedCat = $('#categoryFilter').val().toLowerCase();
                var searchText = $('#providerSearch').val().toLowerCase();

                $('.provider-row').each(function () {
                    var rowCat = $(this).data('category').toLowerCase();
                    var rowText = $(this).text().toLowerCase();
                    var matchesCat = (selectedCat === "all" || rowCat.indexOf(selectedCat) > -1);
                    var matchesSearch = (rowText.indexOf(searchText) > -1);
                    $(this).toggle(matchesCat && matchesSearch);
                });
            }

            $('#categoryFilter, #providerSearch').on('keyup change', filterProviders);

            // Modal Detail Handler
            $('.view-details').on('click', function () {
                var data = $(this).attr('data-info');
                try {
                    if (typeof data === 'string') {
                        data = JSON.parse(data);
                    }
                    $('#view-business').text(data.business_name || 'N/A');
                    $('#view-owner').text(data.full_name || 'N/A');
                    $('#view-email').text(data.email || 'N/A');
                    $('#view-phone').text(data.phone_number || 'N/A');
                    $('#view-category').text(data.category_name || 'Unassigned');
                    $('#view-address').text(data.address || 'N/A');
                    $('#view-desc').text(data.service_description || 'No description provided.');
                    $('#btn-view-profile').attr('href', '<?= BASE_URL ?>/admin/providerProfile/' + data.id);
                    $('#detailsModal').modal('show');
                } catch (e) {
                    console.error("Error parsing provider details:", e);
                }
            });
        });
    </script>
</body>

</html>