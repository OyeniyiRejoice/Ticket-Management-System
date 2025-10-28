<?php
session_start();
require_once __DIR__ . '/vendor/autoload.php';

// Twig setup
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates');
$twig = new \Twig\Environment($loader);
// --- FIX 2: Add global app variables for Twig to access $_GET (error/success) and $_SESSION ---
$twig->addGlobal('app', ['request' => $_GET, 'session' => $_SESSION]);
// Also expose session directly for older templates that expect `session` variable
$twig->addGlobal('session', $_SESSION);


// Users storage
$usersFile = __DIR__ . '/users.json';
if (!file_exists($usersFile)) file_put_contents($usersFile, json_encode([]));
$users = json_decode(file_get_contents($usersFile), true);

// Tickets storage
$ticketsFile = __DIR__ . '/tickets.json';
if (!file_exists($ticketsFile)) file_put_contents($ticketsFile, json_encode([]));
$tickets = json_decode(file_get_contents($ticketsFile), true);

// Simple routing
$page = $_GET['page'] ?? 'landing';
// expose page to Twig so templates can mark active links
$twig->addGlobal('page', $page);

// Variable to store any authentication-related error
$error = null;

// Handle actions (Authentication, Logout, and CRUD)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if ($page === 'register') {
        // Debug logging
        error_log("POST data received: " . print_r($_POST, true));
        error_log("Raw request body: " . file_get_contents('php://input'));
        
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        
        if (!$name || !$email || !$password) {
            $error = 'All fields are required';
            error_log("Registration failed: missing fields");
        } else if (isset($users[$email])) {
            $error = 'Email already registered';
            error_log("Registration failed: email exists");
        } else {
            // Create new user
            $users[$email] = [
                'name' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ];
            
            error_log("Creating user: " . json_encode($users[$email]));
            file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));
            
            // Set session
            $_SESSION['user'] = $email;
            $_SESSION['email'] = $email;
            $_SESSION['name'] = $name;
            
            // Update Twig globals
            $twig->addGlobal('session', $_SESSION);
            
            header('Location: ?page=dashboard');
            exit;
        } else {
            $error = 'Email already exists or invalid input.';
        }
        
        // registration flow handled above; if we reached here, $error is set and will be shown in the form
    }

    if ($page === 'login') {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        if (isset($users[$email]) && password_verify($password, $users[$email]['password'])) {
            // Set session keys used by templates
            $_SESSION['user'] = $email;
            $_SESSION['email'] = $email;
            $_SESSION['name'] = $users[$email]['name'] ?? null;
            // Re-expose session global in Twig for this request
            $twig->addGlobal('session', $_SESSION);

            header('Location: ?page=dashboard');
            exit;
        } else {
            $error = 'Invalid credentials.';
        }
    }

    if ($page === 'logout') {
        session_destroy();
        // --- TASK RULE: Redirect to landing page on logout ---
        header('Location: ?page=landing');
        exit;
    }

    // --- CRUD Logic: Only proceed if on 'tickets' page and authenticated ---
    if ($page === 'tickets' && isset($_SESSION['user'])) {
        $action = $_POST['action'] ?? '';
        
        // --- Shared Validation Function ---
        $validate = function($title, $status) {
            if (empty(trim($title))) {
                return 'title_required';
            }
            if (!in_array($status, ['open', 'in_progress', 'closed'])) {
                return 'invalid_status';
            }
            return true;
        };

        // 1. CREATE ACTION
        if ($action === 'create') {
            $title = $_POST['title'] ?? '';
            $status = $_POST['status'] ?? 'open';
            
            $validationResult = $validate($title, $status);
            if ($validationResult !== true) {
                header("Location: ?page=tickets&error=$validationResult");
                exit;
            }

            $id = uniqid();
            $tickets[$id] = [
                'id' => $id,
                'title' => $title,   // Comma separates the 'title' element
                'status' => $status, // Comma separates the 'status' element
                'owner' => $_SESSION['user'],
                'createdAt' => time()
            ];
            file_put_contents($ticketsFile, json_encode($tickets, JSON_PRETTY_PRINT));
            // --- FIX 3: Add success redirect ---
            header('Location: ?page=tickets&success=created');
            exit;
        }

        // 2. UPDATE ACTION
        if ($action === 'update') {
            $id = $_POST['id'] ?? '';
            $title = $_POST['title'] ?? '';
            $status = $_POST['status'] ?? '';
            
            // Check if ticket exists AND user owns it
            if (isset($tickets[$id]) && $tickets[$id]['owner'] === $_SESSION['user']) {
                $validationResult = $validate($title, $status);
                if ($validationResult !== true) {
                    header("Location: ?page=tickets&error=$validationResult&edit_id=$id"); // Keep ID for potential inline edit
                    exit;
                }

                // All good, update the ticket
                $tickets[$id]['title'] = $title;
                $tickets[$id]['status'] = $status;
                
                file_put_contents($ticketsFile, json_encode($tickets, JSON_PRETTY_PRINT));
                header('Location: ?page=tickets&success=updated');
                exit;
            }
        }
        
        // 3. DELETE ACTION
        if ($action === 'delete') {
            $id = $_POST['id'] ?? '';
            if (isset($tickets[$id]) && $tickets[$id]['owner'] === $_SESSION['user']) {
                unset($tickets[$id]);
                file_put_contents($ticketsFile, json_encode($tickets, JSON_PRETTY_PRINT));
                // --- FIX 3: Add success redirect ---
                header('Location: ?page=tickets&success=deleted');
                exit;
            }
        }
    }
}
// --- END of POST REQUEST HANDLING ---


// Protect dashboard and tickets
// --- Ensure this is after all POST handling but before rendering ---
if (($page === 'dashboard' || $page === 'tickets') && !isset($_SESSION['user'])) {
    // --- TASK RULE: Must redirect to /auth/login, using '?page=login' is correct here ---
    header('Location: ?page=login');
    exit;
}

// Render pages
switch ($page) {
    case 'login':
        // Pass $error from POST failure if it exists
        echo $twig->render('login.twig', ['error' => $error]);
        break;

    case 'register':
        echo $twig->render('register.twig', ['error' => $error]);
        break;

    case 'dashboard':
        $userTickets = array_filter($tickets, fn($t) => $t['owner'] === $_SESSION['user']);
        $stats = [
            'total' => count($userTickets),
            'open' => count(array_filter($userTickets, fn($t) => $t['status'] === 'open')),
            'in_progress' => count(array_filter($userTickets, fn($t) => $t['status'] === 'in_progress')),
            'closed' => count(array_filter($userTickets, fn($t) => $t['status'] === 'closed')),
        ];
        echo $twig->render('dashboard.twig', ['user' => $_SESSION['user'], 'stats' => $stats]);
        break;

    case 'tickets':
        $userTickets = array_filter($tickets, fn($t) => $t['owner'] === $_SESSION['user']);
        // The error/success messages are now in the 'app' global (FIX 2)
        echo $twig->render('tickets.twig', ['user' => $_SESSION['user'], 'tickets' => $userTickets]);
        break;

    default:
        echo $twig->render('landing.twig');
        break;
}