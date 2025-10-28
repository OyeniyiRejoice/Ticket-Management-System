<?php
// Simple CLI CRUD test for tickets.json
// Run: php scripts/crud_test.php

$base = __DIR__ . '/../';
$ticketsFile = $base . 'tickets.json';
$usersFile = $base . 'users.json';

function loadJson($path) {
    if (!file_exists($path)) return [];
    $s = file_get_contents($path);
    $d = json_decode($s, true);
    return is_array($d) ? $d : [];
}

function saveJson($path, $data) {
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
}

echo "Starting CLI CRUD test for tickets.json\n";

$origTickets = loadJson($ticketsFile);
$origUsers = loadJson($usersFile);

// Ensure test user exists
$testEmail = 'cli-test@example.local';
if (!isset($origUsers[$testEmail])) {
    echo "Creating test user $testEmail\n";
    $origUsers[$testEmail] = [
        'name' => 'CLI Test',
        'email' => $testEmail,
        'password' => password_hash('testpass', PASSWORD_DEFAULT)
    ];
    saveJson($usersFile, $origUsers);
} else {
    echo "Test user already exists\n";
}

// CREATE
$tickets = loadJson($ticketsFile);
$id = uniqid('cli_');
$tickets[$id] = [
    'id' => $id,
    'title' => 'CLI Created Ticket',
    'description' => 'Created by CLI test',
    'status' => 'open',
    'owner' => $testEmail,
    'createdAt' => time()
];
saveJson($ticketsFile, $tickets);

echo "Created ticket: $id\n";

// VERIFY CREATE
$ticketsNow = loadJson($ticketsFile);
if (isset($ticketsNow[$id])) echo "Create verification: OK\n"; else echo "Create verification: FAILED\n";

// UPDATE
$ticketsNow[$id]['title'] = 'CLI Updated Title';
$ticketsNow[$id]['status'] = 'in_progress';
saveJson($ticketsFile, $ticketsNow);

echo "Updated ticket: $id\n";

// VERIFY UPDATE
$ticketsNow2 = loadJson($ticketsFile);
if ($ticketsNow2[$id]['title'] === 'CLI Updated Title' && $ticketsNow2[$id]['status'] === 'in_progress') {
    echo "Update verification: OK\n";
} else {
    echo "Update verification: FAILED\n";
}

// DELETE
unset($ticketsNow2[$id]);
saveJson($ticketsFile, $ticketsNow2);

echo "Deleted ticket: $id\n";

// VERIFY DELETE
$after = loadJson($ticketsFile);
if (!isset($after[$id])) echo "Delete verification: OK\n"; else echo "Delete verification: FAILED\n";

// Restore original tickets.json (if originally different)
if ($origTickets !== $after) {
    echo "Restoring original tickets.json to its prior state\n";
    saveJson($ticketsFile, $origTickets);
} else {
    echo "tickets.json already matches original state\n";
}

echo "CLI CRUD test completed.\n";
