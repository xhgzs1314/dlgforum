<?php
require('../cofd/safetp.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>签到</title>
  <link href="/ast/layui/css/layui.css" rel="stylesheet">
  <link href="./other/day.css" rel="stylesheet">
  <script src="/ast/dg/theme.js"></script>
  <link rel="stylesheet" href="/ast/dg/tokens.css">
  <link rel="stylesheet" href="/ast/dg/calendar.css">
  <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
</head>

<body class="dg-page dg-calendar">
<div class="dg-grain" aria-hidden="true"></div>
  <div class="container">
    <div class="date-fortune-wrapper">
      <div class="date-container" id="ID-laydate-cell-render"></div>

      <div class="fortune-container">
        <h2 id="lucktitle">今日运势</h2>
        </br>
        <h3 id="luckfx">出门需谨慎</h3>
        <div id="fortune-info">
        </div>
      </div>

    </div>
    <div class="text-container">
      <h4>签到</h4>
      <p>每日签到可获得100穗币</p>
    </div>
  </div>
  <script src="/ast/layui/lunar.min.js"></script>
  <script src="/ast/layui/layui.js"></script>
  <script>
    const constellations = [
      "aries",
      "taurus",
      "gemini",
      "cancer",
      "leo",
      "virgo",
      "libra",
      "scorpio",
      "sagittarius",
      "capricorn",
      "aquarius",
      "pisces"
    ];
    const randomIndex = Math.floor(Math.random() * constellations.length);
    const randomConstellation = constellations[randomIndex];
    layui.use(['layer'], function() {
      var layer = layui.layer;
      layer.load(2);
    });
    var luckfx = document.getElementById('luckfx');
    var lucktitle = document.getElementById('lucktitle');
    const url = 'https://api.suxun.site/api/constellation?type=' + randomConstellation + '&time=today';
    const fortuneController = (typeof AbortController !== 'undefined') ? new AbortController() : null;
    const fortuneTimer = setTimeout(function () {
      if (fortuneController) fortuneController.abort();
    }, 1200);
    fetch(url, fortuneController ? { signal: fortuneController.signal } : {})
      .then(response => {
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
      })
      .then(data => {
        clearTimeout(fortuneTimer);
        var day = data && data.data && data.data.day;
        if (!day) throw new Error('Invalid fortune payload');
        var ztmaek = day.all_text + '</br></br>感情上:' + day.love_text + '</br></br>工作上:' + day.work_text + '</br></br>物质上:' + day.money_text + '</br></br>我的幸运色:' + day.lucky_color + '</br>祝您生活快乐！每天幸福！';
        luckfx.innerHTML = ztmaek;
        lucktitle.textContent = '今日运势-' + day.lucky_star;
        if (window.layui && layui.layer) layui.layer.closeAll('loading');
      })
      .catch(error => {
        clearTimeout(fortuneTimer);
        console.error('There has been a problem with your fetch operation:', error);
        luckfx.textContent = '天机暂未传讯：今日宜静心修行，诸事顺遂，量力而行。';
        lucktitle.textContent = '今日运势';
        if (window.layui && layui.layer) layui.layer.closeAll('loading');
      });
  </script>
  <script>
    var sessoidu = sessionStorage.getItem('user');
    layui.use(function() {
      var laydate = layui.laydate;
      var layer = layui.layer;
      var $ = layui.$;
      var util = layui.util;
      laydate.render({
        elem: '#ID-laydate-cell-render',
        position: 'static',
        isPreview: false,
        btns: ['now'],
        theme: 'lunar',
        autoConfirm: false,
        ready: function(date) {
          if (!this._previewEl) {
            var key = this.elem.attr('lay-key');
            var panelEl = $('#layui-laydate' + key);
            this._previewEl = panelEl.find('.layui-laydate-preview');
            this.cellRender(date);
          }
        },
        change: function(value, date, endDate) {
          layer.load(2);
          var selectedDate = date.year + '-' + (date.month < 10 ? '0' + date.month : date.month) + '-' + (date.date < 10 ? '0' + date.date : date.date);
          var url = 'qd.php?date=' + encodeURIComponent(selectedDate) + '&userid=' + sessoidu;
          fetch(url)
            .then(function(response) {
              if (!response.ok) {
                throw new Error('Network response was not ok');
              }
              return response.json();
            })
            .then(function(data) {
              if (data.type === 'success') {
                layer.msg(data.message);
                layer.closeAll('loading');
              } else {
                layer.msg(data.message);
                layer.closeAll('loading');
              }
            })
            .catch(function(error) {
              console.error('There was a problem with the fetch operation:', error);
            });
          layer.closeAll('loading');
        },
        onNow: function(value, date) {
          this.cellRender(date);
        },
        cellRender: function(ymd, render, info) {
          var that = this;
          var y = ymd.year;
          var m = ymd.month;
          var d = ymd.date;
          var lunarDate = Solar.fromYmd(y, m, d).getLunar();
          var lunar = lunarDate.getDayInChinese();
          var jieQi = lunarDate.getJieQi();
          var holiday = HolidayUtil.getHoliday(y, m, d);
          var displayHoliday = holiday && holiday.getTarget() === holiday.getDay() ? holiday.getName() : undefined;
          var displayHolidayBadge = holiday && holiday.getTarget() ? (holiday.isWork() ? '班' : '休') : undefined;
          var isHoliday = holiday && holiday.getTarget() && !holiday.isWork();
          if (that._previewEl && (!info || (info && info.type === "date"))) {
            var holidayBadgeStyle = [
              'color:#fff',
              'background-color:' + (isHoliday ? '#eb3333' : '#333'),
              'display:' + (displayHolidayBadge ? 'inline-block' : 'none')
            ].join(';')
            var festivalBadgeStyle = [
              'color:#fff',
              'background-color:#1e9fff',
              'display:' + (displayHoliday || jieQi ? 'inline-block' : 'none')
            ].join(';')
            var tipsText = [
              '<div class="preview-inner">',
              '<div style="color:#333;">农历' + lunarDate.getMonthInChinese() + '月' + lunarDate.getDayInChinese() + '</div>',
              '<div style="font-size:10px">' + lunarDate.getYearInGanZhi() + lunarDate.getYearShengXiao() + '年</div>',
              '<div style="font-size:10px">' + lunarDate.getMonthInGanZhi() + '月 ' + lunarDate.getDayInGanZhi() + '日</div>',
              '<div class="badge" style="' + holidayBadgeStyle + '">' + displayHolidayBadge + '</div>',
              '<div class="badge" style="' + festivalBadgeStyle + '">' + (displayHoliday || jieQi) + '</div>',
              '</div>'
            ].join('');
            that._previewEl.html(tipsText);
          };
          if (!render) return;
          if (info.type === 'date') {
            var clazz = [
              'date-cell-inner',
              isHoliday ? 'holiday' : '',
              displayHoliday || jieQi ? 'hightlight' : '',
            ].join(' ');
            var content = [
              '<div class="' + clazz + '">',
              '<b>' + d + '</b>',
              '<i>' + (displayHoliday || jieQi || lunar) + '</i>',
              displayHolidayBadge ? '<u class="badge">' + displayHolidayBadge + '</u>' : '',
              '</div>',
            ].join('');
            // render(content)
            // render($(content)[0])
            var contentEl = $(content);
            contentEl.on('contextmenu', function(e) {
              e.preventDefault();
              layer.tips(lunarDate.toString(), this, {
                tips: [1, '#16baaa'],
                zIndex: 999999999,
              });
            });
            render(contentEl);
          } else if (info.type === 'year') {
            var lunarDate = Lunar.fromDate(new Date(y + 1, 0));
            var lunar = lunarDate.getYearInGanZhi() + lunarDate.getYearShengXiao();
            render([
              y + '年',
              '<div style="font-size:12px">' + lunar + '年</div>',
            ].join(''));
          } else if (info.type === 'month') {
            var lunar = lunarDate.getMonthInChinese();
            render([m + '月(' + lunar + '月)'].join(''));
          }
        },
      });
    });
  </script>
</body>

</html>
<script>
  if (window === window.top) {
    alert("服务器异常");
    location.href = "/ban.php";
  }
</script>