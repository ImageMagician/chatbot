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
        :root {
            --lion-orange: #ffcf51;
            --lion-question-bg: #dde3e9;
            --lion-answer-bg: #f0f0f0;
        }
        
        #lion-chatbot {
            height: 100%;
        }
        
        #lion-chatgpt-widget {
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
        
        #lion-chatgpt-widget h1 { font-size:1.75rem; }
        #lion-chatgpt-widget h2 { font-size:1.5rem; }
        #lion-chatgpt-widget h3 { font-size:1.25rem }
        #lion-chatgpt-widget h4 { font-size:1rem; }
        #lion-chatgpt-widget h5 { font-size: 0.875rem; }
        
        #lion-chatgpt-widget h1,
        #lion-chatgpt-widget h2,
        #lion-chatgpt-widget h3,
        #lion-chatgpt-widget h4,
        #lion-chatgpt-widget h5,
        #lion-chatgpt-widget h6 { 
            margin-top: 1rem; 
        }
        
        #lion-chatgpt-widget #chat-form > h4:first-child {
            margin: -1rem -1rem 1rem -1rem;
            background: var(--lion-orange);
            padding: .75rem;
            border-radius: .4375rem .4375rem 0 0;
        }
        
        #lion-chatgpt-widget hr {
            margin:1rem 0 !important;
        }
        
        #lion-chatgpt-widget p {
            margin-top:0 !important;
        }
        
        #lion-chatgpt-widget #response-container {
            overflow-y:auto;
            margin-top: 1em;
            flex-grow:1;
            font-size:.8125rem;
        }
        
        #lion-chatgpt-widget .chat-section {
            background-color: var(--lion-answer-bg);
            border-radius: 0.75rem 0.75rem 0.75rem 0;
            padding: 1.0rem;
            max-width:90%;
            margin:0 auto 1rem 0;
        }
        
        #lion-chatgpt-widget .chat-section.chat-question {
            background-color: var(--lion-question-bg);
            border-radius: 0.75rem 0.75rem 0 0.75rem;
            margin-left: auto;
            margin-right:0;
        }
        
        #lion-chatgpt-widget #chat-input-group {
            border-radius:.4375rem;
            border:1px solid rgba(0,0,0,.2);
            display:flex;
        }
        
        #lion-chatgpt-widget #chat-input-group:focus-within {
            box-shadow:0 0 8px 3px rgba(50,100,150,.5);
        }
        
        #lion-chatgpt-widget #chat-input {
            font-size:.9375rem;
            flex-grow:1;
            padding: 0.5rem;
            border-radius: 0.4125rem;
            border: none;
        }
        
        #lion-chatgpt-widget #chat-submit {
            background-color: var(--lion-orange);
            color:black;
            text-transform:uppercase;
            border:0;
            border-radius: 0 0.375rem 0.375rem inherit;
            padding: .25rem 1.25rem;
            font-size: .8125rem;
            font-weight: 700;
        }
        
        #lion-chatgpt-widget #chat-input:focus-visible {
            outline:none;
        }
        
        #lion-chatgpt-widget #chat-response table {
            margin-bottom:1rem;
            width: 100%;
            border-radius: 0.5rem;
        }
        
        #lion-chatgpt-widget #chat-response table th {
            background:#eee;
            border-bottom:1px solid rgba(0,0,0,.2);
            font-weight: 700;
        }
        
        #lion-chatgpt-widget #chat-response table tr:nth-child(2n) td {
            background: #f0f0f0;
        }
        
        #lion-chatgpt-widget #chat-response table th, #chat-response table td {
            font-size: 0.9125em;
            padding: .375em;
        }
        
        #thinkingDiv {
            margin-bottom:0.5rem;
        }
        
        .yyz-display-none {
            display:none;
        }
    `;

        // Load style in the head
        document.head.appendChild(style);

        // create the html content to be inserted
        const widgetContainer = document.createElement('div');

        widgetContainer.id = 'lion-chatgpt-widget';
        widgetContainer.innerHTML = `
            <div id="chat-form">
                <h4><strong>Lion AI</strong></h4>
                <div id="chat-input-group">
                    <label for="chat-input" aria-labelledby="Ask me about Lion Energy Products" class="yyz-display-none">Ask me about Lion Energy products:</label>
                    <input type="text" id="chat-input" placeholder="Ask me about our products…" />
                    <button id="chat-submit">Ask</button>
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

        const initialPrompt = document.getElementById('initial-message');
        let initialProduct;

        if (initialPrompt) {
            initialProduct = initialPrompt.textContent;
            responseDiv.innerHTML = '<div class="chat-section">Hello, and welcome to Lion AI! What would you like to know about the <strong>' + initialProduct + '</strong> or any other Lion Energy product?</div>';
        }

        // Click events: for the input field and the button
        chatInput.addEventListener('keydown', function(event) {
            if (event.key === "Enter") {
                remoteChatPull();
            }
        });

        chatSubmit.addEventListener('click', remoteChatPull);

        async function remoteChatPull() {
            let chatInputValue = document.getElementById('chat-input').value;

            /**
             * The initialPrompt is the product name added on the layout side.
             * If the user doesn't include it, or another product within the first question,
             * it will be added to the end of the question.
             */
            const initialPrompt = document.getElementById('initial-message');
            if (initialPrompt) {
                // Check if any product name appears within the text
                // Pull all products from API.
                const products = fetch('https://chat.lionenergy.com/api/products', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => console.log(data))
                .catch(err => console.error(err));

                console.log(products);

                // if (!chatInputValue.toLowerCase().includes(products)) {}

                // If no product names were found
                if (!chatInputValue.toLowerCase().includes(initialPrompt.textContent.toLowerCase())) {
                    chatInputValue += " (" + initialPrompt.textContent + ")";
                }

                // initialPrompt is removed after the first question to prevent it from being added in future questions.
                initialPrompt.remove();
            }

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
            messageContainer.classList.add('chat-section');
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