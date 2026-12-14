const form = document.querySelector('#chat-form');
const input = document.querySelector('#question');
const messages = document.querySelector('#messages');
const sendButton = form.querySelector('button');

function addMessage(text, speaker) {
    const message = document.createElement('p');
    message.className = `message ${speaker}`;
    message.textContent = `${speaker === 'user' ? 'You' : 'Ref'}: ${text}`;
    messages.appendChild(message);
    messages.scrollTop = messages.scrollHeight;
}

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const question = input.value.trim();
    if (!question || sendButton.disabled) {
        return;
    }

    addMessage(question, 'user');
    input.value = '';
    sendButton.disabled = true;

    try {
        // Send the question as form data so PHP can read it from $_POST.
        const response = await fetch('chat.php', {
            method: 'POST',
            body: new URLSearchParams({ question })
        });

        const data = await response.json();
        addMessage(data.answer, 'bot');
    } catch {
        input.value = question;
        addMessage('I couldn’t reach the chatbot. Please try again.', 'bot');
    } finally {
        sendButton.disabled = false;
        input.focus();
    }
});

const chatPanel = document.querySelector('#chat-panel');

window.addEventListener('load', () => {
    window.setTimeout(() => {
        chatPanel.hidden = false;
    }, 10500);
});