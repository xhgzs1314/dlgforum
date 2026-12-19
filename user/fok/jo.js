document.addEventListener('contextmenu', function (event) {
    event.preventDefault();
}, false);

(function () {
    function dgToken() {
        return window.DG_TOKEN || '';
    }
    function submitForm(url, data) {
        var form = document.createElement('form');
        form.setAttribute('method', 'POST');
        form.setAttribute('action', url);
        form.setAttribute('style', 'display:none;');
        for (var key in data) {
            if (!data.hasOwnProperty(key)) continue;
            var input = document.createElement('input');
            input.setAttribute('type', 'hidden');
            input.setAttribute('name', key);
            input.setAttribute('value', data[key]);
            form.appendChild(input);
        }
        document.body.appendChild(form);
        form.submit();
    }
    window.man_givenew = function (pages, search_type, tag) {
        var data = {
            token: dgToken(),
            search_p: search_type,
            page: pages
        };
        if (tag) data.tag = tag;
        submitForm(window.DG_SEARCH_ACTION || 'callsearch.php', data);
    };
    window.man_givenew2 = function (search_type, search_content, tag) {
        var data = {
            token: dgToken(),
            id: search_type,
            search_content: search_content
        };
        if (tag) data.tag = tag;
        submitForm('gctdxq.php', data);
    };
})();
