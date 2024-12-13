document.addEventListener("DOMContentLoaded", function() {
    const chatBox = document.getElementById('chat-box');
    const chatForm = document.getElementById('chat-form');
    const senderId = document.getElementById('sender_id').value;
    const recipientId = document.getElementById('recipient_id').value;
    const messageInput = document.getElementById('message');

    // Function to fetch chat messages
    function fetchMessages() {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', `../core/fetch_messages.php?sender_id=${senderId}&recipient_id=${recipientId}`, true);
        xhr.onload = function() {
            if (this.status === 200) {
                const messages = JSON.parse(this.responseText);
                chatBox.innerHTML = ''; // Clear previous messages

                messages.forEach(msg => {
                    let messageElement = document.createElement('div');
                    messageElement.classList.add('chat-message');
                    messageElement.innerHTML = `<strong>User ${msg.sender_id}:</strong> ${msg.message} <small>${msg.timestamp}</small>`;
                    chatBox.appendChild(messageElement);
                });

                chatBox.scrollTop = chatBox.scrollHeight; // Scroll to the bottom
            }
        };
        xhr.send();
    }

    // Fetch messages every 2 seconds
    setInterval(fetchMessages, 2000);

    // Handle sending a message
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const message = messageInput.value;

        if (message.trim() !== '') {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '../core/send_message.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (this.status === 200) {
                    messageInput.value = ''; // Clear the input
                    fetchMessages(); // Refresh messages
                }
            };

            xhr.send(`sender_id=${senderId}&recipient_id=${recipientId}&message=${encodeURIComponent(message)}`);
        }
    });
});
