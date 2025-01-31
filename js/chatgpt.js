const chatMessages = document.getElementById('chatMessages');
const userInput = document.getElementById('userInput');
const sendButton = document.getElementById('sendButton');

window.onload = () => {
    userInput.focus();
}

sendButton.addEventListener('click', runSearch);
document.addEventListener('keydown', ()=>{
    if (event.key === 'Enter') {
        runSearch();
    }
});

function convertHeaders(markdown) {
    // Convert headers (e.g., # Header, ## Subheader)
    markdown = markdown.replace(/^(#{1,6})\s*(.+)$/gm, (match, hashes, content) => {
        const level = hashes.length;
        return `<h${level}>${content.trim()}</h${level}>`;
    });
    return markdown;
}

function convertBold(markdown) {
    // Convert bold (**text** or __text__)
    markdown = markdown.replace(/(\*\*|__)(.*?)\1/g, '<strong>$2</strong>');
    return markdown;
}

function convertItalics(markdown) {
    // Convert italic (*text* or _text_)
    markdown = markdown.replace(/(\*_)(.*?)\1/g, '<em>$2</em>');
    return markdown;
}

function convertLinks(markdown) {
    // Convert links [text](url)
    markdown = markdown.replace(/\[([^\]]+)]\((https?:\/\/[^)]+)\)/g, '<a href="$2">$1</a>');
    return markdown;
}

function convertOrderedLists(markdown) {
    // Convert ordered lists
    // Handle nested unordered lists
    markdown = markdown.replace(
        /^(1.)\s+(.*)$/gm,
        (match, spaces, content) => {
            const depth = Math.max(spaces.length-1, 0);
            return `<ol><li data-type="ordered" data-depth="${depth}">${content.trim()}</li>`;
        }
    );

    markdown = markdown.replace(
        /^(\s*\d.)\s+(.*)$/gm,
        (match, spaces, content) => {
            const depth = Math.max(spaces.length-1, 0); // Assuming 2 spaces for each nesting level
            return `<li data-type="ordered" data-depth="${depth}">${content}</li>`;
        }
    );
    return markdown;
}

function convertUnorderedLists(markdown) {
    // Convert unordered lists (- or * as bullets)
    // Handle nested unordered lists
    markdown = markdown.replace(
        /^(\s*)-\s+(.*)$/gm,
        (match, spaces, content) => {
            const depth = Math.max(spaces.length-1, 0); // Assuming 2 spaces for each nesting level
            return `<li data-depth="${depth}">${content.trim()}</li>`;
        }
    );
    return markdown;
}

function endWrapUnorderedLists(markdown) {

    markdown = markdown.replace(
        /(<li data-depth="0">.*?<\/li>)\n(?!<li data-depth="0">|<li data-depth="1")/gs,
        "$1\n</ul>"
    );

    return markdown;
}

function startWrapUnorderedLists(markdown) {

    // Wrap nested list levels with <ul>
    markdown = markdown.replace(
        /(?<!<\/li>)\n(<li data-depth="0">)/gs,
        "\n<ul>\n$1"
    );
    return markdown;
}

function wrapNestedLists(markdown) {

    // Wrap nested list levels with <ul>
    markdown = markdown.replace(
        /(<li data-depth="0">.*?<\/li>)\n(?=<li data-depth="1">)/gs,
        "$1\n<ul>\n"
    );

    // if the next thing after a depth of 1 is not another li data-depth=1
    markdown = markdown.replace(
        /(<li data-depth="1">.*?<\/li>)\n(?!<li data-depth="1">)/gs,
        "$1\n</ul>\n"
    );

    // add beginning ul if at start of string
    markdown = markdown.replace(
        /^(\s*<li data-depth="0">)/gs,
        "<ul>\n$1"
    );

    // add ending /ul if at end of string
    markdown = markdown.replace(
        /<\/li>\s*$/gs,
        "\n</ul>\n"
    );

    return markdown;
}

function wrapParagraphs(markdown) {
    // Wrap paragraphs (lines that are not part of other elements)
    markdown = markdown.replace(/\n(?!<h|<ul>|<ol>|<li>|<blockquote>|\n|\s|<\/).*/gm, '\n<p>$&</p>');
    return markdown;
}

async function markdownToHTML(markdown) {
    // console.log(markdown);
    markdown = await convertHeaders(markdown);
    // console.log(markdown);

    markdown = await convertBold(markdown);

    markdown = await convertItalics(markdown);

    markdown = await convertLinks(markdown);

    // markdown = await convertOrderedLists(markdown);

    markdown = await convertUnorderedLists(markdown);

    markdown = await endWrapUnorderedLists(markdown);
    markdown = await startWrapUnorderedLists(markdown);
    // console.log(markdown);

    markdown = await wrapNestedLists(markdown);
    // console.log(markdown);

    markdown = markdown.replace(
        /(\s*---\s*)/gs, `<hr />`
    )

    // markdown = await wrapParagraphs(markdown);
    // console.log(markdown);

    // Remove data-depth attributes from the final HTML
    // markdown = markdown.replace(/ data-depth="\d+"/g, "");

    // Convert line breaks (two spaces at the end of a line)
    markdown = markdown.replace(/ {2}\n(.*){2}\n| {2}\n(.*)$/g,
        `<p>$1</p>\n`
    );

    console.log(markdown);

    return markdown;
}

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
        messageElement.classList.add('flex', 'flex-1', 'gap-4');

        const iconContainer = document.createElement("div");
        iconContainer.classList.add('flex-shrink-0');

        const textContainer = document.createElement("div");
        textContainer.classList.add('flex-shrink-1');

        textContainer.innerHTML = `${message}`;
        iconContainer.innerHTML = '<img src="/img/lion-chatgpt.svg" alt="Lion Energy icon of a lion\'s head" width="36" height="36" style="border-radius: 100px; border:1px solid rgba(0,0,0,.2)">';
        messageElement.appendChild(iconContainer);
        messageElement.appendChild(textContainer);
    }

    messageContainer.append(messageElement);
    chatMessages.appendChild(messageContainer);
        document.querySelector('.chat-container').scrollTop = chatMessages.scrollHeight;
}

async function runSearch () {
    document.getElementById('researching').classList.add('show');
    const message = userInput.value.trim();

    if (message) {
        appendMessage('You', message);
        userInput.value = '';

        try {
            const response = await sendMessageToChatGPT(message);

            // const text = response.choices[0].message.content;
            const formattedText = await markdownToHTML(response);

            document.getElementById('researching').classList.remove('show');
            appendMessage('ChatGPT', formattedText);
        } catch (error) {
            console.error('Error communicating with ChatGPT:', error);
            appendMessage('ChatGPT', 'Oops! Something went wrong.');
        }
    }
}

let chatHistory = [];

async function sendMessageToChatGPT(message) {
    chatHistory.push({ role: "user", content: message }); // Save user message

    try {
        const response = await fetch('./src/proxy.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ messages: chatHistory })
        });

        if (!response.ok) {
            throw new Error(`HTTP error: Status: ${response.status}`);
        }

        // const data = await response.json();
        const data = await response.json();
        console.log("Data: " . data);

        if (data.choices && data.choices[0]?.message?.content) {
            const reply = data.choices[0].message.content;
            chatHistory.push({ role: "assistant", content: reply }); // Save AI response
            return reply;
        } else {
            throw new Error("Unexpected response format from API");
        }

    }
    catch(error) {
        console.error('sendMessageToChatGPT: ', error);
        return { error: "Failed to fetch data" };
    }
}
