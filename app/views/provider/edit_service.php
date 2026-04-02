<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Service - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f7f6;
            padding-top: 80px;
        }

        .form-card {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-update {
            background-color: #3b7d7a;
            color: white;
            font-weight: bold;
            padding: 10px 25px;
        }

        .section-title {
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #3b7d7a;
        }

        /* Validation Styling */
        .error-text {
            color: #ec0400; /* Standard red */
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }

        .has-error .form-control {
            border: 2px solid #ff0400 !important;
            box-shadow: 0 0 10px rgba(236, 4, 0, 0.2) !important;
            border-radius: 4px;
        }

        .has-error .error-text {
            display: block !important;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2" style="margin-top: 20px;">
                <div class="form-card">
                    <h2 class="text-center" style="font-weight: bold;">Edit Service</h2>
                    <p class="text-center text-muted">Update your service details below.</p>
                    <hr>

                    <form action="<?= BASE_URL ?>/provider/updateService" method="POST" enctype="multipart/form-data" novalidate>
                        <input type="hidden" name="id" value="<?= $service['id'] ?>">

                        <div class="section-title">
                            <h4><i class="glyphicon glyphicon-tag"></i> Basic Information</h4>
                        </div>
                        <div class="form-group">
                            <label>Service Name <span class="text-danger">*</span></label>
                            <input type="text" name="service_name" id="service_name" class="form-control"
                                value="<?= htmlspecialchars($service['service_name']) ?>" required minlength="3">
                            <span class="error-text" id="service_name_error">Service name must be at least 3 characters
                                long.</span>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Service Mode</label>
                                    <select name="service_mode_id" id="service_mode_id" class="form-control">
                                        <?php foreach ($modes as $mode): ?>
                                            <option value="<?= $mode['id'] ?>" <?= ($service['service_mode_id'] == $mode['id']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($mode['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Master Category (Locked)</label>
                                    <input type="text" class="form-control"
                                        value="<?= htmlspecialchars($category_name) ?>" readonly>
                                </div>
                            </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                    <label>Duration (Minutes) <span class="text-danger">*</span></label>
                                    <input type="number" name="duration" id="duration" class="form-control"
                                        value="<?= $service['duration'] ?>" required min="1">
                                    <span class="error-text" id="duration_error">Duration must be a positive
                                        number.</span>
                                </div>
                            </div>
                        </div>

                        <div class="section-title">
                            <h4><?= getSetting('currency') ?: '₹' ?> Pricing & Location</h4>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Service Price (<?= getSetting('currency') ?: '₹' ?>) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" name="price" id="price" class="form-control"
                                        value="<?= $service['price'] ?>" required min="0.01">
                                    <span class="error-text" id="price_error">Price must be greater than 0.</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Contact Number (For this Service) <span class="text-danger">*</span></label>
                            <input type="text" name="contact_phone" id="contact_phone" class="form-control"
                                value="<?= htmlspecialchars($service['contact_phone']) ?>" required>
                            <span class="error-text" id="contact_phone_error">Contact number is required.</span>
                        </div>

                        <div class="form-group">
                            <label>Clinic/Shop Address <span class="text-danger">*</span></label>
                            <textarea name="location_address" id="location_address" class="form-control"
                                rows="2" required><?= htmlspecialchars($service['location_address']) ?></textarea>
                            <span class="error-text" id="location_address_error">Address is required.</span>
                        </div>

                        <div class="section-title">
                            <h4><i class="glyphicon glyphicon-cog"></i> Advanced Settings</h4>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Buffer Time (Min)</label>
                                    <input type="number" name="buffer_time" id="buffer_time" class="form-control"
                                        value="<?= $service['buffer_time'] ?>" min="0">
                                    <span class="error-text" id="buffer_time_error">Buffer time cannot be negative.</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Max Attendees</label>
                                    <input type="number" name="max_attendees" id="max_attendees" class="form-control"
                                        value="<?= $service['max_attendees'] ?>" min="1">
                                    <span class="error-text" id="max_attendees_error">Max attendees must be at least 1.</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="active" <?= $service['status'] == 'active' ? 'selected' : '' ?>>
                                            Active
                                        </option>
                                        <option value="inactive" <?= $service['status'] == 'inactive' ? 'selected' : '' ?>>
                                            Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" class="form-control"
                                rows="4" required><?= htmlspecialchars($service['description']) ?></textarea>
                            <span class="error-text" id="description_error">Description is required.</span>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Main Image</label>
                                    <?php if ($service['image_path']): ?>
                                        <div style="margin-bottom: 10px;">
                                            <img src="<?= BASE_URL . '/' . $service['image_path'] ?>" alt="Service Image"
                                                style="max-width: 100%; height: 100px; object-fit: cover; border-radius: 8px;">
                                        </div>
                                    <?php endif; ?>
                                    <input type="file" name="service_image" class="form-control">
                                    <p class="small text-muted">Leave blank to keep existing</ p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Image 2 (Optional)</label>
                                    <?php if ($service['image_path_2']): ?>
                                        <div style="margin-bottom: 10px;">
                                            <img src="<?= BASE_URL . '/' . $service['image_path_2'] ?>"
                                                alt="Service Image 2"
                                                style="max-width: 100%; height: 100px; object-fit: cover; border-radius: 8px;">
                                        </div>
                                    <?php endif; ?>
                                    <input type="file" name="service_image_2" class="form-control">
                                    <p class="small text-muted">Leave blank to keep existing</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Image 3 (Optional)</label>
                                    <?php if ($service['image_path_3']): ?>
                                        <div style="margin-bottom: 10px;">
                                            <img src="<?= BASE_URL . '/' . $service['image_path_3'] ?>"
                                                alt="Service Image 3"
                                                style="max-width: 100%; height: 100px; object-fit: cover; border-radius: 8px;">
                                        </div>
                                    <?php endif; ?>
                                    <input type="file" name="service_image_3" class="form-control">
                                    <p class="small text-muted">Leave blank to keep existing</p>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <div class="text-center">
                            <button type="submit" class="btn btn-update btn-lg">Update Service</button>
                            <a href="<?= BASE_URL ?>/provider/services" class="btn btn-default btn-lg">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function () {
            $('form').on('submit', function (e) {
                let isValid = true;

                // Reset Errors
                $('.form-group').removeClass('has-error');
                $('.error-text').hide();

                const validateField = (id, condition) => {
                    const input = $('#' + id);
                    if (!condition(input.val().trim())) {
                        isValid = false;
                        input.closest('.form-group').addClass('has-error');
                        $('#' + id + '_error').show();
                    }
                };

                // Basic Validations
                validateField('service_name', val => val.length >= 3);
                validateField('duration', val => val && parseInt(val) > 0);
                validateField('price', val => !isNaN(parseFloat(val)) && parseFloat(val) > 0);
                validateField('contact_phone', val => val.length > 0);
                validateField('location_address', val => val.length > 0);
                validateField('description', val => val.length > 0);
                
                // Advanced Settings (No negative numbers)
                validateField('buffer_time', val => val === "" || parseInt(val) >= 0);
                validateField('max_attendees', val => val === "" || parseInt(val) >= 1);

                if (!isValid) {
                    e.preventDefault();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    return false;
                }
            });
        });
    </script>
</body>

</html>