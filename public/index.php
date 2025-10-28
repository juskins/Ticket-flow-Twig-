<?php

require_once __DIR__ . '/autoload.php';

use App\Database;
use App\Auth;
use App\Ticket;

// Start session
session_start();

// Initialize database
Database::getInstance();

// Initialize Twig
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');
$twig = new \Twig\Environment($loader, [
    'cache' => false, // Disable cache for development
    'debug' => true
]);

// Add debug extension
$twig->addExtension(new \Twig\Extension\DebugExtension());

// Get the request URI
$requestUri = $_SERVER['REQUEST_URI'];
$requestUri = strtok($requestUri, '?'); // Remove query string

// Simple routing
switch ($requestUri) {
    case '/':
        // Landing page
        echo $twig->render('landing.twig', [
            'isLoggedIn' => Auth::isLoggedIn()
        ]);
        break;

    case '/login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $auth = new Auth();
            $result = $auth->login($email, $password);
            
            if ($result['success']) {
                header('Location: /dashboard');
                exit;
            } else {
                echo $twig->render('login.twig', [
                    'error' => $result['message']
                ]);
            }
        } else {
            if (Auth::isLoggedIn()) {
                header('Location: /dashboard');
                exit;
            }
            echo $twig->render('login.twig');
        }
        break;

    case '/signup':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = $_POST['full_name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            $errors = [];
            
            if (empty($fullName) || strlen($fullName) < 2) {
                $errors['full_name'] = 'Full name must be at least 2 characters';
            }
            
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Please enter a valid email address';
            }
            
            if (empty($password) || strlen($password) < 8) {
                $errors['password'] = 'Password must be at least 8 characters';
            } elseif (!preg_match('/[a-z]/', $password)) {
                $errors['password'] = 'Password must contain at least one lowercase letter';
            } elseif (!preg_match('/[A-Z]/', $password)) {
                $errors['password'] = 'Password must contain at least one uppercase letter';
            } elseif (!preg_match('/[0-9]/', $password)) {
                $errors['password'] = 'Password must contain at least one number';
            }
            
            if ($password !== $confirmPassword) {
                $errors['confirm_password'] = 'Passwords do not match';
            }
            
            if (empty($errors)) {
                $auth = new Auth();
                $result = $auth->signup($fullName, $email, $password);
                
                if ($result['success']) {
                    header('Location: /dashboard');
                    exit;
                } else {
                    $errors['email'] = $result['message'];
                }
            }
            
            echo $twig->render('signup.twig', [
                'errors' => $errors,
                'old' => $_POST
            ]);
        } else {
            if (Auth::isLoggedIn()) {
                header('Location: /dashboard');
                exit;
            }
            echo $twig->render('signup.twig');
        }
        break;

    case '/dashboard':
        Auth::requireAuth();
        $user = Auth::getCurrentUser();
        $ticketService = new Ticket();
        
        $stats = $ticketService->getStats($user['id']);
        $activities = $ticketService->getRecentActivities($user['id']);
        
        echo $twig->render('dashboard.twig', [
            'user' => $user,
            'stats' => $stats,
            'activities' => $activities
        ]);
        break;

    case '/tickets':
        Auth::requireAuth();
        $user = Auth::getCurrentUser();
        $ticketService = new Ticket();
        
        // Handle ticket operations
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            if ($action === 'create') {
                $result = $ticketService->create(
                    $user['id'],
                    $_POST['title'] ?? '',
                    $_POST['description'] ?? '',
                    $_POST['status'] ?? 'Open'
                );
                
                if ($result['success']) {
                    $_SESSION['success_message'] = 'Ticket created successfully';
                    header('Location: /tickets');
                    exit;
                }
            } elseif ($action === 'update') {
                $result = $ticketService->update(
                    $_POST['ticket_id'],
                    $user['id'],
                    $_POST['title'] ?? '',
                    $_POST['description'] ?? '',
                    $_POST['status'] ?? 'Open'
                );
                
                if ($result['success']) {
                    $_SESSION['success_message'] = 'Ticket updated successfully';
                    header('Location: /tickets');
                    exit;
                }
            } elseif ($action === 'delete') {
                $result = $ticketService->delete($_POST['ticket_id'], $user['id']);
                
                if ($result['success']) {
                    $_SESSION['success_message'] = 'Ticket deleted successfully';
                    header('Location: /tickets');
                    exit;
                }
            }
        }
        
        $tickets = $ticketService->getAll($user['id']);
        $successMessage = $_SESSION['success_message'] ?? null;
        unset($_SESSION['success_message']);
        
        echo $twig->render('tickets.twig', [
            'user' => $user,
            'tickets' => $tickets,
            'success_message' => $successMessage
        ]);
        break;

    case '/logout':
        $auth = new Auth();
        $auth->logout();
        header('Location: /');
        exit;
        break;

    default:
        // 404 page
        http_response_code(404);
        echo $twig->render('404.twig');
        break;
}
