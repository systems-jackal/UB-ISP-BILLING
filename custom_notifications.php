<?php
/**
 * Plugin Name: AlphaBridge Custom Notifications
 * Description: Manages templates and delivery logic for PPPoE vs Hotspot clients.
 * Version: 1.1 (Self-Configuring)
 */

if (file_exists('config.php')) {
    require_once 'config.php';
}

class CustomNotificationHandler {
    private $db;

    public function __construct($dbConnection = null) {
        global $db;
        $this->db = $dbConnection ? $dbConnection : $db;
        $this->initializePlugin();
    }

    // Initialize DB and Default Settings
    private function initializePlugin() {
        $this->ensureTableExists();
        $this->seedDefaults();
    }

    private function ensureTableExists() {
        $sql = "CREATE TABLE IF NOT EXISTS `plugin_custom_notifications` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `trigger_name` varchar(50) NOT NULL,
            `client_type` varchar(20) NOT NULL,
            `message_content` text,
            `gateway` varchar(20) DEFAULT 'sms',
            `is_active` tinyint(1) DEFAULT 1,
            PRIMARY KEY (`id`),
            UNIQUE KEY `unique_trigger` (`trigger_name`, `client_type`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;";
        
        if ($this->db instanceof PDO) {
            $this->db->exec($sql);
        } elseif ($this->db instanceof mysqli) {
            $this->db->query($sql);
        }
    }

    // Auto-configure default templates if table is empty
    private function seedDefaults() {
        // check if empty
        $count = 0;
        if ($this->db instanceof PDO) {
            $stmt = $this->db->query("SELECT COUNT(*) FROM plugin_custom_notifications");
            $count = $stmt->fetchColumn();
        } elseif ($this->db instanceof mysqli) {
            $res = $this->db->query("SELECT COUNT(*) as count FROM plugin_custom_notifications");
            $row = $res->fetch_assoc();
            $count = $row['count'];
        }

        if ($count > 0) return; // Already configured

        // DEFAULT TEMPLATES
        $defaults = [
            // EXPIRED
            ['expired', 'pppoe', "Dear [[name]], your PPPoE service [[package]] expired on [[expired_date]]. Please pay [[price]] to reconnect. [[company_name]]", 'sms', 1],
            ['expired', 'hotspot', "Dear [[name]], your Hotspot voucher [[package]] has expired. Please purchase a new one. [[company_name]]", 'sms', 1],
            
            // REMINDERS (Hotspot disabled by default)
            ['reminder_7', 'pppoe', "Reminder: Dear [[name]], your service [[package]] expires in 7 days ([[expired_date]]). Please renew. [[company_name]]", 'sms', 1],
            ['reminder_7', 'hotspot', "", 'sms', 0], // Disabled
            
            ['reminder_3', 'pppoe', "Reminder: Dear [[name]], your service [[package]] expires in 3 days. Total due: [[price]]. [[company_name]]", 'sms', 1],
            ['reminder_3', 'hotspot', "", 'sms', 0], // Disabled

            ['reminder_1', 'pppoe', "Urgent: Dear [[name]], your service expires tomorrow! Pay [[price]] to avoid disconnection. [[company_name]]", 'sms', 1],
            ['reminder_1', 'hotspot', "", 'sms', 0], // Disabled

            // INVOICE
            ['invoice', 'pppoe', "New Invoice: [[invoice]] generated for [[name]]. Amount: [[price]]. Due Date: [[expired_date]]. [[company_name]]", 'sms', 1],
            ['invoice', 'hotspot', "Receipt: Dear [[name]], payment of [[price]] for [[package]] received. Invoice: [[invoice]]. [[company_name]]", 'sms', 1],

            // BALANCE
            ['balance', 'pppoe', "Dear [[name]], payment received. Your new balance is [[balance]]. [[company_name]]", 'sms', 1],
            ['balance', 'hotspot', "Dear [[name]], your current balance is [[balance]]. [[company_name]]", 'sms', 1],

            // WELCOME
            ['welcome', 'pppoe', "Welcome [[name]]! Your PPPoE account [[username]] is active. Portal: [[url]]. [[company_name]]", 'sms', 1],
            ['welcome', 'hotspot', "Welcome [[name]] to [[company_name]] Hotspot! Enjoy your high-speed connection.", 'sms', 1],
        ];

        foreach ($defaults as $def) {
            $this->saveSetting($def[0], $def[1], $def[2], $def[3], $def[4]);
        }
    }

    public function getSetting($trigger, $clientType) {
        $clientType = strtolower($clientType);
        $sql = "SELECT * FROM plugin_custom_notifications WHERE trigger_name = '$trigger' AND client_type = '$clientType' LIMIT 1";
        
        if ($this->db instanceof PDO) {
            $stmt = $this->db->query($sql);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } elseif ($this->db instanceof mysqli) {
            $res = $this->db->query($sql);
            return $res->fetch_assoc();
        }
        return null;
    }

    public function saveSetting($trigger, $clientType, $message, $gateway, $active) {
        $clientType = strtolower($clientType);
        $exists = $this->getSetting($trigger, $clientType);
        $activeVal = $active ? 1 : 0;
        
        if ($exists) {
            $sql = "UPDATE plugin_custom_notifications SET message_content = ?, gateway = ?, is_active = ? WHERE trigger_name = ? AND client_type = ?";
        } else {
            $sql = "INSERT INTO plugin_custom_notifications (message_content, gateway, is_active, trigger_name, client_type) VALUES (?, ?, ?, ?, ?)";
        }

        if ($this->db instanceof PDO) {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$message, $gateway, $activeVal, $trigger, $clientType]);
        } elseif ($this->db instanceof mysqli) {
            $stmt = $this->db->prepare($exists ? 
                "UPDATE plugin_custom_notifications SET message_content = ?, gateway = ?, is_active = ? WHERE trigger_name = ? AND client_type = ?" : 
                "INSERT INTO plugin_custom_notifications (message_content, gateway, is_active, trigger_name, client_type) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiss", $message, $gateway, $activeVal, $trigger, $clientType);
            $stmt->execute();
        }
    }

    public function sendNotification($trigger, $data) {
        $clientType = strtolower($data['type']); 

        // RULE: Hotspot clients NEVER get reminders
        if ($clientType == 'hotspot' && strpos($trigger, 'reminder') !== false) {
            return false;
        }

        $config = $this->getSetting($trigger, $clientType);
        
        if (!$config || !$config['is_active']) {
            return false;
        }

        $message = $config['message_content'];

        // Replace Variables
        foreach ($data as $key => $value) {
            $message = str_replace("[[$key]]", $value, $message);
        }

        // Generic Company Fallbacks if not provided in data
        $message = str_replace("[[company_name]]", "AlphaBridge", $message); // Default fallback

        if ($config['gateway'] == 'whatsapp') {
            return $this->sendWhatsapp($data['phone'], $message);
        } else {
            return $this->sendSMS($data['phone'], $message);
        }
    }

    private function sendSMS($phone, $msg) {
        if (function_exists('sendSMS')) { return sendSMS($phone, $msg); }
        if (function_exists('send_sms')) { return send_sms($phone, $msg); }
        return false;
    }

    private function sendWhatsapp($phone, $msg) {
        if (function_exists('sendWhatsapp')) { return sendWhatsapp($phone, $msg); }
        if (function_exists('send_whatsapp')) { return send_whatsapp($phone, $msg); }
        return false;
    }
}

// ------------------------------------------------------------------
// ADMIN INTERFACE
// ------------------------------------------------------------------
if (php_sapi_name() !== 'cli' && basename($_SERVER['PHP_SELF']) == 'custom_notifications.php') {
    $handler = new CustomNotificationHandler();
    $triggers = [
        'expired' => 'Expired Notification',
        'reminder_7' => 'Reminder 7 Days',
        'reminder_3' => 'Reminder 3 Days',
        'reminder_1' => 'Reminder 1 Day',
        'invoice' => 'Invoice Notification',
        'balance' => 'Balance Notification',
        'welcome' => 'Welcome Message'
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        foreach ($triggers as $key => $label) {
            $handler->saveSetting($key, 'pppoe', $_POST["{$key}_pppoe_msg"], $_POST["{$key}_pppoe_gw"], isset($_POST["{$key}_pppoe_active"]));
            $handler->saveSetting($key, 'hotspot', $_POST["{$key}_hotspot_msg"], $_POST["{$key}_hotspot_gw"], isset($_POST["{$key}_hotspot_active"]));
        }
        echo "<div style='background:#dff0d8;padding:15px;color:#3c763d;border:1px solid #d6e9c6;margin-bottom:20px;'>Settings Saved Successfully</div>";
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Notification Manager</title>
        <style>
            body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
            .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
            .section { border-bottom: 1px solid #eee; padding-bottom: 20px; margin-bottom: 20px; }
            .row { display: flex; gap: 20px; }
            .col { flex: 1; padding: 15px; background: #f9f9f9; border-radius: 5px; }
            textarea { width: 100%; height: 100px; padding: 8px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px; }
            select { padding: 5px; }
            h3 { margin-top: 0; color: #333; }
            label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 0.9em; }
            .btn { background: #007bff; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; font-size: 16px; }
            .btn:hover { background: #0056b3; }
            .note { font-size: 0.8em; color: #666; margin-bottom: 5px; }
        </style>
    </head>
    <body>
    <div class="container">
        <h1>Notification Plugin Manager</h1>
        <p>System Status: <strong>Ready</strong>. Defaults loaded automatically.</p>
        
        <form method="POST">
        <?php foreach ($triggers as $trigger => $label): 
            $pppoe = $handler->getSetting($trigger, 'pppoe');
            $hotspot = $handler->getSetting($trigger, 'hotspot');
        ?>
            <div class="section">
                <h2><?php echo $label; ?></h2>
                <div class="row">
                    <!-- PPPoE Column -->
                    <div class="col">
                        <h3>PPPoE</h3>
                        <label><input type="checkbox" name="<?php echo $trigger; ?>_pppoe_active" <?php echo ($pppoe['is_active'] ?? 1) ? 'checked' : ''; ?>> Enable</label>
                        <label>Gateway:</label>
                        <select name="<?php echo $trigger; ?>_pppoe_gw">
                            <option value="sms" <?php echo ($pppoe['gateway'] ?? '') == 'sms' ? 'selected' : ''; ?>>SMS</option>
                            <option value="whatsapp" <?php echo ($pppoe['gateway'] ?? '') == 'whatsapp' ? 'selected' : ''; ?>>WhatsApp</option>
                        </select>
                        <br><br>
                        <label>Message:</label>
                        <textarea name="<?php echo $trigger; ?>_pppoe_msg"><?php echo htmlspecialchars($pppoe['message_content'] ?? ''); ?></textarea>
                    </div>

                    <!-- Hotspot Column -->
                    <div class="col" style="<?php echo strpos($trigger, 'reminder') !== false ? 'opacity:0.6;' : ''; ?>">
                        <h3>Hotspot <?php echo strpos($trigger, 'reminder') !== false ? '(Disabled)' : ''; ?></h3>
                        <?php if(strpos($trigger, 'reminder') === false): ?>
                            <label><input type="checkbox" name="<?php echo $trigger; ?>_hotspot_active" <?php echo ($hotspot['is_active'] ?? 1) ? 'checked' : ''; ?>> Enable</label>
                            <label>Gateway:</label>
                            <select name="<?php echo $trigger; ?>_hotspot_gw">
                                <option value="sms" <?php echo ($hotspot['gateway'] ?? '') == 'sms' ? 'selected' : ''; ?>>SMS</option>
                                <option value="whatsapp" <?php echo ($hotspot['gateway'] ?? '') == 'whatsapp' ? 'selected' : ''; ?>>WhatsApp</option>
                            </select>
                            <br><br>
                            <label>Message:</label>
                            <textarea name="<?php echo $trigger; ?>_hotspot_msg"><?php echo htmlspecialchars($hotspot['message_content'] ?? ''); ?></textarea>
                        <?php else: ?>
                            <p><em>Reminders disabled for Hotspot</em></p>
                            <input type="hidden" name="<?php echo $trigger; ?>_hotspot_active" value="0">
                            <input type="hidden" name="<?php echo $trigger; ?>_hotspot_msg" value="">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        
        <button type="submit" class="btn">Save All Settings</button>
        </form>
    </div>
    </body>
    </html>
<?php } ?>