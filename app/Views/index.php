<header id="header" class="hide">
    <div class="flex align-items-center gap-4" style="line-height:1; position:fixed; top:0; left:0; right:0; justify-content: center; padding:0.5rem">
        <img src="/img/lion-chatgpt.svg" alt="Lion Energy icon" height="32" style="border-radius:100px;">
        <div>
            <strong>Lion Energy Chat Assistant</strong><br />
            <div style="font-size:0.625rem; line-height:2em; text-align:center; opacity:.5">Customer support: (385) 375-8191</div>
        </div>
    </div>

</header>
<div id="intro">
    <img src="/img/lion-chatgpt.svg" alt="Lion Energy icon" height="60" style="border-radius:100px;">
    <h1 style="margin-top:0">Lion Energy Chat Assistant</h1>
    <p>Welcome! Please ask us any question you have about Lion Energy products and services.</p>
    <p style="font-size:.75rem; line-height:1.5">Please remember that AI-assisted chats can occasionally be incorrect, although we do our best to provide you with accurate information. Please verify any information provided here with a Lion Energy associate.</p>
</div>
<div id="chat-container" class="chat-container hide">
    <div class="chat-messages" id="chatMessages"></div>
    <div id="researching">Researching...</div>
</div>
<div id="input_container">
    <div class="input-area">
        <button id="scrollBtn" class="hidden">&#11167;</button>
        <span id="backBtnContainer"></span>
        <label for="userInput" class="hide"></label>
        <input type="text" id="userInput" placeholder="Type your message...">
        <button id="sendButton"></button>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<script src="/js/chatgpt.js?v=20250425"></script>
<script>
    function returnToPreviousTab() {
        if (window.opener) {
            window.opener.focus();
            window.close();
        }
        else {
            alert('cannot return');
        }
    }

    if (window.opener) {
        const backBtn = document.createElement('button');
        backBtn.setAttribute('onclick', 'returnToPreviousTab()');
        backBtn.setAttribute('title', 'Return to previous tab');
        backBtn.setAttribute('id', 'backButton');
        document.getElementById('backBtnContainer').appendChild(backBtn);
    }
</script>