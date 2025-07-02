/*
 *  CHATBOT WIDGET TO USE ON A REMOTE WEBSITE
 */

(function () {
   // prevent re-running
   if (window.LionChatboxLoaded) return;
   window.LionChatboxLoaded = true;

    // Load marked.js from jsdelivr.net
    // marked.js turns markdown into html
    const markedScript = document.createElement('script');
    markedScript.type = 'text/javascript';
    markedScript.src = 'https://cdn.jsdelivr.net/npm/marked/marked.min.js';
    markedScript.onload = initializeChat;
    document.body.appendChild(markedScript);

    function initializeChat() {
        const parentElement = document.getElementById('lion-chatbot');
        if (!parentElement) {
            console.error('Lion Chatbot parent container could not be found.');
            return
        }

        // Load CSS
        const style = document.createElement('style');
        style.innerHTML = `
        #lion-chatbot {
            height: 100%;
        }
        .chat-widget {
            background:white;
            height:100%;
            min-height:300px;
            max-height:500px;
            border: 1px solid #ccc;
            padding: 1em;
            border-radius: 8px;
            display:flex;
            flex-direction:column;
        }
        
        .chat-widget h1 { font-size:1.75rem; }
        .chat-widget h2 { font-size:1.5rem; }
        .chat-widget h3 { font-size:1.25rem }
        .chat-widget h4 { font-size:1rem; }
        .chat-widget h5 { font-size: 0.875rem; }
        
        #response-container {
            overflow-y:auto;
            margin-top: 1em;
            flex-grow:1;
            font-size:.8125rem;
        }
        
        .chat-question {
            background-color: #dde3e9;
            border-radius: 0.5rem;
            padding: 1.0rem;
        }
        
        #chat-input-group {
            border-radius:.4375rem;
            border:1px solid #rgba(0,0,0,.2);
            display:flex;
        }
        
        #chat-input-group:focus-within {
            box-shadow:0 0 8px 3px rgba(50,100,150,.5);
        }
        
        #chat-input {
            font-size:.9375rem;
            flex-grow:1;
        }
        
        #chat-input:focus-visible {
            outline:none;
        }
        
        #chat-response table {
            margin-bottom:1rem;
            width: 100%;
        }
        
        #chat-response table th {
            background:#eee;
            border-bottom:1px solid rgba(0,0,0,.2);
        }
        
        #chat-response table tr:nth-child(2n) td {
            background: #f0f0f0;
        }
        
        #chat-response table th, #chat-response table td {
            padding: .375em;
        }
        
        .yyz-display-none {
            display:none;
        }
    `;

        // Load style in the head
        document.head.appendChild(style);

        // create the html content to be inserted
        const widgetContainer = document.createElement('div');

        widgetContainer.id = 'chatgpt-widget';
        widgetContainer.className = 'chat-widget';
        widgetContainer.innerHTML = `
          <div id="chat-form">
            <h4><strong>Lion Energy AI Chat</strong></h4>
            <div id="chat-input-group">
                <label for="chat-input" aria-labelledby="Ask me about Lion Energy Products" class="yyz-display-none">Ask me about Lion Energy products:</label>
                <input type="text" class="border-0 flex-grow-1 rounded-3 p-2" id="chat-input" placeholder="Ask me about our products…" />
                <button id="chat-submit" class="btn btn-small le-btn le-btn-standard">Ask</button>
            </div>
          </div>
          <div id="response-container">
                <div id="chat-response"></div>
                <div id="thinkingDiv"></div>
          </div>
        `;

        parentElement.appendChild(widgetContainer);

        const responseDiv = document.getElementById('chat-response');  // Container for all responses
        const thinkingDiv = document.getElementById('thinkingDiv');  // Container for "Thinking..."
        const chatInput   = document.getElementById('chat-input');  // Input field
        const chatSubmit  = document.getElementById('chat-submit'); // Submit button

        let chatHistory       = [];  // container for all chat history to give the AI context for continuing questions

        // Click events: for the input field and the button
        chatInput.addEventListener('keydown', function(event) {
            if (event.key === "Enter") {
                remoteChatPull();
            }
        });

        chatSubmit.addEventListener('click', remoteChatPull);

        async function remoteChatPull() {
            const chatInputValue = document.getElementById('chat-input').value;
            let replyHTML;  // The reply variable from the AI

            chatHistory.push(
                { role: 'user', content: chatInputValue }
            );

            await appendMessageContainer('user', chatInputValue);

            thinkingDiv.textContent = 'Thinking...';
            chatInput.value = '';
            scrollToBottom();

            try {
                const res = await fetch('https://chat.lionenergy.com/api/remote', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ messages: chatHistory })
                });

                if (!res.ok) {
                    const errText = await res.text();
                    throw new Error(`Error: ${res.status} - ${errText}`);
                }

                const data = await res.json();

                let reply = '[no response]';
                if (data.choices?.[0]?.message?.content) {
                    reply = data.choices[0].message.content;
                    chatHistory.push ( { role: "assistant", content:reply } );
                }

                replyHtml = marked.parse(reply);
            }
            catch (err) {
                console.error(err);
                replyHTML = 'Sorry, something went wrong: ' + err.stack;
            }

            thinkingDiv.textContent = '';
            await appendMessageContainer('assistant', replyHtml);
        }

        async function appendMessageContainer(sender, message) {
            const messageContainer = document.createElement('div');
            messageContainer.classList.add('mb-3');
            if (sender === "user" ) {
                messageContainer.classList.add('chat-question');
            }
            messageContainer.innerHTML = message;
            responseDiv.appendChild(messageContainer);

        }

        function scrollToBottom() {
            const responseContainer = document.getElementById('response-container');
            responseContainer.scrollTop = responseContainer.scrollHeight;
        }
    }
})();