<?php
namespace Madar;

class NotificationService {
    private static bool $schemaChecked = false;

    /**
     * Ensure client_notifications table and required columns exist
     */
    public static function ensureTableExists(): void {
        if (self::$schemaChecked) return;
        self::$schemaChecked = true;

        try {
            $pdo = Database::get();
            $pdo->exec("CREATE TABLE IF NOT EXISTS `client_notifications` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `client_id` INT UNSIGNED DEFAULT NULL,
                `phone` VARCHAR(25) NOT NULL,
                `reference_type` ENUM('quote', 'shipment', 'general') NOT NULL DEFAULT 'quote',
                `reference_id` INT UNSIGNED DEFAULT NULL,
                `reference_no` VARCHAR(50) NOT NULL,
                `title` VARCHAR(255) NOT NULL,
                `message` TEXT NOT NULL,
                `is_read` TINYINT(1) NOT NULL DEFAULT 0,
                `read_at` DATETIME DEFAULT NULL,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_notif_phone` (`phone`),
                INDEX `idx_notif_client` (`client_id`),
                INDEX `idx_notif_read` (`is_read`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            // Ensure is_client_read column exists on quotes
            try {
                $pdo->exec("ALTER TABLE `quotes` ADD COLUMN `is_client_read` TINYINT(1) NOT NULL DEFAULT 0 AFTER `reply_date`");
            } catch (\Throwable $e) {}

        } catch (\Throwable $e) {
            error_log("NotificationService::ensureTableExists error: " . $e->getMessage());
        }
    }

    /**
     * Dispatch notification when company replies to a quote
     */
    public static function notifyQuoteReply(array $data): int {
        self::ensureTableExists();

        $quoteId = (int)($data['quote_id'] ?? 0);
        $refNo   = trim($data['reference_no'] ?? '');
        $phone   = trim($data['phone'] ?? '');
        $title   = trim($data['title'] ?? "رد جديد من إدارة مدار الأرض على طلبك رقم {$refNo}");
        $message = trim($data['message'] ?? '');
        $cliId   = !empty($data['client_id']) ? (int)$data['client_id'] : null;

        if (empty($phone) && !empty($cliId)) {
            $c = Database::fetch("SELECT phone FROM `clients` WHERE id = :id LIMIT 1", ['id' => $cliId]);
            $phone = $c['phone'] ?? '';
        }

        $normalized = SmsService::normalizeSaudiPhone($phone) ?: $phone;

        try {
            return (int)Database::insert('client_notifications', [
                'client_id'      => $cliId,
                'phone'          => $normalized,
                'reference_type' => 'quote',
                'reference_id'   => $quoteId,
                'reference_no'   => $refNo,
                'title'          => $title,
                'message'        => $message,
                'is_read'        => 0,
                'created_at'     => date('Y-m-d H:i:s')
            ]);
        } catch (\Throwable $e) {
            error_log("notifyQuoteReply insert error: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get active client notifications (combining client_notifications and quotes with admin_reply)
     */
    public static function getClientNotifications(?string $phone = null, ?int $clientId = null, int $limit = 10): array {
        self::ensureTableExists();

        // Auto-detect phone / client from session if not passed
        if (empty($phone) && empty($clientId)) {
            if (Auth::isClient()) {
                $cli = Auth::client();
                $phone = $cli['phone'] ?? '';
                $clientId = (int)($cli['id'] ?? 0);
            } elseif (!empty($_SESSION['last_quote_submitted']['phone'])) {
                $phone = $_SESSION['last_quote_submitted']['phone'];
            } elseif (!empty($_SESSION['client_phone'])) {
                $phone = $_SESSION['client_phone'];
            }
        }

        if (empty($phone) && empty($clientId)) {
            return [];
        }

        $normalized = $phone ? (SmsService::normalizeSaudiPhone($phone) ?: $phone) : '';
        $localPhone = $normalized ? preg_replace('/^966/', '0', $normalized) : '';
        $intlPhone  = $normalized ? preg_replace('/^0/', '966', $normalized) : '';
        $last8      = $localPhone ? substr($localPhone, -8) : '________';

        $notifications = [];

        // 1. Fetch from client_notifications table
        try {
            $sql = "SELECT * FROM `client_notifications` WHERE ";
            $params = [];
            $conds = [];

            if ($clientId) {
                $conds[] = "client_id = :cid";
                $params['cid'] = $clientId;
            }
            if ($phone) {
                $conds[] = "(phone = :p1 OR phone = :p2 OR phone = :p3 OR phone LIKE :p4)";
                $params['p1'] = $normalized;
                $params['p2'] = $localPhone;
                $params['p3'] = $intlPhone;
                $params['p4'] = '%' . $last8;
            }

            $sql .= "(" . implode(' OR ', $conds) . ") ORDER BY created_at DESC LIMIT " . (int)$limit;
            $rows = Database::fetchAll($sql, $params);
            foreach ($rows as $r) {
                $notifications[] = [
                    'id'           => 'notif_' . $r['id'],
                    'db_id'        => (int)$r['id'],
                    'type'         => $r['reference_type'],
                    'reference_no' => $r['reference_no'],
                    'title'        => $r['title'],
                    'message'      => $r['message'],
                    'is_read'      => (bool)$r['is_read'],
                    'created_at'   => $r['created_at'],
                    'url'          => View::url('portal/shipments#quote-ref-' . $r['reference_no'])
                ];
            }
        } catch (\Throwable $e) {
            error_log("getClientNotifications error: " . $e->getMessage());
        }

        // 2. Also ensure quotes with admin_reply are represented
        if ($phone) {
            try {
                $quotesWithReply = Database::fetchAll(
                    "SELECT id, reference_no, admin_reply, reply_date, status, is_client_read, created_at 
                     FROM `quotes`
                     WHERE (phone = :p1 OR phone = :p2 OR phone = :p3 OR phone LIKE :p4)
                       AND admin_reply IS NOT NULL AND admin_reply != ''
                     ORDER BY COALESCE(reply_date, updated_at, created_at) DESC LIMIT " . (int)$limit,
                    [
                        'p1' => $normalized,
                        'p2' => $localPhone,
                        'p3' => $intlPhone,
                        'p4' => '%' . $last8
                    ]
                );

                $existingRefs = array_column($notifications, 'reference_no');

                foreach ($quotesWithReply as $qr) {
                    if (!in_array($qr['reference_no'], $existingRefs, true)) {
                        $notifications[] = [
                            'id'           => 'quote_' . $qr['id'],
                            'db_id'        => (int)$qr['id'],
                            'type'         => 'quote',
                            'reference_no' => $qr['reference_no'],
                            'title'        => "رد رسمي وتحديث على المعاملة رقم " . $qr['reference_no'],
                            'message'      => $qr['admin_reply'],
                            'is_read'      => !empty($qr['is_client_read']),
                            'created_at'   => $qr['reply_date'] ?: $qr['created_at'],
                            'url'          => View::url('portal/shipments#quote-ref-' . $qr['reference_no'])
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        // Sort descending by date
        usort($notifications, function ($a, $b) {
            return strtotime($b['created_at']) <=> strtotime($a['created_at']);
        });

        return array_slice($notifications, 0, $limit);
    }

    /**
     * Count unread notifications for client
     */
    public static function getUnreadCount(?string $phone = null, ?int $clientId = null): int {
        $list = self::getClientNotifications($phone, $clientId, 30);
        $count = 0;
        foreach ($list as $n) {
            if (!$n['is_read']) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Mark single notification as read
     */
    public static function markAsRead(string $notifId): bool {
        self::ensureTableExists();

        if (str_starts_with($notifId, 'notif_')) {
            $id = (int)substr($notifId, 6);
            Database::update('client_notifications', [
                'is_read' => 1,
                'read_at' => date('Y-m-d H:i:s')
            ], 'id = :id', ['id' => $id]);
            return true;
        }

        if (str_starts_with($notifId, 'quote_')) {
            $id = (int)substr($notifId, 6);
            Database::update('quotes', [
                'is_client_read' => 1
            ], 'id = :id', ['id' => $id]);
            return true;
        }

        return false;
    }

    /**
     * Mark all notifications as read for current client
     */
    public static function markAllAsRead(?string $phone = null, ?int $clientId = null): bool {
        self::ensureTableExists();

        if (empty($phone) && empty($clientId)) {
            if (Auth::isClient()) {
                $cli = Auth::client();
                $phone = $cli['phone'] ?? '';
                $clientId = (int)($cli['id'] ?? 0);
            } elseif (!empty($_SESSION['client_phone'])) {
                $phone = $_SESSION['client_phone'];
            }
        }

        $normalized = $phone ? (SmsService::normalizeSaudiPhone($phone) ?: $phone) : '';
        $localPhone = $normalized ? preg_replace('/^966/', '0', $normalized) : '';
        $intlPhone  = $normalized ? preg_replace('/^0/', '966', $normalized) : '';
        $last8      = $localPhone ? substr($localPhone, -8) : '________';

        try {
            if ($clientId) {
                Database::update('client_notifications', ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')], 'client_id = :cid', ['cid' => $clientId]);
            }
            if ($phone) {
                Database::update('client_notifications', ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')], '(phone = :p1 OR phone = :p2 OR phone = :p3 OR phone LIKE :p4)', [
                    'p1' => $normalized, 'p2' => $localPhone, 'p3' => $intlPhone, 'p4' => '%' . $last8
                ]);
                Database::update('quotes', ['is_client_read' => 1], '(phone = :p1 OR phone = :p2 OR phone = :p3 OR phone LIKE :p4)', [
                    'p1' => $normalized, 'p2' => $localPhone, 'p3' => $intlPhone, 'p4' => '%' . $last8
                ]);
            }
            return true;
        } catch (\Throwable $e) {
            error_log("markAllAsRead error: " . $e->getMessage());
            return false;
        }
    }
}
