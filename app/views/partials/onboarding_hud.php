<?php if (isset($onboarding) && !$onboarding['is_onboarded'] && !$onboarding['is_launch_ready']): ?>
    <!-- Professional Onboarding HUD -->
    <div class="onboarding-hud" style="background: #ffffff; border-bottom: 2px solid #3b7d7a; padding: 15px 0; margin-bottom: 30px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <div class="container">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: #f0fdfc; display: flex; align-items: center; justify-content: center; border: 3px solid #3b7d7a;">
                        <span style="font-weight: 800; color: #3b7d7a; font-size: 14px;"><?= $onboarding['percent_complete'] ?>%</span>
                    </div>
                    <div>
                        <h4 style="margin: 0; font-weight: 700; color: #0f172a; font-size: 16px;">Finish Setting Up Your Business</h4>
                        <p style="margin: 0; font-size: 12px; color: #64748b;">Step <?= ($onboarding['steps_done'] + 1) > 3 ? 3 : ($onboarding['steps_done'] + 1) ?> of 3: You're almost ready to launch!</p>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 20px;">
                    <div style="display: flex; gap: 8px;">
                        <div title="Identity" style="width: 10px; height: 10px; border-radius: 50%; background: <?= $onboarding['identity'] ? '#10b981' : '#e2e8f0' ?>;"></div>
                        <div title="Operations" style="width: 10px; height: 10px; border-radius: 50%; background: <?= $onboarding['operations'] ? '#10b981' : '#e2e8f0' ?>;"></div>
                        <div title="Availability" style="width: 10px; height: 10px; border-radius: 50%; background: <?= $onboarding['availability'] ? '#10b981' : '#e2e8f0' ?>;"></div>
                    </div>
                    <a href="<?= BASE_URL ?>/provider/dashboard" class="btn btn-sm" style="background: #3b7d7a; color: #fff; font-weight: 700; border-radius: 8px; padding: 6px 15px;">
                        <i class="fa fa-th-large"></i> Back to Launchpad
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
