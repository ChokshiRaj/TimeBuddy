<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Resubmission - <?= getSetting('site_name') ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --danger: #ef4444;
            --bg: #f8fafc;
        }
        body { font-family: 'Inter', sans-serif; background: var(--bg); padding-top: 50px; }
        .resubmit-container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .card { background: white; border-radius: 16px; padding: 40px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); border: 1px solid #e2e8f0; }
        .rejection-banner { background: #fee2e2; border-left: 5px solid var(--danger); padding: 20px; border-radius: 12px; margin-bottom: 30px; }
        .rejection-banner h4 { color: #991b1b; font-weight: 800; margin-top: 0; }
        .rejection-banner p { color: #b91c1c; margin-bottom: 0; font-weight: 500; }
        h2 { font-weight: 800; color: #1e1b4b; letter-spacing: -0.025em; margin-bottom: 10px; }
        .form-group label { font-weight: 700; color: #475569; font-size: 13px; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; }
        .form-control { border-radius: 10px; padding: 12px; height: auto; border: 1px solid #e2e8f0; }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
        .btn-primary { background: var(--primary); border: none; padding: 14px 30px; border-radius: 12px; font-weight: 700; font-size: 16px; transition: all 0.2s; }
        .btn-primary:hover { background: #4338ca; transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3); }
    </style>
</head>
<body>
    <div class="resubmit-container">
        <div class="text-right" style="margin-bottom: 20px;">
            <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-link" style="color: #64748b; font-weight: 600;"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </div>
        <div class="card">
            <h2>Resubmit Application </h2>
            <p class="text-muted">Your application was reviewed by our administration team. Please update the details below and resubmit.</p>
            
            <div class="rejection-banner">
                <h4><i class="fa fa-exclamation-circle"></i> Reason for Rejection</h4>
                <p><?= htmlspecialchars($rejection_reason) ?></p>
            </div>

            <form action="<?= BASE_URL ?>/provider/handleResubmit" method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Business Name</label>
                            <input type="text" name="business_name" class="form-control" value="<?= htmlspecialchars($profile['business_name']) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category_id" class="form-control" required>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $profile['category_id']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Contact Phone</label>
                    <input type="tel" name="phone_number" class="form-control" value="<?= htmlspecialchars($profile['phone_number']) ?>" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                </div>

                <div class="form-group">
                    <label>Business Address</label>
                    <textarea name="address" class="form-control" rows="2" required><?= htmlspecialchars($profile['address']) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Business Description</label>
                    <textarea name="service_description" class="form-control" rows="5" required><?= htmlspecialchars($profile['service_description']) ?></textarea>
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn btn-primary btn-block">Resubmit Application for Review</button>
                    <p class="text-center text-muted" style="margin-top: 15px; font-size: 13px;">Our team will re-review your application within 24-48 hours.</p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
