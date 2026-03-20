<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Support | <?= getSetting('site_name') ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .support-container {
            max-width: 600px; margin: 80px auto 40px; background: #fff; padding: 40px; 
            border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .support-header { text-align: center; margin-bottom: 30px; }
        .support-header h2 { font-weight: 800; color: #1e293b; margin-bottom: 10px; }
        .support-header p { color: #64748b; font-size: 15px; }
        .form-control { border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: none; padding: 12px; height: auto; }
        .form-control:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
        .btn-submit { background: #4f46e5; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; width: 100%; transition: 0.2s; }
        .btn-submit:hover { background: #4338ca; color: white; transform: translateY(-2px); }
    </style>
</head>
<body>
    <?php include 'app/views/partials/header.php'; ?>
    <div class="container">
        <div class="support-container">
            <div class="support-header">
                <h2>Contact Admin Support</h2>
                <p>Have an issue or need help? Send us a message and we'll reply to your email.</p>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success" style="border-radius: 8px;">
                    Your message has been sent successfully. We will get back to you soon!
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger" style="border-radius: 8px;">
                    Failed to send message. Please try again.
                </div>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/support/submit" method="POST">
                <?= csrfTokenInput() ?>
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                    <small class="text-muted">We will reply to this email.</small>
                </div>
                
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" class="form-control" rows="6" placeholder="Describe your issue or request here..." required></textarea>
                </div>
                
                <button type="submit" class="btn btn-submit">Send Message</button>
            </form>
        </div>
    </div>
</body>
</html>
