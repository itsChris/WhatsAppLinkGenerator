document.addEventListener('DOMContentLoaded', function() {
    const phoneInput = document.getElementById('phone');
    const messageInput = document.getElementById('message');
    const charCount = document.getElementById('charCount');
    const linkPreview = document.getElementById('linkPreview');
    const generatedLink = document.getElementById('generatedLink');
    const copyBtn = document.getElementById('copyBtn');
    const copyText = document.getElementById('copyText');
    const openBtn = document.getElementById('openBtn');
    const statusMessage = document.getElementById('statusMessage');
    const numpadBtns = document.querySelectorAll('.numpad-btn');

    let currentLink = '';
    let saveTimeout = null;

    function getClientInfo() {
        return {
            screen_resolution: `${window.screen.width}x${window.screen.height}`,
            timezone: Intl.DateTimeFormat().resolvedOptions().timeZone
        };
    }

    function generateWhatsAppLink() {
        const phone = phoneInput.value.replace(/[^0-9+]/g, '').replace(/^\+/, '');
        const message = messageInput.value;

        if (!phone) {
            linkPreview.classList.add('hidden');
            copyBtn.disabled = true;
            openBtn.classList.add('opacity-50', 'pointer-events-none');
            return '';
        }

        let link = `https://api.whatsapp.com/send?phone=${encodeURIComponent(phone)}`;
        if (message) {
            link += `&text=${encodeURIComponent(message)}`;
        }

        return link;
    }

    function updatePreview() {
        currentLink = generateWhatsAppLink();

        if (currentLink) {
            generatedLink.textContent = currentLink;
            linkPreview.classList.remove('hidden');
            copyBtn.disabled = false;
            openBtn.href = currentLink;
            openBtn.classList.remove('opacity-50', 'pointer-events-none');

            if (saveTimeout) clearTimeout(saveTimeout);
            saveTimeout = setTimeout(saveLink, 500);
        } else {
            linkPreview.classList.add('hidden');
            copyBtn.disabled = true;
            openBtn.classList.add('opacity-50', 'pointer-events-none');
        }
    }

    function saveLink() {
        if (!currentLink) return;

        const clientInfo = getClientInfo();
        const phone = phoneInput.value.replace(/[^0-9+]/g, '').replace(/^\+/, '');

        fetch('/api/generate.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                phone: phone,
                message: messageInput.value,
                full_link: currentLink,
                screen_resolution: clientInfo.screen_resolution,
                timezone: clientInfo.timezone
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showStatus('Link saved', 'success');
            }
        })
        .catch(err => {
            console.error('Save error:', err);
        });
    }

    function showStatus(message, type) {
        statusMessage.textContent = message;
        statusMessage.className = 'mt-4 text-center text-sm fade-in';
        if (type === 'success') {
            statusMessage.classList.add('text-green-400');
        } else if (type === 'error') {
            statusMessage.classList.add('text-red-400');
        } else {
            statusMessage.classList.add('text-white/60');
        }
        statusMessage.classList.remove('hidden');

        setTimeout(() => {
            statusMessage.classList.add('hidden');
        }, 2000);
    }

    numpadBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const num = this.dataset.num;
            const action = this.dataset.action;

            if (num !== undefined) {
                phoneInput.value += num;
                phoneInput.focus();
            } else if (action === 'backspace') {
                phoneInput.value = phoneInput.value.slice(0, -1);
                phoneInput.focus();
            } else if (action === 'clear') {
                phoneInput.value = '';
                phoneInput.focus();
            }

            updatePreview();
        });
    });

    phoneInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9+*#]/g, '');
        updatePreview();
    });

    messageInput.addEventListener('input', function() {
        charCount.textContent = `${this.value.length} characters`;
        updatePreview();
    });

    copyBtn.addEventListener('click', async function() {
        if (!currentLink) return;

        try {
            await navigator.clipboard.writeText(currentLink);
            copyText.textContent = 'Copied!';
            copyBtn.classList.add('copied');
            showStatus('Link copied to clipboard', 'success');

            setTimeout(() => {
                copyText.textContent = 'Copy Link';
                copyBtn.classList.remove('copied');
            }, 2000);
        } catch (err) {
            const textarea = document.createElement('textarea');
            textarea.value = currentLink;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);

            copyText.textContent = 'Copied!';
            showStatus('Link copied to clipboard', 'success');

            setTimeout(() => {
                copyText.textContent = 'Copy Link';
            }, 2000);
        }
    });

    phoneInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            messageInput.focus();
        }
    });
});
