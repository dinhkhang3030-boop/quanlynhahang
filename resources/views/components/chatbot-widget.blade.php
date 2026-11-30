<!-- Chatbot Floating Widget -->
<div id="floating-chatbot-container" class="{{ request()->routeIs('customer.menu.*') ? 'has-cart-offset' : '' }}">
    <!-- Nút bấm chat nổi góc phải dưới -->
    <button id="chatbot-toggle-btn" type="button" aria-label="Mở khung chat trợ lý ảo" title="Chat với trợ lý ảo">
        <svg id="chatbot-icon-open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
        </svg>
        <svg id="chatbot-icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>

    <!-- Hộp chat nổi -->
    <div id="floating-chatbot-box" class="chatbot-box-hidden">
        <div class="floating-chat-header">
            <div class="flex items-center gap-2">
                <span class="online-indicator"></span>
                <strong>Trợ lý ảo Nhà Hàng</strong>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" id="floating-reset-btn" title="Làm mới cuộc trò chuyện">Xóa lịch sử</button>
                <button type="button" id="floating-close-header-btn" title="Đóng">&times;</button>
            </div>
        </div>

        <div id="floating-messages">
            <div class="floating-msg floating-bot">Xin chào! Mình là trợ lý ảo của nhà hàng. Bạn cần tư vấn món ăn, đặt bàn hay thông tin gì ạ?</div>
        </div>

        <form id="floating-chat-form" class="floating-chat-input" onsubmit="return false;">
            <input id="floating-input" type="text" placeholder="Hỏi món ăn, giá cả, đặt bàn..." maxlength="1000" autocomplete="off">
            <button id="floating-send-btn" type="submit">Gửi</button>
        </form>
    </div>
</div>

<style>
    #floating-chatbot-container {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 99999;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        transition: bottom 0.3s ease, right 0.3s ease;
    }

    /* Đẩy chatbot lên trên khi trang có nút giỏ hàng nổi để không bị đè lên giỏ hàng */
    #floating-chatbot-container.has-cart-offset {
        bottom: 110px;
        right: 32px;
    }

    #floating-chatbot-container.has-cart-offset #floating-chatbot-box {
        bottom: 68px;
        max-height: calc(100vh - 190px);
    }

    #chatbot-toggle-btn {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: linear-gradient(135deg, #A61919 0%, #D4AF37 100%);
        color: #ffffff;
        border: none;
        box-shadow: 0 4px 16px rgba(166, 25, 25, 0.4);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    #chatbot-toggle-btn:hover {
        transform: scale(1.08);
        box-shadow: 0 6px 20px rgba(166, 25, 25, 0.5);
    }

    #floating-chatbot-box {
        position: absolute;
        bottom: 72px;
        right: 0;
        width: 380px;
        max-width: calc(100vw - 32px);
        height: 520px;
        max-height: calc(100vh - 120px);
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid rgba(212, 175, 55, 0.3);
        transition: opacity 0.25s ease, transform 0.25s ease, visibility 0.25s;
    }

    .chatbot-box-hidden {
        opacity: 0;
        visibility: hidden;
        transform: translateY(16px) scale(0.96);
        pointer-events: none;
    }

    .floating-chat-header {
        background: #A61919;
        color: #fff;
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .online-indicator {
        display: inline-block;
        width: 9px;
        height: 9px;
        background: #10B981;
        border-radius: 50%;
        box-shadow: 0 0 6px #10B981;
    }

    .floating-chat-header button {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: #fff;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 0.78rem;
        cursor: pointer;
    }

    .floating-chat-header button:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    #floating-messages {
        flex: 1;
        overflow-y: auto;
        padding: 14px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        background: #F9FAFB;
    }

    .floating-msg {
        max-width: 85%;
        padding: 8px 12px;
        border-radius: 12px;
        font-size: 0.88rem;
        line-height: 1.45;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .floating-user {
        background: #A61919;
        color: #fff;
        align-self: flex-end;
        border-bottom-right-radius: 2px;
    }

    .floating-bot {
        background: #ffffff;
        color: #1f2937;
        align-self: flex-start;
        border-bottom-left-radius: 2px;
        border: 1px solid #E5E7EB;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .floating-msg-with-dishes {
        max-width: 95% !important;
        width: 95%;
    }

    /* Carousel món ăn từ menu trong chatbot */
    .chatbot-dishes-carousel {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding: 8px 2px 6px 2px;
        margin-top: 8px;
        scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
    }

    .chatbot-dishes-carousel::-webkit-scrollbar {
        height: 5px;
    }

    .chatbot-dishes-carousel::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    .chatbot-dishes-carousel::-webkit-scrollbar-thumb {
        background: #d4af37;
        border-radius: 4px;
    }

    .chatbot-dish-card {
        flex: 0 0 160px;
        width: 160px;
        background: #ffffff;
        border: 1px solid rgba(212, 175, 55, 0.4);
        border-radius: 10px;
        overflow: hidden;
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        scroll-snap-align: start;
    }

    .chatbot-dish-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(166, 25, 25, 0.18);
        border-color: #A61919;
    }

    .chatbot-dish-img-wrap {
        position: relative;
        width: 100%;
        height: 105px;
        background: #1a1a1a;
        overflow: hidden;
    }

    .chatbot-dish-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
        transition: transform 0.3s ease;
    }

    .chatbot-dish-card:hover .chatbot-dish-img {
        transform: scale(1.05);
    }

    .chatbot-dish-badge {
        position: absolute;
        top: 6px;
        left: 6px;
        background: rgba(166, 25, 25, 0.9);
        color: #fff;
        font-size: 0.65rem;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.3);
    }

    .chatbot-dish-info {
        padding: 8px 10px;
        display: flex;
        flex-direction: column;
        flex: 1;
        background: #ffffff;
    }

    .chatbot-dish-name {
        font-size: 0.8rem;
        font-weight: 700;
        color: #1a1a1a;
        line-height: 1.25;
        margin-bottom: 4px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2em;
    }

    .chatbot-dish-card:hover .chatbot-dish-name {
        color: #A61919;
    }

    .chatbot-dish-price {
        font-size: 0.85rem;
        font-weight: 700;
        color: #B88A20;
        margin-bottom: 6px;
    }

    .chatbot-dish-btn {
        margin-top: auto;
        font-size: 0.72rem;
        font-weight: 600;
        color: #A61919;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 3px;
    }

    /* Thẻ xác nhận đặt bàn trong chatbot */
    .chatbot-reservation-card {
        background: #ffffff;
        border: 1.5px solid #F3E8D2;
        border-left: 4px solid #A61919;
        border-radius: 10px;
        padding: 12px 14px;
        margin-top: 10px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(166, 25, 25, 0.08);
        white-space: normal !important;
        text-align: left !important;
    }

    .chatbot-reservation-title {
        font-size: 0.82rem;
        font-weight: 800;
        color: #A61919;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 6px;
        padding-bottom: 6px;
        border-bottom: 1px dashed #E5E7EB;
        white-space: normal !important;
        text-align: left !important;
    }

    .chatbot-reservation-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
        white-space: normal !important;
        text-align: left !important;
    }

    .chatbot-reservation-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 0.82rem;
        color: #4B5563;
        line-height: 1.4;
        white-space: normal !important;
    }

    .chatbot-reservation-label {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #6B7280;
        font-weight: 500;
        flex-shrink: 0;
    }

    .chatbot-reservation-value {
        color: #111827;
        font-weight: 700;
        text-align: right;
    }

    .chatbot-reservation-btn {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        margin-top: 4px;
        padding: 10px 16px;
        background: linear-gradient(135deg, #A61919 0%, #851010 100%);
        color: #ffffff !important;
        border-radius: 8px;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: transform 0.15s ease, box-shadow 0.2s ease, background 0.2s ease;
        box-shadow: 0 3px 8px rgba(166, 25, 25, 0.35);
        white-space: nowrap !important;
        text-align: center !important;
        line-height: 1.2;
    }

    .chatbot-reservation-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 14px rgba(166, 25, 25, 0.45);
        background: linear-gradient(135deg, #8B1212 0%, #6B0C0C 100%);
    }

    .floating-chat-input {
        display: flex;
        gap: 8px;
        padding: 10px 12px;
        border-top: 1px solid #E5E7EB;
        background: #ffffff;
    }

    .floating-chat-input input {
        flex: 1;
        padding: 8px 12px;
        border: 1px solid #D1D5DB;
        border-radius: 8px;
        font-size: 0.88rem;
        outline: none;
    }

    .floating-chat-input input:focus {
        border-color: #A61919;
    }

    .floating-chat-input button {
        padding: 8px 14px;
        background: #A61919;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        font-size: 0.88rem;
        font-weight: 600;
        cursor: pointer;
    }

    .floating-chat-input button:hover {
        background: #7A0F0F;
    }

    .floating-chat-input button:disabled {
        background: #E5E7EB;
        color: #9CA3AF;
        cursor: not-allowed;
    }
</style>

<script>
(function() {
    const toggleBtn = document.getElementById('chatbot-toggle-btn');
    const closeHeaderBtn = document.getElementById('floating-close-header-btn');
    const boxWrapper = document.getElementById('floating-chatbot-box');
    const iconOpen = document.getElementById('chatbot-icon-open');
    const iconClose = document.getElementById('chatbot-icon-close');
    const messagesBox = document.getElementById('floating-messages');
    const input = document.getElementById('floating-input');
    const sendBtn = document.getElementById('floating-send-btn');
    const resetBtn = document.getElementById('floating-reset-btn');
    const form = document.getElementById('floating-chat-form');

    let historyLoaded = false;

    function toggleChat(forceOpen = null) {
        const isHidden = boxWrapper.classList.contains('chatbot-box-hidden');
        const open = forceOpen !== null ? forceOpen : isHidden;

        if (open) {
            boxWrapper.classList.remove('chatbot-box-hidden');
            iconOpen.classList.add('hidden');
            iconClose.classList.remove('hidden');
            input.focus();
            loadHistory();
        } else {
            boxWrapper.classList.add('chatbot-box-hidden');
            iconOpen.classList.remove('hidden');
            iconClose.classList.add('hidden');
        }
    }

    toggleBtn.addEventListener('click', () => toggleChat());
    closeHeaderBtn.addEventListener('click', () => toggleChat(false));

    function renderDishesCarousel(dishes) {
        if (!dishes || dishes.length === 0) return null;

        const carousel = document.createElement('div');
        carousel.className = 'chatbot-dishes-carousel';

        dishes.forEach(dish => {
            const card = document.createElement('a');
            card.className = 'chatbot-dish-card';
            card.href = dish.url || '#';
            card.target = '_blank';
            card.rel = 'noopener noreferrer';
            card.title = 'Xem chi tiết món ' + (dish.name || '');

            const imgWrap = document.createElement('div');
            imgWrap.className = 'chatbot-dish-img-wrap';

            const img = document.createElement('img');
            img.src = dish.image_url;
            img.alt = dish.name || 'Món ăn';
            img.className = 'chatbot-dish-img';
            img.loading = 'lazy';
            img.onerror = function() {
                this.src = 'https://images.unsplash.com/photo-1563245372-f21724e3856d?q=80&w=600&auto=format&fit=crop';
            };
            imgWrap.appendChild(img);

            if (dish.category) {
                const badge = document.createElement('span');
                badge.className = 'chatbot-dish-badge';
                badge.textContent = dish.category;
                imgWrap.appendChild(badge);
            }

            const info = document.createElement('div');
            info.className = 'chatbot-dish-info';

            const name = document.createElement('div');
            name.className = 'chatbot-dish-name';
            name.textContent = dish.name;

            const price = document.createElement('div');
            price.className = 'chatbot-dish-price';
            price.textContent = dish.price;

            const btn = document.createElement('span');
            btn.className = 'chatbot-dish-btn';
            btn.textContent = 'Xem món →';

            info.appendChild(name);
            info.appendChild(price);
            info.appendChild(btn);

            card.appendChild(imgWrap);
            card.appendChild(info);
            carousel.appendChild(card);
        });

        return carousel;
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function renderBotText(text) {
        if (!text) return '';
        let escaped = escapeHtml(text);
        escaped = escaped.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        escaped = escaped.replace(/\*(.*?)\*/g, '<em>$1</em>');
        return escaped;
    }

    /**
     * Tạo thẻ xác nhận đặt bàn kèm nút bấm sang trang đặt bàn với thông tin đã điền sẵn
     */
    function renderReservationCard(reservation) {
        if (!reservation) return null;

        const baseUrl = "{{ route('customer.reservations.create') }}";
        const params = new URLSearchParams();
        if (reservation.date) params.set('date', reservation.date);
        if (reservation.time) params.set('time', reservation.time);
        if (reservation.guests) params.set('guests', reservation.guests);
        if (reservation.note) params.set('note', reservation.note);
        if (reservation.table_id) params.set('table_id', reservation.table_id);
        const bookingUrl = baseUrl + '?' + params.toString();

        // Format ngày hiển thị tiếng Việt (VD: Thứ Ba, 17/11/2026)
        let dateDisplay = reservation.date || '';
        try {
            const parts = reservation.date.split('-');
            if (parts.length === 3) {
                const d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
                const days = ['Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
                const dayName = days[d.getDay()] || '';
                const dayFormatted = String(d.getDate()).padStart(2, '0') + '/' + String(d.getMonth() + 1).padStart(2, '0') + '/' + d.getFullYear();
                dateDisplay = dayName ? `${dayName}, ${dayFormatted}` : dayFormatted;
            }
        } catch (e) {}

        const card = document.createElement('div');
        card.className = 'chatbot-reservation-card';

        let html = '<div class="chatbot-reservation-title">🗓️ THÔNG TIN ĐẶT BÀN</div>';
        html += '<div class="chatbot-reservation-list">';
        html += '<div class="chatbot-reservation-row"><span class="chatbot-reservation-label">📅 Ngày:</span><span class="chatbot-reservation-value">' + escapeHtml(dateDisplay) + '</span></div>';
        html += '<div class="chatbot-reservation-row"><span class="chatbot-reservation-label">⏰ Giờ:</span><span class="chatbot-reservation-value">' + escapeHtml(reservation.time || '') + '</span></div>';
        html += '<div class="chatbot-reservation-row"><span class="chatbot-reservation-label">👥 Số khách:</span><span class="chatbot-reservation-value">' + escapeHtml(String(reservation.guests || 1)) + ' người</span></div>';

        if (reservation.table_id) {
            html += '<div class="chatbot-reservation-row"><span class="chatbot-reservation-label">🪑 Bàn:</span><span class="chatbot-reservation-value">Bàn ' + escapeHtml(String(reservation.table_id)) + '</span></div>';
        }

        if (reservation.note) {
            html += '<div class="chatbot-reservation-row"><span class="chatbot-reservation-label">📝 Ghi chú:</span><span class="chatbot-reservation-value">' + escapeHtml(reservation.note) + '</span></div>';
        }
        html += '</div>';

        html += '<a href="' + escapeHtml(bookingUrl) + '" target="_blank" rel="noopener noreferrer" class="chatbot-reservation-btn"><span>🪑 ĐẶT BÀN NGAY</span> <span>&rarr;</span></a>';

        card.innerHTML = html;
        return card;
    }

    function addMessage(text, role, dishes = [], reservation = null) {
        const div = document.createElement('div');
        const isBot = role !== 'user';
        const hasDishes = isBot && dishes && dishes.length > 0;

        div.className = 'floating-msg ' + (isBot ? 'floating-bot' : 'floating-user') + (hasDishes ? ' floating-msg-with-dishes' : '');

        // 1. Đưa thông tin trả lời ra trước
        const textDiv = document.createElement('div');
        textDiv.className = 'floating-msg-content';
        if (isBot) {
            textDiv.innerHTML = renderBotText(text);
        } else {
            textDiv.textContent = text;
        }
        div.appendChild(textDiv);

        // 2. Sau đó mới hiển thị các hình ảnh món ăn bên dưới thông tin
        if (hasDishes) {
            const carousel = renderDishesCarousel(dishes);
            if (carousel) {
                div.appendChild(carousel);
            }
        }

        // 3. Hiển thị thẻ đặt bàn nếu có
        if (isBot && reservation) {
            const resCard = renderReservationCard(reservation);
            if (resCard) {
                div.appendChild(resCard);
            }
        }

        messagesBox.appendChild(div);
        messagesBox.scrollTop = messagesBox.scrollHeight;
        return div;
    }

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    async function loadHistory() {
        if (historyLoaded) return;
        try {
            const res = await fetch("{{ route('chatbot') }}", {
                headers: {
                    'Accept': 'application/json'
                }
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.messages && data.messages.length > 0) {
                messagesBox.innerHTML = '';
                data.messages.forEach(m => {
                    addMessage(m.message, m.role, m.dishes || [], m.reservation || null);
                });
            }
            historyLoaded = true;
        } catch (e) {}
    }

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        e.stopPropagation();

        const text = input.value.trim();
        if (!text) return;

        addMessage(text, 'user');
        input.value = '';
        sendBtn.disabled = true;

        const waiting = addMessage('Đang trả lời...', 'bot');

        try {
            const res = await fetch("{{ route('chatbot.send') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: JSON.stringify({ message: text })
            });

            const data = await res.json().catch(() => ({}));
            waiting.innerHTML = '';

            if (res.status === 429) {
                const textDiv = document.createElement('div');
                textDiv.className = 'floating-msg-content';
                textDiv.textContent = 'Bạn gửi hơi nhanh, đợi một chút rồi hỏi tiếp nhé.';
                waiting.appendChild(textDiv);
            } else if (res.status === 419) {
                const textDiv = document.createElement('div');
                textDiv.className = 'floating-msg-content';
                textDiv.textContent = 'Phiên làm việc đã hết hạn, bạn tải lại trang nhé.';
                waiting.appendChild(textDiv);
            } else {
                const dishes = data.dishes || [];
                const reservation = data.reservation || null;

                // 1. Đưa thông tin trả lời ra trước
                const textDiv = document.createElement('div');
                textDiv.className = 'floating-msg-content';
                textDiv.innerHTML = renderBotText(data.reply || data.message || 'Có lỗi xảy ra, bạn thử lại nhé.');
                waiting.appendChild(textDiv);

                // 2. Sau đó mới hiển thị các hình ảnh món ăn bên dưới thông tin
                if (dishes.length > 0) {
                    waiting.classList.add('floating-msg-with-dishes');
                    const carousel = renderDishesCarousel(dishes);
                    if (carousel) {
                        waiting.appendChild(carousel);
                    }
                }

                // 3. Hiển thị thẻ đặt bàn nếu AI xác nhận thông tin đặt bàn
                if (reservation) {
                    const resCard = renderReservationCard(reservation);
                    if (resCard) {
                        waiting.appendChild(resCard);
                    }
                }
            }
        } catch (err) {
            waiting.innerHTML = '';
            const textDiv = document.createElement('div');
            textDiv.className = 'floating-msg-content';
            textDiv.textContent = 'Không kết nối được máy chủ.';
            waiting.appendChild(textDiv);
        } finally {
            sendBtn.disabled = false;
            messagesBox.scrollTop = messagesBox.scrollHeight;
            input.focus();
        }
    });

    resetBtn.addEventListener('click', async function() {
        try {
            await fetch("{{ route('chatbot.reset') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: JSON.stringify({})
            });
            historyLoaded = false;
            messagesBox.innerHTML = '';
            addMessage('Xin chào! Mình là trợ lý ảo của nhà hàng. Bạn cần tư vấn món ăn, đặt bàn hay thông tin gì ạ?', 'bot');
        } catch (e) {}
    });

    // Tự động kiểm tra và nâng vị trí chatbot nếu trang có nút giỏ hàng nổi
    function checkCartOffset() {
        const cartBubble = document.querySelector('.floating-cart-bubble') || document.querySelector('button[\\@click*="isCartOpen"]');
        if (cartBubble) {
            const container = document.getElementById('floating-chatbot-container');
            if (container) {
                container.classList.add('has-cart-offset');
            }
        }
    }
    checkCartOffset();
    window.addEventListener('DOMContentLoaded', checkCartOffset);
})();
</script>
