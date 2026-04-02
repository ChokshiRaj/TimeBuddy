<?php
use Dompdf\Dompdf;
use Dompdf\Options;

class InvoiceService
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Generate PDF Invoice for an appointment
     */
    public function generateInvoice($appointmentId, $stream = true)
    {
        // 1. Fetch detailed info
        $query = "SELECT a.*, COALESCE(p.amount, 0) as paid_amount, p.gateway_payment_id, p.transaction_id as order_id, 
                         p.created_at as payment_date, p.status as payment_status_db, p.refund_id, p.refund_amount,
                         s.service_name, s.price as service_full_price,
                         cust.full_name as customer_name, cust.email as customer_email,
                         prov.business_name, prov.address as business_address, prov_user.email as provider_email
                  FROM appointments a
                  LEFT JOIN payments p ON a.id = p.appointment_id
                  JOIN services s ON a.service_id = s.id
                  JOIN users cust ON a.customer_id = cust.id
                  JOIN provider_profiles prov ON a.provider_id = prov.user_id
                  JOIN users prov_user ON a.provider_id = prov_user.id
                  WHERE a.id = ?
                  ORDER BY p.id DESC
                  LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$appointmentId]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) return false;

        // Fallback for payment date if no payment record exists
        if (!$data['payment_date']) {
            $data['payment_date'] = $data['created_at'];
        }

        // 2. Prepare Data and Labels
        $siteName = getSetting('site_name') ?: 'TimeBuddy';
        $currency = getSetting('currency') ?: '₹';
        $isRefunded = ($data['payment_status_db'] === 'refunded');
        $isCancelled = ($data['status'] === 'cancelled');

        // Document Title & Subtitle
        $docTitle = 'INVOICE';
        $docSubTitle = 'Official Payment Receipt';
        if ($isRefunded) {
            $docTitle = 'REFUND RECEIPT';
            $docSubTitle = 'Refund Transaction Details';
        } elseif ($isCancelled) {
            $docTitle = 'CANCELLATION NOTICE';
            $docSubTitle = 'Booking Cancellation Details';
        }

        // Description Text
        $description = 'Advance payment for confirmed booking.';
        if ($isRefunded) {
            $description = 'Original payment was refunded per cancellation policy.';
        } elseif ($isCancelled) {
            $description = 'Payment retained per late cancellation policy.';
        }

        // Total Label & Value
        $totalLabel = 'Total Amount Paid';
        $finalTotal = $data['paid_amount'];
        if ($isRefunded) {
            $totalLabel = 'Total Amount Refunded';
            $finalTotal = $data['refund_amount'];
        } elseif ($isCancelled) {
            $totalLabel = 'Non-Refundable Amount';
        }

        // Status Badges
        $bookingBadgeClass = $isCancelled ? 'badge-cancelled' : 'badge';
        $paymentBadgeClass = $isRefunded ? 'badge-refunded' : 'badge';
        $paymentStatusText = $isRefunded ? 'Refunded' : 'Successful';

        // 3. Build HTML Template
        $accent = '#3b82f6'; // Indigo default
        if ($isRefunded || $isCancelled) {
            $accent = '#ef4444'; // Red for refund/cancellation
        }

        $generated = date('d M Y, h:i A');

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: "DejaVu Sans", sans-serif; color: #1e293b; font-size: 12px; background: #fff; line-height: 1.5; }

                /* Header Area */
                .rpt-header { background: ' . $accent . '; color: #fff; padding: 28px 36px; display: block; }
                .rpt-site  { font-size: 22px; font-weight: 700; letter-spacing: -0.5px; margin-bottom: 4px; }
                .rpt-title { font-size: 17px; font-weight: 700; opacity: 0.9; }
                .rpt-meta  { font-size: 10px; opacity: 0.7; margin-top: 10px; border-top: 1px solid rgba(255,255,255,0.25); padding-top: 8px; }
                
                .rpt-body { padding: 28px 36px; }

                /* Billing Info */
                .billing-grid { width: 100%; margin-bottom: 25px; border-collapse: collapse; }
                .billing-box { width: 50%; vertical-align: top; padding: 0 10px 0 0; }
                .billing-label { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.07em; color: #64748b; margin-bottom: 6px; }
                .billing-name { font-size: 15px; font-weight: 800; color: #0f172a; margin-bottom: 4px; }
                .billing-email { font-size: 11px; color: #475569; }

                /* Summary KPIs in body */
                .kpi-row { width: 100%; margin-bottom: 24px; border-collapse: separate; border-spacing: 6px; }
                .kpi-box { 
                    border: 1px solid #e2e8f0; 
                    border-radius: 8px; 
                    padding: 14px 18px; 
                    text-align: left; 
                    width: 33%;
                    vertical-align: top;
                    background: #fcfdfe;
                }
                .kpi-label { font-size: 8px; font-weight: 700; text-transform: uppercase; color: #64748b; margin-bottom: 4px; }
                .kpi-value { font-size: 15px; font-weight: 800; color: #0f172a; }

                /* Tables */
                table.data-tbl { width: 100%; border-collapse: collapse; margin-top: 15px; }
                table.data-tbl th { 
                    background: #f8fafc; color: #475569; font-size: 9px; font-weight: 700;
                    text-transform: uppercase; letter-spacing: 0.07em; padding: 12px;
                    border-bottom: 1px solid #e2e8f0; text-align: left; 
                }
                table.data-tbl td { padding: 15px 12px; border-bottom: 1px solid #f1f5f9; font-size: 11px; vertical-align: top; }
                .total-row td { background: #f8fafc; font-weight: 800; font-size: 15px; border-top: 2px solid ' . $accent . '; color: #0f172a; padding: 20px 12px; }

                /* Metadata Box */
                .meta-box { margin-top: 30px; padding: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; }
                .meta-title { font-size: 10px; font-weight: 700; text-transform: uppercase; color: #475569; margin-bottom: 8px; border-bottom: 1px solid #e2e8f0; padding-bottom: 6px; }
                .meta-item { font-size: 10px; color: #64748b; font-family: "Courier New", monospace; margin-bottom: 4px; }

                /* Badges */
                .badge { padding: 2px 7px; border-radius: 100px; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; }
                .badge-paid { background: #d1fae5; color: #065f46; }
                .badge-refunded { background: #fee2e2; color: #991b1b; }
                .badge-cancelled { background: #fef3c7; color: #92400e; }

                .footer { position: fixed; bottom: 0; left: 0; width: 100%; text-align: center; font-size: 9px; color: #94a3b8; padding: 20px 36px; border-top: 1px solid #f1f5f9; }
                
                @page { margin: 0; }
            </style>
        </head>
        <body>
            <div class="rpt-header">
                <div class="rpt-site">' . $siteName . '</div>
                <div class="rpt-title">' . $docTitle . '</div>
                <div class="rpt-meta">Ref: TB-' . $data['id'] . ' &nbsp;|&nbsp; Generated: ' . $generated . '</div>
            </div>

            <div class="rpt-body">
                <table class="billing-grid">
                    <tr>
                        <td class="billing-box">
                            <div class="billing-label">Service Provider</div>
                            <div class="billing-name">' . $data['business_name'] . '</div>
                            <div class="billing-email">' . $data['business_address'] . '</div>
                            <div class="billing-email">' . $data['provider_email'] . '</div>
                        </td>
                        <td class="billing-box" style="text-align: right; padding-right: 0;">
                            <div class="billing-label">Customer Details</div>
                            <div class="billing-name">' . $data['customer_name'] . '</div>
                            <div class="billing-email">' . $data['customer_email'] . '</div>
                        </td>
                    </tr>
                </table>

                <table class="kpi-row">
                    <tr>
                        <td class="kpi-box">
                            <div class="kpi-label">Service Date</div>
                            <div class="kpi-value">' . date('d M, Y', strtotime($data['appointment_date'])) . '</div>
                        </td>
                        <td class="kpi-box">
                            <div class="kpi-label">Time Slot</div>
                            <div class="kpi-value">' . date('h:i A', strtotime($data['start_time'])) . '</div>
                        </td>
                        <td class="kpi-box">
                            <div class="kpi-label">Document Total</div>
                            <div class="kpi-value" style="color: ' . $accent . ';">' . $currency . number_format($finalTotal, 2) . '</div>
                        </td>
                    </tr>
                </table>

                <table class="data-tbl">
                    <thead>
                        <tr>
                            <th>Service Description</th>
                            <th>Status</th>
                            <th style="text-align: right;">Amount Paid</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: #0f172a; font-size: 12px; margin-bottom: 4px;">' . htmlspecialchars($data['service_name']) . '</div>
                                <div style="color: #64748b; font-size: 11px;">' . $description . '</div>
                            </td>
                            <td>
                                <div style="margin-bottom: 5px;">
                                    <span class="badge ' . ($isCancelled ? 'badge-cancelled' : 'badge-paid') . '">Booking: ' . ucfirst($data['status']) . '</span>
                                </div>
                                <div>
                                    <span class="badge ' . ($isRefunded ? 'badge-refunded' : 'badge-paid') . '">Payment: ' . $paymentStatusText . '</span>
                                </div>
                            </td>
                            <td style="text-align: right; font-weight: 700; color: #0f172a;">' . $currency . number_format($data['paid_amount'], 2) . '</td>
                        </tr>
                        <tr class="total-row">
                            <td colspan="2" style="text-align: right; color: #64748b; font-weight: 700;">' . strtoupper($totalLabel) . '</td>
                            <td style="text-align: right;">' . $currency . number_format($finalTotal, 2) . '</td>
                        </tr>
                    </tbody>
                </table>

                <div class="meta-box">
                    <div class="meta-title">Transaction Audit Log</div>
                    <div class="meta-item">Order Ref: ' . $data['order_id'] . '</div>
                    <div class="meta-item">Gateway ID: ' . $data['gateway_payment_id'] . '</div>
                    ' . (($isRefunded && $data['refund_id']) ? '<div class="meta-item" style="color: #ef4444; font-weight: 700;">Refund Authorization: ' . $data['refund_id'] . '</div>' : '') . '
                </div>

                <div style="margin-top: 30px; font-size: 10px; color: #94a3b8; font-style: italic;">
                    * This is a system-generated document. For support, please contact ' . $data['provider_email'] . '
                </div>
            </div>

            <div class="footer">
                &copy; ' . date('Y') . ' ' . $siteName . ' Platform — Professional Booking Solutions
            </div>
        </body>
        </html>
        ';

        // 4. Generate PDF
        ini_set('memory_limit', '512M');
        set_time_limit(60);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->loadHtml($html);

        try {
            $dompdf->render();

            if ($stream) {
                // Clear the output buffer to prevent corruption by stray warnings/text
                if (ob_get_length()) ob_clean();
                
                // Explicit headers for download
                $filename = "Invoice_TB_" . $data['id'] . ".pdf";
                header("Content-Type: application/pdf");
                header("Content-Disposition: attachment; filename=\"$filename\"");
                header("Content-Transfer-Encoding: binary");
                header("Cache-Control: public, must-revalidate, max-age=0");
                header("Pragma: public");
                header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
                header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");

                $dompdf->stream($filename, ["Attachment" => true]);
                exit();
            } else {
                return $dompdf->output();
            }
        } catch (Exception $e) {
            error_log("Invoice Generation Error: " . $e->getMessage());
            die("Error rendering document. Please try again or contact support.");
        }
    }
}
