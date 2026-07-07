<?php
header('Content-Type: application/json');

$file = 'bookings.json';

if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

$method = $_SERVER['REQUEST_METHOD'];

// Safely read and decode
$rawFile = file_get_contents($file);
$data = json_decode($rawFile, true);
if (!is_array($data)) $data = [];

if ($method === 'GET') {
    echo json_encode($data);
    exit;
}

if ($method === 'POST') {
    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput, true);
    
    if (!is_array($input)) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON payload']);
        exit;
    }
    
    if (isset($input['action']) && $input['action'] === 'book') {
        $newBooking = [
            'id' => uniqid(),
            'user' => isset($input['user']) ? $input['user'] : 'Unknown',
            'phone' => isset($input['phone']) ? $input['phone'] : '-',
            'service' => isset($input['service']) ? $input['service'] : 'Basic',
            'date' => isset($input['date']) ? $input['date'] : date('Y-m-d'), 
            'time' => isset($input['time']) ? $input['time'] : '00:00',
            'status' => isset($input['status']) ? $input['status'] : 'Pending', 
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Add walk-in / admin-specified fields if they exist
        if (isset($input['therapist'])) $newBooking['therapist'] = $input['therapist'];
        if (isset($input['end_time'])) $newBooking['end_time'] = $input['end_time'];
        if (isset($input['price'])) $newBooking['price'] = $input['price'];

        array_push($data, $newBooking);
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
        echo json_encode(['success' => true, 'booking' => $newBooking]);
        exit;
    }
    
    if (isset($input['action']) && $input['action'] === 'update_status') {
        foreach ($data as &$b) {
            if ($b['id'] === $input['id']) {
                $b['status'] = $input['status'];
                break;
            }
        }
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
        echo json_encode(['success' => true]);
        exit;
    }

    if (isset($input['action']) && $input['action'] === 'update_details') {
        foreach ($data as &$b) {
            if ($b['id'] === $input['id']) {
                if (isset($input['service'])) $b['service'] = $input['service'];
                if (isset($input['therapist'])) $b['therapist'] = $input['therapist'];
                if (isset($input['end_time'])) $b['end_time'] = $input['end_time'];
                if (isset($input['price'])) $b['price'] = $input['price'];
                break;
            }
        }
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
        echo json_encode(['success' => true]);
        exit;
    }

    if (isset($input['action']) && $input['action'] === 'register') {
        $usersFile = 'users.json';
        if (!file_exists($usersFile)) file_put_contents($usersFile, json_encode([]));
        
        $usersData = json_decode(file_get_contents($usersFile), true);
        if(!is_array($usersData)) $usersData = [];
        
        // check if exists
        $exists = false;
        foreach($usersData as $u) {
            if($u['email'] === $input['email']) { $exists = true; break; }
        }
        
        if(!$exists) {
            $newUser = [
                'id' => uniqid(),
                'name' => isset($input['name']) ? $input['name'] : 'Unknown',
                'email' => isset($input['email']) ? $input['email'] : '-',
                'created_at' => date('Y-m-d H:i:s')
            ];
            array_push($usersData, $newUser);
            file_put_contents($usersFile, json_encode($usersData, JSON_PRETTY_PRINT));
        }
        echo json_encode(['success' => true]);
        exit;
    }

    if (isset($input['action']) && $input['action'] === 'get_users') {
        $usersFile = 'users.json';
        if (!file_exists($usersFile)) file_put_contents($usersFile, json_encode([]));
        
        $usersData = json_decode(file_get_contents($usersFile), true);
        if(!is_array($usersData)) $usersData = [];
        
        echo json_encode(['success' => true, 'users' => $usersData]);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Action not found']);
    exit;
}
?>
