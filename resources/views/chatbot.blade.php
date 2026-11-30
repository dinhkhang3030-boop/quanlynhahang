<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Trợ lý ảo</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background: #f2f4f7; margin: 0; padding: 15px; }
        .chat { max-width: 520px; height: 85vh; margin: 20px auto; background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); display: flex; flex-direction: column; overflow: hidden; }
        .chat-header { padding: 14px 18px; background: #2563eb; color: #fff; display: flex; justify-content: space-between; align-items: center; }
        .chat-header strong { font-size: 1.1rem; }
        .chat-header button { background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.4); color: #fff; border-radius: 6px; padding: 6px 12px; cursor: pointer; font-size: 0.85rem; transition: background 0.2s; }
        .chat-header button:hover { background: rgba(255,255,255,0.3); }
        #messages { flex: 1; overflow-y: auto; padding: 16px; display: flex; flex-direction: column; gap: 12px; }
        .msg { max-width: 85%; padding: 10px 14px; border-radius: 12px; line-height: 1.5; white-space: pre-wrap; word-break: break-word; font-size: 0.95rem; }
        .user { background: #2563eb; color: #fff; align-self: flex-end; border-bottom-right-radius: 2px; }
        .bot { background: #f3f4f6; color: #1f2937; align-self: flex-start; border-bottom-left-radius: 2px; border: 1px solid #e5e7eb; }
        .msg-with-dishes { max-width: 95% !important; width: 95%; }

        /* Carousel món ăn từ menu trong chatbot */
        .chatbot-dishes-carousel {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding: 10px 2px 6px 2px;
            margin-top: 10px;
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
            flex: 0 0 170px;
            width: 170px;
            background: #ffffff;
            border: 1px solid rgba(212, 175, 55, 0.45);
            border-radius: 10px;
            overflow: hidden;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            scroll-snap-align: start;
        }
        .chatbot-dish-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(166, 25, 25, 0.18);
            border-color: #A61919;
        }
        .chatbot-dish-img-wrap {
            position: relative;
            width: 100%;
            height: 110px;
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
            font-size: 0.85rem;
            font-weight: 700;
            color: #1a1a1a;
            line-height: 1.25;
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.1em;
        }
        .chatbot-dish-card:hover .chatbot-dish-name {
            color: #A61919;
        }
        .chatbot-dish-price {
            font-size: 0.9rem;
            font-weight: 700;
            color: #B88A20;
            margin-bottom: 6px;
        }
        .chatbot-dish-btn {
            margin-top: auto;
            font-size: 0.75rem;
            font-weight: 600;
            color: #A61919;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 4px;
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
            font-size: 0.84rem;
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

        .chat-input { display: flex; gap: 8px; padding: 14px; border-top: 1px solid #e5e7eb; background: #fafafa; }
        .chat-input input { flex: 1; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.95rem; outline: none; }
        .chat-input input:focus { border-color: #2563eb; }
        .chat-input button { padding: 10px 20px; background: #2563eb; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: background 0.2s; }
        .chat-input button:hover { background: #1d4ed8; }
        .chat-input button:disabled { background: #93c5fd; cursor: not-allowed; }
    </style>
</head>
<body>
    <div class="chat">
        <div class="chat-header">
            <strong>Trợ lý ảo Nhà Hàng</strong>
            <button type="button" id="reset">Cuộc trò chuyện mới</button>
        </div>
        <div id="messages">
            <div class="msg bot">Xin chào! Mình là trợ lý ảo của nhà hàng. Mình có thể giúp gì cho bạn?</div>
        </div>
        <form id="chat-form" class="chat-input" onsubmit="return false;">
            <input id="input" type="text" placeholder="Nhập câu hỏi..." maxlength="1000" autocomplete="off">
            <button id="send" type="submit">Gửi</button>
        </form>
    </div>

<script>
    const box = document.getElementById('messages');
    const input = document.getElementById('input');
    const btn = document.getElementById('send');
    const form = document.getElementById('chat-form');
    const tokenMeta = document.querySelector('meta[name="csrf-token"]');
    const token = tokenMeta ? tokenMeta.getAttribute('content') : '';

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

    function addMsg(text, who, dishes = [], reservation = null) {
        const div = document.createElement('div');
        const isBot = who !== 'user';
        const hasDishes = isBot && dishes && dishes.length > 0;

        div.className = 'msg ' + (isBot ? 'bot' : 'user') + (hasDishes ? ' msg-with-dishes' : '');

        // 1. Đưa thông tin trả lời ra trước
        const textDiv = document.createElement('div');
        textDiv.className = 'msg-content';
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

        box.appendChild(div);
        box.scrollTop = box.scrollHeight;
        return div;
    }

    async function loadHistory() {
        try {
            const res = await fetch("{{ route('chatbot') }}", {
                headers: {
                    'Accept': 'application/json'
                }
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.messages && data.messages.length > 0) {
                box.innerHTML = '';
                data.messages.forEach(m => {
                    addMsg(m.message, m.role === 'user' ? 'user' : 'bot', m.dishes || [], m.reservation || null);
                });
            }
        } catch (e) {}
    }

    async function postJson(url, body) {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify(body)
        });
        const data = await res.json().catch(() => ({}));
        return { status: res.status, data };
    }

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        e.stopPropagation();

        const text = input.value.trim();
        if (!text) return;

        addMsg(text, 'user');
        input.value = '';
        btn.disabled = true;

        const waiting = addMsg('Đang trả lời...', 'bot');

        try {
            const { status, data } = await postJson("{{ route('chatbot.send') }}", { message: text });
            waiting.innerHTML = '';

            if (status === 429) {
                const textDiv = document.createElement('div');
                textDiv.className = 'msg-content';
                textDiv.textContent = 'Bạn gửi hơi nhanh, đợi một chút rồi hỏi tiếp nhé.';
                waiting.appendChild(textDiv);
            } else if (status === 419) {
                const textDiv = document.createElement('div');
                textDiv.className = 'msg-content';
                textDiv.textContent = 'Phiên làm việc đã hết hạn, bạn tải lại trang nhé.';
                waiting.appendChild(textDiv);
            } else {
                const dishes = data.dishes || [];
                const reservation = data.reservation || null;

                // 1. Đưa thông tin trả lời ra trước
                const textDiv = document.createElement('div');
                textDiv.className = 'msg-content';
                textDiv.innerHTML = renderBotText(data.reply || data.message || 'Có lỗi xảy ra, bạn thử lại nhé.');
                waiting.appendChild(textDiv);

                // 2. Sau đó mới hiển thị hình ảnh các món ăn bên dưới thông tin
                if (dishes.length > 0) {
                    waiting.classList.add('msg-with-dishes');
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
            textDiv.className = 'msg-content';
            textDiv.textContent = 'Không kết nối được máy chủ.';
            waiting.appendChild(textDiv);
        } finally {
            btn.disabled = false;
            box.scrollTop = box.scrollHeight;
            input.focus();
        }
    });

    document.getElementById('reset').addEventListener('click', async function() {
        await postJson("{{ route('chatbot.reset') }}", {});
        box.innerHTML = '';
        addMsg('Xin chào! Mình là trợ lý ảo của nhà hàng. Mình có thể giúp gì cho bạn?', 'bot');
    });

    loadHistory();
</script>
</body>
</html>