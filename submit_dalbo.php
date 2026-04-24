<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $magaca = $_POST['magaca'] ?? '';
    $taleefanka = $_POST['taleefanka'] ?? '';
    $qaybta = $_POST['qaybta'] ?? '';
    $faafinta = $_POST['faafinta'] ?? '';

    if (empty($magaca) || empty($taleefanka) || empty($qaybta)) {
        echo json_encode(['success' => false, 'message' => 'Xog buuxda fadlan soo geli']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO codsiyada (magaca_macmiil, taleefanka_macmiil, qaybta, faafinta) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $magaca, $taleefanka, $qaybta, $faafinta);
    
    if ($stmt->execute()) {
        $codsi_id = $conn->insert_id;
        
        $farsamo_stmt = $conn->prepare("SELECT id, magaca, taleefanka FROM farsamo_yaqaannada WHERE xirfadda = ? ORDER BY shaqo_feejignimo DESC LIMIT 1");
        $farsamo_stmt->bind_param("s", $qaybta);
        $farsamo_stmt->execute();
        $farsamo_result = $farsamo_stmt->get_result();
        
        if ($farsamo_result->num_rows > 0) {
            $farsamo = $farsamo_result->fetch_assoc();
            
            $sms_message = "Farsamo-Kaab: Codsi dalbis ah. Macaamilka " . $magaca . " wuxuu rabaan xirfadda " . $qaybta . ". Taleefankiisa: " . $taleefanka;
            
            $sms_stmt = $conn->prepare("INSERT INTO messages (codsi_id, farsamo_id, message_text) VALUES (?, ?, ?)");
            $sms_stmt->bind_param("iss", $codsi_id, $farsamo['id'], $sms_message);
            $sms_stmt->execute();
            
            sendSMS($farsamo['taleefanka'], $sms_message);
            
            echo json_encode(['success' => true, 'message' => 'Codsigadu waa loo diray farsamo-yaqaanka!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Ma laha farsamo-yaqaan ee la heli karo']);
        }
        
        $farsamo_stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Khamaad ayaa dhacay']);
    }
    
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Waydii cusub']);
}

$conn->close();

function sendSMS($phone, $message) {
    $api_key = "YOUR_SMS_GATEWAY_API_KEY";
    $api_url = "https://sms-gateway.example.com/api/send";
    
    $post_data = [
        'api_key' => $api_key,
        'phone' => $phone,
        'message' => $message
    ];
    
    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    
    return $response;
}
?>