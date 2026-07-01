(function (document) {
    "use strict";

    var button = document.querySelector("[data-ai-chat-toggle]");
    var panel = document.querySelector("[data-ai-chat-panel]");
    var form = document.querySelector("[data-ai-chat-form]");
    var input = document.querySelector("[data-ai-chat-input]");
    var messages = document.querySelector("[data-ai-chat-messages]");

    if (!button || !panel || !form || !input || !messages) {
        return;
    }

    function appendMessage(text, type) {
        var node = document.createElement("div");
        node.className = "ai-message" + (type === "user" ? " ai-message--user" : "");
        node.textContent = text;
        messages.appendChild(node);
        messages.scrollTop = messages.scrollHeight;
    }

    button.addEventListener("click", function () {
        panel.classList.toggle("is-open");
    });

    form.addEventListener("submit", function (event) {
        event.preventDefault();
        var text = input.value.trim();
        if (!text) {
            return;
        }

        appendMessage(text, "user");
        input.value = "";

        var body = new FormData();
        body.append("message", text);

        window.RoyalSuitApi.request(panel.getAttribute("data-ai-chat-endpoint") || "ai-chat.php", {
            method: "POST",
            body: body
        })
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                appendMessage(data.answer || "Не удалось получить ответ.", "bot");
            })
            .catch(function () {
                appendMessage("Сервис временно недоступен.", "bot");
            });
    });
})(document);
