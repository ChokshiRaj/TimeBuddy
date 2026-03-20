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
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
            <style>
                body { font-family: "DejaVu Sans", sans-serif; color: #333; margin: 0; padding: 0; line-height: 1.6; }
                .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; font-size: 14px; }
                .header { width: 100%; margin-bottom: 40px; }
                .invoice-title { font-size: 32px; font-weight: 800; color: #4f46e5; margin-bottom: 5px; }
                .details-table { width: 100%; margin-top: 20px; border-collapse: collapse; }
                .details-table th { background: #f8fafc; text-align: left; padding: 12px; border-bottom: 2px solid #e2e8f0; font-weight: 700; color: #64748b; text-transform: uppercase; font-size: 12px; }
                .details-table td { padding: 12px; border-bottom: 1px solid #f1f5f9; }
                .total-row td { font-weight: 800; font-size: 16px; border-top: 2px solid #4f46e5; color: #1e1b4b; padding-top: 20px; }
                .footer { margin-top: 50px; text-align: center; color: #94a3b8; font-size: 11px; }
                .badge { padding: 4px 8px; border-radius: 4px; font-size: 10px; font-weight: 700; text-transform: uppercase; background: #ecfdf5; color: #059669; border: 1px solid #059669; }
                .badge-refunded { background: #fef2f2; color: #dc2626; border: 1px solid #dc2626; }
                .badge-cancelled { background: #fff7ed; color: #ea580c; border: 1px solid #ea580c; }
            </style>
        </head>
        <body>
            <div class="invoice-box">
                <table class="header">
                    <tr>
                        <td style="vertical-align: top;">
                            <div class="invoice-title">' . $docTitle . '</div>
                            <div><b>Booking ID:</b> TB-' . $data['id'] . '</div>
                            <div><b>Date:</b> ' . date('d M, Y', strtotime($data['payment_date'])) . '</div>
                        </td>
                        <td style="text-align: right; vertical-align: top;">
                            <div style="font-size: 20px; font-weight: 800; color: #1e293b;">' . $siteName . '</div>
                            <div>' . $docSubTitle . '</div>
                        </td>
                    </tr>
                </table>

                <table style="width: 100%; margin-bottom: 40px;">
                    <tr>
                        <td style="width: 50%; vertical-align: top;">
                            <div style="color: #64748b; font-weight: 700; font-size: 11px; text-transform: uppercase; margin-bottom: 5px;">Billed From</div>
                            <div style="font-size: 16px; font-weight: 700;">' . $data['business_name'] . '</div>
                            <div style="color: #4b5563;">' . nl2br($data['business_address']) . '</div>
                            <div style="color: #4b5563;">' . $data['provider_email'] . '</div>
                        </td>
                        <td style="width: 50%; vertical-align: top; text-align: right;">
                            <div style="color: #64748b; font-weight: 700; font-size: 11px; text-transform: uppercase; margin-bottom: 5px;">Billed To</div>
                            <div style="font-size: 16px; font-weight: 700;">' . $data['customer_name'] . '</div>
                            <div style="color: #4b5563;">' . $data['customer_email'] . '</div>
                            <div style="margin-top: 15px;">
                                <div style="margin-bottom: 5px;">
                                    <span class="badge ' . $bookingBadgeClass . '">Booking: ' . $data['status'] . '</span>
                                </div>
                                <div>
                                    <span class="badge ' . $paymentBadgeClass . '">Payment: ' . $paymentStatusText . '</span>
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>

                <table class="details-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Service Date</th>
                            <th style="text-align: right;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div style="font-weight: 700;">' . $data['service_name'] . '</div>
                                <div style="color: #64748b; font-size: 12px;">' . $description . '</div>
                            </td>
                            <td>' . date('d M, Y', strtotime($data['appointment_date'])) . ' @ ' . date('h:i A', strtotime($data['start_time'])) . '</td>
                            <td style="text-align: right; font-weight: 700;">' . $currency . number_format($data['paid_amount'], 2) . '</td>
                        </tr>
                        <tr class="total-row">
                            <td colspan="2" style="text-align: right;">' . $totalLabel . '</td>
                            <td style="text-align: right;">' . $currency . number_format($finalTotal, 2) . '</td>
                        </tr>
                    </tbody>
                </table>

                <div style="margin-top: 40px; padding: 15px; background: #f8fafc; border-radius: 8px; font-size: 12px;">
                    <div style="font-weight: 700; margin-bottom: 5px; color: #1e1b4b;">Transaction Metadata</div>
                    <div style="color: #64748b;">Razorpay Order: ' . $data['order_id'] . '</div>
                    <div style="color: #64748b;">Payment ID: ' . $data['gateway_payment_id'] . '</div>
                    ' . (($isRefunded && $data['refund_id']) ? '<div style="color: #dc2626; font-weight: 700; margin-top: 5px;">Refund ID: ' . $data['refund_id'] . '</div>' : '') . '
                </div>

                <div class="footer">
                    <p>This is an electronically generated document. No signature is required.</p>
                    <p>&copy; ' . date('Y') . ' ' . $siteName . '. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ';

        // 4. Generate PDF
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->loadHtml($html);
        $dompdf->render();

        if ($stream) {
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
    }
}
