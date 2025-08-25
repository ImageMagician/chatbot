/*
 *  CHATBOT WIDGET TO USE ON A REMOTE WEBSITE
 */

(function () {
    // prevent re-running. especially if it's loaded on a page for embed mode
    if (window.LionChatboxLoaded) {
        if ( !( document.currentScript && document.currentScript.getAttribute( 'data-type' ) === 'embed' ) ) {
            return;
        }
    }
    window.LionChatboxLoaded = true;

    /**
     *  Load marked.js from jsdelivr.net
     *  marked.js turns markdown into html
     */
    const markedScript = document.createElement('script');
    markedScript.type = 'text/javascript';
    markedScript.src = 'https://cdn.jsdelivr.net/npm/marked/marked.min.js';
    markedScript.onload = initializeChat;
    document.body.appendChild(markedScript);

    function initializeChat() {
        // create the html content to be inserted
        const widgetShell = document.createElement('div');
        widgetShell.id = 'lion-chatbot';

        // Determine if this is an embed inside a stack or a button/fixed position
        let scriptType = 'fixed';
        let scriptLocation = document.body;

        const scripts = document.querySelectorAll('script[src*="chat.lionenergy.com/js/widget.js"]');
        for (let s of scripts ) {
            if ( s.getAttribute('data-type') === 'embed' ) {
                scriptType = 'embed';
                scriptLocation = s.parentNode;
                break;
            }
        }

        widgetShell.classList.add(scriptType);

        const widgetContainer = document.createElement('div');
        widgetContainer.id = 'lion-chatbot-container';
        widgetContainer.style.display = 'none';
        
        widgetContainer.innerHTML = `
            <div id="lion-chatbot-widget" class="yyz-display-none">
                <div id="chat-form">
                    <div id="chat-header">
                        <h4><strong>Lion AI</strong></h4>
                        <button id="chat-header-close" type="button" class="btn-close">&#10005;</button>
                    </div>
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
            </div>
            <button id="lion-chatbot-button" type="button">
                <span id="chatbot-button-text">
                    <img src="https://chat.lionenergy.com/img/lion-icon.svg" alt="Lion Energy">
                    Lion AI
                </span>
                <span id="chatbot-button-x">&#10005;</span>
            </button>
            <div id="lion-chatbot-intro_bubble">
                <button type="button" id="lion-chatbot-btn-close">Close</button>
                <div id="lion-chatbot-bubble-exterior">
                    <div id="lion-chatbot-bubble-interior">
                        <img src="https://chat.lionenergy.com/img/lion-icon.svg" alt="Lion Energy logo in a circle.">
                        <p>Have a question? Ask it here.</p>
                    </div>
                </div>
            </div>
        `;

        widgetShell.appendChild(widgetContainer);

        // determine location of chat. Embed should put it within the parent container. Fixed will append to the document body.
        scriptLocation.appendChild(widgetShell);


        // Load CSS
        const style = document.createElement('link');
        style.href = 'https://chat.lionenergy.com/css/widget.css?v=2025.08.22r2';
        style.rel = 'stylesheet';

        // Load style in the head
        document.head.appendChild(style);

        style.onload = function() {
            widgetContainer.style.display = '';
            if ( scriptType === 'embed' ) {
                document.getElementById( 'lion-chatbot-widget' ).classList.remove( 'yyz-display-none' );
            }

            // Show the teaser bubble if they haven't seen it on this tab.
            setTimeout( function() {
               const chatStartUp = sessionStorage.getItem('lion-chat-startup');
               if (!chatStartUp) {
                   document.getElementById('lion-chatbot-intro_bubble').classList.add('show');
                   sessionStorage.setItem('lion-chat-startup', '1');
               }
            }, 2000);

            /**
             * Add event listener on teaser bubble close button
             */
            document.getElementById('lion-chatbot-btn-close').addEventListener('click', () => {
                document.getElementById('lion-chatbot-intro_bubble').classList.remove('show');
            });
        }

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
        else {
            responseDiv.innerHTML = '<div class="chat-section"><strong>Hello, and welcome to Lion AI!</strong> Ask any question you have about Lion Energy products.</div>';
        }

        // Click events: for the input field and the button
        chatInput.addEventListener('keydown', function(event) {
            if (event.key === "Enter") {
                remoteChatPull().then();
            }
        });

        chatSubmit.addEventListener('click', remoteChatPull);

        async function remoteChatPull() {
            let chatInputValue = document.getElementById('chat-input').value;

            // Add the question to the thread on screen.
            await appendMessageContainer('user', chatInputValue);

            /**
             * The initialPrompt is the product name added on the layout side.
             * If the user doesn't include it, or another product within the first question,
             * it will be added to the end of the question.
             */
            const initialPrompt = document.getElementById('initial-message');
            if (initialPrompt) {
                // Check if any product name appears within the text
                // If no product names were found, append (<product>) to the end of chatInputValue
                // to help with the prompt.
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

        document.getElementById('lion-chatbot-button').addEventListener('click', displayChatWindow);
        document.getElementById('lion-chatbot-bubble-exterior').addEventListener('click', displayChatWindow);
        document.getElementById('chat-header-close').addEventListener('click', displayChatWindow);

        let chatTransition = false;
        function displayChatWindow() {
            if ( chatTransition === true ) return;
            chatTransition = true;
            const chatbotWidget = document.getElementById('lion-chatbot-widget');
            if ( chatbotWidget.classList.contains('yyz-display-none') ) {
                chatbotWidget.classList.remove('yyz-display-none');
            }
            else {
                chatbotWidget.classList.add('yyz-hidden');
                setTimeout( function() {
                    chatbotWidget.classList.add('yyz-display-none');
                    chatbotWidget.classList.remove('yyz-hidden');
                }, 300);
            }
            document.getElementById('lion-chatbot').classList.toggle('clicked');
            document.getElementById('lion-chatbot-intro_bubble').classList.remove('show');
            setTimeout( function() {
                chatTransition = false;
            }, 300);
        }
    }

})();

document.addEventListener('DOMContentLoaded', function() {
    /**
     * When the user scrolls the mobile view, the top header with .header-sticky gets a new class .header-hidden.
     * When that happens, the bottom nav bar shows up.
     * This adjusts the position of the chat button to allow for the view of the bottom nav
     */
    const mobileTopNav = document.querySelector('.header-sticky');
    const productPopup = document.querySelector('.product-sticky-form__card');

    /**
     * When the shopping cart flyout is active, adjust the z-index of the chat
     */
    const cartDrawer = document.getElementById('CartDrawer');

    if ( mobileTopNav ) {
        const observer = new MutationObserver((mutationsList)=> {
            const lionChatbot = document.getElementById('lion-chatbot');
            const podiumChat = document.querySelector('.podium-iframe-container');
            for (const mutation of mutationsList) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                    if ( mobileTopNav.classList.contains( 'header-hidden') ) {
                        lionChatbot.classList.add( 'bottom-nav-buffer' );
                        podiumChat.classList.add('bottom-nav-buffer');
                    }
                    else {
                        lionChatbot.classList.remove( 'bottom-nav-buffer' );
                        podiumChat.classList.remove('bottom-nav-buffer');
                    }
                }
            }
        });

        observer.observe( mobileTopNav, {
            attributes: true,
            attributeFilter: ['class']
        });
    }


    // Check for product popup on product pages and adjust the height of lion chat button accordingly
    if ( productPopup ) {
        const styleObserver = new MutationObserver((mutationsList)=> {
            const lionChatbot = document.getElementById('lion-chatbot');
            for ( const mutation of mutationsList ) {
                if ( mutation.type === 'attributes' && mutation.attributeName === 'style' ) {
                    if ( productPopup.style.opacity === "1" ) {
                        lionChatbot.classList.add( 'productPopup' );
                    }
                    else {
                        lionChatbot.classList.remove( 'productPopup' );
                    }
                }
            }
        });

        styleObserver.observe( productPopup , {
            attributes: true,
            attributeFilter: ['style'],
        });
    }

    if ( cartDrawer ) {
        const cartObserver = new MutationObserver((mutationsList) => {
            const lionChatbot = document.getElementById('lion-chatbot');
            for ( const mutation of mutationsList ) {
                if ( mutation.type === 'attributes' && mutation.attributeName === 'active' ) {
                    if ( cartDrawer.hasAttribute('active') ) {
                        lionChatbot.classList.add( 'cartFlyoutAdjust' );
                    }
                    else {
                        lionChatbot.classList.remove( 'cartFlyoutAdjust' );
                    }
                }
            }
        });

        cartObserver.observe( cartDrawer, {
            attributes: true,
            attributeFilter: ['active'],
        });
    }
});
