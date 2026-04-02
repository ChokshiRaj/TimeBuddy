<<<<<<< HEAD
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
=======
<?php
$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['old_input']);

function hasError($field, $errors) {
    return isset($errors[$field]) ? 'has-error' : '';
}
function getError($field, $errors) {
    return isset($errors[$field]) ? '<span class="error-text" style="display:block;">' . $errors[$field] . '</span>' : '';
}
function old($field, $default = '', $old = []) {
    return $old[$field] ?? $default;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Service - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-teal: #3b7d7a;
            --light-teal: #eef7f6;
            --error-red: #ec0400;
            --success-green: #27ae60;
            --text-gray: #666;
        }

        body {
            background-color: #f8fafc;
            padding-top: 80px;
            font-family: 'Outfit', sans-serif;
        }

        .form-card {
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid #edf2f7;
            margin-bottom: 50px;
        }

        .btn-update {
            background-color: var(--primary-teal);
            color: white;
            font-weight: 600;
            padding: 12px 35px;
            border-radius: 10px;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-update:hover {
            background-color: #2d615e;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 125, 122, 0.3);
        }

        .section-title {
            border-left: 4px solid var(--primary-teal);
            padding-left: 15px;
            margin: 30px 0 20px;
            color: var(--primary-teal);
            font-weight: 700;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 12px;
            height: auto;
        }

        .form-control:focus {
            border-color: var(--primary-teal);
            box-shadow: 0 0 0 3px rgba(59, 125, 122, 0.1);
        }

        .error-text {
            color: var(--error-red);
            font-size: 13px;
            margin-top: 5px;
            display: none;
            font-weight: 500;
        }

        .has-error .form-control {
            border-color: var(--error-red) !important;
            background-color: #fffafb;
        }

        .preview-img {
            height: 100px;
            width: 100%;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 8px;
            border: 1px solid #e2e8f0;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <div class="row">
            <div class="col-md-10 col-md-offset-1">
                <div class="form-card">
                    <div class="text-center">
                        <h1 style="font-weight: 700; color: #2d3748;">Edit Service</h1>
                        <p class="text-muted">Modify your service details and listing status below.</p>
                    </div>
                    <hr style="margin: 30px 0;">

                    <form id="editServiceForm" action="<?= BASE_URL ?>/provider/updateService" method="POST" enctype="multipart/form-data">
                        <?= csrfTokenInput() ?>
                        <input type="hidden" name="id" value="<?= $service['id'] ?>">

                        <div class="section-title">
                            <h4>Basic Information</h4>
                        </div>
                        <div class="form-group <?= hasError('service_name', $errors) ?>">
                            <label>Service Name *</label>
                            <input type="text" name="service_name" id="service_name" class="form-control"
                                value="<?= old('service_name', $service['service_name'], $old) ?>">
                            <span class="error-text" id="service_name_err">Service name must be at least 3 characters.</span>
                            <?= getError('service_name', $errors) ?>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Service Mode</label>
                                    <select name="service_mode_id" class="form-control">
                                        <?php foreach ($modes as $mode): ?>
                                            <option value="<?= $mode['id'] ?>" <?= old('service_mode_id', $service['service_mode_id'], $old) == $mode['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($mode['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Category (Locked)</label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($category_name) ?>" readonly style="background: #f1f5f9;">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group <?= hasError('duration', $errors) ?>">
                                    <label>Duration (Minutes) *</label>
                                    <input type="number" name="duration" id="duration" class="form-control"
                                        value="<?= old('duration', $service['duration'], $old) ?>">
                                    <span class="error-text" id="duration_err">Duration must be a positive number.</span>
                                    <?= getError('duration', $errors) ?>
                                </div>
                            </div>
                        </div>

                        <div class="section-title">
                            <h4>Pricing & Location</h4>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group <?= hasError('price', $errors) ?>">
                                    <label>Service Price (<?= getSetting('currency') ?: '₹' ?>) *</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><?= getSetting('currency') ?: '₹' ?></span>
                                        <input type="number" step="0.01" name="price" id="price" class="form-control"
                                            value="<?= old('price', $service['price'], $old) ?>">
                                    </div>
                                    <span class="error-text" id="price_err">Price must be greater than 0.</span>
                                    <?= getError('price', $errors) ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group <?= hasError('contact_phone', $errors) ?>">
                                    <label>Contact Number *</label>
                                    <input type="text" name="contact_phone" id="contact_phone" class="form-control"
                                        value="<?= old('contact_phone', $service['contact_phone'], $old) ?>">
                                    <span class="error-text" id="phone_err">Enter a valid 10-digit phone number.</span>
                                    <?= getError('contact_phone', $errors) ?>
                                </div>
                            </div>
                        </div>

                        <div class="form-group <?= hasError('location_address', $errors) ?>">
                            <label>Service Location/Address *</label>
                            <textarea name="location_address" id="location_address" class="form-control" rows="2"><?= old('location_address', $service['location_address'], $old) ?></textarea>
                            <span class="error-text" id="address_err">Address is required.</span>
                            <?= getError('location_address', $errors) ?>
                        </div>

                        <div class="section-title">
                            <h4>Advanced Settings</h4>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Buffer Time (Min)</label>
                                    <input type="number" name="buffer_time" class="form-control" value="<?= old('buffer_time', $service['buffer_time'], $old) ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Max Attendees</label>
                                    <input type="number" name="max_attendees" class="form-control" value="<?= old('max_attendees', $service['max_attendees'], $old) ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Listing Status</label>
                                    <select name="status" class="form-control">
                                        <option value="active" <?= old('status', $service['status'], $old) == 'active' ? 'selected' : '' ?>>Public (Active)</option>
                                        <option value="inactive" <?= old('status', $service['status'], $old) == 'inactive' ? 'selected' : '' ?>>Private (Inactive)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group <?= hasError('description', $errors) ?>">
                            <label>Description *</label>
                            <textarea name="description" id="description" class="form-control" rows="4"><?= old('description', $service['description'], $old) ?></textarea>
                            <span class="error-text" id="desc_err">Description must be at least 20 characters.</span>
                            <?= getError('description', $errors) ?>
                        </div>

                        <div class="section-title">
                            <h4>Media / Gallery</h4>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Featured Image</label>
                                    <?php if ($service['image_path']): ?>
                                        <img src="<?= BASE_URL . '/' . $service['image_path'] ?>" class="preview-img">
                                    <?php endif; ?>
                                    <input type="file" name="service_image" class="form-control">
                                    <p class="small text-muted">Leave blank to keep current.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Gallery Image 2</label>
                                    <?php if ($service['image_path_2']): ?>
                                        <img src="<?= BASE_URL . '/' . $service['image_path_2'] ?>" class="preview-img">
                                    <?php endif; ?>
                                    <input type="file" name="service_image_2" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Gallery Image 3</label>
                                    <?php if ($service['image_path_3']): ?>
                                        <img src="<?= BASE_URL . '/' . $service['image_path_3'] ?>" class="preview-img">
                                    <?php endif; ?>
                                    <input type="file" name="service_image_3" class="form-control">
                                </div>
                            </div>
                        </div>

                        <hr style="margin: 40px 0;">
                        <div class="text-right">
                            <a href="<?= BASE_URL ?>/provider/services" class="btn btn-link btn-lg" style="color: #718096; margin-right: 20px;">Cancel</a>
                            <button type="submit" id="submitBtn" class="btn btn-update btn-lg">Update Changes</button>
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
             function validateField(id, condition, errorId) {
                const field = $('#' + id);
                const group = field.closest('.form-group');
                const errSpan = $('#' + errorId);

                if (condition) {
                    group.removeClass('has-error');
                    errSpan.hide();
                    return true;
                } else {
                    group.addClass('has-error');
                    errSpan.show();
                    return false;
                }
            }

            $('#service_name').on('input', function() { validateField('service_name', $(this).val().trim().length >= 3, 'service_name_err'); });
            $('#duration').on('input', function() { validateField('duration', parseInt($(this).val()) > 0, 'duration_err'); });
            $('#price').on('input', function() { validateField('price', parseFloat($(this).val()) > 0, 'price_err'); });
            $('#contact_phone').on('input', function() { validateField('contact_phone', /^[0-9+ ]{10,15}$/.test($(this).val().trim()), 'phone_err'); });
            $('#description').on('input', function() { validateField('description', $(this).val().trim().length >= 20, 'desc_err'); });

            $('#editServiceForm').on('submit', function (e) {
                let isValid = true;
                if(!validateField('service_name', $('#service_name').val().trim().length >= 3, 'service_name_err')) isValid = false;
                if(!validateField('duration', parseInt($('#duration').val()) > 0, 'duration_err')) isValid = false;
                if(!validateField('price', parseFloat($('#price').val()) > 0, 'price_err')) isValid = false;
                if(!validateField('contact_phone', /^[0-9+ ]{10,15}$/.test($('#contact_phone').val().trim()), 'phone_err')) isValid = false;
                if(!validateField('location_address', $('#location_address').val().trim().length > 0, 'address_err')) isValid = false;
                if(!validateField('description', $('#description').val().trim().length >= 20, 'desc_err')) isValid = false;

                if (!isValid) {
                    e.preventDefault();
                    $('html, body').animate({ scrollTop: ($('.has-error').first().offset().top - 120) }, 500);
                } else {
                    $('#submitBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Updating...');
                }
            });
        });
    </script>
</body>
</html>
>>>>>>> bdc669a8a5c332763ddbfa28175760f80e9763a1
