document.addEventListener('DOMContentLoaded', function () {
    const panel = document.getElementById('lessonAiPanel');
    if (!panel) return;

    const form = document.getElementById('lessonAiForm');
    const input = document.getElementById('lessonAiInput');
    const messages = document.getElementById('lessonAiMessages');
    const suggested = document.querySelectorAll('[data-ai-prompt]');
    const sendButton = document.getElementById('lessonAiSend');
    const newConversationButton = document.getElementById('lessonAiNew');
    const typingIndicator = document.getElementById('lessonAiTyping');

    const appendMessage = (role, text) => {
        const item = document.createElement('div');
        item.className = role === 'assistant' ? 'text-start' : 'text-end';
        item.innerHTML = '<div class="d-inline-block px-3 py-2 rounded-3 mb-2" style="max-width:100%;background:' + (role === 'assistant' ? 'rgba(37,99,235,.10)' : '#2563eb') + ';color:' + (role === 'assistant' ? '#e2e8f0' : '#fff') + ';">' + text.replace(/\n/g, '<br>') + '</div>';
        messages.appendChild(item);
        messages.scrollTop = messages.scrollHeight;
    };

    const setBusy = (busy) => {
        if (sendButton) sendButton.disabled = busy;
        if (input) input.disabled = busy;
        typingIndicator.style.display = busy ? 'block' : 'none';
    };

    if (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (!input) return;
            const message = input.value.trim();
            if (!message) return;
            appendMessage('user', message);
            input.value = '';
            setBusy(true);

            const lessonId = panel.getAttribute('data-lesson-id') || '';
            const endpoint = (window.BASE_URL ? window.BASE_URL : '') + '/lesson/ai';
            fetch(endpoint, {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'},
                body: 'lesson_id=' + encodeURIComponent(lessonId) + '&message=' + encodeURIComponent(message)
            })
            .then(function (response) {
                return response.json();
            })
            .then(function (json) {
                setBusy(false);
                console.log('AI Coach Response:', json);
                if (json.success && json.answer) {
                    appendMessage('assistant', json.answer);
                } else {
                    console.error('AI Coach Error:', json.message || 'Unknown error');
                    appendMessage('assistant', json.message || 'The AI coach is unavailable right now.');
                }
            })
            .catch(function (err) {
                setBusy(false);
                console.error('AI Coach Request Failed:', err);
                appendMessage('assistant', 'The AI coach is unavailable right now.');
            });
        });
    }

    suggested.forEach(function (button) {
        button.addEventListener('click', function () {
            if (input) {
                input.value = button.getAttribute('data-ai-prompt') || '';
                input.focus();
            }
        });
    });

    if (newConversationButton) {
        newConversationButton.addEventListener('click', function () {
            messages.innerHTML = '';
            appendMessage('assistant', 'Hello! I am Blackburn Business Academy AI Tutor. Ask me anything about this lesson.');
        });
    }
});
