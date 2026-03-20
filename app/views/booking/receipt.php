<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #
        <?= $appointment['id'] ?> -
        <?= getSetting('site_name') ?>
    </title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3b7d7a;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            background: #f8fafc;
            margin: 0;
            padding: 40px;
        }

        .receipt-container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 60px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 60px;
            padding-bottom: 30px;
            border-bottom: 2px solid var(--border);
        }

        .logo h1 {
            color: var(--primary);
            margin: 0;
            font-weight: 800;
            font-size: 28px;
            letter-spacing: -1px;
        }

        .receipt-title {
            text-align: right;
        }

        .receipt-title h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--text-muted);
        }

        .receipt-title p {
            margin: 5px 0 0;
            font-weight: 600;
            color: var(--primary);
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 60px;
        }

        .detail-item h4 {
            font-size: 11px;
            text-transform: uppercase;
            color: var(--text-muted);
            letter-spacing: 1px;
            margin-bottom: 15px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 5px;
        }

        .detail-item p {
            margin: 2px 0;
            font-weight: 600;
            font-size: 14px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        .table th {
            text-align: left;
            padding: 15px;
            background: #fbfcfd;
            border-bottom: 2px solid var(--border);
            font-size: 12px;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .table td {
            padding: 20px 15px;
            border-bottom: 1px solid var(--border);
            font-size: 15px;
        }

        .total-section {
            display: flex;
            justify-content: flex-end;
        }

        .total-box {
            width: 300px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
        }

        .total-row.grand-total {
            margin-top: 15px;
            padding-top: 20px;
            border-top: 2px solid var(--primary);
            font-size: 20px;
            font-weight: 800;
            color: var(--primary);
        }

        .footer {
            margin-top: 80px;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
            border-top: 1px dashed var(--border);
            padding-top: 30px;
        }

        .print-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--primary);
            color: white;
            border: none;
            padding: 15px 25px;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(59, 125, 122, 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
            transition: transform 0.2s;
        }

        .print-btn:hover {
            transform: translateY(-3px);
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .receipt-container {
                box-shadow: none;
                border: none;
                width: 100%;
                max-width: 100%;
                padding: 0;
            }

            .print-btn {
                display: none;
            }
        }
    </style>
</head>

<body>

    <button class="print-btn" onclick="window.print()">
        <span>Print Receipt</span>
    </button>

    <div class="receipt-container">
        <div class="header">
            <div class="logo">
                <h1>
                    <?= getSetting('site_name') ?>
                </h1>
                <p style="font-size: 12px; color: var(--text-muted);">
                    <?= date('D, M d, Y - h:i A') ?>
                </p>
            </div>
            <div class="receipt-title">
                <h2>RECEIPT</h2>
                <p>#BK-
                    <?= str_pad($appointment['id'], 6, '0', STR_PAD_LEFT) ?>
                </p>
            </div>
        </div>

        <div class="details-grid">
            <div class="detail-item">
                <h4>Service Provider</h4>
                <p style="font-size: 18px; color: var(--primary);">
                    <?= htmlspecialchars($appointment['business_name']) ?>
                </p>
                <p>
                    <?= htmlspecialchars($appointment['provider_name']) ?>
                </p>
                <p>
                    <?= htmlspecialchars($appointment['provider_email']) ?>
                </p>
                <?php if (!empty($appointment['business_address'])): ?>
                    <p style="margin-top: 5px; font-weight: 400;">
                        <?= nl2br(htmlspecialchars($appointment['business_address'])) ?>
                    </p>
                <?php endif; ?>
            </div>
            <div class="detail-item">
                <h4>Billed To</h4>
                <p style="font-size: 18px;">
                    <?= htmlspecialchars($appointment['customer_name']) ?>
                </p>
                <p>
                    <?= htmlspecialchars($appointment['customer_email']) ?>
                </p>
                <p>
                    <?= htmlspecialchars($appointment['customer_phone'] ?? 'N/A') ?>
                </p>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Service Description</th>
                    <th>Appt. Date</th>
                    <th style="text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div style="font-weight: 700;">
                            <?= htmlspecialchars($appointment['service_name']) ?>
                        </div>
                        <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                            Duration:
                            <?= $appointment['duration'] ?> minutes
                            <?= !empty($appointment['mode_name']) ? ' | Mode: ' . $appointment['mode_name'] : '' ?>
                        </div>
                    </td>
                    <td>
                        <?= date('d M, Y', strtotime($appointment['appointment_date'])) ?><br>
                        <small style="color: var(--text-muted);">
                            <?= date('h:i A', strtotime($appointment['start_time'])) ?>
                        </small>
                    </td>
                    <td style="text-align: right; font-weight: 700;">
                        <?= getSetting('currency') ?>
                        <?= number_format($appointment['total_amount'], 2) ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-box">
                <div class="total-row">
                    <span style="color: var(--text-muted);">Total Service Price</span>
                    <span>
                        <?= getSetting('currency') ?>
                        <?= number_format($appointment['total_amount'], 2) ?>
                    </span>
                </div>
                <div class="total-row">
                    <span style="color: #10b981; font-weight: 600;">Advance Paid</span>
                    <span style="color: #10b981; font-weight: 600;">-
                        <?= getSetting('currency') ?>
                        <?= number_format($appointment['advance_paid'], 2) ?>
                    </span>
                </div>
                <div class="total-row grand-total">
                    <span>Balance Due</span>
                    <span>
                        <?= getSetting('currency') ?>
                        <?= number_format($appointment['remaining_amount'], 2) ?>
                    </span>
                </div>
                <div style="text-align: right; margin-top: 10px;">
                    <span
                        style="font-size: 10px; font-weight: 800; padding: 4px 10px; background: #f1f5f9; border-radius: 4px; text-transform: uppercase;">
                        Status:
                        <?= strtoupper($appointment['status']) ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>Thank you for choosing <strong>
                    <?= getSetting('site_name') ?>
                </strong>.</p>
            <p>This is a computer-generated receipt and does not require a physical signature.</p>
            <p style="margin-top: 20px; font-weight: 700;">&copy;
                <?= date('Y') ?>
                <?= getSetting('site_name') ?>. All rights reserved.
            </p>
        </div>
    </div>

</body>

</html>