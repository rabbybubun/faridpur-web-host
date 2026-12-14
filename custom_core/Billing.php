<?php
/**
 * Faridpur Web Host - Custom Core Billing & Service Manager
 * Handles services, domains, invoices, and tickets directly from MySQL
 */

namespace CustomCore;

use PDO;

class Billing
{
    public static function getStats(int $clientId): array
    {
        $db = Database::connect();

        $servicesCount = (int)$db->query("SELECT COUNT(*) FROM tblhosting WHERE userid = {$clientId} AND domainstatus = 'Active'")->fetchColumn();
        $domainsCount = (int)$db->query("SELECT COUNT(*) FROM tbldomains WHERE userid = {$clientId} AND status = 'Active'")->fetchColumn();
        $unpaidInvoicesCount = (int)$db->query("SELECT COUNT(*) FROM tblinvoices WHERE userid = {$clientId} AND status = 'Unpaid'")->fetchColumn();
        $openTicketsCount = (int)$db->query("SELECT COUNT(*) FROM tbltickets WHERE userid = {$clientId} AND status NOT IN ('Closed', 'Resolved')")->fetchColumn();

        return [
            'services' => $servicesCount,
            'domains'  => $domainsCount,
            'invoices' => $unpaidInvoicesCount,
            'tickets'  => $openTicketsCount,
        ];
    }

    public static function getClientServices(int $clientId): array
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            SELECT h.*, p.name AS product_name, p.type AS product_type, p.description AS product_desc, p.servertype AS server_type, p.configoption1 AS hostinger_account, s.name AS server_name, s.ipaddress AS server_ip, s.hostname AS server_host
            FROM tblhosting h
            LEFT JOIN tblproducts p ON h.packageid = p.id
            LEFT JOIN tblservers s ON h.server = s.id
            WHERE h.userid = ?
            ORDER BY h.id DESC
        ");
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    public static function getServiceById(int $serviceId, ?int $clientId = null): ?array
    {
        $db = Database::connect();
        $sql = "
            SELECT h.*, p.name AS product_name, p.type AS product_type, p.description AS product_desc, p.servertype AS server_type, p.configoption1 AS hostinger_account, s.name AS server_name, s.ipaddress AS server_ip, s.hostname AS server_host
            FROM tblhosting h
            LEFT JOIN tblproducts p ON h.packageid = p.id
            LEFT JOIN tblservers s ON h.server = s.id
            WHERE h.id = ?
        ";
        $params = [$serviceId];
        if ($clientId !== null) {
            $sql .= " AND h.userid = ?";
            $params[] = $clientId;
        }
        $sql .= " LIMIT 1";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() ?: null;
    }

    public static function getClientDomains(int $clientId): array
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            SELECT * FROM tbldomains
            WHERE userid = ?
            ORDER BY id DESC
        ");
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    public static function getDomainById(int $domainId, ?int $clientId = null): ?array
    {
        $db = Database::connect();
        $sql = "SELECT * FROM tbldomains WHERE id = ?";
        $params = [$domainId];
        if ($clientId !== null) {
            $sql .= " AND userid = ?";
            $params[] = $clientId;
        }
        $sql .= " LIMIT 1";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() ?: null;
    }

    public static function getClientInvoices(int $clientId): array
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            SELECT * FROM tblinvoices
            WHERE userid = ?
            ORDER BY id DESC
        ");
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    public static function getInvoiceDetails(int $invoiceId, ?int $clientId = null): ?array
    {
        $db = Database::connect();
        $sql = "SELECT * FROM tblinvoices WHERE id = ?";
        $params = [$invoiceId];
        if ($clientId !== null) {
            $sql .= " AND userid = ?";
            $params[] = $clientId;
        }
        $sql .= " LIMIT 1";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $invoice = $stmt->fetch();

        if (!$invoice) {
            return null;
        }

        // Fetch client details
        $clientStmt = $db->prepare("SELECT * FROM tblclients WHERE id = ? LIMIT 1");
        $clientStmt->execute([$invoice['userid']]);
        $invoice['client'] = $clientStmt->fetch();

        // Fetch items
        $itemsStmt = $db->prepare("SELECT * FROM tblinvoiceitems WHERE invoiceid = ? ORDER BY id ASC");
        $itemsStmt->execute([$invoiceId]);
        $invoice['items'] = $itemsStmt->fetchAll();

        return $invoice;
    }

    public static function getClientTickets(int $clientId): array
    {
        $db = Database::connect();
        $stmt = $db->prepare("
            SELECT t.*, d.name AS dept_name
            FROM tbltickets t
            LEFT JOIN tblticketdepartments d ON t.did = d.id
            WHERE t.userid = ?
            ORDER BY t.lastreply DESC
        ");
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    public static function getTicketDetails(int $ticketId, ?int $clientId = null): ?array
    {
        $db = Database::connect();
        $sql = "
            SELECT t.*, d.name AS dept_name
            FROM tbltickets t
            LEFT JOIN tblticketdepartments d ON t.did = d.id
            WHERE t.id = ?
        ";
        $params = [$ticketId];
        if ($clientId !== null) {
            $sql .= " AND t.userid = ?";
            $params[] = $clientId;
        }
        $sql .= " LIMIT 1";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $ticket = $stmt->fetch();

        if (!$ticket) {
            return null;
        }

        // Fetch replies
        $repliesStmt = $db->prepare("
            SELECT * FROM tblticketreplies
            WHERE tid = ?
            ORDER BY date ASC
        ");
        $repliesStmt->execute([$ticketId]);
        $ticket['replies'] = $repliesStmt->fetchAll();

        return $ticket;
    }
}
