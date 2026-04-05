<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= getSetting('site_name') ?: 'TimeBuddy' ?> - Advance Payment Options
    </title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .main-content {
            padding: 30px 15px 50px;
        }

        .page-header {
            margin-bottom: 30px;
            padding-bottom: 0;
            border: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-header h2 {
            font-weight: 800;
            font-size: 28px;
            letter-spacing: -0.025em;
            color: #1e1b4b;
            margin: 0;
        }

        .card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
            overflow: hidden;
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
            font-weight: 700;
            font-size: 18px;
            color: #1e1b4b;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            padding: 18px 24px;
            border: none;
            border-bottom: 1px solid #e2e8f0 !important;
        }

        .table tbody td {
            padding: 18px 24px;
            vertical-align: middle;
            border-top: 1px solid #f1f5f9;
            color: #475569;
            font-size: 14px;
        }

        .btn-action {
            padding: 8px 12px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 12px;
            transition: all 0.2s;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-edit {
            background: #edf2ff;
            color: #4f46e5;
        }

        .btn-edit:hover {
            background: #dbeafe;
            color: #4338ca;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #fff1f2;
            color: #e11d48;
        }

        .btn-delete:hover {
            background: #ffe4e6;
            color: #be123c;
            transform: translateY(-1px);
            text-decoration: none;
        }

        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .modal-header {
            background: #1e1b4b;
            color: white;
            padding: 24px;
            border-radius: 20px 20px 0 0;
            border: none;
        }

        .modal-title {
            font-weight: 800;
            letter-spacing: -0.01em;
            color: white;
        }

        .form-label {
            font-weight: 700;
            color: #4b5563;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
            display: block;
        }

        .form-control-premium {
            border-radius: 12px;
            border: 1px solid #d1d5db;
            padding: 12px 16px;
            height: auto;
            font-size: 15px;
            transition: all 0.2s;
        }

        .btn-premium {
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 700;
            transition: all 0.2s;
            border: none;
        }

        .btn-save {
            background: #4f46e5;
            color: white;
        }

        .badge-type {
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .type-fixed {
            background: #e0f2fe;
            color: #0369a1;
        }

        .type-percentage {
            background: #f0fdf4;
            color: #15803d;
        }

        /* ── Policy Information Layout ───────────────────────── */
        .policy-info-btn {
            background: #f1f5f9;
            color: #64748b;
            border: 1px solid #e2e8f0;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 12px;
            margin-left: 10px;
        }

        .policy-info-btn:hover {
            background: #e2e8f0;
            color: #4f46e5;
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .policy-modal-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 15px;
            background: #fff;
        }

        .policy-modal-header {
            padding: 12px 16px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .policy-modal-body {
            padding: 14px 16px;
        }

        .policy-tier {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #334155;
            margin-bottom: 7px;
            line-height: 1.4;
        }

        .tier-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* Validation Styling */
        .error-msg {
            color: #ef4444;
            font-size: 11px;
            font-weight: 600;
            margin-top: 4px;
            display: none;
        }

        .has-error .form-control-premium {
            border-color: #ef4444 !important;
            background-color: #fffafb !important;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1) !important;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container main-content">
        <div class="page-header">
            <div>
                <h2>Advance Payment Options</h2>     
            </div>
            <button class="btn btn-primary btn-premium" data-toggle="modal" data-target="#addOptionModal"
                style="background: #1e1b4b;">
                <i class="fa fa-plus"></i> Add New Option
            </button>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible" role="alert"
                style="border-radius: 12px; margin-bottom: 30px;">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fa fa-check-circle"></i> Operation completed successfully!
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <span><i class="fa fa-wallet" style="margin-right: 10px; color: #4f46e5;"></i> Defined Options</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="80">ID</th>
                            <th>Display Label</th>
                            <th>Calculation Type</th>
                            <th>Value</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($options)):
                            foreach ($options as $opt): ?>
                                <tr>
                                    <td><strong style="color: #94a3b8;">#
                                            <?= $opt['id'] ?>
                                        </strong></td>
                                    <td><span style="font-weight: 700; color: #1e293b;">
                                            <?= htmlspecialchars($opt['label']) ?>
                                        </span></td>
                                    <td>
                                        <span class="badge-type type-<?= $opt['type'] ?>">
                                            <?= ucfirst($opt['type']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span style="font-weight: 600;">
                                            <?= $opt['type'] == 'fixed' ? '₹' . number_format($opt['value'], 2) : number_format($opt['value'], 0) . '%' ?>
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <button class="btn-action btn-edit" data-id="<?= $opt['id'] ?>"
                                            data-label="<?= htmlspecialchars($opt['label']) ?>" data-type="<?= $opt['type'] ?>"
                                            data-value="<?= $opt['value'] ?>" onclick="openEditModal(this)">
                                            <i class="fa fa-pen"></i> Edit
                                        </button>
 
                                        <a href="<?= BASE_URL ?>/admin/deleteAdvancePaymentOption/<?= $opt['id'] ?>"
                                            class="btn-action btn-delete"
                                            onclick="return confirm('Are you sure? This may affect providers using this option.')">
                                            <i class="fa fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                            <tr>
                                <td colspan="5" class="text-center" style="padding: 60px !important;">
                                    <i class="fa fa-coins"
                                        style="font-size: 40px; color: #e2e8f0; display: block; margin-bottom: 15px;"></i>
                                    <span style="color: #94a3b8; font-weight: 600;">No payment options defined yet.</span>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Refund Policy Oversight -->
        <div class="row" style="margin-top: 40px;">
            <div class="col-md-12">
                <h3 style="font-weight: 800; color: #1e1b4b; margin-bottom: 20px;">
                    <i class="fa fa-shield-halved" style="color: #4f46e5;"></i> Refund Policy Oversight
                </h3>
            </div>
            <?php foreach ($refundPolicies as $key => $policy): ?>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header" style="background: 
                            <?= $key === 'flexible' ? '#f0fdf4' : ($key === 'strict' ? '#fef2f2' : '#f8fafc') ?>; 
                            border-bottom: 2px solid 
                            <?= $key === 'flexible' ? '#bbf7d0' : ($key === 'strict' ? '#fecaca' : '#e2e8f0') ?>;">
                            <span style="display: flex; align-items: center; gap: 10px;">
                                <i class="fa 
                                    <?= $key === 'flexible' ? 'fa-face-smile' : ($key === 'strict' ? 'fa-circle-exclamation' : 'fa-circle-info') ?>" 
                                    style="color: <?= $key === 'flexible' ? '#15803d' : ($key === 'strict' ? '#dc2626' : '#475569') ?>;">
                                </i>
                                <?= $policy['label'] ?>
                                <button type="button" class="policy-info-btn" data-toggle="modal"
                                    data-target="#refundPolicyModal" title="View Detailed Policy">
                                    <i class="fa fa-info"></i>
                                </button>
                            </span>
                            <span class="badge" style="background: #1e1b4b;"><?= count($policy['providers']) ?></span>
                        </div>
                        <div class="card-body" style="padding: 0; min-height: 180px;">
                            <!-- Provider List Section -->
                            <div style="padding: 20px 24px 0 24px; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">
                                Active Providers (<?= count($policy['providers']) ?>)
                            </div>
                            
                            <div style="max-height: 150px; overflow-y: auto; margin-top: 5px;">
                                <?php if (empty($policy['providers'])): ?>
                                    <div style="padding: 20px 24px; text-align: center; color: #94a3b8;">
                                        <p style="margin: 0; font-size: 12px; font-style: italic;">No providers linked.</p>
                                    </div>
                                <?php else: ?>
                                    <table class="table table-condensed" style="font-size: 13px; margin-bottom: 0;">
                                        <tbody>
                                            <?php foreach ($policy['providers'] as $prov): ?>
                                                <tr>
                                                    <td style="border: none; padding: 10px 24px;">
                                                        <a href="<?= BASE_URL ?>/admin/providerProfile/<?= $prov['provider_id'] ?>" 
                                                           style="color: #4f46e5; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                                                            <i class="fa fa-chevron-right" style="font-size: 9px; opacity: 0.5;"></i>
                                                            <?= htmlspecialchars($prov['business_name']) ?>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-footer" style="padding: 12px 24px; background: #ffffff; border-top: 1px solid #f8fafc; font-size: 10px; color: #94a3b8; font-style: italic;">
                            <i class="fa fa-info-circle"></i> Provider cancellations always trigger 100% refund.
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

    <!-- Add Option Modal -->
    <div class="modal fade" id="addOptionModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"
                        style="color: white; opacity: 1;">&times;</button>
                    <h4 class="modal-title">Create Payment Option</h4>
                </div>
                <form action="<?= BASE_URL ?>/admin/addAdvancePaymentOption" method="POST">
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Display Label</label>
                            <input type="text" name="label" class="form-control form-control-premium" required
                                placeholder="e.g. ₹50 Booking Fee">
                            <span class="error-msg">Label is required</span>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Type</label>
                                    <select name="type" class="form-control form-control-premium" required>
                                        <option value="fixed">Fixed Amount (₹)</option>
                                        <option value="percentage">Percentage (%)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Value</label>
                                    <input type="number" step="0.01" name="value"
                                        class="form-control form-control-premium" required placeholder="0.00">
                                    <span class="error-msg">Value is required</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-premium" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-save btn-premium">Save Option</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Option Modal -->
    <div class="modal fade" id="editOptionModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"
                        style="color: white; opacity: 1;">&times;</button>
                    <h4 class="modal-title">Update Payment Option</h4>
                </div>
                <form action="<?= BASE_URL ?>/admin/updateAdvancePaymentOption" method="POST">
                    <input type="hidden" name="id" id="edit-id">
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Display Label</label>
                            <input type="text" name="label" id="edit-label" class="form-control form-control-premium"
                                required>
                            <span class="error-msg">Label is required</span>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Type</label>
                                    <select name="type" id="edit-type" class="form-control form-control-premium"
                                        required>
                                        <option value="fixed">Fixed Amount (₹)</option>
                                        <option value="percentage">Percentage (%)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Value</label>
                                    <input type="number" step="0.01" name="value" id="edit-value"
                                        class="form-control form-control-premium" required>
                                    <span class="error-msg">Value is required</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-premium" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-save btn-premium">Update Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <script>
         function openEditModal(btn) {
            document.getElementById('edit-id').value = btn.getAttribute('data-id');
            document.getElementById('edit-label').value = btn.getAttribute('data-label');
            document.getElementById('edit-type').value = btn.getAttribute('data-type');
            document.getElementById('edit-value').value = btn.getAttribute('data-value');
            $('#editOptionModal').modal('show');
        }

        $(document).ready(function () {
            // Form Validation
            $('form').on('submit', function (e) {
                if ($(this).attr('onclick') || $(this).find('[onclick]').length > 0) {
                     // Check if it's a delete link or confirm form, skip if so
                }
                
                let isValid = true;
                const form = $(this);
                
                // Only validate if it has required fields
                if(form.find('[required]').length === 0) return;

                form.find('.form-group').removeClass('has-error');
                form.find('.error-msg').hide();

                form.find('[required]').each(function () {
                    if (!$(this).val() || $(this).val().trim() === "") {
                        isValid = false;
                        $(this).closest('.form-group').addClass('has-error');
                        $(this).closest('.form-group').find('.error-msg').fadeIn();
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                }
            });

            // Auto-clear
            $('.form-control-premium').on('input change', function () {
                if ($(this).val().trim() !== "") {
                    $(this).closest('.form-group').removeClass('has-error');
                    $(this).closest('.form-group').find('.error-msg').fadeOut();
                }
            });
        });
    </script>
    <!-- Refund Policy Info Modal -->
    <div class="modal fade" id="refundPolicyModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none;">
                <div class="modal-header" style="background: #1e1b4b; color: #fff; padding: 20px;">
                    <button type="button" class="close" data-dismiss="modal" style="color: #fff; opacity: 1;">&times;</button>
                    <h4 class="modal-title" style="font-weight: 700;"><i class="fa fa-info-circle"></i> Refund Policy Tiers</h4>
                </div>
                <div class="modal-body" style="padding: 25px; background: #f8fafc;">
                    
                    <!-- Standard -->
                    <div class="policy-modal-card">
                        <div class="policy-modal-header" style="background: #ecfdf5; border-bottom: 1px solid #d1fae5;">
                            <strong style="color: #065f46;">Standard Policy (Recommended)</strong>
                        </div>
                        <div class="policy-modal-body">
                            <div class="policy-tier"><span class="tier-dot" style="background:#10b981"></span>Cancel 24h+ before → <strong>100% Refund</strong></div>
                            <div class="policy-tier"><span class="tier-dot" style="background:#f59e0b"></span>Cancel 12-24h before → <strong>50% Refund</strong></div>
                            <div class="policy-tier"><span class="tier-dot" style="background:#ef4444"></span>Cancel within 12h → <strong>No Refund</strong></div>
                        </div>
                    </div>

                    <!-- Flexible -->
                    <div class="policy-modal-card">
                        <div class="policy-modal-header" style="background: #eff6ff; border-bottom: 1px solid #dbeafe;">
                            <strong style="color: #1e40af;">Flexible Policy</strong>
                        </div>
                        <div class="policy-modal-body">
                            <div class="policy-tier"><span class="tier-dot" style="background:#10b981"></span>Any Customer Cancellation → <strong>100% Refund</strong></div>
                        </div>
                    </div>

                    <!-- Strict -->
                    <div class="policy-modal-card">
                        <div class="policy-modal-header" style="background: #fef2f2; border-bottom: 1px solid #fee2e2;">
                            <strong style="color: #991b1b;">Strict Policy</strong>
                        </div>
                        <div class="policy-modal-body">
                            <div class="policy-tier"><span class="tier-dot" style="background:#ef4444"></span>Any Customer Cancellation → <strong>No Refund</strong></div>
                            <div class="policy-tier" style="font-size: 11px; margin-top: 5px; color: #ef4444;">
                                <strong>Block:</strong> Cancellation disabled within 24h of start.
                            </div>
                        </div>
                    </div>

                    <div style="background: #fff; padding: 15px; border-radius: 12px; border: 1px dashed #cbd5e1; margin-top: 10px;">
                        <p style="margin: 0; font-size: 13px; color: #64748b;">
                            <i class="fa fa-bullhorn" style="color: #3b82f6;"></i> 
                            <strong>Note:</strong> If the provider cancels, the customer <strong>always</strong> receives a 100% refund, regardless of the policy selected.
                        </p>
                    </div>

                </div>
                <div class="modal-footer" style="border: none; padding: 15px; background: #f8fafc;">
                    <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius: 10px; font-weight: 600;">Close</button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
```