const chatToggleBtn = document.getElementById('chat-toggle-btn');
const geminiChatbox = document.getElementById('gemini-chatbox');
const closeChatBtn = document.getElementById('close-chat-btn');
const sendBtn = document.getElementById('send-btn');
const userInput = document.getElementById('user-input');
const chatMessages = document.getElementById('chat-messages');

// ১. চ্যাটবক্স ওপেন এবং ক্লোজ করার লজিক
chatToggleBtn.addEventListener('click', () => {
    geminiChatbox.classList.add('chatbox-visible');
});

closeChatBtn.addEventListener('click', () => {
    geminiChatbox.classList.remove('chatbox-visible');
});

// ২. মেসেজ সেন্ড এবং Gemini API-এর সাথে কানেক্ট করার লজিক
sendBtn.addEventListener('click', async () => {
    const text = userInput.value.trim();
    if (!text) return;

    // ইউজারের মেসেজ স্ক্রিনে দেখানো
    appendMessage(text, 'user-message');
    userInput.value = '';

    // Gemini API থেকে রেসপন্স আনা
    try {
        const aiResponse = await fetchGeminiResponse(text);
        appendMessage(aiResponse, 'ai-message');
    } catch (error) {
        appendMessage("দুঃখিত, কোনো সমস্যা হয়েছে। আবার চেষ্টা করুন।", 'ai-message');
    }
});

function appendMessage(text, className) {
    const msgDiv = document.createElement('div');
    msgDiv.classList.add('message', className);
    msgDiv.innerText = text;
    chatMessages.appendChild(msgDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight; // স্ক্রোল নিচে নামানো
}

// Gemini 2.5 API Call Function
async function fetchGeminiResponse(prompt) {
    const API_KEY = "YOUR_GEMINI_API_KEY_HERE"; // আপনার Gemini API Key এখানে বসান
    const url = `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=${API_KEY}`;

    const response = await fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            contents: [{ parts: [{ text: prompt }] }]
        })
    });

    const data = await response.json();
    // Gemini রেসপন্স টেক্সট রিটার্ন করা
    return data.candidates[0].content.parts[0].text;
}