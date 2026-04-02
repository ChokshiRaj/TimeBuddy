<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedule - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
        }

        .container {
            padding-top: 10px;
            padding-bottom: 50px;
        }

        .page-header {
            margin-bottom: 30px;
            padding-bottom: 0;
            border: none;
        }

        .page-header h2 {
            font-weight: 800;
            font-size: 28px;
            letter-spacing: -0.025em;
            color: #0f172a;
            margin: 0 0 5px 0;
        }

        .page-header p {
            color: #64748b;
            margin: 0;
            font-size: 14px;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
        }

        .card h3 {
            font-weight: 700;
            font-size: 18px;
            color: #0f172a;
            margin-top: 0;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f1f5f9;
        }

        .day-schedule {
            background: #f8fafc;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 12px;
            border: 1px solid #e2e8f0;
        }

        .day-schedule:hover {
            background: #f1f5f9;
        }

        .day-name {
            font-weight: 700;
            font-size: 14px;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            margin-bottom: 12px;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 8px 12px;
            height: auto;
            box-shadow: none;
            transition: all 0.2s;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            outline: none;
        }

        .checkbox label {
            font-weight: 600;
            color: #475569;
        }

        .btn {
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-primary {
            background-color: #4f46e5;
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: #4338ca;
            color: #ffffff;
        }

        .btn-success {
            background-color: #10b981;
            color: #ffffff;
        }

        .btn-success:hover {
            background-color: #059669;
            color: #ffffff;
        }

        .btn-danger {
            background-color: #ef4444;
            color: #ffffff;
        }

        .btn-danger:hover {
            background-color: #dc2626;
            color: #ffffff;
        }

        .alert {
            border-radius: 8px;
            border: none;
        }

        .special-date-item {
            background: #ffffff;
            padding: 16px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .special-date-item:hover {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .date-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 12px;
        }

        .badge-holiday {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-custom {
            background: #dbeafe;
            color: #1e40af;
        }

        .time-inputs {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .time-inputs label {
            margin: 0;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
        }

        @media (max-width: 768px) {
            .time-inputs {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        /* Validation Styling */
        .error-text {
            color: #ec0400ff !important;
            font-size: 11px;
            margin-top: 5px;
            display: none;
            font-weight: 600;
        }

        .has-error .form-control {
            border-color: #ff0400ff !important;
            box-shadow: 0 0 0 3px rgba(236, 4, 0, 0.1) !important;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>
    <?php include 'app/views/partials/onboarding_hud.php'; ?>

    <div class="container">
        <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    <i class="fa fa-check-circle"></i>
                    <?php
                    if ($_GET['success'] == 'saved')
                        echo 'Schedule saved successfully!';
                    if ($_GET['success'] == 'date_added')
                        echo 'Special date added successfully!';
                    if ($_GET['success'] == 'date_deleted')
                        echo 'Special date deleted successfully!';
                    ?>
                </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    <i class="fa fa-exclamation-circle"></i> Failed to save changes. Please try again.
                </div>
        <?php endif; ?>

        <div class="page-header">
            <h2><i class="fa fa-calendar-alt"></i> My Schedule</h2> 
        </div>

        <div class="row">
            <!-- Weekly Schedule -->
            <div class="col-md-8">
                <div class="card">
                    <h3><i class="fa fa-clock"></i> Weekly Availability</h3>
                    <form action="<?= BASE_URL ?>/provider/saveSchedule" method="POST">
                        <?php
                        $days = [
                            'monday' => 'Monday',
                            'tuesday' => 'Tuesday',
                            'wednesday' => 'Wednesday',
                            'thursday' => 'Thursday',
                            'friday' => 'Friday',
                            'saturday' => 'Saturday',
                            'sunday' => 'Sunday'
                        ];

                        foreach ($days as $key => $label):
                            $schedule = $weekly_schedule[$key] ?? null;
                            $is_available = $schedule ? $schedule['is_available'] : 0;
                            $start_time = $schedule ? $schedule['start_time'] : '09:00';
                            $end_time = $schedule ? $schedule['end_time'] : '17:00';
                            $break_start = $schedule ? $schedule['break_start'] : '';
                            $break_end = $schedule ? $schedule['break_end'] : '';
                            ?>
                                <div class="day-schedule">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" name="schedule[<?= $key ?>][is_available]"
                                                        <?= $is_available ? 'checked' : '' ?>
                                                        onchange="toggleDayInputs('<?= $key ?>', this.checked)">
                                                    <span class="day-name"><?= $label ?></span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-9">
                                            <div class="time-inputs" id="inputs-<?= $key ?>" style="<?= !$is_available ? 'display:none;' : '' ?> flex-direction: column;">
                                                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: nowrap;">
                                                    <div class="form-group" style="margin-bottom: 0;">
                                                        <label>Start</label>
                                                        <input type="time" class="form-control input-sm"
                                                            name="schedule[<?= $key ?>][start_time]"
                                                            value="<?= $start_time ?>" style="width: 120px;">
                                                    </div>
                                                    <div class="form-group" style="margin-bottom: 0;">
                                                        <label>End</label>
                                                        <input type="time" class="form-control input-sm"
                                                            name="schedule[<?= $key ?>][end_time]"
                                                            value="<?= $end_time ?>" style="width: 120px;">
                                                    </div>
                                                    <div class="form-group" style="margin-bottom: 0;">
                                                        <label>Break Start</label>
                                                        <input type="time" class="form-control input-sm"
                                                            name="schedule[<?= $key ?>][break_start]"
                                                            value="<?= $break_start ?>" style="width: 120px;">
                                                    </div>
                                                    <div class="form-group" style="margin-bottom: 0;">
                                                        <label>Break End</label>
                                                        <input type="time" class="form-control input-sm"
                                                            name="schedule[<?= $key ?>][break_end]"
                                                            value="<?= $break_end ?>" style="width: 120px;">
                                                    </div>
                                                </div>
                                                <div class="error-text" id="error-<?= $key ?>" style="margin-top: 5px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <?php endforeach; ?>

                        <div style="margin-top: 20px; text-align: right;">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fa fa-save"></i> Save Weekly Schedule
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Special Dates -->
            <div class="col-md-4">
                <div class="card">
                    <h3><i class="fa fa-calendar-day"></i> Holiday & Vacations</h3>

                    <!-- Add Single Special Date Form -->
                    <h4 style="font-weight: 700; font-size: 14px; color: #64748b; margin-bottom: 12px;">
                        <i class="fa fa-calendar-day"></i> Holiday Date
                    </h4>

                    <form action="<?= BASE_URL ?>/provider/addSpecialDate" method="POST" style="margin-bottom: 20px;">
                        <div class="form-group">
                            <label>Date</label>
                            <input type="date" name="date" id="special_date" class="form-control"
                                min="<?= date('Y-m-d') ?>">
                            <span class="error-text" id="special_date_error">Date must be today or in the future.</span>
                        </div>
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="is_available" id="specialAvailable"
                                    onchange="toggleSpecialTime(this.checked)">
                                Available (Custom Hours)
                            </label>
                        </div>
                        <div id="specialTimeInputs" style="display:none;">
                            <div class="form-group">
                                <label>Start Time</label>
                                <input type="time" name="start_time" id="special_start" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>End Time</label>
                                <input type="time" name="end_time" id="special_end" class="form-control">
                            </div>
                            <span class="error-text" id="special_time_error" style="margin-bottom: 15px; display: block;"></span>
                        </div>
                        <div class="form-group">
                            <label>Reason</label>
                            <input type="text" name="reason" class="form-control"
                                placeholder="e.g., Holiday, Vacation">
                        </div>
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fa fa-plus"></i> Add Holiday Date
                        </button>
                    </form>

                    <hr>
                    <!-- Add Vacation Period (Date Range) -->
                    <div style="background: #ffffffff; padding: 16px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ffffffff;">
                        <h4 style="font-weight: 700; font-size: 14px; color: #92400e; margin-top: 0; margin-bottom: 12px;">
                            <i class="fa fa-umbrella-beach"></i> Add Vacation Period
                        </h4>
                        <form action="<?= BASE_URL ?>/provider/addVacationPeriod" method="POST">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label style="font-size: 12px;">Start Date</label>
                                        <input type="date" name="start_date" id="vacation_start" class="form-control"
                                            min="<?= date('Y-m-d') ?>">
                                        <span class="error-text" id="vacation_start_error">Start date is required.</span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label style="font-size: 12px;">End Date</label>
                                        <input type="date" name="end_date" id="vacation_end" class="form-control"
                                            min="<?= date('Y-m-d') ?>">
                                        <span class="error-text" id="vacation_end_error">End date is required.</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label style="font-size: 12px;">Reason</label>
                                <input type="text" name="reason" class="form-control"
                                    placeholder="e.g., Summer Vacation, Family Trip">
                            </div>
                            <button type="submit" class="btn btn-warning btn-block" style="background-color: #bfbfbfff; color: white;">
                                <i class="fa fa-calendar-plus"></i> Block Vacation Period
                            </button>
                        </form>
                    </div>

                    <hr style="margin: 20px 0;">

                    <!-- List Special Dates -->
                    <h4 style="font-weight: 700; font-size: 14px; color: #64748b; margin-bottom: 12px;">
                        Upcoming Holiday & Vacation Dates
                    </h4>
                    <?php if (!empty($special_dates)): ?>
                            <?php foreach ($special_dates as $sd): ?>
                                    <div class="special-date-item">
                                        <div>
                                            <div style="font-weight: 700; color: #1e293b; margin-bottom: 4px;">
                                                <?= date('M d, Y', strtotime($sd['date'])) ?>
                                            </div>
                                            <span class="date-badge <?= $sd['is_available'] ? 'badge-custom' : 'badge-holiday' ?>">
                                                <?= $sd['is_available'] ? 'Custom Hours' : 'Day Off' ?>
                                            </span>
                                            <?php if ($sd['reason']): ?>
                                                    <div style="font-size: 12px; color: #64748b; margin-top: 4px;">
                                                        <?= htmlspecialchars($sd['reason']) ?>
                                                    </div>
                                            <?php endif; ?>
                                            <?php if ($sd['is_available'] && $sd['start_time']): ?>
                                                    <div style="font-size: 12px; color: #64748b; margin-top: 4px;">
                                                        <i class="fa fa-clock"></i>
                                                        <?= date('g:i A', strtotime($sd['start_time'])) ?> -
                                                        <?= date('g:i A', strtotime($sd['end_time'])) ?>
                                                    </div>
                                            <?php endif; ?>
                                        </div>
                                        <a href="<?= BASE_URL ?>/provider/deleteSpecialDate/<?= $sd['id'] ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this special date?')">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </div>
                            <?php endforeach; ?>
                    <?php else: ?>
                            <p class="text-muted" style="text-align: center; padding: 20px;">
                                No special dates scheduled
                            </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <script>
        function toggleDayInputs(day, isChecked) {
            const inputs = document.getElementById('inputs-' + day);
            if (isChecked) {
                inputs.style.display = 'flex';
            } else {
                inputs.style.display = 'none';
            }
        }

        function toggleSpecialTime(isChecked) {
            const timeInputs = document.getElementById('specialTimeInputs');
            if (isChecked) {
                timeInputs.style.display = 'block';
            } else {
                timeInputs.style.display = 'none';
            }
        }

        $(document).ready(function () {
            // Validation for Weekly Schedule Form
            $('form[action*="saveSchedule"]').on('submit', function (e) {
                let isValid = true;
                
                // Reset Errors
                $('.form-group').removeClass('has-error');
                $('.error-text').hide().text('');

                // Check each enabled day for valid time ranges
                $('input[type="checkbox"][name*="is_available"]:checked').each(function () {
                    const dayKey = $(this).attr('name').match(/\[(.*?)\]/)[1];
                    const startInput = $('input[name="schedule[' + dayKey + '][start_time]"]');
                    const endInput = $('input[name="schedule[' + dayKey + '][end_time]"]');
                    const breakStartInput = $('input[name="schedule[' + dayKey + '][break_start]"]');
                    const breakEndInput = $('input[name="schedule[' + dayKey + '][break_end]"]');
                    
                    let startTime = startInput.val();
                    let endTime = endInput.val();
                    let breakStart = breakStartInput.val();
                    let breakEnd = breakEndInput.val();
                    const errorContainer = $('#error-' + dayKey);

                    // Auto-correct end times (assuming they meant PM if end < start AND end < 12)
                    if (startTime && endTime) {
                        let sH = parseInt(startTime.split(':')[0]);
                        let eH = parseInt(endTime.split(':')[0]);
                        if (sH >= eH && eH < 12) {
                            let newEH = eH + 12;
                            endTime = newEH.toString().padStart(2, '0') + ':' + endTime.split(':')[1];
                            endInput.val(endTime);
                        }
                    }

                    if (breakStart && breakEnd) {
                        let bsH = parseInt(breakStart.split(':')[0]);
                        let beH = parseInt(breakEnd.split(':')[0]);
                        if (bsH >= beH && beH < 12) {
                            let newBEH = beH + 12;
                            breakEnd = newBEH.toString().padStart(2, '0') + ':' + breakEnd.split(':')[1];
                            breakEndInput.val(breakEnd);
                        }
                    }

                    // Validate start time is before end time
                    if (startTime && endTime && startTime >= endTime) {
                        isValid = false;
                        startInput.closest('.form-group').addClass('has-error');
                        endInput.closest('.form-group').addClass('has-error');
                        errorContainer.append('• Start time must be before end time.<br>').show();
                    }

                    // Validate break times ONLY if both provided and NOT the same (e.g. 00:00)
                    if (breakStart && breakEnd && breakStart !== "" && breakEnd !== "" && breakStart !== breakEnd) {
                        if (breakStart >= breakEnd) {
                            isValid = false;
                            breakStartInput.closest('.form-group').addClass('has-error');
                            breakEndInput.closest('.form-group').addClass('has-error');
                            errorContainer.append('• Break start must be before break end.<br>').show();
                        }
                        if (breakStart < startTime || breakEnd > endTime) {
                            isValid = false;
                            breakStartInput.closest('.form-group').addClass('has-error');
                            breakEndInput.closest('.form-group').addClass('has-error');
                            errorContainer.append('• Break must be within working hours.<br>').show();
                        }
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    return false;
                }
            });

            // Validation for Special Date Form
            $('form[action*="addSpecialDate"]').on('submit', function (e) {
                let isValid = true;
                
                // Reset Errors
                $('.form-group').removeClass('has-error');
                $('.error-text').hide().text('');

                const dateInput = $('#special_date');
                const date = dateInput.val();
                const today = new Date().toISOString().split('T')[0];

                if (!date) {
                    isValid = false;
                    dateInput.closest('.form-group').addClass('has-error');
                    $('#special_date_error').text('• Please select a date.').show();
                } else if (date < today) {
                    isValid = false;
                    dateInput.closest('.form-group').addClass('has-error');
                    $('#special_date_error').text('• Date must be today or in the future.').show();
                }

                // If available checkbox is checked, validate times
                if ($('#specialAvailable').is(':checked')) {
                    const startInput = $('#special_start');
                    const endInput = $('#special_end');
                    const startTime = startInput.val();
                    const endTime = endInput.val();

                    if (!startTime || !endTime) {
                        isValid = false;
                        startInput.closest('.form-group').addClass('has-error');
                        endInput.closest('.form-group').addClass('has-error');
                        $('#special_time_error').text('• Please provide both start and end times.').show();
                    } else if (startTime >= endTime) {
                        isValid = false;
                        startInput.closest('.form-group').addClass('has-error');
                        endInput.closest('.form-group').addClass('has-error');
                        $('#special_time_error').text('• Start time must be before end time.').show();
                    }
                }

                if (!isValid) {
                    e.preventDefault();
                    return false;
                }
            });

            // Validation for Vacation Period Form
            $('form[action*="addVacationPeriod"]').on('submit', function (e) {
                let isValid = true;
                
                // Reset Errors
                $('.form-group').removeClass('has-error');
                $('.error-text').hide();

                const startInput = $('#vacation_start');
                const endInput = $('#vacation_end');
                const startDate = startInput.val();
                const endDate = endInput.val();
                const today = new Date().toISOString().split('T')[0];

                if (!startDate) {
                    isValid = false;
                    startInput.closest('.form-group').addClass('has-error');
                    $('#vacation_start_error').text('• Please select a start date.').show();
                } else if (startDate < today) {
                    isValid = false;
                    startInput.closest('.form-group').addClass('has-error');
                    $('#vacation_start_error').text('• Start date must be today or future.').show();
                }

                if (!endDate) {
                    isValid = false;
                    endInput.closest('.form-group').addClass('has-error');
                    $('#vacation_end_error').text('• Please select an end date.').show();
                } else if (endDate < startDate) {
                    isValid = false;
                    endInput.closest('.form-group').addClass('has-error');
                    $('#vacation_end_error').text('• End date must be after start date.').show();
                }

                if (!isValid) {
                    e.preventDefault();
                    return false;
                }
            });
        });
    </script>
</body>

</html>
