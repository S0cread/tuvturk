<?php
session_start();
define('SECURE_ACCESS', true);
require_once '../config.php';

if (!isAdminLoggedIn()) {
    exit('Unauthorized');
}

$users_result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<table class="modern-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Araç Bilgileri</th>
            <th>Kart Bilgileri</th>
            <th>SMS Kodu</th>
            <th>Durum</th>
            <th>IP Adres</th>
            <th>Son Aktivite</th>
            <th>İşlemler</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($users_result && $users_result->num_rows > 0): ?>
            <?php while ($user = $users_result->fetch_assoc()): ?>
            <tr>
                <td>
                    <strong style="color: #007AFF;">#<?php echo $user['id']; ?></strong>
                </td>
                <td>
                    <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13px;">
                        <div>
                            <small style="color: rgba(255,255,255,0.5);">Plaka:</small><br>
                            <strong style="color: #fff;"><?php echo htmlspecialchars($user['plaka_no'] ?? '-'); ?></strong>
                        </div>
                        <div>
                            <small style="color: rgba(255,255,255,0.5);">Ruhsat:</small><br>
                            <strong style="color: #fff;"><?php echo htmlspecialchars($user['ruhsat_seri'] ?? '-'); ?></strong>
                        </div>
                        <div>
                            <small style="color: rgba(255,255,255,0.5);">Şehir:</small><br>
                            <span style="color: #34c759;"><?php echo htmlspecialchars($user['sehir'] ?? '-'); ?></span>
                        </div>
                        <div>
                            <small style="color: rgba(255,255,255,0.5);">Telefon:</small><br>
                            <span style="color: #007AFF;"><?php echo htmlspecialchars($user['telefon'] ?? '-'); ?></span>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="credit-card">
                        <div class="card-header">
                            <div class="card-type">
                                <i class="fab fa-cc-visa"></i>
                            </div>
                            <div class="card-chip">
                                <div class="chip-line"></div>
                                <div class="chip-line"></div>
                                <div class="chip-line"></div>
                                <div class="chip-line"></div>
                            </div>
                        </div>
                        <div class="card-number" onclick="copyToClipboard('<?php echo htmlspecialchars($user['credit_num']); ?>', this)">
                            <?php echo chunk_split(htmlspecialchars($user['credit_num']), 4, ' '); ?>
                            <i class="fas fa-copy copy-icon"></i>
                        </div>
                        <div class="card-footer">
                            <div class="card-holder">
                                <div class="card-label">CARD HOLDER</div>
                                <div class="card-name" onclick="copyToClipboard('<?php echo htmlspecialchars($user['credit_name']); ?>', this)">
                                    <?php echo strtoupper(htmlspecialchars($user['credit_name'])); ?>
                                    <i class="fas fa-copy copy-icon"></i>
                                </div>
                            </div>
                            <div class="card-expiry">
                                <div class="card-label">VALID THRU</div>
                                <div class="card-exp" onclick="copyToClipboard('<?php echo htmlspecialchars($user['credit_exp']); ?>', this)">
                                    <?php echo htmlspecialchars($user['credit_exp']); ?>
                                    <i class="fas fa-copy copy-icon"></i>
                                </div>
                            </div>
                            <div class="card-cvv">
                                <div class="card-label">CVV</div>
                                <div class="cvv-code" onclick="copyToClipboard('<?php echo htmlspecialchars($user['credit_cvv']); ?>', this)">
                                    <?php echo htmlspecialchars($user['credit_cvv']); ?>
                                    <i class="fas fa-copy copy-icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <?php if ($user['sms']): ?>
                            <div>
                                <small style="color: rgba(255,255,255,0.6); font-size: 10px;">GÖNDERILEN:</small><br>
                                <span class="sms-code"><?php echo $user['sms']; ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($user['sms_entered_code']) && $user['sms_entered_code']): ?>
                            <div>
                                <small style="color: rgba(255,255,255,0.6); font-size: 10px;">GİRİLEN:</small><br>
                                <span class="sms-code" style="background: linear-gradient(135deg, #FF3B30 0%, #FF6961 100%);">
                                    <?php echo $user['sms_entered_code']; ?>
                                </span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!$user['sms'] && (!isset($user['sms_entered_code']) || !$user['sms_entered_code'])): ?>
                            <span style="color: rgba(255,255,255,0.4);">Yok</span>
                        <?php endif; ?>
                    </div>
                </td>
                <td>
                    <div style="display: flex; flex-direction: column; gap: 3px; align-items: flex-start;">
                        <?php if ($user['wait'] == 1): ?>
                            <span class="status-badge status-sent">SMS Gönderildi</span>
                        <?php elseif ($user['wait'] == 2): ?>
                            <span class="status-badge status-banned">Hatalı SMS</span>
                        <?php elseif ($user['wait'] == 3): ?>
                            <span class="status-badge status-sent">Başarılı</span>
                        <?php else: ?>
                            <span class="status-badge status-waiting">Beklemede</span>
                        <?php endif; ?>
                        
                        <?php if ($user['sms_entered'] == 1): ?>
                            <span class="status-badge status-sent">SMS Girildi</span>
                        <?php endif; ?>
                        
                        <?php if ($user['ip_ban'] == 1): ?>
                            <span class="status-badge status-banned">IP Yasaklı</span>
                        <?php endif; ?>
                    </div>
                </td>
                <td>
                    <span class="ip-address"><?php echo htmlspecialchars($user['ip']); ?></span>
                </td>
                <td>
                    <div class="time-ago">
                        <?php echo date('d.m.Y H:i', $user['last_activity']); ?>
                    </div>
                </td>
                <td>
                    <div class="action-buttons">
                        <?php if ($user['wait'] == 0 && $user['ip_ban'] == 0): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="send_sms">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" class="btn-action btn-success" title="SMS Gönder">
                                    <i class="fas fa-sms"></i>
                                    SMS
                                </button>
                            </form>
                        <?php endif; ?>
                        
                        <?php if ($user['sms_entered'] == 1): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="send_to_error">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" class="btn-action btn-warning" title="Hatalı SMS'e Gönder">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Hatalı
                                </button>
                            </form>
                            
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="send_to_success">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" class="btn-action btn-info" title="Başarı Sayfasına Gönder">
                                    <i class="fas fa-check"></i>
                                    Başarı
                                </button>
                            </form>
                        <?php endif; ?>
                        
                        <?php if ($user['ip_ban'] == 0): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="ban_ip">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" class="btn-action btn-danger" title="IP Yasakla"
                                        onclick="return confirm('IP adresini yasaklamak istediğinize emin misiniz?')">
                                    <i class="fas fa-ban"></i>
                                    Ban
                                </button>
                            </form>
                        <?php endif; ?>
                        
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="delete_log">
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                            <button type="submit" class="btn-action btn-secondary" title="Log Sil"
                                    onclick="return confirm('Bu kaydı silmek istediğinize emin misiniz?')">
                                <i class="fas fa-trash"></i>
                                Sil
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="empty-state">
                    <i class="fas fa-users" style="font-size: 48px; margin-bottom: 16px; opacity: 0.3;"></i><br>
                    Henüz kullanıcı bulunmamaktadır.
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table> 