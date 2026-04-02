<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Services - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <style>
        body {}

        .service-list-card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .status-active {
            color: #27ae60;
            font-weight: bold;
        }

        .status-inactive {
            color: #e74c3c;
            font-weight: bold;
        }

        .btn-add {
            background-color: #4f46e5;
            color: white;
            margin-bottom: 20px;
            border-radius: 8px;
            border: none;
            padding: 10px 20px;
            font-weight: 600;
        }

        .btn-add:hover {
            background-color: #4338ca;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .filter-section {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            background: #f8fafc;
            padding: 15px;
            border-radius: 10px;
            align-items: center;
        }

        .search-wrapper {
            position: relative;
            flex: 1;
        }

        .search-wrapper i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .search-wrapper input {
            padding-left: 35px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            height: 42px;
        }

        .sort-wrapper select {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            height: 42px;
            width: 180px;
            color: #475569;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container" style="margin-top: 5px;">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible" role="alert" style="margin-top: 20px;">
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <?php
                if ($_GET['success'] == 'deleted') {
                    echo '<i class="glyphicon glyphicon-ok"></i> Service deleted successfully.';
                } elseif ($_GET['success'] == 'updated') {
                    echo '<i class="glyphicon glyphicon-ok"></i> Service updated successfully.';
                } elseif ($_GET['success'] == 'added' || $_GET['success'] == 'service_added' || $_GET['success'] == '1') {
                    echo '<i class="glyphicon glyphicon-ok"></i> Service added successfully.';
                } else {
                    echo '<i class="glyphicon glyphicon-ok"></i> Action completed successfully.';
                }
                ?>
            </div>
        <?php endif; ?>

        <div class="service-list-card" style="margin-top: 20px;">
            <div class="row">
                <div class="col-sm-6">
                    <h2 style="margin-top:0; font-weight: bold; color: #1e293b;">My Services</h2>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="<?= BASE_URL ?>/provider/addService" class="btn btn-add"><i
                            class="glyphicon glyphicon-plus"></i> Add New Service</a>
                </div>
            </div>

            <div class="filter-section">
                <div class="search-wrapper">
                    <i class="glyphicon glyphicon-search"></i>
                    <input type="text" id="serviceSearch" class="form-control" placeholder="Search by service name">
                </div>
                <div class="sort-wrapper">
                    <select id="serviceSort" class="form-control">
                        <option value="newest">Newest First</option>
                        <option value="name_asc">Name (A-Z)</option>
                        <option value="name_desc">Name (Z-A)</option>
                        <option value="price_low">Price (Low to High)</option>
                        <option value="price_high">Price (High to Low)</option>
                    </select>
                </div>
            </div>

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Service Name</th>
                        <th>Category</th>
                        <th>Duration</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($services)):
                        foreach ($services as $service): ?>
                            <tr>
                                <td>
                                    <strong><?= $service['service_name'] ?></strong>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 5px;">
                                        <i class="glyphicon glyphicon-link"></i> 
                                        <?php $serviceSlug = ($service['slug'] ?? '') ?: slugify($service['service_name']); ?>
                                        <a href="<?= url('/' . $serviceSlug) ?>" target="_blank" style="color: #4f46e5;">
                                            <?= str_replace(['http://', 'https://'], '', url('/' . $serviceSlug)) ?>
                                        </a>
                                    </div>
                                </td>
                                <td><?= $service['category_name'] ?></td>
                                <td><?= $service['duration'] ?> Min</td>
                                <td><?= getSetting('currency') ?: '₹' ?>         <?= number_format($service['price'], 2) ?></td>
                                <td>
                                    <span class="<?= $service['status'] == 'active' ? 'status-active' : 'status-inactive' ?>">
                                        <?= ucfirst($service['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>/provider/editService/<?= $service['id'] ?>"
                                        class="btn btn-sm btn-info" title="Edit Service"><i
                                            class="glyphicon glyphicon-edit"></i></a>
                                    <a href="<?= BASE_URL ?>/provider/toggleServiceStatus/<?= $service['id'] ?>"
                                        class="btn btn-sm btn-default" title="Toggle Status"><i
                                            class="glyphicon glyphicon-refresh"></i></a>
                                    <a href="<?= BASE_URL ?>/provider/deleteService/<?= $service['id'] ?>"
                                        class="btn btn-sm btn-danger" title="Delete Service"
                                        onclick="return confirm('Are you sure you want to delete this service? This action cannot be undone.')">
                                        <i class="glyphicon glyphicon-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No services found. Add your first service!</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function () {
            // Search Functionality
            $("#serviceSearch").on("keyup", function () {
                var value = $(this).val().toLowerCase();
                $("table tbody tr").filter(function () {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });

            // Sort Functionality
            $("#serviceSort").on("change", function () {
                var sortBy = $(this).val();
                var $tbody = $("table tbody");
                var $rows = $tbody.find("tr").get();

                $rows.sort(function (a, b) {
                    var keyA, keyB;

                    switch (sortBy) {
                        case 'name_asc':
                            keyA = $(a).find("td:first").text().toLowerCase();
                            keyB = $(b).find("td:first").text().toLowerCase();
                            return keyA.localeCompare(keyB);
                        case 'name_desc':
                            keyA = $(a).find("td:first").text().toLowerCase();
                            keyB = $(b).find("td:first").text().toLowerCase();
                            return keyB.localeCompare(keyA);
                        case 'price_low':
                            keyA = parseFloat($(a).find("td:nth-child(4)").text().replace(/[^0-9.-]+/g, ""));
                            keyB = parseFloat($(b).find("td:nth-child(4)").text().replace(/[^0-9.-]+/g, ""));
                            return keyA - keyB;
                        case 'price_high':
                            keyA = parseFloat($(a).find("td:nth-child(4)").text().replace(/[^0-9.-]+/g, ""));
                            keyB = parseFloat($(b).find("td:nth-child(4)").text().replace(/[^0-9.-]+/g, ""));
                            return keyB - keyA;
                        case 'newest':
                        default:
                            return 0; // Default order as per backend (desc created_at usually)
                    }
                });

                $.each($rows, function (index, row) {
                    $tbody.append(row);
                });
            });
        });
    </script>
</body>

</html>