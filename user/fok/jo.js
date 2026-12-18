document.addEventListener('contextmenu', function(event) {
    event.preventDefault(); 
    
}, false);
var man_givenew = function subimt_request(pages, search_type) {
    var url = 'callsearch.php';
    var data = {
        'page': pages ,
        'search_p': search_type,
        'token':'yhalpomxhys0183'
    };
    const form = document.createElement('form');
    form.setAttribute('method', 'POST');
    form.setAttribute('action', url);
    form.setAttribute('style', 'display:none;'); 
    for (const key in data) {
        const input = document.createElement('input');
        input.setAttribute('type', 'hidden');
        input.setAttribute('name', key);
        input.setAttribute('value', data[key]);
        form.appendChild(input);
    }
    document.body.appendChild(form);
    form.submit();
}