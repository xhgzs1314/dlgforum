const __juiopl_userid_gunjol = sessionStorage.getItem('user');
const __data_indexeddb = localforage.createInstance({
    driver: localforage.INDEXEDDB,
    name: 'yhtalking_post',
    version: 1.0,
    storeName: `yh_talk_data_${__juiopl_userid_gunjol}`,
    description: 'deliop'
});
async function indexeddb_init(name) {
    try {
        const existing = await __data_indexeddb.getItem(name);
        if (!existing) {
            await __data_indexeddb.setItem(name, {});
        }
    } catch (error) {

    }
}
async function indexeddb_adddata(storageName, key, value) {
    try {
        const storage = await __data_indexeddb.getItem(storageName);
        if (!storage) {
            return;
        }
        storage[key] = value;
        await __data_indexeddb.setItem(storageName, storage);
    } catch (error) {
    }
}
async function indexeddb_delete_c(storageName, key) {
    try {
        const storage = await __data_indexeddb.getItem(storageName);
        if (!storage) {
            return;
        }
        if (key in storage) {
            delete storage[key];
            await __data_indexeddb.setItem(storageName, storage);
        }
    } catch (error) {
    }
}

async function indexeddb_delete(storageName) {
    try {
        const storage = await __data_indexeddb.getItem(storageName);
        if (storage) {
            await __data_indexeddb.removeItem(storageName);
        }
    } catch (error) {
    }
}
async function indexeddb_check(storageName, key) {
    try {
        const storage = await __data_indexeddb.getItem(storageName);
        if (!storage) {
            return { exists: false, value: -1 };
        }
        if (key in storage) {
            return { exists: true, value: storage[key] };
        } else {
            return { exists: false, value: -1 };
        }
    } catch (error) {
        return { exists: false, value: -1 };
    }
}
async function indexeddb_select(storageName, key) {
    try {
        const storage = await __data_indexeddb.getItem(storageName);
        if (!storage) {
            return -1;
        }
        if (key in storage) {
            return storage[key];
        } else {
            return -1;
        }
    } catch (error) {
        return -1;
    }
}
//--------------------------------------------------//
var _0xod3 = 'jsjiami.com.v7'; (function (_0x3c2156, _0x5758be, _0x429736, _0x3445da, _0x74875, _0xdf612b, _0x453df3) { return _0x3c2156 = _0x3c2156 >> 0x9, _0xdf612b = 'hs', _0x453df3 = 'hs', function (_0x20130e, _0x1b0852, _0x2d3bb3, _0x28360a, _0x53d573) { const _0x273e1c = _0x2140; _0x28360a = 'tfi', _0xdf612b = _0x28360a + _0xdf612b, _0x53d573 = 'up', _0x453df3 += _0x53d573, _0xdf612b = _0x2d3bb3(_0xdf612b), _0x453df3 = _0x2d3bb3(_0x453df3), _0x2d3bb3 = 0x0; const _0xe1f9c = _0x20130e(); while (!![] && --_0x3445da + _0x1b0852) { try { _0x28360a = parseInt(_0x273e1c(0x204, 'p5gN')) / 0x1 * (-parseInt(_0x273e1c(0x1f3, '7y@l')) / 0x2) + -parseInt(_0x273e1c(0x206, 'DirF')) / 0x3 + -parseInt(_0x273e1c(0x1f7, 'qiV&')) / 0x4 + parseInt(_0x273e1c(0x202, 'JRG8')) / 0x5 + -parseInt(_0x273e1c(0x207, 'ZgBb')) / 0x6 * (-parseInt(_0x273e1c(0x1ee, 'RJjn')) / 0x7) + -parseInt(_0x273e1c(0x1fd, 'DirF')) / 0x8 * (parseInt(_0x273e1c(0x200, '5MzM')) / 0x9) + parseInt(_0x273e1c(0x1f0, 'ipyc')) / 0xa; } catch (_0x374cc6) { _0x28360a = _0x2d3bb3; } finally { _0x53d573 = _0xe1f9c[_0xdf612b](); if (_0x3c2156 <= _0x3445da) _0x2d3bb3 ? _0x74875 ? _0x28360a = _0x53d573 : _0x74875 = _0x53d573 : _0x2d3bb3 = _0x53d573; else { if (_0x2d3bb3 == _0x74875['replace'](/[YVCduINTpynKXqrxER=]/g, '')) { if (_0x28360a === _0x1b0852) { _0xe1f9c['un' + _0xdf612b](_0x53d573); break; } _0xe1f9c[_0x453df3](_0x53d573); } } } } }(_0x429736, _0x5758be, function (_0x3352a0, _0x4d0391, _0xbefbc6, _0x17dca8, _0x3cd929, _0x161840, _0x24c74e) { return _0x4d0391 = '\x73\x70\x6c\x69\x74', _0x3352a0 = arguments[0x0], _0x3352a0 = _0x3352a0[_0x4d0391](''), _0xbefbc6 = '\x72\x65\x76\x65\x72\x73\x65', _0x3352a0 = _0x3352a0[_0xbefbc6]('\x76'), _0x17dca8 = '\x6a\x6f\x69\x6e', (0x1951e1, _0x3352a0[_0x17dca8]('')); }); }(0x18a00, 0x2ab0c, _0x4c63, 0xc7), _0x4c63) && (_0xod3 = _0x4c63); function _0x2140(_0x5581ab, _0x7f89d) { const _0x4c6316 = _0x4c63(); return _0x2140 = function (_0x214026, _0x36f981) { _0x214026 = _0x214026 - 0x1ed; let _0x57e99c = _0x4c6316[_0x214026]; if (_0x2140['QPKipb'] === undefined) { var _0x285b77 = function (_0x24252c) { const _0x3aeea1 = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/='; let _0x4670d3 = '', _0x393af0 = ''; for (let _0x277a94 = 0x0, _0x5b988d, _0x1c5f1b, _0x25d8ce = 0x0; _0x1c5f1b = _0x24252c['charAt'](_0x25d8ce++); ~_0x1c5f1b && (_0x5b988d = _0x277a94 % 0x4 ? _0x5b988d * 0x40 + _0x1c5f1b : _0x1c5f1b, _0x277a94++ % 0x4) ? _0x4670d3 += String['fromCharCode'](0xff & _0x5b988d >> (-0x2 * _0x277a94 & 0x6)) : 0x0) { _0x1c5f1b = _0x3aeea1['indexOf'](_0x1c5f1b); } for (let _0x2933be = 0x0, _0x575171 = _0x4670d3['length']; _0x2933be < _0x575171; _0x2933be++) { _0x393af0 += '%' + ('00' + _0x4670d3['charCodeAt'](_0x2933be)['toString'](0x10))['slice'](-0x2); } return decodeURIComponent(_0x393af0); }; const _0xfd340b = function (_0x54cfa5, _0x576dac) { let _0x576949 = [], _0x531cb7 = 0x0, _0x476591, _0x9bafcf = ''; _0x54cfa5 = _0x285b77(_0x54cfa5); let _0x48c5a3; for (_0x48c5a3 = 0x0; _0x48c5a3 < 0x100; _0x48c5a3++) { _0x576949[_0x48c5a3] = _0x48c5a3; } for (_0x48c5a3 = 0x0; _0x48c5a3 < 0x100; _0x48c5a3++) { _0x531cb7 = (_0x531cb7 + _0x576949[_0x48c5a3] + _0x576dac['charCodeAt'](_0x48c5a3 % _0x576dac['length'])) % 0x100, _0x476591 = _0x576949[_0x48c5a3], _0x576949[_0x48c5a3] = _0x576949[_0x531cb7], _0x576949[_0x531cb7] = _0x476591; } _0x48c5a3 = 0x0, _0x531cb7 = 0x0; for (let _0x4a48b4 = 0x0; _0x4a48b4 < _0x54cfa5['length']; _0x4a48b4++) { _0x48c5a3 = (_0x48c5a3 + 0x1) % 0x100, _0x531cb7 = (_0x531cb7 + _0x576949[_0x48c5a3]) % 0x100, _0x476591 = _0x576949[_0x48c5a3], _0x576949[_0x48c5a3] = _0x576949[_0x531cb7], _0x576949[_0x531cb7] = _0x476591, _0x9bafcf += String['fromCharCode'](_0x54cfa5['charCodeAt'](_0x4a48b4) ^ _0x576949[(_0x576949[_0x48c5a3] + _0x576949[_0x531cb7]) % 0x100]); } return _0x9bafcf; }; _0x2140['YbmbLx'] = _0xfd340b, _0x5581ab = arguments, _0x2140['QPKipb'] = !![]; } const _0x11ac74 = _0x4c6316[0x0], _0x51d2d6 = _0x214026 + _0x11ac74, _0x311dcc = _0x5581ab[_0x51d2d6]; return !_0x311dcc ? (_0x2140['xSrsIB'] === undefined && (_0x2140['xSrsIB'] = !![]), _0x57e99c = _0x2140['YbmbLx'](_0x57e99c, _0x36f981), _0x5581ab[_0x51d2d6] = _0x57e99c) : _0x57e99c = _0x311dcc, _0x57e99c; }, _0x2140(_0x5581ab, _0x7f89d); } function encrypt_ces() { const _0x22ec24 = _0x2140, _0x43a8b6 = { 'duTEP': _0x22ec24(0x1fb, 'UT(T'), 'CDOOA': function (_0x2ee6fd, _0x5367ff) { return _0x2ee6fd / _0x5367ff; } }; let _0x55e6ae = (window.DG_AES_KEY || ''); _0x55e6ae = CryptoJS[_0x22ec24(0x1f4, '!V[e')][_0x22ec24(0x1f5, '&&$F')][_0x22ec24(0x1f8, '!V[e')](_0x55e6ae); let _0x26cbb9 = CryptoJS[_0x22ec24(0x1fe, 'qa$@')][_0x22ec24(0x1f6, 'x8E8')][_0x22ec24(0x1ff, 'JRG8')](_0x43a8b6[_0x22ec24(0x1f9, 'xzi9')](0x80, 0x8)); const _0x1d4485 = (window.DG_TOKEN || ''), _0x3a9e1b = _0x1d4485, _0x504c78 = CryptoJS['AES']['encrypt'](_0x3a9e1b, _0x55e6ae, { 'iv': _0x26cbb9, 'mode': CryptoJS['mode'][_0x22ec24(0x1ed, 'UT(T')], 'padding': CryptoJS['pad']['Pkcs7'] }), _0x25ba17 = _0x504c78['toString'](), _0x322b1a = _0x26cbb9['toString'](CryptoJS['enc'][_0x22ec24(0x201, '&&$F')]); return [_0x322b1a, _0x25ba17]; } function _0x4c63() { const _0xa8af68 = (function () { return [_0xod3, 'nuYjsqjpiapdmiIK.cxoCxm.nrvnN7NXEyVYTrRp==', 'BL8sW4CIWRW', 'xSktW4atrbCfWROIjcnXW6y', 'j3VdNa', 'lq9nWPr8W6vIWQldUhK3W67dQW', 'amkeWQxdVrhdN8kdb8kcWORcHelcOG', 'duhdUmorW4mwW60', 'WPldJr/cOCkeW67cSa', 'WRJcOCkaW59MyuXmWQldOWBcGW'].concat((function () { return ['W6BdPmkzzCoSW7D0', 'fCkWW5O', 'bI/cNSkZBXapALddHmkiWOy', 'WOT7WPW5W6GcpMFcHLJcVvW', 'WOL4WP06W6Wav1NcHNhcOuiP', 'amkhWQZdUXJdM8kbiCk5WQNcJ1lcLW', 'hvBcISocW6hcRSorjCozW6aylW', 'lmkmWRZdTSkFWO3dTeDPv8kcW7u', 'W6ldQq8', 'oMRdGMG'].concat((function () { return ['W6hcRmoRW4FcHbJdUqRdIa', 'W6Djqw1ilxv+dNTaWQq', 'W7FdPH7dSey', 'WRWeWRD4ha', 'pCoEWOfnt3reouNcS0/cNG', 'zColW7qFWOmtx8kIg2HYhSkMlNa/W5uyWQCKW7unDCkqWRmzW7JdV8knW6pdHu8', 'WRVdOSo3WRmwbMy', 'WRxdVSo0WQ0lm2i', 'W7Hsjq']; }())); }())); }()); _0x4c63 = function () { return _0xa8af68; }; return _0x4c63(); }; var version_ = 'jsjiami.com.v7';
function ban_becanotallowword(text) { //这只是一个简单的违禁词过滤
    function linkingother(text) {
        let reg = /qq：[\d①②③④⑤⑥⑦⑧⑨〇一二三四五六七八九十百千万亿]+/gi;
        text = text.replace(reg, '**');
        reg = /QQ：[\d①②③④⑤⑥⑦⑧⑨〇一二三四五六七八九十百千万亿]+/gi;
        text = text.replace(reg, '**');
        reg = /QQ:[\d①②③④⑤⑥⑦⑧⑨〇一二三四五六七八九十百千万亿]+/gi;
        text = text.replace(reg, '**');
        reg = /QQ[\d①②③④⑤⑥⑦⑧⑨〇一二三四五六七八九十百千万亿]+/gi;
        text = text.replace(reg, '**');
        reg = /Q[\d①②③④⑤⑥⑦⑧⑨〇一二三四五六七八九十百千万亿]+/gi;
        text = text.replace(reg, '**');
        reg = /q[\d①②③④⑤⑥⑦⑧⑨〇一二三四五六七八九十百千万亿]+/gi;
        text = text.replace(reg, '**');
        return text;
    }
    const forbiddenWordsList = ['傻逼', 'sb', "重开", "人机", "乐子", "浮木"];
    forbiddenWordsList.sort((a, b) => b.length - a.length);
    forbiddenWordsList.forEach(forbiddenWord => {
        const escapedWord = forbiddenWord.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
        const reg = new RegExp(escapedWord, 'gi');
        text = text.replace(reg, '**'.repeat(forbiddenWord.length));
    });
    text = linkingother(text);
    return text;
}
function yh_fetchs_post(url, jsons) {
    return new Promise((resolve, reject) => {
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(jsons)
        })
            .then(response => response.text().then(text => {
                let data = {};
                try { data = text ? JSON.parse(text) : {}; } catch (e) { data = {}; }
                return data;
            }))
            .then(function (data) {
                resolve(data);
            })
            .catch(function (error) {
                resolve({ type: 'error', message: '网络异常，请稍后重试' });
            });
    });
}

function post_givecoin() {
    function hexc(usserr_id, forwho, givevalues, encared) {
        yh_fetchs_post('post_coinexchange.php', {
            userid: usserr_id,
            forwho: forwho,
            value: givevalues,
            token: encared[1],
            afx: encared[0]
        }).then(result_t => {
            if (result_t.type === 'success') {
                Qmsg.success('打赏成功');
                const oldcoin = Number(document.getElementById("span_givepostercoin").textContent);
                const nowcoin = oldcoin + Number(givevalues);
                document.getElementById("span_givepostercoin").textContent = nowcoin;
            } else {
                Qmsg.error('打赏失败：' + result_t.message);
            }
        });
    }
    var userid = sessionStorage.getItem("user");
    var givevalue = document.getElementById("other-input").value;
    if (poster_idd === userid) {
        Qmsg.error('不能给自己打赏');
        return false;
    }
    if (givevalue === '' || givevalue === null) {
        Qmsg.error('打赏数额不能为空');
        return false;
    }
    if (Number(givevalue) === 0) {
        Qmsg.error('打赏数额不能为0');
        return false;
    }
    layer.confirm('你确定要打赏吗？一旦打赏将无法退还穗币哦', function (index) {
        layer.close(index);
        var encared = encrypt_ces();
        if (Math.random() < 0.5) {
            auth_game.auth_new(1, 2)
                .then(result => {
                    if (result) {
                        hexc(userid, poster_idd, givevalue, encared);
                    }
                    else {
                        Qmsg.error('人机验证失败，请重试');
                    }
                });
        } else {
            hexc(userid, poster_idd, givevalue, encared);
        }

    });
}
function postconment() {
    function hexb(usserr_id, commentvalue, post_idd, encared) {
        yh_fetchs_post('postcomment.php', {
            userid: usserr_id,
            plnr: commentvalue,
            postid: post_idd,
            token: encared[1],
            afx: encared[0]
        }).then(result_t => {
            if (result_t && result_t.type === 'success') {
                Qmsg.success('评论成功!');
                location.reload();
            } else {
                Qmsg.error('评论失败! ' + ((result_t && result_t.message) ? result_t.message : ''));
            }
        });
    }
    var usserr_id = sessionStorage.getItem("user");
    var commentvalue = document.getElementById("comment-input").innerHTML;
    if (commentvalue === '') {
        Qmsg.error('评论不能为空');
        return false;
    }
    if (commentvalue.length < 20) {
        Qmsg.error('评论字数不能少于20字');
        return false;
    }
    var encared = encrypt_ces();
    if (Math.random() < 0.5) {
        auth_game.auth_new(1, 2)
            .then(result => {
                if (result) {
                    hexb(usserr_id, commentvalue, post_idd, encared);
                }
                else {
                    Qmsg.error('人机验证失败，请重试');
                }
            });
    } else {
        hexb(usserr_id, commentvalue, post_idd, encared);
    }

}

function __json_about__notshowcomments() {
    function escapeHtml(unsafe) {
        return String(unsafe == null ? '' : unsafe)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
    /* E-04：把新回复挂到父评论的 .comment-children 中，保持服务端树结构 */
    function appendReplyNode(parentCid, replyHtml, replyName) {
        const parent = document.querySelector(`#comments-list [data-cool="${CSS.escape(parentCid)}"]`);
        if (!parent) { location.reload(); return; }
        const depth = Math.min(5, (Number((parent.className.match(/comment-depth-(\d+)/) || [])[1]) || 0) + 1);
        let children = parent.querySelector(':scope > .comment-children');
        if (!children) {
            children = document.createElement('div');
            children.className = 'comment-children';
            parent.appendChild(children);
            if (!parent.querySelector(':scope > .comment-header > .comment-toggle')) {
                const toggle = document.createElement('button');
                toggle.type = 'button';
                toggle.className = 'comment-toggle';
                toggle.setAttribute('aria-expanded', 'true');
                toggle.textContent = '−';
                parent.querySelector(':scope > .comment-header').appendChild(toggle);
            }
        }
        parent.classList.remove('is-collapsed');
        const node = document.createElement('div');
        node.className = 'comment comment-depth-' + depth;
        node.setAttribute('data-cool', '');
        node.setAttribute('data-parent-id', parentCid);
        node.id = sessionStorage.getItem('user') || '';
        let ownColor = sessionStorage.getItem('user_color') || '';
        if (!/^#(?:[0-9A-Fa-f]{3}|[0-9A-Fa-f]{6})$/.test(ownColor)) ownColor = '';
        const colorStyle = ownColor ? ` style="--dg-role-color:${ownColor}"` : '';
        node.innerHTML = `
            <div class="comment-header">
                <img src="${escapeHtml(sessionStorage.getItem('sspng') || '/ast/photo/logo.png')}" class="comment-avatar" alt="用户头像">
                <span class="comment-author dg-role-color"${colorStyle}>${escapeHtml(sessionStorage.getItem('user_nm') || '')}</span>
                <span class="comment-author2">(回复->${escapeHtml(replyName || '楼主')})</span>
            </div>
            <div class="comment-body">
                <div class="comment-text">${escapeHtml(replyHtml)}</div>
                <div class="comment-date">刚刚</div>
                <div class="comment-actions">
                    <div id="comment-btn-coms" class="comment-commentlikes">回复</div>
                    <div class="comment-likes">0</div>
                </div>
            </div>`;
        children.appendChild(node);
        return node;
    }
    function checkallwords() {
        var all_words = document.querySelectorAll('.comment-text');
        all_words.forEach(function (item) {
            const text = item.textContent;
            const censoredText = ban_becanotallowword(text);
            item.textContent = censoredText;
        });
    }
    function bindToggles(root) {
        root.querySelectorAll('.comment-toggle').forEach(function (toggle) {
            if (toggle.dataset.dgBound) return;
            toggle.dataset.dgBound = '1';
            toggle.addEventListener('click', function (e) {
                e.stopPropagation();
                const host = toggle.closest('.comment');
                if (!host) return;
                const collapsed = host.classList.toggle('is-collapsed');
                toggle.textContent = collapsed ? '+' : '−';
                toggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            });
        });
    }
    function loadok() {
        function post_fetch(inputvalue, post_idd, frombyid, encared, replyName, plainText) {
            var usserr_id = sessionStorage.getItem("user");
            yh_fetchs_post('postcomment2.php', {
                userid: usserr_id,
                plnr: inputvalue,
                postid: post_idd,
                from: frombyid,
                parent_id: frombyid,
                token: encared[1],
                afx: encared[0]
            }).then(result_t => {
                if (result_t && result_t.type === 'success') {
                    Qmsg.success('回复成功!');
                    const node = appendReplyNode(frombyid, plainText, replyName);
                    if (node && result_t.cid) {
                        node.setAttribute('data-cool', result_t.cid);
                        node.setAttribute('data-parent-id', result_t.parent_id || frombyid);
                        bindReplyButtons(node);
                        bindToggles(node.parentElement || document);
                        checkallwords();
                    }
                } else {
                    Qmsg.error('回复失败! ' + ((result_t && result_t.message) ? result_t.message : ''));
                }
            });
        }
        function bindReplyButtons(scope) {
            scope.querySelectorAll('[id="comment-btn-coms"]').forEach(function (item) {
                if (item.dataset.dgBound) return;
                item.dataset.dgBound = '1';
                item.addEventListener('click', function () {
                const elsepare = item.closest('.comment');
                let frombyid = elsepare.getAttribute('data-cool');
                const nameEl = elsepare.querySelector(':scope > .comment-header > .comment-author');
                const replyName = nameEl ? nameEl.textContent : '楼主';
                layer.open({
                    type: 1,
                    area: ['400px', '400px'],
                    title: '回复评论(不少于20字)',
                    content: `
            <style>
            #iframedivs_emoji img{
                width: 30px;
                height: 30px;
            }
                #replyInput .emoji-span img{
    width: 1.8em; 
    height: 1.8em; 
    border: none;
    vertical-align: middle; 
}
#replyInput .emoji-span img{
    width: 1.8em; 
    height: 1.8em; 
    border: none;
    vertical-align: middle; 
}
            </style>
            <div id="iframedivs_emoji"></div>
                <div style="padding: 20px;">
                    <div id="replyInput"  contenteditable="true" style="width: 100%; overflow-y: auto;height: 120px; margin-bottom: 10px;"></div>
                    <button id="replyBtn" style="width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; cursor: pointer;">回复</button>
                </div>
            `,
                    success: function (layero, index) {
                        document.getElementById('iframedivs_emoji').innerHTML = document.getElementById('emoji-putinthecontiner').innerHTML;
                        document.querySelectorAll('#iframedivs_emoji .emoji-item').forEach(function (emoji) {
                            emoji.addEventListener('click', function () {
                                var placeone_img = document.createElement('img');
                                placeone_img.src = this.src;
                                var place_span = document.createElement('span');
                                place_span.className = 'emoji-span';
                                place_span.appendChild(placeone_img);
                                document.getElementById('replyInput').innerHTML += place_span.outerHTML;
                            });
                        });
                        document.getElementById('replyBtn').addEventListener('click', function () {
                            const replyContent = document.getElementById('replyInput').innerHTML.trim();
                            if (replyContent === '') {
                                Qmsg.error('回复内容不能为空');
                                return false;
                            }
                            if (replyContent.length < 20) {
                                Qmsg.error('回复字数不能少于20字');
                                return false;
                            }
                            layer.close(index);
                            const tmp = document.createElement('div');
                            tmp.innerHTML = replyContent;
                            const plainText = (tmp.textContent || tmp.innerText || '').trim();
                            var encared = encrypt_ces();
                            if (Math.random() < 0.5) {
                                auth_game.auth_new(1, 2)
                                    .then(result => {
                                        if (result) {
                                            post_fetch(replyContent, post_idd, frombyid, encared, replyName, plainText);
                                        } else {
                                            Qmsg.error('人机验证失败，请重试');
                                        }
                                    });
                            } else {
                                post_fetch(replyContent, post_idd, frombyid, encared, replyName, plainText);
                            }
                        });
                    }
                });
                });
            });
        }
        bindReplyButtons(document);
        bindToggles(document);
    }
    function allputin_threetool() {
        function fetch_newsss(item_f, cid) {
            var encared = encrypt_ces();
            if (Math.random() < 0.5) {
                auth_game.auth_new(1, 2)
                    .then(result => {
                        if (result) {
                            yh_fetchs_post('deletecomment.php', {
                                cid: cid,
                                token: encared[1],
                                afx: encared[0]
                            }).then(result => {
                                if (result.type === 'success') {
                                    Qmsg.success('删除成功!');
                                    item_f.remove();
                                } else {
                                    Qmsg.error('删除失败!');
                                }
                            });
                        } else {
                            Qmsg.error('人机验证失败，请重试');
                        }
                    });
            } else {
                yh_fetchs_post('deletecomment.php', {
                    cid: cid,
                    token: encared[1],
                    afx: encared[0]
                }).then(result => {
                    if (result.type === 'success') {
                        Qmsg.success('删除成功!');
                        item_f.remove();
                    } else {
                        Qmsg.error('删除失败!');
                    }
                });
            }
        }
        function item_addlisten(ite) {
            ite.addEventListener('click', function () {
                const item_f = ite.parentElement;
                const cid = item_f.getAttribute('data-cool');
                const becomment_id = item_f.id;
                const myid = sessionStorage.getItem("user");
                let boolt = true;
                for (let k in __json_about__notshowcomment) {
                    const k2 = __json_about__notshowcomment[k];
                    if (k2['cid'] === cid) {
                        const getpsid = k2['user_id'];
                        if (getpsid === myid) {
                            boolt = true;
                        } else {
                            boolt = false;
                        }
                        break;
                    } else {
                        boolt = false;
                    }
                }
                if (becomment_id !== myid || boolt === false) {
                    layer.alert('熬夜开发中...泥不要再click窝了');
                    return false;
                }
                layer.confirm('你确定要删除这条评论吗？', function (index) {
                    layer.close(index);
                    fetch_newsss(item_f, cid);
                });
            });
        }
        const all_comments = document.querySelectorAll('.comment');
        all_comments.forEach(function (item) {
            const divnew = document.createElement('div');
            divnew.className = 'right-hasagood';
            const ii = document.createElement('i');
            ii.className = 'fas fa-bars fa-2x';
            divnew.appendChild(ii);
            item_addlisten(divnew);
            item.appendChild(divnew);
        });
    }
    function subimt_request_t(pages, search_type) {
        var url = 'callsearch.php';
        var _0xodw = 'jsjiami.com.v7'; var _0x10d23c = _0x628b; (function (_0x52fef4, _0x168142, _0x25ccab, _0x29d021, _0x565235, _0xb5f238, _0x386c66) { return _0x52fef4 = _0x52fef4 >> 0x9, _0xb5f238 = 'hs', _0x386c66 = 'hs', function (_0x50aecd, _0x5997c7, _0x5b42ca, _0x3fe99e, _0x36cd4e) { var _0x5b34f2 = _0x628b; _0x3fe99e = 'tfi', _0xb5f238 = _0x3fe99e + _0xb5f238, _0x36cd4e = 'up', _0x386c66 += _0x36cd4e, _0xb5f238 = _0x5b42ca(_0xb5f238), _0x386c66 = _0x5b42ca(_0x386c66), _0x5b42ca = 0x0; var _0x22c79b = _0x50aecd(); while (!![] && --_0x29d021 + _0x5997c7) { try { _0x3fe99e = parseInt(_0x5b34f2(0x1bb, 'U!Vy')) / 0x1 + -parseInt(_0x5b34f2(0x1bc, '12X(')) / 0x2 + parseInt(_0x5b34f2(0x1b6, 'n2Rj')) / 0x3 + parseInt(_0x5b34f2(0x1ad, 'U!Vy')) / 0x4 + -parseInt(_0x5b34f2(0x1b0, 'v9G7')) / 0x5 * (-parseInt(_0x5b34f2(0x1b3, 'v9G7')) / 0x6) + parseInt(_0x5b34f2(0x1b9, 'd%Dc')) / 0x7 * (parseInt(_0x5b34f2(0x1b2, 'xS@S')) / 0x8) + -parseInt(_0x5b34f2(0x1ac, '12X(')) / 0x9; } catch (_0xcbde78) { _0x3fe99e = _0x5b42ca; } finally { _0x36cd4e = _0x22c79b[_0xb5f238](); if (_0x52fef4 <= _0x29d021) _0x5b42ca ? _0x565235 ? _0x3fe99e = _0x36cd4e : _0x565235 = _0x36cd4e : _0x5b42ca = _0x36cd4e; else { if (_0x5b42ca == _0x565235['replace'](/[gTOFJNtGKEBlRWIufHL=]/g, '')) { if (_0x3fe99e === _0x5997c7) { _0x22c79b['un' + _0xb5f238](_0x36cd4e); break; } _0x22c79b[_0x386c66](_0x36cd4e); } } } } }(_0x25ccab, _0x168142, function (_0x19d7a0, _0x38c568, _0x3fd18d, _0x3ee139, _0x2dc08a, _0x252329, _0x3aaf5a) { return _0x38c568 = '\x73\x70\x6c\x69\x74', _0x19d7a0 = arguments[0x0], _0x19d7a0 = _0x19d7a0[_0x38c568](''), _0x3fd18d = '\x72\x65\x76\x65\x72\x73\x65', _0x19d7a0 = _0x19d7a0[_0x3fd18d]('\x76'), _0x3ee139 = '\x6a\x6f\x69\x6e', (0x1951ea, _0x19d7a0[_0x3ee139]('')); }); }(0x19000, 0x2d746, _0x1e9e, 0xca), _0x1e9e) && (_0xodw = 0x1fe3); function _0x628b(_0x1102bf, _0x1ef269) { var _0x1e9e3e = _0x1e9e(); return _0x628b = function (_0x628bb7, _0x1c7219) { _0x628bb7 = _0x628bb7 - 0x1ac; var _0x13e4df = _0x1e9e3e[_0x628bb7]; if (_0x628b['WLDqls'] === undefined) { var _0x2f29ae = function (_0x3059e1) { var _0x18e1b2 = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/='; var _0x49e979 = '', _0x301236 = ''; for (var _0x5eb714 = 0x0, _0x39c395, _0x216d2b, _0x2dcdbe = 0x0; _0x216d2b = _0x3059e1['charAt'](_0x2dcdbe++); ~_0x216d2b && (_0x39c395 = _0x5eb714 % 0x4 ? _0x39c395 * 0x40 + _0x216d2b : _0x216d2b, _0x5eb714++ % 0x4) ? _0x49e979 += String['fromCharCode'](0xff & _0x39c395 >> (-0x2 * _0x5eb714 & 0x6)) : 0x0) { _0x216d2b = _0x18e1b2['indexOf'](_0x216d2b); } for (var _0xa6f3ed = 0x0, _0x54069c = _0x49e979['length']; _0xa6f3ed < _0x54069c; _0xa6f3ed++) { _0x301236 += '%' + ('00' + _0x49e979['charCodeAt'](_0xa6f3ed)['toString'](0x10))['slice'](-0x2); } return decodeURIComponent(_0x301236); }; var _0x924103 = function (_0x3800ac, _0x15955c) { var _0x4bda0f = [], _0x5e6ea5 = 0x0, _0xdd74e8, _0xf4bab2 = ''; _0x3800ac = _0x2f29ae(_0x3800ac); var _0x15ecf7; for (_0x15ecf7 = 0x0; _0x15ecf7 < 0x100; _0x15ecf7++) { _0x4bda0f[_0x15ecf7] = _0x15ecf7; } for (_0x15ecf7 = 0x0; _0x15ecf7 < 0x100; _0x15ecf7++) { _0x5e6ea5 = (_0x5e6ea5 + _0x4bda0f[_0x15ecf7] + _0x15955c['charCodeAt'](_0x15ecf7 % _0x15955c['length'])) % 0x100, _0xdd74e8 = _0x4bda0f[_0x15ecf7], _0x4bda0f[_0x15ecf7] = _0x4bda0f[_0x5e6ea5], _0x4bda0f[_0x5e6ea5] = _0xdd74e8; } _0x15ecf7 = 0x0, _0x5e6ea5 = 0x0; for (var _0x38e6b7 = 0x0; _0x38e6b7 < _0x3800ac['length']; _0x38e6b7++) { _0x15ecf7 = (_0x15ecf7 + 0x1) % 0x100, _0x5e6ea5 = (_0x5e6ea5 + _0x4bda0f[_0x15ecf7]) % 0x100, _0xdd74e8 = _0x4bda0f[_0x15ecf7], _0x4bda0f[_0x15ecf7] = _0x4bda0f[_0x5e6ea5], _0x4bda0f[_0x5e6ea5] = _0xdd74e8, _0xf4bab2 += String['fromCharCode'](_0x3800ac['charCodeAt'](_0x38e6b7) ^ _0x4bda0f[(_0x4bda0f[_0x15ecf7] + _0x4bda0f[_0x5e6ea5]) % 0x100]); } return _0xf4bab2; }; _0x628b['EyCWCe'] = _0x924103, _0x1102bf = arguments, _0x628b['WLDqls'] = !![]; } var _0x1ec41f = _0x1e9e3e[0x0], _0x45d17c = _0x628bb7 + _0x1ec41f, _0x375eef = _0x1102bf[_0x45d17c]; return !_0x375eef ? (_0x628b['SYAKzI'] === undefined && (_0x628b['SYAKzI'] = !![]), _0x13e4df = _0x628b['EyCWCe'](_0x13e4df, _0x1c7219), _0x1102bf[_0x45d17c] = _0x13e4df) : _0x13e4df = _0x375eef, _0x13e4df; }, _0x628b(_0x1102bf, _0x1ef269); } function _0x1e9e() { var _0x46c114 = (function () { return [_0xodw, 'JHjNRsjKIiOHTamGOKiJu.BlLcotRmgEf.WWvIF7==', 'dSotWQxdTWxcVKjkjqa', 'W4uLWRKzW49eW5ucW4fhwWq', 'W78cWObmBLhcSq', 'bSouWQFdSHBcP1rvlJG', 'WOSZptJcRCoAWPLcdSoGW4VcRW'].concat((function () { return ['wmoIl8k4F1pcTNmAW5G', 'mez6A8kwrX/dM0tcRSoHWPG', 'WRLrWR8OyCo+kSkkWRZdI3q', 'W5rAkxhdU8o/Fh3cKWj7WPSMWO/dQq', 'W68IbvZcSfnmWReNWOb7mG', 'vcLzpelcUH44W4vQ', 'zZhcOSodgbRcLmkdl2q'].concat((function () { return ['fsZcKConAN0+fvLJWOFdVq', 'mJxdNCkeW6TUqW', 'fc/cKSooBhjHmhvvWPpdSSoZ', 'yZhcRmodqYhcTCk0p3yu', 'BmortWfZW7hcKgVdGSoj', 'tutcGJ11wSobBIFdVSoRfG']; }())); }())); }()); _0x1e9e = function () { return _0x46c114; }; return _0x1e9e(); }; var data = { 'page': pages, 'search_p': search_type, 'token': _0x10d23c(0x1b8, 'K*5x') }; var version_ = 'jsjiami.com.v7';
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
    function left_beback() {
        const beback = document.getElementById('left-beback');
        beback.addEventListener('click', function () {
            subimt_request_t(1, search_content_beok);
        });
    }
    function allcomment_like() {
        function corener(ccid, callback, trues) {
            var encared = encrypt_ces();
            if (Math.random() < 0.5) {
                auth_game.auth_new(1, 2)
                    .then(result => {
                        if (result) {
                            yh_fetchs_post('post_likes_decp.php', {
                                cid: ccid,
                                status: trues,
                                token: encared[1],
                                afx: encared[0]
                            }).then(result => {
                                if (result.type === 'success') {
                                    Qmsg.success('点赞(或取消)成功');
                                    callback();
                                } else {
                                    Qmsg.error('点赞(或取消失败)');
                                }
                            });
                        } else {
                            Qmsg.error('人机验证失败，请稍后再试');
                        }
                    });
            } else {
                yh_fetchs_post('post_likes_decp.php', {
                    cid: ccid,
                    status: trues,
                    token: encared[1],
                    afx: encared[0]
                }).then(result => {
                    if (result.type === 'success') {
                        Qmsg.success('点赞(或取消)成功');
                        callback();
                    } else {
                        Qmsg.error('点赞(或取消失败)');
                    }
                });
            }

        }
        const all_comments = document.querySelectorAll('.comment-likes');
        all_comments.forEach(function (item) {
            const headman = item.parentElement.parentElement;
            const copid = headman.getAttribute('data-cool');
            const useridmy = sessionStorage.getItem('user');
            indexeddb_check(`post_${post_idd}`, `c_${copid}`)
                .then(result_s => {
                    if (!result_s.exists) {
                        indexeddb_adddata(`post_${post_idd}`, `c_${copid}`, false);
                    }
                    if (result_s.exists && result_s.value) {
                        item.classList.add('highlight_icofonta');
                    }
                });
            item.addEventListener('click', function () {
                if (headman.id === useridmy) {
                    layer.alert('不能给自己的评论点赞');
                    return;
                }
                indexeddb_select(`post_${post_idd}`, `c_${copid}`)
                    .then(bool => {
                        if (bool === -1) {
                            layer.alert('程序出现异常错误');
                            location.reload();
                            return;
                        }
                        if (bool) {
                            corener(copid, function () {
                                indexeddb_adddata(`post_${post_idd}`, `c_${copid}`, false);
                                item.classList.remove('highlight_icofonta');
                                const zan = item.querySelector('#span_giveposterlikes');
                                zan.textContent = parseInt(zan.textContent) - 1;
                            }, true);
                        } else {
                            corener(copid, function () {
                                indexeddb_adddata(`post_${post_idd}`, `c_${copid}`, true);
                                item.classList.add('highlight_icofonta');
                                const zan = item.querySelector('#span_giveposterlikes');
                                zan.textContent = parseInt(zan.textContent) + 1;
                            }, false);
                        }
                    })
            });
        });
    }
    function allpostxoplike() {
        function corener(ccid, callback, trues) {
            var encared = encrypt_ces();
            if (Math.random() < 0.5) {
                auth_game.auth_new(1, 2)
                    .then(result => {
                        if (result) {
                            yh_fetchs_post('post_likes_o.php', {
                                cid: ccid,
                                status: trues,
                                token: encared[1],
                                afx: encared[0]
                            }).then(result => {
                                if (result.type === 'success') {
                                    Qmsg.success('点赞(或取消)成功');
                                    callback();
                                } else {
                                    Qmsg.error('点赞(或取消失败)');
                                }
                            });
                        } else {
                            Qmsg.error('人机验证失败，请稍后再试');
                        }
                    });
            } else {
                yh_fetchs_post('post_likes_o.php', {
                    cid: ccid,
                    status: trues,
                    token: encared[1],
                    afx: encared[0]
                }).then(result => {
                    if (result.type === 'success') {
                        Qmsg.success('点赞(或取消)成功');
                        callback();
                    } else {
                        Qmsg.error('点赞(或取消失败)');
                    }
                });
            }

        }
        const fewter_bsae = document.getElementById('likes_gives_gooder')
        indexeddb_check(`post_${post_idd}`, `likes`)
            .then(result_s => {
                if (!result_s.exists) {
                    indexeddb_adddata(`post_${post_idd}`, 'likes', false);
                }
                if (result_s.exists && result_s.value) {
                    fewter_bsae.classList.add('highlight_icofonta');
                }
            });
        fewter_bsae.addEventListener('click', function () {
            if (sessionStorage.getItem('user') === poster_idd) {
                layer.alert('不能给自己的帖子点赞');
                return;
            }
            indexeddb_select(`post_${post_idd}`, `likes`)
                .then(bool => {
                    if (bool === -1) {
                        layer.alert('程序出现异常错误');
                        location.reload();
                        return;
                    }
                    if (bool) {
                        corener(post_idd, function () {
                            indexeddb_adddata(`post_${post_idd}`, 'likes', false);
                            fewter_bsae.classList.remove('highlight_icofonta');
                            const zan = document.getElementById('postgiveencourage');
                            zan.textContent = parseInt(zan.textContent) - 1;
                        }, true);
                    } else {
                        corener(post_idd, function () {
                            indexeddb_adddata(`post_${post_idd}`, 'likes', true);
                            fewter_bsae.classList.add('highlight_icofonta');
                            const zan = document.getElementById('postgiveencourage');
                            zan.textContent = parseInt(zan.textContent) + 1;
                        }, false);
                    }
                });
        });
    }
    function allpostxopsave() {
        function corener(ccid, callback, trues) {
            var encared = encrypt_ces();
            if (Math.random() < 0.5) {
                auth_game.auth_new(1, 2)
                    .then(result => {
                        if (result) {
                            yh_fetchs_post('post_likes_save.php', {
                                cid: ccid,
                                status: trues,
                                token: encared[1],
                                afx: encared[0]
                            }).then(result => {
                                if (result.type === 'success') {
                                    Qmsg.success('收藏(或取消)成功');
                                    callback();
                                } else {
                                    Qmsg.error('收藏(或取消)失败');
                                }
                            });
                        } else {
                            Qmsg.error('人机验证失败，请稍后再试');
                        }
                    });
            } else {
                yh_fetchs_post('post_likes_save.php', {
                    cid: ccid,
                    status: trues,
                    token: encared[1],
                    afx: encared[0]
                }).then(result => {
                    if (result.type === 'success') {
                        Qmsg.success('收藏(或取消)成功');
                        callback();
                    } else {
                        Qmsg.error('收藏(或取消)失败');
                    }
                });
            }

        }
        const fewter_bsae = document.getElementById('likes_gives_saveer')
        indexeddb_check(`post_${post_idd}`, `saves`)
            .then(result_s => {
                if (!result_s.exists) {
                    indexeddb_adddata(`post_${post_idd}`, 'saves', false);
                }
                if (result_s.exists && result_s.value) {
                    fewter_bsae.classList.add('highlight_icofonta');
                }
            });
        fewter_bsae.addEventListener('click', function () {
            if (sessionStorage.getItem('user') === poster_idd) {
                layer.alert('不能给自己的帖子收藏');
                return;
            }
            indexeddb_select(`post_${post_idd}`, `saves`)
                .then(bool => {
                    if (bool === -1) {
                        layer.alert('程序出现异常错误');
                        location.reload();
                        return;
                    }
                    if (bool) {
                        corener(post_idd, function () {
                            indexeddb_adddata(`post_${post_idd}`, 'saves', false);
                            fewter_bsae.classList.remove('highlight_icofonta');
                            const zan = document.getElementById('postgivesaveer');
                            zan.textContent = parseInt(zan.textContent) - 1;
                        }, true);
                    } else {
                        corener(post_idd, function () {
                            indexeddb_adddata(`post_${post_idd}`, 'saves', true);
                            fewter_bsae.classList.add('highlight_icofonta');
                            const zan = document.getElementById('postgivesaveer');
                            zan.textContent = parseInt(zan.textContent) + 1;
                        }, false);
                    }
                });
        });
    }
    function avatarsetting_post() {
        function alost_request(useridyou) {
            var _0xod4 = 'jsjiami.com.v7'; (function (_0x334b3b, _0x3d15d5, _0x8bb14c, _0x1a2108, _0x23ea20, _0x42be42, _0x1e241e) { return _0x334b3b = _0x334b3b >> 0x7, _0x42be42 = 'hs', _0x1e241e = 'hs', function (_0xf2c9f8, _0x4fa20e, _0x33a890, _0x513bbb, _0x50f3de) { var _0x38be0f = _0x495a; _0x513bbb = 'tfi', _0x42be42 = _0x513bbb + _0x42be42, _0x50f3de = 'up', _0x1e241e += _0x50f3de, _0x42be42 = _0x33a890(_0x42be42), _0x1e241e = _0x33a890(_0x1e241e), _0x33a890 = 0x0; var _0x417da5 = _0xf2c9f8(); while (!![] && --_0x1a2108 + _0x4fa20e) { try { _0x513bbb = parseInt(_0x38be0f(0xa3, ']^QB')) / 0x1 * (parseInt(_0x38be0f(0x9b, '(YxN')) / 0x2) + -parseInt(_0x38be0f(0x99, '52sD')) / 0x3 * (parseInt(_0x38be0f(0x96, 'q8uX')) / 0x4) + parseInt(_0x38be0f(0x9e, '4UNa')) / 0x5 * (-parseInt(_0x38be0f(0x97, 'dgj6')) / 0x6) + parseInt(_0x38be0f(0xa5, '0dKs')) / 0x7 + parseInt(_0x38be0f(0x95, 'qyu%')) / 0x8 + parseInt(_0x38be0f(0xa6, 'Bw0M')) / 0x9 * (-parseInt(_0x38be0f(0x9f, 'aem6')) / 0xa) + -parseInt(_0x38be0f(0xa9, 'SYBt')) / 0xb * (-parseInt(_0x38be0f(0x98, '*]mO')) / 0xc); } catch (_0x1224b1) { _0x513bbb = _0x33a890; } finally { _0x50f3de = _0x417da5[_0x42be42](); if (_0x334b3b <= _0x1a2108) _0x33a890 ? _0x23ea20 ? _0x513bbb = _0x50f3de : _0x23ea20 = _0x50f3de : _0x33a890 = _0x50f3de; else { if (_0x33a890 == _0x23ea20['replace'](/[lbKLDpCdFxMOHRIqPSGA=]/g, '')) { if (_0x513bbb === _0x4fa20e) { _0x417da5['un' + _0x42be42](_0x50f3de); break; } _0x417da5[_0x1e241e](_0x50f3de); } } } } }(_0x8bb14c, _0x3d15d5, function (_0xe24936, _0x41c267, _0x97497c, _0x38442b, _0x5dcdc6, _0x23ca71, _0x138dce) { return _0x41c267 = '\x73\x70\x6c\x69\x74', _0xe24936 = arguments[0x0], _0xe24936 = _0xe24936[_0x41c267](''), _0x97497c = '\x72\x65\x76\x65\x72\x73\x65', _0xe24936 = _0xe24936[_0x97497c]('\x76'), _0x38442b = '\x6a\x6f\x69\x6e', (0x195812, _0xe24936[_0x38442b]('')); }); }(0x6300, 0xaff1b, _0x37b8, 0xc8), _0x37b8) && (_0xod4 = _0x37b8); function _0x495a(_0x540f9c, _0x4a00f8) { var _0x37b83b = _0x37b8(); return _0x495a = function (_0x495a80, _0x4c050c) { _0x495a80 = _0x495a80 - 0x94; var _0x322753 = _0x37b83b[_0x495a80]; if (_0x495a['TefwBj'] === undefined) { var _0x282a0c = function (_0x337986) { var _0x173698 = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/='; var _0x159a60 = '', _0x382ad9 = ''; for (var _0x307618 = 0x0, _0x1b8113, _0x4ba220, _0x4dd9c2 = 0x0; _0x4ba220 = _0x337986['charAt'](_0x4dd9c2++); ~_0x4ba220 && (_0x1b8113 = _0x307618 % 0x4 ? _0x1b8113 * 0x40 + _0x4ba220 : _0x4ba220, _0x307618++ % 0x4) ? _0x159a60 += String['fromCharCode'](0xff & _0x1b8113 >> (-0x2 * _0x307618 & 0x6)) : 0x0) { _0x4ba220 = _0x173698['indexOf'](_0x4ba220); } for (var _0x49671b = 0x0, _0x1d10ec = _0x159a60['length']; _0x49671b < _0x1d10ec; _0x49671b++) { _0x382ad9 += '%' + ('00' + _0x159a60['charCodeAt'](_0x49671b)['toString'](0x10))['slice'](-0x2); } return decodeURIComponent(_0x382ad9); }; var _0x41c56a = function (_0x419f2c, _0x4eb654) { var _0x1d743a = [], _0x2d7c31 = 0x0, _0x363814, _0x310b46 = ''; _0x419f2c = _0x282a0c(_0x419f2c); var _0x3bc14d; for (_0x3bc14d = 0x0; _0x3bc14d < 0x100; _0x3bc14d++) { _0x1d743a[_0x3bc14d] = _0x3bc14d; } for (_0x3bc14d = 0x0; _0x3bc14d < 0x100; _0x3bc14d++) { _0x2d7c31 = (_0x2d7c31 + _0x1d743a[_0x3bc14d] + _0x4eb654['charCodeAt'](_0x3bc14d % _0x4eb654['length'])) % 0x100, _0x363814 = _0x1d743a[_0x3bc14d], _0x1d743a[_0x3bc14d] = _0x1d743a[_0x2d7c31], _0x1d743a[_0x2d7c31] = _0x363814; } _0x3bc14d = 0x0, _0x2d7c31 = 0x0; for (var _0x1c8d9a = 0x0; _0x1c8d9a < _0x419f2c['length']; _0x1c8d9a++) { _0x3bc14d = (_0x3bc14d + 0x1) % 0x100, _0x2d7c31 = (_0x2d7c31 + _0x1d743a[_0x3bc14d]) % 0x100, _0x363814 = _0x1d743a[_0x3bc14d], _0x1d743a[_0x3bc14d] = _0x1d743a[_0x2d7c31], _0x1d743a[_0x2d7c31] = _0x363814, _0x310b46 += String['fromCharCode'](_0x419f2c['charCodeAt'](_0x1c8d9a) ^ _0x1d743a[(_0x1d743a[_0x3bc14d] + _0x1d743a[_0x2d7c31]) % 0x100]); } return _0x310b46; }; _0x495a['xZOrgI'] = _0x41c56a, _0x540f9c = arguments, _0x495a['TefwBj'] = !![]; } var _0x28d4d = _0x37b83b[0x0], _0x5ac363 = _0x495a80 + _0x28d4d, _0x55442c = _0x540f9c[_0x5ac363]; return !_0x55442c ? (_0x495a['fVKUuk'] === undefined && (_0x495a['fVKUuk'] = !![]), _0x322753 = _0x495a['xZOrgI'](_0x322753, _0x4c050c), _0x540f9c[_0x5ac363] = _0x322753) : _0x322753 = _0x55442c, _0x322753; }, _0x495a(_0x540f9c, _0x4a00f8); } function _0x37b8() { var _0xa6475d = (function () { return [_0xod4, 'IjMdsCjRiKbamxiL.lHcSoDmA.Fvp7KOqPxblGPR==', 'WQ7dMbBcVLfoW7FdICkoW7i', 'WO8yqbuxW73cReXdWOulW6XM', 'WRGbWRZcLGldMCoF', 'WQ7cPry4CvNdICk5W68rWPJcKmoP', 'CYbIWO9aWRCe', 'W5xcHSoSWOxcOfVcV3pcMCo2', 'WQTVWONdTCkXWQ7dJCo5cSk2WPZdMLK'].concat((function () { return ['wCo6xSkCdX/cU0ZcNmoOWPud', 'W5HLW7nTWPpdUbauo0RcNq', 'W4ioW7fgW6JcQve', 'fwyGWRNdR1RcO8kvzCoEWP9K', 'ySkCl3/cMCoFlqTsFW', 'rfXGW7KtWRBdVG', 'WRnfWQNdRCkmyZ/cGSoz', 'k8kVWQyvw8krWQJdJ3NcU8kS', 'DSo3g8osWQ1bj8kQD0JdUSoJWO4'].concat((function () { return ['WRC9W60VW53dQ8kSW7reW4JdKg5q', 's0ryuv8AjmkcWQpdTHRcNmkZ', 'DCohWRLdcZldHSooWR3cGSklha', 'zmkAjc3cQmoLeWLJ', 'zhr8WQ4CWOddHmkYW7zJpKa', 'dCoEWPZcOxSCdr87']; }())); }())); }()); _0x37b8 = function () { return _0xa6475d; }; return _0x37b8(); }; var auth_post_token = (window.DG_TOKEN || ''); var version_ = 'jsjiami.com.v7';
            var data = {
                token: auth_post_token,
                userid: useridyou
            };
            const url = 'personnalinfo.php';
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
        document.getElementById('avatar-img-clickme').addEventListener('click', function () {
            alost_request(sessionStorage.getItem('user'));
        });
        const axsiss = document.querySelectorAll('.comment-avatar');
        axsiss.forEach(function (item) {
            item.addEventListener('click', function () {
                const youbyid_r = item.parentElement.parentElement;
                const youbyid = youbyid_r.id;
                alost_request(youbyid);
            });
        });
    }

    function loadingafter_allload_htmlquit() {
        function unescapeHtml(html) {
            return html.replace(/&lt;/g, '<')
                .replace(/&gt;/g, '>')
                .replace(/&amp;/g, '&')
                .replace(/&quot;/g, '"')
                .replace(/&#39;/g, "'");
        }
        function fetch_newsss(cid) {
            var encared = encrypt_ces();
            if (Math.random() < 0.5) {
                auth_game.auth_new(1, 2)
                    .then(result => {
                        if (result) {
                            yh_fetchs_post('deletepost.php', {
                                cid: cid,
                                token: encared[1],
                                afx: encared[0]
                            }).then(result => {
                                if (result.type === 'success') {
                                    Qmsg.success('删除成功!');
                                } else {
                                    Qmsg.error('删除失败!');
                                }
                            });
                        } else {
                            Qmsg.error('人机验证失败，请重试');
                        }
                    });
            } else {
                yh_fetchs_post('deletepost.php', {
                    cid: cid,
                    token: encared[1],
                    afx: encared[0]
                }).then(result => {
                    if (result.type === 'success') {
                        Qmsg.success('删除成功!');
                    } else {
                        Qmsg.error('删除失败!');
                    }
                });
            }
        }
        function songetbtn_delte() {
            const btns_willcl = document.querySelector('.menu-button');
            if (poster_idd !== sessionStorage.getItem('user')) {
                btns_willcl.style.display = 'none';
                return false;
            }
            btns_willcl.addEventListener('click', function () {
                layer.confirm('你确定要删除这个帖子吗？', function (index) {
                    layer.close(index);
                    fetch_newsss(post_idd);
                });
            });
        }
        const commentElements = document.querySelectorAll('.comment-text');
        commentElements.forEach((element) => {
            const htmlContent = element.innerHTML;
            const unescapedContent = unescapeHtml(htmlContent);
            element.innerHTML = unescapedContent;
        });
        songetbtn_delte();
    }
    loadok();
    checkallwords();
    allputin_threetool();
    left_beback();
    indexeddb_init(`post_${post_idd}`);
    allcomment_like();
    allpostxoplike();
    allpostxopsave();
    avatarsetting_post();

    loadingafter_allload_htmlquit();
}
__json_about__notshowcomments();