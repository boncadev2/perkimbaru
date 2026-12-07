(() => {
    const csrf = document.querySelector('meta[name="csrf-token"]');
    if (!csrf || !csrf.content) return;
    const token = csrf.content;
    const field = csrf.dataset.field;

    function needsToken(method, url) {
        if (String(method).toUpperCase() !== 'POST') return false;
        return new URL(url || location.href, location.href).origin === location.origin;
    }

    const open = XMLHttpRequest.prototype.open;
    XMLHttpRequest.prototype.open = function (method, url, ...options) {
        open.call(this, method, url, ...options);
        if (needsToken(method, url)) this.setRequestHeader('X-CSRF-Token', token);
    };

    if (window.fetch) {
        const fetchRequest = window.fetch.bind(window);
        window.fetch = function (resource, options) {
            const url = resource instanceof Request ? resource.url : resource;
            const method = options?.method || (resource instanceof Request ? resource.method : 'GET');
            if (!needsToken(method, url)) return fetchRequest(resource, options);

            const request = new Request(resource, options);
            const headers = new Headers(request.headers);
            headers.set('X-CSRF-Token', token);
            return fetchRequest(new Request(request, { headers }));
        };
    }

    function addFormToken(form, submitter) {
        if (!needsToken(submitter?.getAttribute('formmethod') || form.method,
            submitter?.getAttribute('formaction') || form.action)) return;

        let input = form.querySelector('input[name="' + CSS.escape(field) + '"]');
        if (!input) {
            input = document.createElement('input');
            input.type = 'hidden';
            input.name = field;
            form.appendChild(input);
        }
        input.value = token;
    }

    document.addEventListener('submit', event => {
        if (event.target instanceof HTMLFormElement) addFormToken(event.target, event.submitter);
    }, true);

    const submit = HTMLFormElement.prototype.submit;
    HTMLFormElement.prototype.submit = function () {
        addFormToken(this);
        return submit.call(this);
    };
})();
