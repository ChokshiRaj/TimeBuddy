<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Calendar -
        <?= getSetting('site_name') ?: 'TimeBuddy' ?>
    </title>
    <!-- Bootstrap 3 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <!-- FullCalendar 6 -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            overflow: hidden;
            background-color: #f8fafc;
        }

        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .main-calendar-wrapper {
            height: calc(100vh - 65px);
            padding: 0;
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .calendar-card {
            background: #ffffff;
            flex: 1;
            border: none;
            padding: 0px 10px 0 10px;
            margin-top: 10px;
            display: flex;
            flex-direction: column;
            box-shadow: none;
        }

        #calendar {
            flex: 1;
            min-height: 0;
        }

        /* FullCalendar Customization */
        #calendar {
            background: #fff;
            padding: 5px;
            margin-top: 5px;
        }

        .fc .fc-toolbar-title {
            font-weight: 700;
            font-size: 1.5em;
            color: #1e293b;
        }

        .fc .fc-button-primary {
            background-color: #3b7d7a;
            border-color: #3b7d7a;
            font-weight: 600;
            text-transform: capitalize;
            border-radius: 8px;
            padding: 8px 16px;
        }

        .fc .fc-button-primary:hover {
            background-color: #2d615e;
            border-color: #2d615e;
        }

        .fc .fc-button-primary:disabled {
            background-color: #94a3b8;
            border-color: #94a3b8;
        }

        .fc-event {
            cursor: pointer;
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 0.85em;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .fc-daygrid-event-dot {
            border-color: #4f46e5;
        }

        /* Modal Customization */
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .modal-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 20px 25px;
            border-radius: 16px 16px 0 0;
        }

        .modal-title {
            font-weight: 700;
            color: #1e293b;
        }

        .modal-body {
            padding: 25px;
        }

        .info-row {
            display: flex;
            margin-bottom: 20px;
            align-items: center;
        }

        .info-label {
            width: 100px;
            font-weight: 700;
            color: #94a3b8;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-value {
            flex: 1;
            color: #1e293b;
            font-weight: 600;
            font-size: 15px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-confirmed {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-completed {
            background: #10b981;
            color: #fff;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Off Days and Special Dates Styling */
        .fc .day-off-event {
            opacity: 0.7;
            font-weight: 600;
        }

        .fc .weekly-off-event {
            opacity: 0.5;
            font-style: italic;
        }

        .fc .custom-hours-event {
            opacity: 0.6;
            font-weight: 600;
        }

        /* Make background events more visible */
        .fc .fc-bg-event {
            opacity: 1 !important;
        }

        /* Break time styling */
        .fc .break-time-event {
            opacity: 0.8;
            font-weight: 600;
        }

        /* Non-working hours styling */
        .fc .non-working-hours {
            opacity: 0.3;
        }

        /* Legend for calendar */
        .calendar-legend {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 15px;
            padding: 12px;
            background: #f8fafc;
            border-radius: 8px;
            font-size: 12px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .legend-color {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            border: 1.5px solid rgba(0, 0, 0, 0.1);
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        /* Tooltip styling */
        .tooltip {
            position: absolute;
            z-index: 1070;
            padding: 5px 10px;
            font-size: 12px;
            line-height: 1.4;
            opacity: 1;
            border-radius: 4px;
            background-color: #333;
            color: #fff;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="main-calendar-wrapper">
        <div class="calendar-card">
            <div class="filter-bar"
                style="margin-bottom: 10px; display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <label style="margin: 0; font-weight: 600; color: #64748b;">Service:</label>
                    <select id="serviceFilter" class="form-control" style="width: 200px; border-radius: 8px;">
                        <option value="all">All Services</option>
                        <?php if (!empty($services)): ?>
                            <?php foreach ($services as $svc): ?>
                                <option value="<?= $svc['id'] ?>" data-category="<?= $svc['category_id'] ?>">
                                    <?= htmlspecialchars($svc['service_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <label style="margin: 0; font-weight: 600; color: #64748b;">Status:</label>
                    <select id="statusFilter" class="form-control" style="width: 180px; border-radius: 8px;">
                        <option value="all">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="rescheduled">Rescheduled</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div style="margin-left: auto; display: flex; gap: 10px;">
                    <button id="showLegend" class="btn btn-default" style="border-radius: 8px; font-weight: 600;"
                        data-toggle="tooltip" data-placement="top" title="Color Guide">
                        <i class="glyphicon glyphicon-info-sign"></i>
                    </button>
                    <button id="refreshCalendar" class="btn btn-default" style="border-radius: 8px; font-weight: 600;"
                        data-toggle="tooltip" data-placement="top" title="Refresh Calendar">
                        <i class="glyphicon glyphicon-refresh"></i>
                    </button>
                </div>

            </div>

            <div id='calendar'></div>
        </div>
    </div>

    <!-- Appointment Detail Modal -->
    <div class="modal fade" id="eventModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Booking Details</h4>
                </div>
                <div class="modal-body">
                    <div class="info-row">
                        <div class="info-label">Service</div>
                        <div class="info-value" id="modal-service" style="letter-spacing: -0.5px;"></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Customer</div>
                        <div class="info-value" id="modal-customer"
                            style="font-size: 18px; font-weight: 800; letter-spacing: -0.5px;"></div>
                    </div>
                    <div class="info-row" style="align-items: flex-start;">
                        <div class="info-label">Contact</div>
                        <div class="info-value">
                            <div style="margin-bottom: 5px;">
                                <i class="fa fa-phone" style="width: 20px; color: #94a3b8;"></i> <span
                                    id="modal-phone"></span>
                            </div>
                            <div>
                                <i class="fa fa-envelope" style="width: 20px; color: #94a3b8;"></i> <span
                                    id="modal-email"></span>
                            </div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Time</div>
                        <div class="info-value" id="modal-time" style="font-size: 14px;"></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Price</div>
                        <div class="info-value" id="modal-price"
                            style="font-size: 20px; font-weight: 800; color: #1e293b;"></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <span id="modal-status-badge" class="status-badge"></span>
                        </div>
                    </div>

                    <div id="modal-cancellation-block"
                        style="display: none; margin-top: 0px; margin-bottom: 20px; padding: 12px; background: #fff1f2; border-radius: 8px; border: 1px solid #fecaca;">
                        <label id="modal-cancelled-by-label"
                            style="font-size: 10px; font-weight: 700; color: #991b1b; text-transform: uppercase; display: block; margin-bottom: 4px;"></label>
                        <p id="modal-cancellation-reason"
                            style="margin: 0; color: #7f1d1d; font-size: 13px; font-weight: 500;">
                        </p>
                    </div>

                    <div id="cancellation-reason-section"
                        style="display: none; margin-top: 15px; padding-top: 15px; border-top: 1px dotted #e2e8f0;">
                        <label
                            style="font-size: 11px; font-weight: 700; color: #991b1b; text-transform: uppercase;">Reason
                            for Cancellation</label>
                        <textarea id="cancel-reason-input" class="form-control" rows="2"
                            placeholder="Tell the customer why you are cancelling..."
                            style="border-radius: 8px; margin-top: 5px;"></textarea>
                        <div style="margin-top: 10px; display: flex; gap: 10px;">
                            <button class="btn btn-danger btn-sm confirm-cancel-btn"
                                style="border-radius: 8px; font-weight: 700; flex: 1;">Confirm Cancellation</button>
                            <button class="btn btn-default btn-sm cancel-abort-btn"
                                style="border-radius: 8px; font-weight: 700;">Back</button>
                        </div>
                    </div>

                    <div id="quick-actions" style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #f1f5f9;">
                        <h5
                            style="font-weight: 700; color: #64748b; font-size: 11px; text-transform: uppercase; margin-bottom: 12px; letter-spacing: 0.05em;">
                            Quick Actions</h5>
                        <div style="display: flex; gap: 10px;">
                            <button class="btn btn-sm status-update-btn" data-status="confirmed"
                                style="background-color: #3b7d7a; color: #fff; border: none; border-radius: 8px; padding: 8px 15px; font-weight: 700;">Confirm</button>
                            <button class="btn btn-sm status-update-btn" data-status="completed"
                                style="background-color: #10b981; color: #fff; border: none; border-radius: 8px; padding: 8px 15px; font-weight: 700;">Complete</button>
                            <button class="btn btn-sm status-update-btn" data-status="cancelled"
                                style="background-color: #ef4444; color: #fff; border: none; border-radius: 8px; padding: 8px 15px; font-weight: 700;">Cancel</button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: none; padding: 20px 25px;">
                    <button type="button" class="btn btn-link" data-dismiss="modal"
                        style="color: #64748b; font-weight: 700; text-decoration: none;">Close</button>
                    <a href="#" id="modal-view-details" class="btn btn-primary"
                        style="background-color: #3b7d7a; border: none; border-radius: 12px; padding: 10px 20px; font-weight: 700;">View
                        Full Details</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar Legend Modal -->
    <div class="modal fade" id="legendModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Calendar Color Guide</h4>
                </div>
                <div class="modal-body">
                    <div class="calendar-legend"
                        style="flex-direction: column; gap: 15px; background: transparent; padding: 0;">
                        <div class="legend-item" style="padding-bottom: 5px; border-bottom: 1px dashed #f1f5f9;">
                            <div class="legend-color" style="background-color: #f1f5f9; border-color: #cbd5e1;"></div>
                            <span style="color: #64748b; font-weight: 600; font-size: 13px;">Non-Working Hours</span>
                        </div>
                        <div class="legend-item" style="padding-bottom: 5px; border-bottom: 1px dashed #f1f5f9;">
                            <div class="legend-color"
                                style="background-color: #ffffff; border-color: #e2e8f0; border-style: solid; border-width: 2px;">
                            </div>
                            <span style="color: #d97706; font-weight: 600; font-size: 13px;">Break Time</span>
                        </div>
                        <div class="legend-item" style="padding-bottom: 5px; border-bottom: 1px dashed #f1f5f9;">
                            <div class="legend-color"
                                style="background-color: #f3f4f6; border-color: #9ca3af; border-style: solid;"></div>
                            <span style="color: #6b7280; font-weight: 600; font-size: 13px;">Weekly Off</span>
                        </div>
                        <div class="legend-item" style="padding-bottom: 5px; border-bottom: 1px dashed #f1f5f9;">
                            <div class="legend-color" style="background-color: #fee2e2; border-color: #ef4444;"></div>
                            <span style="color: #991b1b; font-weight: 600; font-size: 13px;">Holiday / Day Off</span>
                        </div>
                        <div class="legend-item" style="padding-bottom: 5px; border-bottom: 1px dashed #f1f5f9;">
                            <div class="legend-color" style="background-color: #dbeafe; border-color: #3b82f6;"></div>
                            <span style="color: #1e40af; font-weight: 600; font-size: 13px;">Custom Hours</span>
                        </div>
                        <div class="legend-item" style="padding-bottom: 5px; border-bottom: 1px dashed #f1f5f9;">
                            <div class="legend-color" style="background-color: #f59e0b;"></div>
                            <span style="color: #92400e; font-weight: 600; font-size: 13px;">Pending Booking</span>
                        </div>
                        <div class="legend-item" style="padding-bottom: 5px; border-bottom: 1px dashed #f1f5f9;">
                            <div class="legend-color" style="background-color: #3b82f6;"></div>
                            <span style="color: #1e40af; font-weight: 600; font-size: 13px;">Confirmed Booking</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #10b981;"></div>
                            <span style="color: #166534; font-weight: 600; font-size: 13px;">Completed
                                Appointment</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: '100%',
                navLinks: true, // can click day/week names to navigate views
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: function (fetchInfo, successCallback, failureCallback) {
                    var serviceId = $('#serviceFilter').val();
                    var status = $('#statusFilter').val();
                    $.ajax({
                        url: '<?= BASE_URL ?>/provider/getCalendarEvents',
                        data: {
                            service_id: serviceId,
                            status: status,
                            start: fetchInfo.startStr,
                            end: fetchInfo.endStr
                        },
                        success: function (data) {
                            successCallback(data);
                        }
                    });
                },

                dateClick: function (info) {
                    calendar.changeView('timeGridDay', info.dateStr);
                },
                eventClick: function (info) {
                    if (info.event.display === 'background') return;

                    var event = info.event;
                    var props = event.extendedProps;

                    $('#modal-service').text(props.service_name);
                    $('#modal-customer').text(props.customer);
                    $('#modal-phone').text(props.phone);
                    $('#modal-email').text(props.email);

                    // Price
                    var currency = '<?= getSetting('currency') ?: '₹' ?>';
                    $('#modal-price').text(currency + props.price);

                    // Status Badge
                    var status = props.status.toUpperCase();
                    $('#modal-status-badge').text(status)
                        .removeClass('status-pending status-confirmed status-completed status-cancelled')
                        .addClass('status-' + props.status.toLowerCase());

                    // Store appointment ID for quick actions
                    $('#eventModal').attr('data-id', event.id);

                    // Time formatting
                    var start = event.start.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    var end = event.end ? event.end.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) : '';
                    $('#modal-time').text(event.start.toLocaleDateString() + ' (' + start + (end ? ' - ' + end : '') + ')');

                    // Reset views
                    $('#cancellation-reason-section').hide();
                    $('#modal-cancellation-block').hide();

                    // Cancellation Reason & Quick Actions Logic
                    var lowStatus = props.status.toLowerCase();
                    $('.status-update-btn').attr('disabled', false).css('opacity', '1').show();
                    $('#quick-actions-notice').remove();

                    if (lowStatus === 'cancelled') {
                        $('#modal-cancellation-block').show();

                        // Show WHO cancelled
                        var cancelledBy = props.cancelled_by || null;
                        var customer = props.customer || 'Customer';
                        var byLabel, byColor;
                        if (cancelledBy === 'customer') {
                            byLabel = '🙍 Cancelled by Customer (' + customer + ')';
                            byColor = '#b45309';
                        } else if (cancelledBy === 'provider') {
                            byLabel = '🏢 Cancelled by You (Provider)';
                            byColor = '#991b1b';
                        } else {
                            byLabel = '✖ Appointment Cancelled';
                            byColor = '#64748b';
                        }
                        $('#modal-cancelled-by-label').text(byLabel).css('color', byColor);

                        var reason = props.cancellation_reason ? 'Reason: ' + props.cancellation_reason : 'No reason provided.';
                        $('#modal-cancellation-reason').text(reason);

                        // Disable buttons as per user request
                        $('.status-update-btn').attr('disabled', true).css('opacity', '0.5');
                        $('#quick-actions').show();
                        $('#quick-actions').append('<p id="quick-actions-notice" style="color: #94a3b8; font-size: 11px; margin-top: 8px; font-weight: 600;"><i class="fa fa-ban"></i> Actions disabled for cancelled bookings</p>');
                    } else {
                        if (lowStatus === 'completed') {
                            $('#quick-actions').hide();
                        } else {
                            $('#quick-actions').show();
                            // Hide buttons that don't make sense for current status
                            $('.status-update-btn[data-status="confirmed"]').toggle(lowStatus === 'pending');
                            $('.status-update-btn[data-status="completed"]').toggle(lowStatus === 'confirmed' || lowStatus === 'pending');
                        }
                    }

                    $('#modal-view-details').attr('href', '<?= BASE_URL ?>/provider/viewAppointment/' + event.id);

                    $('#eventModal').modal('show');
                },
                eventMouseEnter: function (info) {
                    if (info.event.display === 'background') {
                        info.el.style.cursor = 'default';
                        return;
                    }
                    info.el.style.opacity = '0.8';
                },
                eventMouseLeave: function (info) {
                    if (info.event.display === 'background') return;
                    info.el.style.opacity = '1';
                }
            });
            calendar.render();

            // Refetch events on filter change
            $('#serviceFilter, #statusFilter').on('change', function () {
                calendar.refetchEvents();
            });

            // Manual Refresh
            $('#refreshCalendar').on('click', function () {
                calendar.refetchEvents();
            });

            // Show Legend Modal
            $('#showLegend').on('click', function () {
                $('#legendModal').modal('show');
            });

            // Quick Action Status Updates
            $('.status-update-btn').on('click', function () {
                var appointmentId = $('#eventModal').attr('data-id');
                var newStatus = $(this).data('status');

                if (!appointmentId) return;

                if (newStatus === 'cancelled') {
                    // Show cancellation reason input section
                    $('#quick-actions').hide();
                    $('#cancellation-reason-section').show();
                    $('#cancel-reason-input').val('').focus();
                    return;
                }

                if (!confirm('Are you sure you want to mark this appointment as ' + newStatus + '?')) return;

                updateAppointmentRemote(appointmentId, newStatus);
            });

            // Confirm Cancellation with Reason
            $('.confirm-cancel-btn').on('click', function () {
                var appointmentId = $('#eventModal').attr('data-id');
                var reason = $('#cancel-reason-input').val().trim();

                if (!reason) {
                    alert('Please provide a reason for cancellation.');
                    $('#cancel-reason-input').focus();
                    return;
                }

                if (!confirm('Are you sure you want to cancel this appointment?')) return;

                updateAppointmentRemote(appointmentId, 'cancelled', reason);
            });

            // Abort Cancellation
            $('.cancel-abort-btn').on('click', function () {
                $('#cancellation-reason-section').hide();
                $('#quick-actions').show();
            });


            function updateAppointmentRemote(appointmentId, newStatus, reason = null) {
                $.ajax({
                    url: '<?= BASE_URL ?>/provider/updateAppointmentStatus',
                    method: 'POST',
                    data: {
                        csrf_token: '<?= $_SESSION['csrf_token'] ?? '' ?>',
                        appointment_id: appointmentId,
                        status: newStatus,
                        reason: reason
                    },
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            $('#eventModal').modal('hide');
                            calendar.refetchEvents();
                        } else {
                            alert('Failed to update status. Please try again.');
                        }
                    },
                    error: function () {
                        alert('Error communicating with server.');
                    }
                });
            }

            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip({
                trigger: 'hover',
                animation: true
            });
        });
    </script>
</body>

</html>