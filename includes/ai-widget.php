<button class="ai-chat-button" type="button" data-ai-chat-toggle aria-label="ИИ-консультант Royal Suit">ИИ</button>
<section class="ai-chat" data-ai-chat-panel data-ai-chat-endpoint="<?= e(base_url('ai-chat.php')) ?>" aria-label="ИИ-консультант Royal Suit">
    <div class="ai-chat__header">ИИ-консультант Royal Suit</div>
    <div class="ai-chat__messages" data-ai-chat-messages>
        <div class="ai-message">Здравствуйте. Помогу подобрать костюм под событие, размер и стиль.</div>
    </div>
    <form class="ai-chat__form" data-ai-chat-form>
        <input type="text" data-ai-chat-input name="message" placeholder="Ваш вопрос" autocomplete="off">
        <button type="submit">Спросить</button>
    </form>
</section>
