<?php

namespace App;

use PDO;

class Ticket
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($userId, $title, $description, $status = 'Open')
    {
        $stmt = $this->db->prepare("
            INSERT INTO tickets (user_id, title, description, status) 
            VALUES (?, ?, ?, ?)
        ");
        
        if ($stmt->execute([$userId, $title, $description, $status])) {
            $ticketId = $this->db->lastInsertId();
            $this->logActivity($userId, "Created ticket \"$title\"");
            return ['success' => true, 'id' => $ticketId];
        }
        
        return ['success' => false, 'message' => 'Failed to create ticket'];
    }

    public function update($ticketId, $userId, $title, $description, $status)
    {
        $stmt = $this->db->prepare("
            UPDATE tickets 
            SET title = ?, description = ?, status = ?, updated_at = CURRENT_TIMESTAMP 
            WHERE id = ? AND user_id = ?
        ");
        
        if ($stmt->execute([$title, $description, $status, $ticketId, $userId])) {
            $this->logActivity($userId, "Updated ticket \"$title\"");
            return ['success' => true];
        }
        
        return ['success' => false, 'message' => 'Failed to update ticket'];
    }

    public function delete($ticketId, $userId)
    {
        // Get ticket title before deleting
        $stmt = $this->db->prepare("SELECT title FROM tickets WHERE id = ? AND user_id = ?");
        $stmt->execute([$ticketId, $userId]);
        $ticket = $stmt->fetch();
        
        if (!$ticket) {
            return ['success' => false, 'message' => 'Ticket not found'];
        }

        $stmt = $this->db->prepare("DELETE FROM tickets WHERE id = ? AND user_id = ?");
        
        if ($stmt->execute([$ticketId, $userId])) {
            $this->logActivity($userId, "Deleted ticket \"{$ticket['title']}\"");
            return ['success' => true];
        }
        
        return ['success' => false, 'message' => 'Failed to delete ticket'];
    }

    public function getAll($userId)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM tickets 
            WHERE user_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getById($ticketId, $userId)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM tickets 
            WHERE id = ? AND user_id = ?
        ");
        $stmt->execute([$ticketId, $userId]);
        return $stmt->fetch();
    }

    public function getStats($userId)
    {
        $stmt = $this->db->prepare("
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'Open' THEN 1 ELSE 0 END) as open,
                SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as in_progress,
                SUM(CASE WHEN status = 'Closed' THEN 1 ELSE 0 END) as closed
            FROM tickets 
            WHERE user_id = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public function getRecentActivities($userId, $limit = 5)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM activities 
            WHERE user_id = ? 
            ORDER BY timestamp DESC 
            LIMIT ?
        ");
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll();
    }

    private function logActivity($userId, $action)
    {
        $userEmail = $_SESSION['user_email'] ?? 'Unknown';
        $stmt = $this->db->prepare("
            INSERT INTO activities (user_id, action, user_email) 
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$userId, $action, $userEmail]);
    }
}
