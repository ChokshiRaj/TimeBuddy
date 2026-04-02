<?php
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportService
{
    private $db;
    private $currency;
    private $siteName;
    private $monthLabel;
    private $monthStart;
    private $monthEnd;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->currency  = getSetting('currency') ?: '₹';
        $this->siteName  = getSetting('site_name') ?: 'TimeBuddy';
        $this->monthStart = date('Y-m-01');
        $this->monthEnd   = date('Y-m-t');
        $this->monthLabel = date('F Y');
    }

    // ══════════════════════════════════════════════════════════════
    //  SHARED: stream PDF via Dompdf
    // ══════════════════════════════════════════════════════════════
    private function stream(string $html, string $filename): void
    {
        // Increase memory limit for large reports
        ini_set('memory_limit', '1024M');
        set_time_limit(300); // 5 minutes

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isPhpEnabled', false);

        $pdf = new Dompdf($options);
        $pdf->setPaper('A4', 'portrait');
        $pdf->loadHtml($html, 'UTF-8');
        try {
            $pdf->render();
            if (ob_get_length()) ob_clean();
            $pdf->stream($filename, ['Attachment' => true]);
        } catch (Exception $e) {
            error_log("Report Generation Error: " . $e->getMessage());
            die("Error rendering document. Please try again or contact support.");
        }
        exit();
    }

    // ══════════════════════════════════════════════════════════════
    //  SHARED: HTML wrapper — consistent branding across all reports
    // ══════════════════════════════════════════════════════════════
    private function wrap(string $title, string $subtitle, string $body, string $accent = '#3b7d7a'): string
    {
        $generated = date('d M Y, h:i A');
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: "DejaVu Sans", sans-serif; color: #1e293b; font-size: 12px; background: #fff; }

  /* ── HEADER ── */
  .rpt-header { background: {$accent}; color: #fff; padding: 28px 36px; display: block; }
  .rpt-header-inner { width: 100%; }
  .rpt-site  { font-size: 22px; font-weight: 700; letter-spacing: -0.5px; }
  .rpt-title { font-size: 17px; font-weight: 700; margin-top: 4px; opacity: 0.9; }
  .rpt-sub   { font-size: 11px; opacity: 0.75; margin-top: 3px; }
  .rpt-meta  { font-size: 10px; opacity: 0.7; margin-top: 10px; border-top: 1px solid rgba(255,255,255,0.25); padding-top: 8px; }

  /* ── BODY ── */
  .rpt-body  { padding: 28px 36px; }

  /* ── KPI SUMMARY ROW ── */
  .kpi-row   { width: 100%; margin-bottom: 24px; border-collapse: collapse; }
  .kpi-box   { border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 18px; text-align: left; width: 25%; vertical-align: top; }
  .kpi-label { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.07em; color: #64748b; margin-bottom: 6px; }
  .kpi-value { font-size: 20px; font-weight: 800; color: #0f172a; letter-spacing: -0.5px; }
  .kpi-hint  { font-size: 9px; color: #94a3b8; margin-top: 3px; }

  /* ── SECTION HEADING ── */
  .section-head { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em;
                  color: {$accent}; border-bottom: 2px solid {$accent}; padding-bottom: 5px; margin: 22px 0 14px; }

  /* ── DATA TABLES ── */
  .data-tbl   { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
  .data-tbl th { background: #f8fafc; color: #475569; font-size: 9px; font-weight: 700;
                  text-transform: uppercase; letter-spacing: 0.07em; padding: 9px 10px;
                  border-bottom: 1px solid #e2e8f0; text-align: left; }
  .data-tbl td { padding: 9px 10px; border-bottom: 1px solid #f1f5f9; font-size: 11px; color: #1e293b; vertical-align: middle; }
  .data-tbl tr:last-child td { border-bottom: none; }
  .data-tbl tr.alt td { background: #fafbfc; }
  .data-tbl .right { text-align: right; }
  .data-tbl .mono  { font-family: "Courier New", monospace; font-size: 9px; color: #64748b; }
  .data-tbl .bold  { font-weight: 700; }
  .data-tbl .total-row td { background: #f0f9f8; font-weight: 800; font-size: 12px; border-top: 2px solid {$accent}; color: #0f172a; }

  /* ── STATUS BADGES ── */
  .badge { display: inline-block; padding: 2px 7px; border-radius: 100px; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; }
  .badge-completed { background: #d1fae5; color: #065f46; }
  .badge-pending   { background: #fef3c7; color: #92400e; }
  .badge-confirmed { background: #dbeafe; color: #1e40af; }
  .badge-cancelled { background: #fee2e2; color: #991b1b; }
  .badge-refunded  { background: #ede9fe; color: #5b21b6; }

  /* ── FOOTER ── */
  .rpt-footer { margin-top: 36px; padding-top: 12px; border-top: 1px solid #e2e8f0; text-align: center; color: #94a3b8; font-size: 9px; }

  /* ── PROGRESS BAR ── */
  .prog-wrap { background: #f1f5f9; border-radius: 100px; height: 5px; width: 100%; }
  .prog-fill { height: 5px; border-radius: 100px; background: {$accent}; }

  /* ── PAGE BREAKS ── */
  .page-break { page-break-before: always; }
</style>
</head>
<body>

<div class="rpt-header">
  <table class="rpt-header-inner" cellpadding="0" cellspacing="0">
    <tr>
      <td style="vertical-align:top;">
        <div class="rpt-site">{$this->siteName}</div>
        <div class="rpt-title">{$title}</div>
        <div class="rpt-sub">{$subtitle}</div>
      </td>
      <td style="text-align:right; vertical-align:top;">
        <div style="font-size:13px; font-weight:700;">{$this->monthLabel}</div>
        <div style="font-size:10px; opacity:0.8; margin-top:4px;">Current Month Report</div>
      </td>
    </tr>
  </table>
  <div class="rpt-meta">Generated: {$generated} &nbsp;|&nbsp; {$this->siteName} Reporting System</div>
</div>

<div class="rpt-body">
{$body}
</div>

<div class="rpt-footer" style="padding: 0 36px 20px;">
  This is a system-generated report. &copy; {$this->siteName} — {$this->monthLabel}
</div>

</body></html>
HTML;
    }

    // ══════════════════════════════════════════════════════════════
    //  PROVIDER REPORT 1 — Earnings Report
    // ══════════════════════════════════════════════════════════════
    public function providerEarnings(int $providerId): void
    {
        // KPIs
        $kpiStmt = $this->db->prepare("
            SELECT
              COUNT(*)                                                  AS total_appointments,
              SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END)      AS completed,
              SUM(CASE WHEN status='cancelled' THEN 1 ELSE 0 END)      AS cancelled,
              COALESCE(SUM(CASE WHEN status='completed' THEN total_amount ELSE 0 END), 0) AS gross_revenue
            FROM appointments
            WHERE provider_id = ? AND appointment_date BETWEEN ? AND ?
        ");
        $kpiStmt->execute([$providerId, $this->monthStart, $this->monthEnd]);
        $kpi = $kpiStmt->fetch(PDO::FETCH_ASSOC);

        $refundStmt = $this->db->prepare("
            SELECT COALESCE(SUM(p.refund_amount), 0)
            FROM payments p
            JOIN appointments a ON p.appointment_id = a.id
            WHERE a.provider_id = ? AND p.refund_amount > 0
              AND (p.status='refunded' OR (p.refund_id IS NOT NULL AND p.refund_id != ''))
              AND a.appointment_date BETWEEN ? AND ?
        ");
        $refundStmt->execute([$providerId, $this->monthStart, $this->monthEnd]);
        $totalRefunded = (float)$refundStmt->fetchColumn();
        $netRevenue = (float)$kpi['gross_revenue'] - $totalRefunded;

        // Booking rows
        $rows = $this->db->prepare("
            SELECT a.id, a.appointment_date, a.start_time, a.status,
                   u.full_name AS customer, s.service_name,
                   a.total_amount,
                   COALESCE(p.refund_amount, 0) AS refund_amount,
                   p.payment_type, p.transaction_id
            FROM appointments a
            JOIN users u ON a.customer_id = u.id
            JOIN services s ON a.service_id = s.id
            LEFT JOIN payments p ON p.appointment_id = a.id
            WHERE a.provider_id = ? AND a.appointment_date BETWEEN ? AND ?
            ORDER BY a.appointment_date ASC, a.start_time ASC
        ");
        $rows->execute([$providerId, $this->monthStart, $this->monthEnd]);
        $bookings = $rows->fetchAll(PDO::FETCH_ASSOC);

        // Build KPI boxes
        $cur  = $this->currency;
        $kpiHtml = "<table class='kpi-row' cellspacing='6' cellpadding='0'>
          <tr>
            <td class='kpi-box'>
              <div class='kpi-label'>Gross Revenue</div>
              <div class='kpi-value'>{$cur}" . number_format((float)$kpi['gross_revenue'], 2) . "</div>
              <div class='kpi-hint'>From completed bookings</div>
            </td>
            <td class='kpi-box'>
              <div class='kpi-label'>Total Refunded</div>
              <div class='kpi-value' style='color:#ef4444;'>{$cur}" . number_format($totalRefunded, 2) . "</div>
              <div class='kpi-hint'>Returned to customers</div>
            </td>
            <td class='kpi-box'>
              <div class='kpi-label'>Net Revenue</div>
              <div class='kpi-value' style='color:#3b7d7a;'>{$cur}" . number_format($netRevenue, 2) . "</div>
              <div class='kpi-hint'>Gross minus refunds</div>
            </td>
            <td class='kpi-box'>
              <div class='kpi-label'>Completed</div>
              <div class='kpi-value'>{$kpi['completed']}</div>
              <div class='kpi-hint'>of {$kpi['total_appointments']} total | {$kpi['cancelled']} cancelled</div>
            </td>
          </tr>
        </table>";

        // Bookings table rows
        $tableRows = '';
        $alt = false;
        $grandTotal = 0;
        foreach ($bookings as $i => $b) {
            $rowClass = $alt ? 'alt' : '';
            $alt = !$alt;
            $badgeClass = 'badge-' . ($b['status'] ?? 'pending');
            $displayAmt = (float)$b['total_amount'];
            $refAmt = (float)$b['refund_amount'];
            $netAmt = $displayAmt - $refAmt;
            if ($b['status'] === 'completed') $grandTotal += $netAmt;

            $refCell = $refAmt > 0
                ? "<span style='color:#ef4444;'>-{$cur}" . number_format($refAmt, 2) . "</span>"
                : "—";

            $tableRows .= "<tr class='{$rowClass}'>
              <td class='mono'>" . ($i + 1) . "</td>
              <td>" . date('d M Y', strtotime($b['appointment_date'])) . " " . date('h:i A', strtotime($b['start_time'])) . "</td>
              <td class='bold'>" . htmlspecialchars($b['customer']) . "</td>
              <td>" . htmlspecialchars($b['service_name']) . "</td>
              <td><span class='badge {$badgeClass}'>" . ucfirst($b['status']) . "</span></td>
              <td class='right'>{$cur}" . number_format($displayAmt, 2) . "</td>
              <td class='right'>{$refCell}</td>
              <td class='right bold'>{$cur}" . number_format($netAmt, 2) . "</td>
            </tr>";
        }

        if (empty($bookings)) {
            $tableRows = "<tr><td colspan='8' style='text-align:center;padding:20px;color:#94a3b8;'>No bookings found for {$this->monthLabel}.</td></tr>";
        } else {
            $tableRows .= "<tr class='total-row'>
              <td colspan='7' class='right'>NET TOTAL EARNINGS</td>
              <td class='right'>{$cur}" . number_format($grandTotal, 2) . "</td>
            </tr>";
        }

        $body = $kpiHtml . "
        <div class='section-head'>Booking Details — {$this->monthLabel}</div>
        <table class='data-tbl'>
          <thead><tr>
            <th>#</th><th>Date &amp; Time</th><th>Customer</th><th>Service</th>
            <th>Status</th><th class='right'>Amount</th><th class='right'>Refund</th><th class='right'>Net</th>
          </tr></thead>
          <tbody>{$tableRows}</tbody>
        </table>";

        $html = $this->wrap('Earnings Report', 'Monthly revenue, bookings & refund summary', $body);
        $this->stream($html, "Earnings_Report_{$this->monthLabel}.pdf");
    }

    // ══════════════════════════════════════════════════════════════
    //  PROVIDER REPORT 2 — Appointments Report
    // ══════════════════════════════════════════════════════════════
    public function providerAppointments(int $providerId): void
    {
        $stmt = $this->db->prepare("
            SELECT a.id, a.appointment_date, a.start_time, a.end_time, a.status,
                   u.full_name AS customer, s.service_name, a.total_amount,
                   a.cancellation_reason, a.client_note
            FROM appointments a
            JOIN users u ON a.customer_id = u.id
            JOIN services s ON a.service_id = s.id
            WHERE a.provider_id = ? AND a.appointment_date BETWEEN ? AND ?
            ORDER BY a.appointment_date ASC, a.start_time ASC
        ");
        $stmt->execute([$providerId, $this->monthStart, $this->monthEnd]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Status distribution
        $dist = ['completed' => 0, 'pending' => 0, 'confirmed' => 0, 'cancelled' => 0];
        foreach ($rows as $r) {
            $s = $r['status'] ?? 'pending';
            if (isset($dist[$s])) $dist[$s]++;
        }
        $total = count($rows);

        $cur = $this->currency;

        $kpiHtml = "<table class='kpi-row' cellspacing='6' cellpadding='0'>
          <tr>
            <td class='kpi-box'><div class='kpi-label'>Total Appointments</div><div class='kpi-value'>{$total}</div></td>
            <td class='kpi-box'><div class='kpi-label'>Completed</div><div class='kpi-value' style='color:#10b981;'>{$dist['completed']}</div></td>
            <td class='kpi-box'><div class='kpi-label'>Pending / Confirmed</div><div class='kpi-value' style='color:#3b82f6;'>" . ($dist['pending'] + $dist['confirmed']) . "</div></td>
            <td class='kpi-box'><div class='kpi-label'>Cancelled</div><div class='kpi-value' style='color:#ef4444;'>{$dist['cancelled']}</div></td>
          </tr>
        </table>";

        $tableRows = '';
        $alt = false;
        foreach ($rows as $i => $r) {
            $rowClass = $alt ? 'alt' : '';
            $alt = !$alt;
            $badge = 'badge-' . ($r['status'] ?? 'pending');
            $note = $r['cancellation_reason'] ?: ($r['client_note'] ?: '—');
            $tableRows .= "<tr class='{$rowClass}'>
              <td class='mono'>" . $r['id'] . "</td>
              <td>" . date('d M Y', strtotime($r['appointment_date'])) . "</td>
              <td>" . date('h:i A', strtotime($r['start_time'])) . " – " . date('h:i A', strtotime($r['end_time'])) . "</td>
              <td class='bold'>" . htmlspecialchars($r['customer']) . "</td>
              <td>" . htmlspecialchars($r['service_name']) . "</td>
              <td><span class='badge {$badge}'>" . ucfirst($r['status']) . "</span></td>
              <td class='right bold'>{$cur}" . number_format((float)$r['total_amount'], 2) . "</td>
              <td style='font-size:9px;color:#64748b;max-width:100px;'>" . htmlspecialchars(substr($note, 0, 60)) . (strlen($note) > 60 ? '...' : '') . "</td>
            </tr>";
        }

        if (empty($rows)) {
            $tableRows = "<tr><td colspan='8' style='text-align:center;padding:20px;color:#94a3b8;'>No appointments for {$this->monthLabel}.</td></tr>";
        }

        $body = $kpiHtml . "
        <div class='section-head'>All Appointments — {$this->monthLabel}</div>
        <table class='data-tbl'>
          <thead><tr>
            <th>ID</th><th>Date</th><th>Time Slot</th><th>Customer</th>
            <th>Service</th><th>Status</th><th class='right'>Amount</th><th>Notes</th>
          </tr></thead>
          <tbody>{$tableRows}</tbody>
        </table>";

        $html = $this->wrap('Appointments Report', 'Complete booking log for the current month', $body);
        $this->stream($html, "Appointments_Report_{$this->monthLabel}.pdf");
    }

    // ══════════════════════════════════════════════════════════════
    //  PROVIDER REPORT 3 — Refunds Report
    // ══════════════════════════════════════════════════════════════
    public function providerRefunds(int $providerId): void
    {
        $stmt = $this->db->prepare("
            SELECT p.id, p.amount, p.refund_amount, p.refund_id, p.refund_policy_applied,
                   p.created_at AS payment_date, p.gateway_payment_id,
                   u.full_name AS customer, s.service_name,
                   a.appointment_date, a.cancellation_reason
            FROM payments p
            JOIN appointments a ON p.appointment_id = a.id
            JOIN users u ON p.customer_id = u.id
            JOIN services s ON a.service_id = s.id
            WHERE p.provider_id = ?
              AND p.refund_amount > 0
              AND (p.status = 'refunded' OR (p.refund_id IS NOT NULL AND p.refund_id != ''))
              AND a.appointment_date BETWEEN ? AND ?
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([$providerId, $this->monthStart, $this->monthEnd]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $total = array_sum(array_column($rows, 'refund_amount'));
        $cur = $this->currency;

        $kpiHtml = "<table class='kpi-row' cellspacing='6' cellpadding='0'>
          <tr>
            <td class='kpi-box'><div class='kpi-label'>Total Refunds</div><div class='kpi-value'>" . count($rows) . "</div></td>
            <td class='kpi-box'><div class='kpi-label'>Total Refunded</div><div class='kpi-value' style='color:#ef4444;'>{$cur}" . number_format($total, 2) . "</div></td>
            <td class='kpi-box'><div class='kpi-label'>Month</div><div class='kpi-value' style='font-size:14px;'>{$this->monthLabel}</div></td>
            <td class='kpi-box'><div class='kpi-label'>Policy Applied</div><div class='kpi-value' style='font-size:14px;'>Varies</div><div class='kpi-hint'>Full / Partial / None</div></td>
          </tr>
        </table>";

        $tableRows = '';
        $alt = false;
        foreach ($rows as $r) {
            $rowClass = $alt ? 'alt' : '';
            $alt = !$alt;
            $policy = $r['refund_policy_applied'] ?? '—';
            $pBadge = match($policy) {
                'full'    => 'badge-completed',
                'partial' => 'badge-pending',
                'none'    => 'badge-cancelled',
                default   => ''
            };
            $reason = $r['cancellation_reason'] ?: '—';
            $tableRows .= "<tr class='{$rowClass}'>
              <td class='mono'>" . substr($r['refund_id'] ?: 'N/A', 0, 16) . "...</td>
              <td class='bold'>" . htmlspecialchars($r['customer']) . "</td>
              <td>" . htmlspecialchars($r['service_name']) . "</td>
              <td>" . date('d M Y', strtotime($r['appointment_date'])) . "</td>
              <td class='right'>{$cur}" . number_format((float)$r['amount'], 2) . "</td>
              <td class='right bold' style='color:#ef4444;'>{$cur}" . number_format((float)$r['refund_amount'], 2) . "</td>
              <td><span class='badge {$pBadge}'>" . ucfirst($policy) . "</span></td>
              <td style='font-size:9px;color:#64748b;'>" . htmlspecialchars(substr($reason, 0, 40)) . "</td>
            </tr>";
        }

        if (empty($rows)) {
            $tableRows = "<tr><td colspan='8' style='text-align:center;padding:20px;color:#94a3b8;'>No refunds processed in {$this->monthLabel}.</td></tr>";
        } else {
            $tableRows .= "<tr class='total-row'>
              <td colspan='5' class='right'>TOTAL REFUNDED</td>
              <td class='right'>{$cur}" . number_format($total, 2) . "</td>
              <td colspan='2'></td>
            </tr>";
        }

        $body = $kpiHtml . "
        <div class='section-head'>All Refunds — {$this->monthLabel}</div>
        <table class='data-tbl'>
          <thead><tr>
            <th>Refund ID</th><th>Customer</th><th>Service</th><th>Apt. Date</th>
            <th class='right'>Paid</th><th class='right'>Refunded</th><th>Policy</th><th>Reason</th>
          </tr></thead>
          <tbody>{$tableRows}</tbody>
        </table>";

        $html = $this->wrap('Refunds Report', 'All refund transactions for the current month', $body, '#ef4444');
        $this->stream($html, "Refunds_Report_{$this->monthLabel}.pdf");
    }

    // ══════════════════════════════════════════════════════════════
    //  PROVIDER REPORT 4 — Service Performance Report
    // ══════════════════════════════════════════════════════════════
    public function providerServicePerformance(int $providerId): void
    {
        $stmt = $this->db->prepare("
            SELECT s.service_name,
                   COUNT(a.id)                                                              AS total,
                   SUM(CASE WHEN a.status='completed' THEN 1 ELSE 0 END)                  AS completed,
                   SUM(CASE WHEN a.status='cancelled' THEN 1 ELSE 0 END)                  AS cancelled,
                   COALESCE(SUM(CASE WHEN a.status='completed' THEN a.total_amount END),0) AS revenue,
                   COALESCE(AVG(CASE WHEN a.status='completed' THEN a.total_amount END),0) AS avg_value
            FROM services s
            LEFT JOIN appointments a ON s.id = a.service_id AND a.appointment_date BETWEEN ? AND ?
            WHERE s.provider_id = ?
            GROUP BY s.id
            ORDER BY revenue DESC
        ");
        $stmt->execute([$this->monthStart, $this->monthEnd, $providerId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalRevenue    = array_sum(array_column($rows, 'revenue'));
        $totalBookings   = array_sum(array_column($rows, 'total'));
        $totalCompleted  = array_sum(array_column($rows, 'completed'));
        $overallRate     = $totalBookings > 0 ? round(($totalCompleted / $totalBookings) * 100) : 0;
        $cur = $this->currency;

        $kpiHtml = "<table class='kpi-row' cellspacing='6' cellpadding='0'>
          <tr>
            <td class='kpi-box'><div class='kpi-label'>Services Active</div><div class='kpi-value'>" . count($rows) . "</div></td>
            <td class='kpi-box'><div class='kpi-label'>Total Revenue</div><div class='kpi-value' style='color:#3b7d7a;'>{$cur}" . number_format($totalRevenue, 2) . "</div></td>
            <td class='kpi-box'><div class='kpi-label'>Total Bookings</div><div class='kpi-value'>{$totalBookings}</div></td>
            <td class='kpi-box'><div class='kpi-label'>Overall Success Rate</div><div class='kpi-value'>{$overallRate}%</div></td>
          </tr>
        </table>";

        $tableRows = '';
        $alt = false;
        foreach ($rows as $r) {
            $rowClass = $alt ? 'alt' : '';
            $alt = !$alt;
            $rate = $r['total'] > 0 ? round(($r['completed'] / $r['total']) * 100) : 0;
            $revShare = $totalRevenue > 0 ? round(($r['revenue'] / $totalRevenue) * 100) : 0;
            $rateColor = $rate >= 70 ? '#10b981' : ($rate >= 40 ? '#f59e0b' : '#ef4444');
            $tableRows .= "<tr class='{$rowClass}'>
              <td class='bold'>" . htmlspecialchars($r['service_name']) . "</td>
              <td class='right'>{$r['total']}</td>
              <td class='right' style='color:#10b981;'>{$r['completed']}</td>
              <td class='right' style='color:#ef4444;'>{$r['cancelled']}</td>
              <td class='right' style='color:{$rateColor}; font-weight:700;'>{$rate}%</td>
              <td class='right bold' style='color:#3b7d7a;'>{$cur}" . number_format((float)$r['revenue'], 2) . "</td>
              <td class='right'>{$cur}" . number_format((float)$r['avg_value'], 2) . "</td>
              <td class='right'>{$revShare}%</td>
            </tr>";
        }

        if (empty($rows)) {
            $tableRows = "<tr><td colspan='8' style='text-align:center;padding:20px;color:#94a3b8;'>No service data for {$this->monthLabel}.</td></tr>";
        } else {
            $tableRows .= "<tr class='total-row'>
              <td>TOTALS</td>
              <td class='right'>{$totalBookings}</td>
              <td class='right'>{$totalCompleted}</td>
              <td class='right'>" . array_sum(array_column($rows, 'cancelled')) . "</td>
              <td class='right'>{$overallRate}%</td>
              <td class='right'>{$cur}" . number_format($totalRevenue, 2) . "</td>
              <td class='right'>—</td>
              <td class='right'>100%</td>
            </tr>";
        }

        $body = $kpiHtml . "
        <div class='section-head'>Service Performance — {$this->monthLabel}</div>
        <table class='data-tbl'>
          <thead><tr>
            <th>Service</th><th class='right'>Total</th><th class='right'>Completed</th>
            <th class='right'>Cancelled</th><th class='right'>Success Rate</th>
            <th class='right'>Revenue</th><th class='right'>Avg Value</th><th class='right'>Rev Share</th>
          </tr></thead>
          <tbody>{$tableRows}</tbody>
        </table>";

        $html = $this->wrap('Service Performance Report', 'Per-service bookings, revenue & success rates', $body, '#8b5cf6');
        $this->stream($html, "Service_Performance_{$this->monthLabel}.pdf");
    }

    // ══════════════════════════════════════════════════════════════
    //  ADMIN REPORT 1 — Platform Revenue Report
    // ══════════════════════════════════════════════════════════════
    public function adminPlatformRevenue(): void
    {
        $cur = $this->currency;

        // Platform KPIs
        $kpiSt = $this->db->prepare("
            SELECT
              COALESCE(SUM(CASE WHEN p.status='completed' THEN p.amount ELSE 0 END), 0) AS gross,
              COALESCE(SUM(CASE WHEN p.refund_amount > 0 THEN p.refund_amount ELSE 0 END), 0) AS refunded,
              COUNT(DISTINCT p.provider_id) AS providers,
              COUNT(p.id) AS txns
            FROM payments p
            JOIN appointments a ON p.appointment_id = a.id
            WHERE a.appointment_date BETWEEN ? AND ?
        ");
        $kpiSt->execute([$this->monthStart, $this->monthEnd]);
        $kpi = $kpiSt->fetch(PDO::FETCH_ASSOC);
        $net = (float)$kpi['gross'] - (float)$kpi['refunded'];

        $kpiHtml = "<table class='kpi-row' cellspacing='6' cellpadding='0'>
          <tr>
            <td class='kpi-box'><div class='kpi-label'>Gross Revenue</div><div class='kpi-value'>{$cur}" . number_format((float)$kpi['gross'], 2) . "</div></td>
            <td class='kpi-box'><div class='kpi-label'>Total Refunds</div><div class='kpi-value' style='color:#ef4444;'>{$cur}" . number_format((float)$kpi['refunded'], 2) . "</div></td>
            <td class='kpi-box'><div class='kpi-label'>Net Platform Revenue</div><div class='kpi-value' style='color:#3b7d7a;'>{$cur}" . number_format($net, 2) . "</div></td>
            <td class='kpi-box'><div class='kpi-label'>Active Providers</div><div class='kpi-value'>{$kpi['providers']}</div><div class='kpi-hint'>{$kpi['txns']} transactions</div></td>
          </tr>
        </table>";

        // Per-provider breakdown
        $pStmt = $this->db->prepare("
            SELECT u.full_name AS provider, pp.business_name,
                   COUNT(a.id) AS bookings,
                   SUM(CASE WHEN a.status='completed' THEN 1 ELSE 0 END) AS completed,
                   SUM(CASE WHEN a.status='cancelled' THEN 1 ELSE 0 END) AS cancelled,
                   COALESCE(SUM(CASE WHEN a.status='completed' THEN a.total_amount END), 0) AS revenue,
                   COALESCE(SUM(p2.refund_amount), 0) AS refunded
            FROM users u
            JOIN provider_profiles pp ON u.id = pp.user_id
            LEFT JOIN appointments a ON u.id = a.provider_id AND a.appointment_date BETWEEN ? AND ?
            LEFT JOIN payments p2 ON a.id = p2.appointment_id AND p2.refund_amount > 0
            WHERE u.role = 'provider'
            GROUP BY u.id
            ORDER BY revenue DESC
        ");
        $pStmt->execute([$this->monthStart, $this->monthEnd]);
        $providers = $pStmt->fetchAll(PDO::FETCH_ASSOC);

        $tableRows = '';
        $alt = false;
        foreach ($providers as $i => $p) {
            $rowClass = $alt ? 'alt' : '';
            $alt = !$alt;
            $netP = (float)$p['revenue'] - (float)$p['refunded'];
            $rate = $p['bookings'] > 0 ? round(($p['completed'] / $p['bookings']) * 100) : 0;
            $rateColor = $rate >= 70 ? '#10b981' : ($rate >= 40 ? '#f59e0b' : '#ef4444');

            $tableRows .= "<tr class='{$rowClass}'>
              <td class='mono'>" . ($i + 1) . "</td>
              <td class='bold'>" . htmlspecialchars($p['business_name'] ?: $p['provider']) . "</td>
              <td class='right'>{$p['bookings']}</td>
              <td class='right' style='color:#10b981;'>{$p['completed']}</td>
              <td class='right' style='color:#ef4444;'>{$p['cancelled']}</td>
              <td class='right' style='color:{$rateColor}; font-weight:700;'>{$rate}%</td>
              <td class='right'>{$cur}" . number_format((float)$p['revenue'], 2) . "</td>
              <td class='right' style='color:#ef4444;'>" . ((float)$p['refunded'] > 0 ? "-{$cur}" . number_format((float)$p['refunded'], 2) : '—') . "</td>
              <td class='right bold' style='color:#3b7d7a;'>{$cur}" . number_format($netP, 2) . "</td>
            </tr>";
        }

        $body = $kpiHtml . "
        <div class='section-head'>Provider Revenue Breakdown — {$this->monthLabel}</div>
        <table class='data-tbl'>
          <thead><tr>
            <th>#</th><th>Provider / Business</th><th class='right'>Bookings</th>
            <th class='right'>Done</th><th class='right'>Cancelled</th><th class='right'>Rate</th>
            <th class='right'>Gross</th><th class='right'>Refunded</th><th class='right'>Net</th>
          </tr></thead>
          <tbody>{$tableRows}</tbody>
        </table>";

        $html = $this->wrap('Platform Revenue Report', 'Admin — all-provider revenue overview', $body, '#1e293b');
        $this->stream($html, "Platform_Revenue_{$this->monthLabel}.pdf");
    }

    // ══════════════════════════════════════════════════════════════
    //  ADMIN REPORT 2 — Provider Performance Report
    // ══════════════════════════════════════════════════════════════
    public function adminProviderPerformance(): void
    {
        $cur = $this->currency;
        $stmt = $this->db->prepare("
            SELECT u.full_name AS provider_name, pp.business_name,
                   COUNT(a.id) AS total_bookings,
                   SUM(CASE WHEN a.status='completed' THEN 1 ELSE 0 END) AS completed,
                   SUM(CASE WHEN a.status='cancelled' THEN 1 ELSE 0 END) AS cancelled,
                   COALESCE(SUM(CASE WHEN a.status='completed' THEN a.total_amount END), 0) AS revenue,
                   COALESCE((SELECT AVG(r.rating) FROM reviews r WHERE r.provider_id = u.id AND r.status='approved'), 0) AS avg_rating,
                   COALESCE((SELECT COUNT(*) FROM reviews r WHERE r.provider_id = u.id AND r.status='approved'), 0) AS reviews
            FROM users u
            JOIN provider_profiles pp ON u.id = pp.user_id
            LEFT JOIN appointments a ON u.id = a.provider_id AND a.appointment_date BETWEEN ? AND ?
            WHERE u.role = 'provider' AND u.status = 'active'
            GROUP BY u.id
            ORDER BY revenue DESC
        ");
        $stmt->execute([$this->monthStart, $this->monthEnd]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $tableRows = '';
        $alt = false;
        foreach ($rows as $i => $r) {
            $rowClass = $alt ? 'alt' : '';
            $alt = !$alt;
            $rate = $r['total_bookings'] > 0 ? round(($r['completed'] / $r['total_bookings']) * 100) : 0;
            $rc = $rate >= 70 ? '#10b981' : ($rate >= 40 ? '#f59e0b' : '#ef4444');
            $stars = str_repeat('★', round((float)$r['avg_rating'])) . str_repeat('☆', 5 - round((float)$r['avg_rating']));
            $tableRows .= "<tr class='{$rowClass}'>
              <td class='mono'>" . ($i + 1) . "</td>
              <td class='bold'>" . htmlspecialchars($r['business_name'] ?: $r['provider_name']) . "</td>
              <td>" . htmlspecialchars($r['provider_name']) . "</td>
              <td class='right'>{$r['total_bookings']}</td>
              <td class='right' style='color:#10b981;'>{$r['completed']}</td>
              <td class='right' style='color:#ef4444;'>{$r['cancelled']}</td>
              <td class='right' style='color:{$rc}; font-weight:700;'>{$rate}%</td>
              <td class='right bold' style='color:#3b7d7a;'>{$cur}" . number_format((float)$r['revenue'], 2) . "</td>
              <td><span style='color:#f59e0b;font-size:11px;'>{$stars}</span> " . number_format((float)$r['avg_rating'], 1) . " ({$r['reviews']})</td>
            </tr>";
        }

        if (empty($rows)) {
            $tableRows = "<tr><td colspan='9' style='text-align:center;padding:20px;color:#94a3b8;'>No provider data available.</td></tr>";
        }

        $body = "
        <div class='section-head'>All Active Providers — {$this->monthLabel}</div>
        <table class='data-tbl'>
          <thead><tr>
            <th>#</th><th>Business</th><th>Owner</th><th class='right'>Bookings</th>
            <th class='right'>Done</th><th class='right'>Cancelled</th><th class='right'>Success</th>
            <th class='right'>Revenue</th><th>Rating</th>
          </tr></thead>
          <tbody>{$tableRows}</tbody>
        </table>";

        $html = $this->wrap('Provider Performance Report', 'Admin — ranked provider performance overview', $body, '#1e293b');
        $this->stream($html, "Provider_Performance_{$this->monthLabel}.pdf");
    }

    // ══════════════════════════════════════════════════════════════
    //  ADMIN REPORT 3 — Refunds & Disputes Report
    // ══════════════════════════════════════════════════════════════
    public function adminRefunds(): void
    {
        $cur = $this->currency;
        $stmt = $this->db->prepare("
            SELECT p.id, p.amount, p.refund_amount, p.refund_id, p.refund_policy_applied, p.created_at,
                   cu.full_name AS customer, pp.business_name AS provider,
                   s.service_name, a.appointment_date, a.cancellation_reason
            FROM payments p
            JOIN appointments a ON p.appointment_id = a.id
            JOIN users cu ON p.customer_id = cu.id
            JOIN provider_profiles pp ON p.provider_id = pp.user_id
            JOIN services s ON a.service_id = s.id
            WHERE p.refund_amount > 0
              AND (p.status = 'refunded' OR (p.refund_id IS NOT NULL AND p.refund_id != ''))
              AND a.appointment_date BETWEEN ? AND ?
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([$this->monthStart, $this->monthEnd]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalRefunded = array_sum(array_column($rows, 'refund_amount'));
        $totalOriginal = array_sum(array_column($rows, 'amount'));

        $kpiHtml = "<table class='kpi-row' cellspacing='6' cellpadding='0'>
          <tr>
            <td class='kpi-box'><div class='kpi-label'>Total Refunds</div><div class='kpi-value'>" . count($rows) . "</div></td>
            <td class='kpi-box'><div class='kpi-label'>Total Refunded</div><div class='kpi-value' style='color:#ef4444;'>{$cur}" . number_format($totalRefunded, 2) . "</div></td>
            <td class='kpi-box'><div class='kpi-label'>Original Paid</div><div class='kpi-value'>{$cur}" . number_format($totalOriginal, 2) . "</div></td>
            <td class='kpi-box'><div class='kpi-label'>Refund Ratio</div><div class='kpi-value'>" . ($totalOriginal > 0 ? round(($totalRefunded / $totalOriginal) * 100, 1) : 0) . "%</div></td>
          </tr>
        </table>";

        $tableRows = '';
        $alt = false;
        foreach ($rows as $i => $r) {
            $rowClass = $alt ? 'alt' : '';
            $alt = !$alt;
            $policy = $r['refund_policy_applied'] ?? '—';
            $pBadge = match($policy) { 'full' => 'badge-completed', 'partial' => 'badge-pending', 'none' => 'badge-cancelled', default => '' };
            $reason = $r['cancellation_reason'] ?: '—';
            $tableRows .= "<tr class='{$rowClass}'>
              <td class='mono'>" . ($i + 1) . "</td>
              <td class='bold'>" . htmlspecialchars($r['customer']) . "</td>
              <td>" . htmlspecialchars($r['provider']) . "</td>
              <td>" . htmlspecialchars($r['service_name']) . "</td>
              <td>" . date('d M Y', strtotime($r['appointment_date'])) . "</td>
              <td class='right'>{$cur}" . number_format((float)$r['amount'], 2) . "</td>
              <td class='right bold' style='color:#ef4444;'>{$cur}" . number_format((float)$r['refund_amount'], 2) . "</td>
              <td><span class='badge {$pBadge}'>" . ucfirst($policy) . "</span></td>
              <td style='font-size:9px;color:#64748b;'>" . htmlspecialchars(substr($reason, 0, 35)) . "...</td>
            </tr>";
        }

        if (empty($rows)) {
            $tableRows = "<tr><td colspan='9' style='text-align:center;padding:20px;color:#94a3b8;'>No refunds in {$this->monthLabel}.</td></tr>";
        } else {
            $tableRows .= "<tr class='total-row'>
              <td colspan='5' class='right'>TOTALS</td>
              <td class='right'>{$cur}" . number_format($totalOriginal, 2) . "</td>
              <td class='right'>{$cur}" . number_format($totalRefunded, 2) . "</td>
              <td colspan='2'></td>
            </tr>";
        }

        $body = $kpiHtml . "
        <div class='section-head'>All Refunds &amp; Disputes — {$this->monthLabel}</div>
        <table class='data-tbl'>
          <thead><tr>
            <th>Refund ID</th><th>Customer</th><th>Provider</th><th>Service</th>
            <th>Apt. Date</th><th class='right'>Paid</th><th class='right'>Refunded</th>
            <th>Policy</th><th>Reason</th>
          </tr></thead>
          <tbody>{$tableRows}</tbody>
        </table>";

        $html = $this->wrap('Refunds &amp; Disputes Report', 'Admin — all platform refunds for the current month', $body, '#ef4444');
        $this->stream($html, "Admin_Refunds_{$this->monthLabel}.pdf");
    }
}
