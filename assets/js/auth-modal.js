(function (document, window) {
    "use strict";

    var modal = document.querySelector("[data-auth-modal]");
    if (!modal) {
        return;
    }

    var panels = modal.querySelectorAll("[data-auth-panel]");
    var openButtons = document.querySelectorAll("[data-auth-open]");
    var closeButtons = modal.querySelectorAll("[data-auth-close]");
    var switchButtons = modal.querySelectorAll("[data-auth-switch]");
    var forms = modal.querySelectorAll("[data-auth-form]");

    function activePanel(name) {
        panels.forEach(function (panel) {
            var isActive = panel.getAttribute("data-auth-panel") === name;
            panel.classList.toggle("is-active", isActive);
            if (isActive) {
                var firstInput = panel.querySelector("input");
                if (firstInput) {
                    setTimeout(function () { firstInput.focus(); }, 120);
                }
            }
        });
    }

    function openModal(name) {
        activePanel(name || "login");
        modal.hidden = false;
        modal.classList.add("is-open");
        modal.setAttribute("aria-hidden", "false");
        document.body.classList.add("auth-modal-lock");
    }

    function closeModal() {
        modal.classList.remove("is-open");
        modal.setAttribute("aria-hidden", "true");
        document.body.classList.remove("auth-modal-lock");
        window.setTimeout(function () {
            if (!modal.classList.contains("is-open")) {
                modal.hidden = true;
            }
        }, 220);
    }

    function showMessage(form, message, isError) {
        var box = form.querySelector("[data-auth-message]");
        if (!box) {
            return;
        }
        box.textContent = message || "";
        box.classList.toggle("is-visible", Boolean(message));
        box.classList.toggle("is-error", Boolean(isError));
    }

    openButtons.forEach(function (button) {
        button.addEventListener("click", function (event) {
            event.preventDefault();
            openModal(button.getAttribute("data-auth-open") || "login");
        });
    });

    closeButtons.forEach(function (button) {
        button.addEventListener("click", closeModal);
    });

    switchButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            activePanel(button.getAttribute("data-auth-switch") || "login");
        });
    });

    forms.forEach(function (form) {
        form.addEventListener("submit", function (event) {
            event.preventDefault();
            showMessage(form, "", false);

            var submit = form.querySelector("button[type='submit']");
            if (submit) {
                submit.disabled = true;
            }

            fetch(form.action, {
                method: "POST",
                body: new FormData(form),
                headers: {
                    "X-Requested-With": "XMLHttpRequest"
                }
            })
                .then(function (response) {
                    return response.json();
                })
                .then(function (data) {
                    if (data.success) {
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        } else {
                            showMessage(form, data.message || "Готово.", false);
                        }
                    } else {
                        showMessage(form, data.message || "Проверьте данные формы.", true);
                    }
                })
                .catch(function () {
                    showMessage(form, "Не удалось отправить форму. Проверьте подключение к серверу.", true);
                })
                .finally(function () {
                    if (submit) {
                        submit.disabled = false;
                    }
                });
        });
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && modal.classList.contains("is-open")) {
            closeModal();
        }
    });

    var params = new URLSearchParams(window.location.search);
    if (params.has("auth")) {
        openModal(params.get("auth") || "login");
    }
})(document, window);
