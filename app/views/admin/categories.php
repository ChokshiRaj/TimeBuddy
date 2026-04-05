<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= getSetting('site_name') ?: 'TimeBuddy' ?> - Manage Categories</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    .main-content {
      padding: 30px 15px 50px;
    }

    .page-header {
      margin-bottom: 30px;
      padding-bottom: 0;
      border: none;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .page-header h2 {
      font-weight: 800;
      font-size: 28px;
      letter-spacing: -0.025em;
      color: #1e1b4b;
      margin: 0;
    }

    .card {
      background: #ffffff;
      border-radius: 16px;
      border: 1px solid #e2e8f0;
      padding: 0;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
      margin-bottom: 24px;
      overflow: hidden;
    }

    .card-header {
      padding: 20px 24px;
      border-bottom: 1px solid #f1f5f9;
      background: #ffffff;
      font-weight: 700;
      font-size: 18px;
      color: #1e1b4b;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .table {
      margin-bottom: 0;
    }

    .table thead th {
      background: #f8fafc;
      color: #4f46e5;
      font-weight: 700;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      padding: 18px 24px;
      border: none;
      border-bottom: 1px solid #e2e8f0 !important;
    }

    .table tbody td {
      padding: 18px 24px;
      vertical-align: middle;
      border-top: 1px solid #f1f5f9;
      color: #475569;
      font-size: 14px;
    }

    .badge-cat {
      padding: 6px 12px;
      border-radius: 8px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .badge-featured {
      background: #fffbeb;
      color: #92400e;
      border: 1px solid #fef3c7;
    }

    .badge-standard {
      background: #f1f5f9;
      color: #475569;
    }

    .btn-action {
      padding: 8px 12px;
      border-radius: 10px;
      font-weight: 700;
      font-size: 12px;
      transition: all 0.2s;
      border: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .btn-edit {
      background: #edf2ff;
      color: #4f46e5;
    }

    .btn-edit:hover {
      background: #dbeafe;
      color: #4338ca;
      transform: translateY(-1px);
    }

    .btn-delete {
      background: #fff1f2;
      color: #e11d48;
    }

    .btn-delete:hover {
      background: #ffe4e6;
      color: #be123c;
      transform: translateY(-1px);
      text-decoration: none;
    }

    /* Modal Enhancements */
    .modal-content {
      border-radius: 20px;
      border: none;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }

    .modal-header {
      background: #1e1b4b;
      color: white;
      padding: 24px;
      border-radius: 20px 20px 0 0;
      border: none;
    }

    .modal-title {
      font-weight: 800;
      letter-spacing: -0.01em;
      color: white;
    }

    .modal-body {
      padding: 24px;
    }

    .form-label {
      font-weight: 700;
      color: #4b5563;
      font-size: 13px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      margin-bottom: 8px;
      display: block;
    }

    .form-control-premium {
      border-radius: 12px;
      border: 1px solid #d1d5db;
      padding: 12px 16px;
      height: auto;
      font-size: 15px;
      transition: all 0.2s;
    }

    .form-control-premium:focus {
      border-color: #4f46e5;
      box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
      outline: none;
    }

    .checkbox-container {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-top: 15px;
      cursor: pointer;
      user-select: none;
    }

    .checkbox-container input {
      width: 18px;
      height: 18px;
      accent-color: #4f46e5;
    }

    .modal-footer {
      border-top: 1px solid #f3f4f6;
      padding: 20px 24px;
    }

    .btn-premium {
      border-radius: 12px;
      padding: 12px 24px;
      font-weight: 700;
      transition: all 0.2s;
      border: none;
    }

    .btn-save {
      background: #4f46e5;
      color: white;
    }

    .btn-save:hover {
      background: #4338ca;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }

    /* Validation Styling */
    .error-msg {
      color: #ef4444;
      font-size: 11px;
      font-weight: 600;
      margin-top: 4px;
      display: none;
    }

    .has-error .form-control-premium {
      border-color: #ef4444 !important;
      background-color: #fffafb !important;
      box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1) !important;
    }
  </style>
</head>

<body>
  <?php include 'app/views/partials/header.php'; ?>

  <div class="container main-content">
    <div class="page-header">
      <div>
        <h2>Service Categories</h2>
      </div>
      <button class="btn btn-primary btn-premium" data-toggle="modal" data-target="#addCategoryModal"
        style="background: #1e1b4b;">
        <i class="fa fa-plus"></i> Add New Category
      </button>
    </div>

    <div class="card">
      <div class="card-header">
        <span><i class="fa fa-list-ul" style="margin-right: 10px; color: #4f46e5;"></i> Active Categories</span>
      </div>
      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th width="100">ID</th>
              <th>Category Name</th>
              <th>Visibility Status</th>
              <th class="text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($categories)):
              foreach ($categories as $cat): ?>
                <tr>
                  <td><strong style="color: #94a3b8;">#<?= $cat['id'] ?></strong></td>
                  <td><span
                      style="font-weight: 700; color: #1e293b; font-size: 15px;"><?= htmlspecialchars($cat['name']) ?></span>
                  </td>
                  <td>
                    <?php if ($cat['is_featured']): ?>
                      <span class="badge-cat badge-featured"><i class="fa fa-star"></i> Featured</span>
                    <?php else: ?>
                      <span class="badge-cat badge-standard">Standard</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-right">
                    <button class="btn-action btn-edit edit-btn" data-id="<?= $cat['id'] ?>"
                      data-name="<?= htmlspecialchars($cat['name']) ?>" data-featured="<?= $cat['is_featured'] ?>"
                      onclick="openEditModal(this)">
                      <i class="fa fa-pen"></i> Edit
                    </button>

                    <form action="<?= BASE_URL ?>/admin/deleteCategory" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure? This will remove the category permanently.')">
                      <?= csrfTokenInput() ?>
                      <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                      <button type="submit" class="btn-action btn-delete" style="border:none; padding: 0;">
                        <i class="fa fa-trash"></i> Delete
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; else: ?>
              <tr>
                <td colspan="4" class="text-center" style="padding: 60px !important;">
                  <i class="fa fa-folder-open"
                    style="font-size: 40px; color: #e2e8f0; display: block; margin-bottom: 15px;"></i>
                  <span style="color: #94a3b8; font-weight: 600;">No categories found. Start by adding one.</span>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div><!-- End Categories Card -->

    <div class="page-header" style="margin-top: 50px;">
      <div>
        <h2>Service Modes</h2>
      </div>
      <button class="btn btn-primary btn-premium" data-toggle="modal" data-target="#addModeModal"
        style="background: #1e1b4b;">
        <i class="fa fa-plus"></i> Add New Mode
      </button>
    </div>

    <div class="card">
      <div class="card-header">
        <span><i class="fa fa-truck-fast" style="margin-right: 10px; color: #4f46e5;"></i> Active Modes</span>
      </div>
      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th width="100">ID</th>
              <th>Mode Name</th>
              <th class="text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($service_modes)):
              foreach ($service_modes as $mode): ?>
                <tr>
                  <td><strong style="color: #94a3b8;">#<?= $mode['id'] ?></strong></td>
                  <td><span style="font-weight: 700; color: #1e293b; font-size: 15px;">
                      <?= htmlspecialchars($mode['name']) ?>
                    </span>
                  </td>
                  <td class="text-right">
                    <button class="btn-action btn-edit" data-id="<?= $mode['id'] ?>"
                      data-name="<?= htmlspecialchars($mode['name']) ?>"
                      onclick="openEditModeModal(this)">
                      <i class="fa fa-pen"></i> Edit
                    </button>

                    <form action="<?= BASE_URL ?>/admin/deleteServiceMode" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure? Existing services using this mode will lose their Service info.')">
                      <?= csrfTokenInput() ?>
                      <input type="hidden" name="id" value="<?= $mode['id'] ?>">
                      <button type="submit" class="btn-action btn-delete" style="border:none; padding: 0;">
                        <i class="fa fa-trash"></i> Delete
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; else: ?>
              <tr>
                <td colspan="5" class="text-center" style="padding: 60px !important;">
                  <i class="fa fa-truck-fast"
                    style="font-size: 40px; color: #e2e8f0; display: block; margin-bottom: 15px;"></i>
                  <span style="color: #94a3b8; font-weight: 600;">No Service modes found.</span>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Add Category Modal -->
  <div class="modal fade" id="addCategoryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 1;">&times;</button>
          <h4 class="modal-title">Create New Category</h4>
        </div>
        <form action="/TimeBuddy/admin/addCategory" method="POST">
          <?= csrfTokenInput() ?>
          <div class="modal-body">
            <div class="form-group">
              <label class="form-label">Category Name</label>
              <input type="text" name="name" class="form-control form-control-premium" required>
              <span class="error-msg">Category name is required</span>
            </div>
            <label class="checkbox-container">
              <input type="checkbox" name="is_featured">
              <span style="font-weight: 600; color: #4b5563;">Show on Homepage (Featured)</span>
            </label>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-premium" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-save btn-premium">Save Category</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Category Modal -->
  <div class="modal fade" id="editCategoryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 1;">&times;</button>
          <h4 class="modal-title">Update Category Information</h4>
        </div>
        <form action="/TimeBuddy/admin/updateCategory" method="POST">
          <?= csrfTokenInput() ?>
          <input type="hidden" name="id" id="edit-id">
          <div class="modal-body">
            <div class="form-group">
              <label class="form-label">Category Name</label>
              <input type="text" name="name" id="edit-name" class="form-control form-control-premium" required>
              <span class="error-msg">Category name is required</span>
            </div>
            <label class="checkbox-container">
              <input type="checkbox" name="is_featured" id="edit-featured">
              <span style="font-weight: 600; color: #4b5563;">Show on Homepage (Featured)</span>
            </label>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-premium" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-save btn-premium">Update Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Add Mode Modal -->
  <div class="modal fade" id="addModeModal" tabindex="-1" role="dialog" style="margin-top: 80px;">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header" style="background: #1e1b4b;">
          <button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 1;">&times;</button>
          <h4 class="modal-title">Create new Service Mode</h4>
        </div>
        <form action="/TimeBuddy/admin/addServiceMode" method="POST">
          <?= csrfTokenInput() ?>
          <div class="modal-body">
            <div class="form-group">
              <label class="form-label">Mode Name</label>
              <input type="text" name="name" class="form-control form-control-premium" required>
              <span class="error-msg">Mode name is required</span>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-premium" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-save btn-premium">Save Mode</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Mode Modal -->
  <div class="modal fade" id="editModeModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header" style="background: #1e1b4b;">
          <button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 1;">&times;</button>
          <h4 class="modal-title">Update Service Mode</h4>
        </div>
        <form action="/TimeBuddy/admin/updateServiceMode" method="POST">
          <?= csrfTokenInput() ?>
          <input type="hidden" name="id" id="edit-mode-id">
          <div class="modal-body">
            <div class="form-group">
              <label class="form-label">Mode Name</label>
              <input type="text" name="name" id="mode-edit-name" class="form-control form-control-premium" required>
              <span class="error-msg">Mode name is required</span>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-premium" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-save btn-premium">Update Mode</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

  <script>
    function openEditModal(btn) {
      const id = btn.getAttribute('data-id');
      const name = btn.getAttribute('data-name');
      const featured = btn.getAttribute('data-featured');

      document.getElementById('edit-id').value = id;
      document.getElementById('edit-name').value = name;
      document.getElementById('edit-featured').checked = (featured == 1);

      $('#editCategoryModal').modal('show');
    }

    function openEditModeModal(btn) {
      const id = btn.getAttribute('data-id');
      const name = btn.getAttribute('data-name');

      document.getElementById('edit-mode-id').value = id;
      document.getElementById('mode-edit-name').value = name;

      $('#editModeModal').modal('show');
    }

    $(document).ready(function () {
      // Form Validation
      $('form').on('submit', function (e) {
        if ($(this).attr('onsubmit')) return; // Skip if it has inline confirmation

        let isValid = true;
        const form = $(this);
        form.find('.form-group').removeClass('has-error');
        form.find('.error-msg').hide();

        form.find('[required]').each(function () {
          if (!$(this).val() || $(this).val().trim() === "") {
            isValid = false;
            $(this).closest('.form-group').addClass('has-error');
            $(this).closest('.form-group').find('.error-msg').fadeIn();
          }
        });

        if (!isValid) {
          e.preventDefault();
        }
      });

      // Auto-clear error
      $('.form-control-premium').on('input change', function () {
        if ($(this).val().trim() !== "") {
          $(this).closest('.form-group').removeClass('has-error');
          $(this).closest('.form-group').find('.error-msg').fadeOut();
        }
      });
    });
  </script>
</body>

</html>