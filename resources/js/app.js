import './bootstrap';
import './city-hero';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);

Alpine.data('kootaChatbot', () => ({
    isOpen: false,
    locale: document.documentElement.lang || 'id',
    draft: '',
    isSending: false,
    messages: [
        {
            role: 'bot',
            text: 'Halo! Saya asisten virtual KOOTA Services. Ada yang bisa kami bantu seputar pembersihan rumah (home cleaning), perbaikan & tukang, atau pengangkutan sampah?'
        }
    ],
    suggestions: [
        'Cuci toren air & tandon',
        'Sedot tungau kasur & sofa',
        'Perbaikan atap bocor',
        'Angkut puing renovasi',
        'Apakah survei gratis?'
    ],
    get emptyReplyText() {
        return this.locale === 'en'
            ? 'Sorry, I cannot respond right now. Please contact KOOTA Services official WhatsApp at 0812-1759-7109.'
            : 'Maaf, saya belum dapat menjawab saat ini. Silakan hubungi WhatsApp resmi KOOTA Services di 0812-1759-7109.';
    },
    get connectionErrorText() {
        return this.locale === 'en'
            ? 'Sorry, a connection error occurred. Please contact our team via official WhatsApp at 0812-1759-7109.'
            : 'Maaf, terjadi kendala koneksi. Silakan hubungi tim kami via WhatsApp resmi di 0812-1759-7109.';
    },
    toggleChat() {
        this.isOpen = !this.isOpen;
        window.dispatchEvent(new CustomEvent('koota-chat-state', { detail: { isOpen: this.isOpen } }));
        if (this.isOpen) {
            this.$nextTick(() => {
                this.scrollToBottom();
                if (this.$refs.chatInput) {
                    this.$refs.chatInput.focus();
                }
            });
        }
    },
    closeChat() {
        this.isOpen = false;
        window.dispatchEvent(new CustomEvent('koota-chat-state', { detail: { isOpen: false } }));
    },
    sendSuggestion(text) {
        if (this.isSending) return;
        this.draft = text;
        this.sendMessage();
    },
    async sendMessage() {
        const message = (this.draft || '').trim();
        if (!message || this.isSending) return;

        this.messages.push({ role: 'user', text: message });
        this.draft = '';
        this.isSending = true;
        this.$nextTick(() => this.scrollToBottom());

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const response = await fetch('/chatbot/message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ message, locale: this.locale })
            });

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            const data = await response.json();
            const reply = data?.reply || this.emptyReplyText;
            this.messages.push({ role: 'bot', text: reply });
        } catch (error) {
            this.messages.push({
                role: 'bot',
                text: this.connectionErrorText
            });
        } finally {
            this.isSending = false;
            this.$nextTick(() => this.scrollToBottom());
        }
    },
    scrollToBottom() {
        if (this.$refs.messageContainer) {
            this.$refs.messageContainer.scrollTop = this.$refs.messageContainer.scrollHeight;
        }
    }
}));

window.Alpine = Alpine;
Alpine.start();

const serviceAreaMap = document.getElementById('service-area-map');

if (serviceAreaMap) {
    import('./about-map')
        .then(({ initAboutMap }) => initAboutMap(serviceAreaMap))
        .catch(() => {
            const status = serviceAreaMap.querySelector('[data-map-status]');
            if (status) {
                status.textContent = serviceAreaMap.dataset.unavailable;
                status.hidden = false;
            }
        });
}
