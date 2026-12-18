document.getElementById('emoji_place').addEventListener('click',function(){
  const emojiContainer = document.getElementById('emoji-putinthecontiner');
      layer.open({
        type: 1,
        title: 'Emoji',
        content: 
        emojiContainer.innerHTML,
        area: ['1000px', '600px']
        ,
        success: function(layero, index){
            const emojiItems = document.querySelectorAll('.emoji-item');
            for (var i = 0; i < emojiItems.length; i++) {
              emojiItems[i].addEventListener('click', function() {
                var placeone_img = document.createElement('img');
                placeone_img.src = this.src;
                var place_span = document.createElement('span');
                place_span.className = 'emoji-span';
                place_span.appendChild(placeone_img);
                document.getElementById('post-content').innerHTML += place_span.outerHTML;
              });
            }
        }
      });
});
document.getElementById('video_place').addEventListener('click',function(event){
  event.preventDefault();
    layer.prompt({title: '视频URL', formType: 2}, function(text, index2){
        if(text !== ''){
            layer.close(index2);
            var html = `<video controls><source src="${text}" type="video/mp4"></video>`;
            document.getElementById('post-content').innerHTML += html;
      }else{
          layer.msg('请输入视频URL');
      }
    })
});
document.getElementById('image_place').addEventListener('click',function(event){
    layer.prompt({title: '图片URL', formType: 2}, function(text, index2){
        if(text !== ''){
            layer.close(index2);
            var html = `<img src="${text}" alt="图片">`;
            document.getElementById('post-content').innerHTML += html;
      }else{
          layer.msg('请输入图片URL');
      }
    }) 
});
function subimt_request(url, data) {
    const form = document.createElement('form');
    form.setAttribute('method', 'POST');
    form.setAttribute('action', url);
    form.setAttribute('style', 'display:none;'); 
    data['fromclass'] = document.getElementById('post-class').value;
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
document.getElementById('publish-btn').addEventListener('click',function(){
    var titles = document.getElementById('post-title').value;
    var contents = document.getElementById('post-content').innerHTML;
    if(titles === '' || titles === null){
        Qmsg.error('帖子标题不能为空');
        return false;
    }
    if(contents === '' || contents === null){
        Qmsg.error('帖子内容不能为空');
        return false;
    }
    var post_id = sessionStorage.getItem('user');
    auth_game.auth_new(1,2)
    .then(result=>{
        if(result){
             var _0xodt='jsjiami.com.v7';var _0x2a385a=_0x4d3b;(function(_0xf63897,_0x437186,_0x35e0fc,_0x5e5b8a,_0x43ccb9,_0x3fcb08,_0x5bfcb9){return _0xf63897=_0xf63897>>0x1,_0x3fcb08='hs',_0x5bfcb9='hs',function(_0x33c928,_0x420d01,_0x24fa57,_0x5ec96d,_0xb15ae3){var _0x3a8822=_0x4d3b;_0x5ec96d='tfi',_0x3fcb08=_0x5ec96d+_0x3fcb08,_0xb15ae3='up',_0x5bfcb9+=_0xb15ae3,_0x3fcb08=_0x24fa57(_0x3fcb08),_0x5bfcb9=_0x24fa57(_0x5bfcb9),_0x24fa57=0x0;var _0x3d2f65=_0x33c928();while(!![]&&--_0x5e5b8a+_0x420d01){try{_0x5ec96d=-parseInt(_0x3a8822(0x1e5,'vhZI'))/0x1+-parseInt(_0x3a8822(0x1dd,'(Ln#'))/0x2*(parseInt(_0x3a8822(0x1dc,'zR]L'))/0x3)+-parseInt(_0x3a8822(0x1e3,'w2]j'))/0x4+parseInt(_0x3a8822(0x1ec,'Npyf'))/0x5*(-parseInt(_0x3a8822(0x1e7,'xRNP'))/0x6)+parseInt(_0x3a8822(0x1e0,'CBh*'))/0x7*(parseInt(_0x3a8822(0x1df,'Qzho'))/0x8)+parseInt(_0x3a8822(0x1d9,'WEUu'))/0x9*(-parseInt(_0x3a8822(0x1e8,'3kAD'))/0xa)+parseInt(_0x3a8822(0x1de,'60l#'))/0xb;}catch(_0x195a51){_0x5ec96d=_0x24fa57;}finally{_0xb15ae3=_0x3d2f65[_0x3fcb08]();if(_0xf63897<=_0x5e5b8a)_0x24fa57?_0x43ccb9?_0x5ec96d=_0xb15ae3:_0x43ccb9=_0xb15ae3:_0x24fa57=_0xb15ae3;else{if(_0x24fa57==_0x43ccb9['replace'](/[FCeQhKpfLWJUrTbySGXuR=]/g,'')){if(_0x5ec96d===_0x420d01){_0x3d2f65['un'+_0x3fcb08](_0xb15ae3);break;}_0x3d2f65[_0x5bfcb9](_0xb15ae3);}}}}}(_0x35e0fc,_0x437186,function(_0x41ebb7,_0x53ef95,_0x1d01bd,_0x5fce69,_0x1ad633,_0x4cfac8,_0x5b5652){return _0x53ef95='\x73\x70\x6c\x69\x74',_0x41ebb7=arguments[0x0],_0x41ebb7=_0x41ebb7[_0x53ef95](''),_0x1d01bd='\x72\x65\x76\x65\x72\x73\x65',_0x41ebb7=_0x41ebb7[_0x1d01bd]('\x76'),_0x5fce69='\x6a\x6f\x69\x6e',(0x1951fb,_0x41ebb7[_0x5fce69](''));});}(0x190,0xbc3b8,_0x42ee,0xca),_0x42ee)&&(_0xodt=0x90a);function _0x4d3b(_0x56e717,_0x3ad9e6){var _0x42ee40=_0x42ee();return _0x4d3b=function(_0x4d3b78,_0x42c52a){_0x4d3b78=_0x4d3b78-0x1d8;var _0x57bcad=_0x42ee40[_0x4d3b78];if(_0x4d3b['ymSZUj']===undefined){var _0xda1fe5=function(_0x257a62){var _0x1a7f16='abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/=';var _0xb7cfa6='',_0x7797a='';for(var _0x49223a=0x0,_0x6e5767,_0x1c856d,_0x3634fb=0x0;_0x1c856d=_0x257a62['charAt'](_0x3634fb++);~_0x1c856d&&(_0x6e5767=_0x49223a%0x4?_0x6e5767*0x40+_0x1c856d:_0x1c856d,_0x49223a++%0x4)?_0xb7cfa6+=String['fromCharCode'](0xff&_0x6e5767>>(-0x2*_0x49223a&0x6)):0x0){_0x1c856d=_0x1a7f16['indexOf'](_0x1c856d);}for(var _0x1950ee=0x0,_0x2c6617=_0xb7cfa6['length'];_0x1950ee<_0x2c6617;_0x1950ee++){_0x7797a+='%'+('00'+_0xb7cfa6['charCodeAt'](_0x1950ee)['toString'](0x10))['slice'](-0x2);}return decodeURIComponent(_0x7797a);};var _0x471aaa=function(_0x357c8d,_0x5e87a6){var _0x3150ea=[],_0x50d42e=0x0,_0x53c5e0,_0x399990='';_0x357c8d=_0xda1fe5(_0x357c8d);var _0xd12994;for(_0xd12994=0x0;_0xd12994<0x100;_0xd12994++){_0x3150ea[_0xd12994]=_0xd12994;}for(_0xd12994=0x0;_0xd12994<0x100;_0xd12994++){_0x50d42e=(_0x50d42e+_0x3150ea[_0xd12994]+_0x5e87a6['charCodeAt'](_0xd12994%_0x5e87a6['length']))%0x100,_0x53c5e0=_0x3150ea[_0xd12994],_0x3150ea[_0xd12994]=_0x3150ea[_0x50d42e],_0x3150ea[_0x50d42e]=_0x53c5e0;}_0xd12994=0x0,_0x50d42e=0x0;for(var _0x258495=0x0;_0x258495<_0x357c8d['length'];_0x258495++){_0xd12994=(_0xd12994+0x1)%0x100,_0x50d42e=(_0x50d42e+_0x3150ea[_0xd12994])%0x100,_0x53c5e0=_0x3150ea[_0xd12994],_0x3150ea[_0xd12994]=_0x3150ea[_0x50d42e],_0x3150ea[_0x50d42e]=_0x53c5e0,_0x399990+=String['fromCharCode'](_0x357c8d['charCodeAt'](_0x258495)^_0x3150ea[(_0x3150ea[_0xd12994]+_0x3150ea[_0x50d42e])%0x100]);}return _0x399990;};_0x4d3b['haHnxz']=_0x471aaa,_0x56e717=arguments,_0x4d3b['ymSZUj']=!![];}var _0x3f2335=_0x42ee40[0x0],_0x390be7=_0x4d3b78+_0x3f2335,_0x107b8b=_0x56e717[_0x390be7];return!_0x107b8b?(_0x4d3b['ZlBSey']===undefined&&(_0x4d3b['ZlBSey']=!![]),_0x57bcad=_0x4d3b['haHnxz'](_0x57bcad,_0x42c52a),_0x56e717[_0x390be7]=_0x57bcad):_0x57bcad=_0x107b8b,_0x57bcad;},_0x4d3b(_0x56e717,_0x3ad9e6);}function _0x42ee(){var _0x129357=(function(){return[_0xodt,'RTjJKbsCjLGUiupayShmpiWr.ScQFofemXyQ.hv7==','W4Xlb2awpColWRhdM8oiamkpWRO','uSoBW5rRvmkrWRKaW7tdMf8u','gheQWPGsp8kfBJJcGCo8W6mw','W7xcJSoVW7VcHCkXtZC','qCk1W4XLBCk5kmoHA0ZdRmoMwG','gNTsW7zkF8osAW'].concat((function(){return['b2W5gLHIW4adWQlcUMmuWO7dIcG','WORdP8kXsmo5W4FcSs0','emoRWOBcHmodpeBdH2LqfSkjlG','W4SDd8kmy8kQWP0TgwzytmkyW64','hhTdW4Dqr8o+vq','W5ZdOKGGWP9vW6mwcG','jv9HrCklu8kLW7fxW4TT','W4JdMSkyWRLiErhdTmofhCkU'].concat((function(){return['mqn+W5ZdVGXbWQW','ySoqpxSetComgHXve8o9hmo6','jGS3ytTZgSodeG','rmosWPT3WRiVgCoeWPiBWRu','EmkcW5VdK8oAWPW1WRm','W43dN8kBWRLofGVdMColjSklW7G','WPyJW6pdRbdcGg4RvSkuf8kaWP4'];}()));}()));}());_0x42ee=function(){return _0x129357;};return _0x42ee();};subimt_request('callplus.php',{'title':titles,'content':contents,'id':post_id,'token':_0x2a385a(0x1ea,'[##1')});var version_ = 'jsjiami.com.v7';
        }else{
            Qmsg.error("人机验证失败，请重试");
        }
    });
});