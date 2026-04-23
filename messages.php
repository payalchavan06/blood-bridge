<?php
require_once 'config.php';
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] === 'admin') {
    $_SESSION['error'] = "You must be logged in as a donor or receiver to view messages.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$active_chat = isset($_GET['user_id']) ? (int)$_GET['user_id'] : null;

// Send new message
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message']) && $active_chat) {
    $msg_content = trim($_POST['message_content']);
    if (!empty($msg_content)) {
        $stmt = $conn->prepare("INSERT INTO notifications (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $active_chat, $msg_content);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: messages.php?user_id=" . $active_chat);
    exit();
}

// Mark messages as read if we have an active chat
if ($active_chat) {
    $stmt = $conn->prepare("UPDATE notifications SET status = 'read' WHERE sender_id = ? AND receiver_id = ?");
    $stmt->bind_param("ii", $active_chat, $user_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch list of conversations
$contacts = [];
$contact_stmt = $conn->prepare("
    SELECT DISTINCT u.id, u.name, u.role
    FROM users u
    JOIN notifications n ON u.id = n.sender_id OR u.id = n.receiver_id
    WHERE (n.sender_id = ? OR n.receiver_id = ?) AND u.id != ?
");
$contact_stmt->bind_param("iii", $user_id, $user_id, $user_id);
$contact_stmt->execute();
$contact_res = $contact_stmt->get_result();
while ($row = $contact_res->fetch_assoc()) {
    $contacts[] = $row;
}
$contact_stmt->close();

// Include the user we want to chat with if they aren't in our history yet (e.g. fresh redirect from search.php)
if ($active_chat) {
    $found = false;
    foreach ($contacts as $c) {
        if ($c['id'] == $active_chat) $found = true;
    }
    if (!$found) {
        $s = $conn->prepare("SELECT id, name, role FROM users WHERE id = ?");
        $s->bind_param("i", $active_chat);
        $s->execute();
        $r = $s->get_result();
        if ($r->num_rows > 0) {
            $contacts[] = $r->fetch_assoc();
        }
        $s->close();
    }
}

// Fetch active chat messages
$chat_messages = [];
$active_partner = null;
if ($active_chat) {
    // Get partner info
    $stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
    $stmt->bind_param("i", $active_chat);
    $stmt->execute();
    $rest = $stmt->get_result();
    if ($rest->num_rows > 0) {
        $active_partner = $rest->fetch_assoc()['name'];
        // Fetch messages
        $msg_stmt = $conn->prepare("
            SELECT sender_id, message, created_at 
            FROM notifications 
            WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
            ORDER BY created_at ASC
        ");
        $msg_stmt->bind_param("iiii", $user_id, $active_chat, $active_chat, $user_id);
        $msg_stmt->execute();
        $msg_res = $msg_stmt->get_result();
        while ($msg = $msg_res->fetch_assoc()) {
            $chat_messages[] = $msg;
        }
        $msg_stmt->close();
    }
    $stmt->close();
}

?>

<div class="hero-small" style="align-items: flex-start; justify-content: center; padding-top: 40px; padding-bottom: 40px; min-height: calc(100vh - 70px);">
    
    <div style="display: flex; width: 1000px; max-width: 95%; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; height: 75vh; border: 1px solid rgba(0,0,0,0.05);">
        
        <!-- Left Panel: Contact List -->
        <div style="width: 300px; background: #f8fafc; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column;">
            <div style="padding: 20px; background: white; border-bottom: 1px solid #e2e8f0; text-align: left;">
                <h3 style="color: #0f172a; font-size: 18px; margin: 0;">Your Inbox</h3>
            </div>
            <div style="flex-grow: 1; overflow-y: auto;">
                <?php if(empty($contacts)): ?>
                    <p style="padding: 20px; color: #64748b; font-size: 14px; text-align: center;">No active conversations.</p>
                <?php else: ?>
                    <?php foreach($contacts as $contact): ?>
                    <a href="messages.php?user_id=<?php echo $contact['id']; ?>" style="display: block; padding: 15px 20px; text-decoration: none; border-bottom: 1px solid #e2e8f0; <?php echo ($active_chat == $contact['id']) ? 'background: #eff6ff;' : 'background: transparent;'; ?> transition: background 0.2s;">
                        <span style="font-weight: 600; color: #1e293b; display: block; text-align: left;"><?php echo htmlspecialchars($contact['name']); ?></span>
                        <span style="font-size: 12px; color: #64748b; display: block; text-align: left;"><?php echo ucfirst($contact['role']); ?></span>
                    </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Right Panel: Chat Area -->
        <div style="flex-grow: 1; display: flex; flex-direction: column; background: white;">
            <?php if($active_chat && $active_partner): ?>
                <div style="padding: 20px; border-bottom: 1px solid #e2e8f0; background: #fff; text-align: left;">
                    <h3 style="color: #0f172a; margin: 0; font-size: 18px;">Chat with <?php echo htmlspecialchars($active_partner); ?></h3>
                </div>
                
                <div style="flex-grow: 1; padding: 20px; overflow-y: auto; background: #fafafa; display: flex; flex-direction: column; gap: 15px;">
                    <?php if(empty($chat_messages)): ?>
                        <p style="color: #64748b; text-align: center;">Send a message to start the conversation!</p>
                    <?php else: ?>
                        <?php foreach($chat_messages as $msg): 
                            $is_mine = ($msg['sender_id'] == $user_id);
                        ?>
                            <div style="display: flex; flex-direction: column; <?php echo $is_mine ? 'align-items: flex-end;' : 'align-items: flex-start;'; ?>">
                                <div style="max-width: 70%; padding: 10px 15px; border-radius: 12px; font-size: 14px; text-align: left; <?php echo $is_mine ? 'background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border-bottom-right-radius: 2px;' : 'background: #e2e8f0; color: #1e293b; border-bottom-left-radius: 2px;'; ?>">
                                    <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                                </div>
                                <span style="font-size: 11px; color: #94a3b8; margin-top: 4px;"><?php echo date("M d, h:i A", strtotime($msg['created_at'])); ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <div style="padding: 15px; border-top: 1px solid #e2e8f0; background: white;">
                    <form action="messages.php?user_id=<?php echo $active_chat; ?>" method="POST" style="display: flex; gap: 10px; margin: 0;">
                        <input type="hidden" name="send_message" value="1">
                        <input type="text" name="message_content" placeholder="Type your message..." required style="flex-grow: 1; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 20px; outline: none; margin: 0; font-size: 14px;">
                        <button type="submit" style="background: linear-gradient(135deg, #ef4444, #dc2626); border: none; color: white; padding: 0 20px; border-radius: 20px; cursor: pointer; font-weight: bold; width: auto; margin: 0; box-shadow: 0 4px 10px rgba(239,68,68,0.2);">Send</button>
                    </form>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: #94a3b8;">
                    <h2 style="font-size: 40px; margin-bottom: 10px; font-weight: normal;">💬</h2>
                    <p style="font-size: 16px;">Select a conversation to start messaging</p>
                </div>
            <?php endif; ?>
        </div>
        
    </div>

</div>

</body>
</html>
