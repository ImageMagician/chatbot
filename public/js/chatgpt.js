const parentChat = document.getElementById('chat-container');
const chatMessages = document.getElementById('chatMessages');
const userInput = document.getElementById('userInput');
const sendButton = document.getElementById('sendButton');
const scrollButton = document.getElementById('scrollBtn');

// Used in sendMessageToChatGPT
let chatHistory = [];

document.addEventListener('DOMContentLoaded', function() {
    // Focus on input
    userInput.focus();
});

function chatShowHide() {
    const intro = document.getElementById('intro');
    if (intro !== null) {
        intro.remove();
    }
    document.getElementById('header').classList.remove('hide');
    document.getElementById('chat-container').classList.remove('hide');
}

// MutationObserver to detect dynamic changes in chatMessages.
// Show the "down" button when chatMessages height exceeds parent
const observer = new MutationObserver(()=> {
    checkOverflow();
    checkScrollPosition();
});
observer.observe(chatMessages, { childList: true, subtree: true, characterData: true });

// Check for scrolling to the bottom of parent container
parentChat.addEventListener('scroll', checkScrollPosition);

// Push question to chatGPT
sendButton.addEventListener('click', runSearch);
document.addEventListener('keydown', ()=>{
    if (event.key === 'Enter') {
        runSearch();
    }
});

function appendMessage(sender, message) {
    const messageContainer = document.createElement("div");
    const messageElement = document.createElement('div');

    messageContainer.classList.add('mb-3');

    if (sender === 'You') {
        messageContainer.classList.add('text-end');
        messageElement.classList.add('user-message');
        messageElement.innerHTML = `${message}`;
    }
    else {
        // create flex container
        messageElement.classList.add('assistant-message', 'flex', 'flex-1', 'gap-4');

        const iconContainer = document.createElement("div");
        iconContainer.classList.add('flex-shrink-0');

        const textContainer = document.createElement("div");
        textContainer.classList.add('flex-shrink-1');

        iconContainer.innerHTML = '<img src="/img/lion-chatgpt.svg" alt="Lion Energy icon of a lion\'s head" width="36" height="36" style="border-radius: 100px; border:1px solid rgba(0,0,0,.2)">';
        messageElement.appendChild(iconContainer);
        messageElement.appendChild(textContainer);


        // Convert message from string to HTML object with child nodes
        const parsedHtml = parseHTMLString(message);
        const nodes = Array.from(parsedHtml.childNodes);

        // Display contents one word at a time
        processNode(0, nodes, textContainer);
    }

    messageContainer.append(messageElement);
    chatMessages.appendChild(messageContainer);

    document.querySelector('.chat-container').scrollTop = chatMessages.scrollHeight;
}

async function runSearch () {
    chatShowHide();
    const fillMessage = document.getElementById('researching');
    const message = userInput.value.trim();

    fillMessage.classList.add('show')

    if (message) {
        appendMessage('You', message);
        userInput.value = '';

        try {
            const response = await sendMessageToChatGPT(message);
            const formattedText = await markdownToHTML(response);

            fillMessage.classList.remove('show');
            appendMessage('ChatGPT', formattedText);
        } catch (error) {
            console.error('Error communicating with ChatGPT:', error);
            appendMessage('ChatGPT', `Oops! Something went wrong: ${error.message}` );
        }
    }
}

async function sendMessageToChatGPT(message) {
    chatHistory.push({ role: "user", content: message }); // Save user message

    try {
        const response = await fetch('/api/proxy', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ messages: chatHistory })
        });

        const data = await response.json();

        if (!response.ok) {
            const errorMsg = data.error?.message || data.error || 'API request failed';
            throw new Error(errorMsg);
        }

        // Successful response handling
        if (data.choices && data.choices[0]?.message?.content) {
            const reply = data.choices[0].message.content;
            chatHistory.push({ role: "assistant", content: reply }); // Save AI response
            return reply;
        } else if (data.error) {
            // Handle OpenAI API errors
            throw new Error(data.error.message || "API returned an error.");
        }
        else {
            throw new Error('Unexpected response format from API');
        }
    }
    catch(error) {
        console.error('sendMessageToChatGPT error: ', error.stack);
        return "Sorry, I encountered an error processing your request. Please try again later.";
    }
}

async function markdownToHTML(markdown) {

    markdown = markdown.trim().replace(/\r\n/g, "\n");

    // Convert headings
    markdown = markdown
        .replace(/^###### (.+)$/gm, "<h6>$1</h6>")
        .replace(/^##### (.+)$/gm, "<h5>$1</h5>")
        .replace(/^#### (.+)$/gm, "<h4>$1</h4>")
        .replace(/^### (.+)$/gm, "<h3>$1</h3>")
        .replace(/^## (.+)$/gm, "<h2>$1</h2>")
        .replace(/^# (.+)$/gm, "<h1>$1</h1>");

    // Convert tables
    markdown = markdown
        .replace(/\|(.+?)\|/g, "<td>$1</td>")
        .replace(/^<td>(.+)<\/td>$/g, "<tr><td>$1</td></tr>");

    // Convert bold and italic
    markdown = markdown
        .replace(/\*\*(.*?)\*\*/g, "<strong>$1</strong>") //bold
        .replace(/\*(.*?)\*/g, "<em>$1</em>") // italics
        .replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/g, '<a href="$2" target="_blank" rel="noopener noreferrer">$1</a>'); // Links


    const lines = markdown.split("\n");
    let html = "";
    const listStack = []; // Tracks open lists
    let liOpen = false;   // Tracks if a <li> is currently open

    lines.forEach(line => {
        const trimmedLine = line.trim();
        const unorderedMatch = line.match(/^(\s*)- (.+)$/);
        const indentLevel = unorderedMatch ? unorderedMatch[1].length / 2 : 0;

        if (unorderedMatch) {
            const content = unorderedMatch[2];

            // Close previous <li> if one is open
            if (liOpen) {
                html += "</li>";
                liOpen = false;
            }

            // Open new lists if indent increases
            while (listStack.length < indentLevel + 1) {
                html += "<ul>";
                listStack.push("ul");
            }

            // Close lists if indent decreases
            while (listStack.length > indentLevel + 1) {
                if (liOpen) {
                    html += "</li>";
                    liOpen = false;
                }
                html += `</${listStack.pop()}>`;
            }

            html += `<li>${content}`;
            liOpen = true; // Mark <li> as open
        } else if (trimmedLine === "") {
            // Close open <li> when encountering an empty line
            if (liOpen) {
                html += "</li>";
                liOpen = false;
            }
            // Do nothing for completely empty lines
        } else {
            // Regular text (e.g., paragraphs), skip empty lines
            if (liOpen) {
                html += "</li>";
                liOpen = false;
            }
            while (listStack.length > 0) {
                html += `</${listStack.pop()}>`;
            }
            if (trimmedLine) { // Only add a paragraph if the line isn't empty
                html += `<p>${trimmedLine}</p>`;
            }
        }
    });

    // Close any remaining open <li> and lists
    if (liOpen) {
        html += "</li>";
    }
    while (listStack.length > 0) {
        html += `</${listStack.pop()}>`;
    }

    return html;
}

// displayNode, processNode, and parseHTMLString work to display each node, one at a time,
// and display each word within the nodes, one at a time.
function displayNode(node, parent, callback) {
    if (node.nodeType === Node.ELEMENT_NODE) {
        const newElement = document.createElement(node.nodeName);

        // Preserve attributes (e.g., href for <a> tags)
        for (let attr of node.attributes) {
            newElement.setAttribute(attr.name, attr.value);
        }

        parent.appendChild(newElement);

        const children = Array.from(node.childNodes);
        function processChild(index) {
            if (index < children.length) {
                displayNode(children[index], newElement, () => processChild(index + 1));
            } else if (callback) {
                callback();
            }
        }
        processChild(0);

    } else if (node.nodeType === Node.TEXT_NODE) {
        const words = node.textContent.trim().split(/\s+/).filter(Boolean);
        let index = 0;

        function addWord() {
            if (index < words.length) {
                let spacer = '';

                // Check if the word is a punctuation mark
                // If it is not, add a space before the word
                const wordCheck = (word) => /^[\w&\/(@\-+]+/.test(word);
                if (wordCheck(words[index])) {
                    spacer = ' ';
                }
                parent.appendChild(document.createTextNode(spacer + words[index]));
                index++;
                setTimeout(addWord, 50);
            } else if (callback) {
                callback();
            }
        }
        addWord();
    } else if (callback) {
        callback();
    }
}

function processNode(index, nodes, parent) {
    if (index < nodes.length) {
        displayNode(nodes[index], parent, () => processNode(index + 1, nodes, parent));
    }
}

function parseHTMLString(htmlString) {
    const parser = new DOMParser();
    return parser.parseFromString(htmlString, 'text/html').body;
}

// Check overflow to show the scroll button
function checkOverflow()  {
    if (chatMessages.scrollHeight > parentChat.clientHeight) {
        scrollButton.classList.remove('hidden');
    }
    else {
        scrollButton.classList.add('hidden');
    }
}

function checkScrollPosition() {
    const scrollCheck = parentChat.scrollTop + parentChat.clientHeight;
    if ( scrollCheck >= chatMessages.scrollHeight) {
        scrollButton.classList.add('hidden');
    }
    else {
        scrollButton.classList.remove('hidden');
    }
}

// Scroll when clicking the button
document.getElementById('scrollBtn').addEventListener('click', () => {
    const scrollThis = document.getElementById("chatMessages");
    scrollThis.scrollIntoView(false);
    checkScrollPosition();
});