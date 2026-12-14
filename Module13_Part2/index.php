<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ask the Ref</title>
    <link rel="stylesheet" href="style.css">
    <script src="chat.js" defer></script>
</head>
<body>
    <main class="landing">
         <h1>Soccer Rules</h1>
        <p>Ask the Ref will open shortly. You can ask about offside, fouls, and restarts.</p>
    </main>

    <section class="chat" id="chat-panel" aria-labelledby="chat-title" hidden>
        <header>
            <h2 id="chat-title">Ask the Ref</h2>
            <p>Soccer rules chatbot</p>
        </header>

        <section id="messages" role="log" aria-label="Chat conversation" tabindex="0">
            <p class="message bot">
                Welcome! Ask me about soccer rules. Try “What is offside?”
                or “When is a corner kick awarded?”
            </p>
        </section>

        <form id="chat-form">
            <label for="question">Your question</label>
            <div class="composer">
                <input id="question" name="question" type="text"
                       maxlength="250" autocomplete="off" required>
                <button type="submit">Send</button>
            </div>
        </form>
    </main>
</body>
</html>