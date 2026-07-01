(function (window) {
    "use strict";

    window.RoyalSuitApi = {
        request: function (url, options) {
            return fetch(url, Object.assign({
                headers: {
                    "X-Requested-With": "XMLHttpRequest"
                }
            }, options || {}));
        }
    };
})(window);
