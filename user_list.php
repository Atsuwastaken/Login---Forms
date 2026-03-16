<?php
require_once 'db.php';

try {
    $stmt = $pdo->query("SELECT id, username, email, password, created_at FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
}
catch (PDOException $e) {
    $users = [];
    $error = $e->getMessage();
}
?>

<div class="accounts-container" style="margin-top: 2rem; background: rgba(0,0,0,0.3); padding: 1.5rem; border-radius: 16px; border: 1px solid var(--glass-border);">
    <h3 style="margin-bottom: 1rem; color: var(--text-main); font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-users"></i> Registered Accounts
    </h3>
    
    <?php if (empty($users)): ?>
        <p style="color: var(--text-muted); font-size: 0.9rem;">No accounts found.</p>
    <?php
else: ?>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem; color: var(--text-muted);">
                <thead>
                    <tr style="border-bottom: 1px solid var(--glass-border);">
                        <th style="padding: 0.75rem; text-align: left; color: var(--text-main);">Username</th>
                        <th style="padding: 0.75rem; text-align: left; color: var(--text-main);">Email</th>
                        <th style="padding: 0.75rem; text-align: left; color: var(--text-main);">Password Hash</th>
                        <th style="padding: 0.75rem; text-align: left; color: var(--text-main);">Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <td style="padding: 0.75rem; color: var(--primary); font-weight: 500;">
                                <?php echo htmlspecialchars($user['username']); ?>
                            </td>
                            <td style="padding: 0.75rem;">
                                <?php echo htmlspecialchars($user['email']); ?>
                            </td>
                            <td style="padding: 0.75rem; font-family: monospace; font-size: 0.7rem; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($user['password']); ?>">
                                <?php echo htmlspecialchars($user['password']); ?>
                            </td>
                            <td style="padding: 0.75rem;">
                                <?php echo date('Y-m-d H:i', strtotime($user['created_at'])); ?>
                            </td>
                        </tr>
                    <?php
    endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php
endif; ?>
</div>
