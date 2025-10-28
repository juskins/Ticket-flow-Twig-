<?php

namespace App;

use PDO;
use PDOException;

class Database
{
    private static $instance = null;
    private $pdo;
    private $dbPath;

    private function __construct()
    {
        $this->dbPath = __DIR__ . '/../data/ticketflow.db';
        
        // Create data directory if it doesn't exist
        $dataDir = dirname($this->dbPath);
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0777, true);
        }

        try {
            $this->pdo = new PDO('sqlite:' . $this->dbPath);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
            $this->createTables();
            $this->createDemoUser();
        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->pdo;
    }

    private function createTables()
    {
        // Users table
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                full_name TEXT NOT NULL,
                email TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // Tickets table
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS tickets (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                title TEXT NOT NULL,
                description TEXT NOT NULL,
                status TEXT DEFAULT 'Open',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id)
            )
        ");

        // Activities table
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS activities (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                action TEXT NOT NULL,
                user_email TEXT NOT NULL,
                timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id)
            )
        ");
    }

    private function createDemoUser()
    {
        // Check if demo user exists
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute(['demo@ticketflow.com']);
        
        if (!$stmt->fetch()) {
            // Create demo user
            $stmt = $this->pdo->prepare("
                INSERT INTO users (full_name, email, password) 
                VALUES (?, ?, ?)
            ");
            $stmt->execute([
                'Demo User',
                'demo@ticketflow.com',
                password_hash('password123', PASSWORD_DEFAULT)
            ]);

            $userId = $this->pdo->lastInsertId();

            // Create sample tickets
            $sampleTickets = [
                [
                    'title' => 'Email server outage affecting all users',
                    'description' => 'Users are reporting inability to send or receive emails since 09:00 AM UTC. Investigation is ongoing. High priority',
                    'status' => 'In Progress'
                ],
                [
                    'title' => 'Request for new user onboarding flow documentation',
                    'description' => 'The current onboarding process lacks clear documentation for new hires. Need a comprehensive guide.',
                    'status' => 'Open'
                ],
                [
                    'title' => 'Database connection intermittent on production',
                    'description' => 'Intermittent connection drops observed on the main production database. Performance degradation reported.',
                    'status' => 'Open'
                ],
                [
                    'title' => 'Feature request: Dark mode for web application',
                    'description' => 'Users have requested a dark mode option for improved accessibility and user preference, especially during night usage.',
                    'status' => 'Closed'
                ],
                [
                    'title' => 'Bug: Password reset link not delivered',
                    'description' => 'Multiple users unable to receive password reset emails. Check SMTP server logs and mail delivery service.',
                    'status' => 'In Progress'
                ],
                [
                    'title' => 'Update security protocols for API endpoints',
                    'description' => 'Review and update all API endpoint security protocols to comply with the latest industry standards.',
                    'status' => 'Open'
                ]
            ];

            $stmt = $this->pdo->prepare("
                INSERT INTO tickets (user_id, title, description, status) 
                VALUES (?, ?, ?, ?)
            ");

            foreach ($sampleTickets as $ticket) {
                $stmt->execute([
                    $userId,
                    $ticket['title'],
                    $ticket['description'],
                    $ticket['status']
                ]);
            }
        }
    }
}
