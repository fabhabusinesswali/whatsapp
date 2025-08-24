<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>WhatsApp Clone - Chat</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            height: 100vh;
            background: #f0f2f5;
        }
        .container {
            display: flex;
            height: 100vh;
        }
        .sidebar {
            width: 30%;
            background: white;
            border-right: 1px solid #ddd;
        }
        .chat-area {
            width: 70%;
            display: flex;
            flex-direction: column;
        }
        .header {
            background: #128C7E;
            color: white;
            padding: 10px;
            display: flex;
            align-items: center;
        }
        .search-box {
            padding: 10px;
            background: #f6f6f6;
        }
        .search-box input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 20px;
        }
        .chat-list {
            overflow-y: auto;
        }
        .chat-item {
            padding: 10px;
            border-bottom: 1px solid #f6f6f6;
            cursor: pointer;
        }
        .chat-item:hover {
            background: #f5f5f5;
        }
        .chat-messages {
            flex-grow: 1;
            background: #e5ddd5;
            padding: 20px;
            overflow-y: auto;
        }
        .message {
            max-width: 60%;
            padding: 8px 12px;
            margin: 5px;
            border-radius: 7.5px;
            position: relative;
        }
        .received {
            background: white;
            float: left;
        }
        .sent {
            background: #dcf8c6;
            float: right;
        }
        .message-input {
            padding: 10px;
            background: #f0f0f0;
            display: flex;
        }
        .message-input input {
            flex-grow: 1;
            padding: 10px;
            border: none;
            border-radius: 20px;
            margin-right: 10px;
        }
        .message-input button {
            padding: 10px 20px;
            background: #128C7E;
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <div class="header">
                <h3>WhatsApp Clone</h3>
                <span><?php echo $_SESSION['unique_number']; ?></span>
            </div>
            <div class="search-box">
                <input type="text" placeholder="Search or start new chat" id="search-input">
            </div>
            <div class="chat-list" id="chat-list">
                <!-- Chat list will be loaded here -->
            </div>
        </div>
        <div class="chat-area">
            <div class="header" id="chat-header">
                Select a chat to start messaging
            </div>
            <div class="chat-messages" id="chat-messages">
                <!-- Messages will be loaded here -->
            </div>
            <div class="message-input">
                <input type="text" placeholder="Type a message" id="message-input">
                <button onclick="sendMessage()">Send</button>
            </div>
        </div>
    </div>

    <script>
        let currentChat = null;
        
        // Load chat list
        function loadChats() {
            fetch('get_chats.php')
                .then(response => response.json())
                .then(data => {
                    const chatList = document.getElementById('chat-list');
                    chatList.innerHTML = '';
                    data.forEach(chat => {
                        const div = document.createElement('div');
                        div.className = 'chat-item';
                        div.onclick = () => openChat(chat.id);
                        div.innerHTML = `
                            <strong>${chat.name}</strong><br>
                            <small>${chat.unique_number}</small>
                        `;
                        chatList.appendChild(div);
                    });
                });
        }

        // Open chat
        function openChat(userId) {
            currentChat = userId;
            loadMessages();
        }

        // Load messages
        function loadMessages() {
            if (!currentChat) return;
            
            fetch(`get_messages.php?user_id=${currentChat}`)
                .then(response => response.json())
                .then(data => {
                    const messagesDiv = document.getElementById('chat-messages');
                    messagesDiv.innerHTML = '';
                    data.forEach(message => {
                        const div = document.createElement('div');
                        div.className = `message ${message.sender_id == <?php echo $user_id; ?> ? 'sent' : 'received'}`;
                        div.textContent = message.message;
                        messagesDiv.appendChild(div);
                    });
                    messagesDiv.scrollTop = messagesDiv.scrollHeight;
                });
        }

        // Send message
        function sendMessage() {
            if (!currentChat) return;
            
            const input = document.getElementById('message-input');
            const message = input.value.trim();
            
            if (message) {
                fetch('send_message.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `receiver_id=${currentChat}&message=${encodeURIComponent(message)}`
                })
                .then(() => {
                    input.value = '';
                    loadMessages();
                });
            }
        }

        // Initial load
        loadChats();
        
        // Refresh chats every 5 seconds
        setInterval(loadChats, 5000);
        
        // Refresh messages every 2 seconds
        setInterval(() => {
            if (currentChat) loadMessages();
        }, 2000);
    </script>
</body>
</html> 
