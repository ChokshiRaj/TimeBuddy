<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Profile - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {}

        .note-card:hover .delete-note-btn {
            opacity: 1 !important;
        }

        /*textarea:focus {
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }*/

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        /* Validation Styling */
        .error-text {
            color: #ec0400ff;
            font-size: 12px;
            margin-top: -5px;
            margin-bottom: 10px;
            display: none;
            font-weight: 600;
        }

        .has-error textarea {
            border-color: #ff0400ff !important;
            box-shadow: 0 0 0 3px rgba(236, 4, 0, 0.1) !important;
        }
    </style>
</head>

<body>
    <?php require_once 'app/views/partials/header.php'; ?>

    <div class="container" style="max-width: 1200px; margin: 30px auto; padding-bottom: 50px;">

        <a href="<?= url('/provider/clients') ?>"
            style="display: inline-flex; align-items: center; color: #64748b; text-decoration: none; font-weight: 600; margin-bottom: 30px; margin-top: 0; transition: color 0.2s;"
            onmouseover="this.style.color='#1e293b'" onmouseout="this.style.color='#64748b'">
            <i class="glyphicon glyphicon-menu-left" style="margin-right: 8px;"></i> Back to Directory
        </a>

        <div class="row">
            <!-- Left Column: Client Info & Notes -->
            <div class="col-md-4">
                <div
                    style="background: #ffffff; border-radius: 20px; padding: 30px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; margin-bottom: 30px; text-align: center;">
                    <div
                        style="width: 100px; height: 100px; border-radius: 25px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; overflow: hidden; margin: 0 auto 20px; border: 4px solid #fff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                        <?php if ($profile['avatar']): ?>
                            <img src="<?= BASE_URL . '/' . $profile['avatar'] ?>"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <span
                                style="font-size: 40px; font-weight: 700; color: #4f46e5;"><?= strtoupper(substr($profile['full_name'], 0, 1)) ?></span>
                        <?php endif; ?>
                    </div>
                    <h2 style="font-weight: 800; color: #1e293b; margin-bottom: 5px; font-size: 24px;">
                        <?= htmlspecialchars($profile['full_name']) ?>
                    </h2>
                    <p style="color: #64748b; margin-bottom: 5px;"><?= htmlspecialchars($profile['email']) ?></p>
                    <p style="color: #1e293b; font-weight: 600; margin-bottom: 20px;">
                        <i class="glyphicon glyphicon-earphone"
                            style="font-size: 12px; margin-right: 5px; color: #4f46e5;"></i>
                        <?= !empty($profile['phone_number']) ? htmlspecialchars($profile['phone_number']) : '<span style="color: #94a3b8; font-weight: 400; font-style: italic;">No Phone Number</span>' ?>
                    </p>

                    <div
                        style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; margin-bottom: 20px;">
                        <span class="label label-primary"
                            style="padding: 8px 12px; border-radius: 6px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;"><?= count($profile['history']) ?>
                            Total Bookings</span>
                        <span class="label label-info"
                            style="padding: 8px 12px; border-radius: 6px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">Client
                            since <?= date('M Y', strtotime($profile['created_at'])) ?></span>
                    </div>

                    <div
                        style="text-align: left; background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0;">
                        <h4
                            style="font-weight: 700; color: #1e293b; font-size: 14px; margin-top: 0; margin-bottom: 15px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">
                            Personal Details</h4>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                            <div>
                                <small
                                    style="display: block; color: #64748b; font-size: 11px; text-transform: uppercase; font-weight: 700; margin-bottom: 4px;">Age</small>
                                <span style="color: #1e293b; font-weight: 600;"><?= $profile['age'] ?: 'N/A' ?></span>
                            </div>
                            <div>
                                <small
                                    style="display: block; color: #64748b; font-size: 11px; text-transform: uppercase; font-weight: 700; margin-bottom: 4px;">Gender</small>
                                <span
                                    style="color: #1e293b; font-weight: 600;"><?= ucfirst($profile['gender'] ?: 'N/A') ?></span>
                            </div>
                        </div>

                        <div style="margin-bottom: 0;">
                            <small
                                style="display: block; color: #64748b; font-size: 11px; text-transform: uppercase; font-weight: 700; margin-bottom: 4px;">Address</small>
                            <span
                                style="color: #1e293b; font-weight: 600; font-size: 13px; line-height: 1.5; display: block;">
                                <?php if ($profile['address'] || $profile['city'] || $profile['pincode']): ?>
                                    <?= htmlspecialchars($profile['address']) ?><br>
                                    <?= htmlspecialchars($profile['city']) ?>    <?= $profile['pincode'] ? ' - ' . htmlspecialchars($profile['pincode']) : '' ?>
                                <?php else: ?>
                                    Not specified
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div
                    style="background: #ffffff; border-radius: 20px; padding: 25px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; margin-bottom: 30px;">
                    <h3
                        style="font-weight: 700; color: #1e293b; font-size: 18px; margin-bottom: 20px; display: flex; align-items: center;">
                        <i class="glyphicon glyphicon-pencil" style="margin-right: 10px; color: #4f46e5;"></i> Internal
                        CRM Notes
                    </h3>

                    <form action="<?= url('/provider/addClientNote/' . $profile['id']) ?>" method="POST"
                        style="margin-bottom: 25px;">
                        <textarea name="note" id="client_note"
                            placeholder="Write a note about this client (allergies, preferences, etc.)..."
                            style="width: 100%; height: 100px; padding: 15px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; margin-bottom: 10px; font-size: 14px; resize: none; transition: border-color 0.2s;"></textarea>
                        <span class="error-text" id="note_error">Note must be at least 5 characters long.</span>
                        <button type="submit"
                            style="width: 100%; background: #1e293b; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: 600; cursor: pointer; transition: background 0.2s;">
                            Add Note
                        </button>
                    </form>

                    <div style="max-height: 400px; overflow-y: auto; padding-right: 5px;" class="custom-scrollbar">
                        <?php if (empty($profile['notes'])): ?>
                            <p style="text-align: center; color: #94a3b8; font-size: 14px; padding: 20px 0;">No notes for
                                this client yet.</p>
                        <?php else: ?>
                            <?php foreach ($profile['notes'] as $note): ?>
                                <div style="background: #f8fafc; border-radius: 12px; padding: 15px; margin-bottom: 15px; border-left: 4px solid #4f46e5; position: relative;"
                                    class="note-card">
                                    <p
                                        style="margin: 0 0 8px 0; font-size: 14px; color: #475569; line-height: 1.5; white-space: pre-line;">
                                        <?= htmlspecialchars($note['note']) ?>
                                    </p>
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <small
                                            style="color: #94a3b8; font-weight: 600; font-size: 11px;"><?= date('d M, Y', strtotime($note['created_at'])) ?></small>
                                        <a href="<?= url('/provider/deleteClientNote/' . $note['id'] . '/' . $profile['id']) ?>"
                                            onclick="return confirm('Delete this note?')"
                                            style="color: #ef4444; font-size: 12px; text-decoration: none; font-weight: 600; opacity: 0; transition: opacity 0.2s;"
                                            class="delete-note-btn">
                                            Delete
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Right Column: Bookings -->
            <div class="col-md-8">
                <!-- Upcoming Appointments -->
                <div
                    style="background: #ffffff; border-radius: 20px; padding: 30px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; margin-bottom: 30px;">
                    <h3
                        style="font-weight: 700; color: #1e293b; font-size: 20px; margin-bottom: 25px; display: flex; align-items: center;">
                        <i class="glyphicon glyphicon-calendar" style="margin-right: 12px; color: #4f46e5;"></i>
                        Upcoming Appointments
                    </h3>

                    <?php if (empty($profile['upcoming'])): ?>
                        <div style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="glyphicon glyphicon-time"
                                style="font-size: 40px; margin-bottom: 10px; opacity: 0.3;"></i>
                            <p>No upcoming appointments scheduled.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table" style="margin: 0;">
                                <thead>
                                    <tr style="border-bottom: 2px solid #f1f5f9;">
                                        <th
                                            style="border: none; color: #94a3b8; font-weight: 700; text-transform: uppercase; font-size: 11px; padding: 15px; letter-spacing: 0.05em;">
                                            Service</th>
                                        <th
                                            style="border: none; color: #94a3b8; font-weight: 700; text-transform: uppercase; font-size: 11px; padding: 15px; letter-spacing: 0.05em;">
                                            Date & Time</th>
                                        <th
                                            style="border: none; color: #94a3b8; font-weight: 700; text-transform: uppercase; font-size: 11px; padding: 15px; letter-spacing: 0.05em;">
                                            Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($profile['upcoming'] as $booking): ?>
                                        <tr style="border-bottom: 1px solid #f1f5f9;">
                                            <td style="border: none; padding: 20px 15px;">
                                                <div style="font-weight: 700; color: #1e293b; font-size: 15px;">
                                                    <?= htmlspecialchars($booking['service_name']) ?>
                                                </div>
                                                <?php if (!empty($booking['client_note'])): ?>
                                                    <div
                                                        style="margin-top: 8px; background: #fffbeb; padding: 10px; border-radius: 8px; border-left: 3px solid #f59e0b;">
                                                        <small
                                                            style="display: block; color: #92400e; font-weight: 700; font-size: 10px; text-transform: uppercase; margin-bottom: 3px;">Client
                                                            Note</small>
                                                        <span
                                                            style="font-size: 13px; color: #78350f;"><?= htmlspecialchars($booking['client_note']) ?></span>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td style="border: none; padding: 20px 15px;">
                                                <div style="font-weight: 600; color: #475569; font-size: 14px;">
                                                    <?= date('d M, Y', strtotime($booking['appointment_date'])) ?>
                                                </div>
                                                <small
                                                    style="color: #94a3b8; font-weight: 500;"><?= date('h:i A', strtotime($booking['start_time'])) ?></small>
                                            </td>
                                            <td style="border: none; padding: 20px 15px;">
                                                <span
                                                    style="display: inline-block; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; color: #d97706; background: #fffbeb; text-transform: capitalize;">
                                                    <?= $booking['status'] ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Booking History -->
                <div
                    style="background: #ffffff; border-radius: 20px; padding: 30px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; min-height: 300px;">
                    <h3
                        style="font-weight: 700; color: #1e293b; font-size: 20px; margin-bottom: 25px; display: flex; align-items: center;">
                        <i class="glyphicon glyphicon-list-alt" style="margin-right: 12px; color: #4f46e5;"></i> Booking
                        History
                    </h3>

                    <?php if (empty($profile['history'])): ?>
                        <div style="text-align: center; padding: 40px; color: #94a3b8;">
                            <p>No past bookings found.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table" style="margin: 0;">
                                <thead>
                                    <tr style="border-bottom: 2px solid #f1f5f9;">
                                        <th
                                            style="border: none; color: #94a3b8; font-weight: 700; text-transform: uppercase; font-size: 11px; padding: 15px; letter-spacing: 0.05em;">
                                            Service</th>
                                        <th
                                            style="border: none; color: #94a3b8; font-weight: 700; text-transform: uppercase; font-size: 11px; padding: 15px; letter-spacing: 0.05em;">
                                            Date & Time</th>
                                        <th
                                            style="border: none; color: #94a3b8; font-weight: 700; text-transform: uppercase; font-size: 11px; padding: 15px; letter-spacing: 0.05em;">
                                            Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($profile['history'] as $booking): ?>
                                        <tr style="border-bottom: 1px solid #f1f5f9;">
                                            <td style="border: none; padding: 20px 15px;">
                                                <div style="font-weight: 700; color: #1e293b; font-size: 15px;">
                                                    <?= htmlspecialchars($booking['service_name']) ?>
                                                </div>
                                                <?php if (!empty($booking['client_note'])): ?>
                                                    <div
                                                        style="margin-top: 8px; background: #f8fafc; padding: 10px; border-radius: 8px; border-left: 3px solid #cbd5e1;">
                                                        <small
                                                            style="display: block; color: #64748b; font-weight: 700; font-size: 10px; text-transform: uppercase; margin-bottom: 3px;">Client
                                                            Note</small>
                                                        <span
                                                            style="font-size: 13px; color: #475569;"><?= htmlspecialchars($booking['client_note']) ?></span>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td style="border: none; padding: 20px 15px;">
                                                <div style="font-weight: 600; color: #475569; font-size: 14px;">
                                                    <?= date('d M, Y', strtotime($booking['appointment_date'])) ?>
                                                </div>
                                                <small
                                                    style="color: #94a3b8; font-weight: 500;"><?= date('h:i A', strtotime($booking['start_time'])) ?></small>
                                            </td>
                                            <td style="border: none; padding: 20px 15px;">
                                                <?php
                                                $status_color = '#94a3b8';
                                                $bg_color = '#f1f5f9';
                                                if ($booking['status'] == 'confirmed') {
                                                    $status_color = '#059669';
                                                    $bg_color = '#ecfdf5';
                                                } elseif ($booking['status'] == 'completed') {
                                                    $status_color = '#4f46e5';
                                                    $bg_color = '#eef2ff';
                                                } elseif ($booking['status'] == 'cancelled') {
                                                    $status_color = '#dc2626';
                                                    $bg_color = '#fef2f2';
                                                }
                                                ?>
                                                <span
                                                    style="display: inline-block; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; color: <?= $status_color ?>; background: <?= $bg_color ?>; text-transform: capitalize;">
                                                    <?= $booking['status'] ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function () {
            $('form[action*="addClientNote"]').on('submit', function (e) {
                const noteInput = $('#client_note');
                const note = noteInput.val().trim();
                const errorSpan = $('#note_error');

                // Reset Errors
                noteInput.parent().removeClass('has-error');
                errorSpan.hide();

                if (note.length < 5) {
                    e.preventDefault();
                    noteInput.parent().addClass('has-error');
                    errorSpan.show();
                    return false;
                }
            });
        });
    </script>
</body>

</html>