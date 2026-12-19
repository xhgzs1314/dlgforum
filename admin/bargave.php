<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

include("./set.php");
include("../cofd/locokie.php");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>用户勋谓管理</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link rel="stylesheet" href="/ast/layui/css/layui.css" media="all">
</head>
<style>
      .badge-container {
            display: grid;
            grid-template-columns: repeat(3, 150px);
            gap: 20px;
        }
        .badge {
            background: linear-gradient(145deg, #4e4e4e, #7a7a7a);
            color: white;
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
            transition: transform 0.3s;
        }
        .badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, #333, transparent);
            z-index: 1;
            transform: skew(-20deg);
        }
        .badge:hover {
            transform: translateY(-5px);
        }
        .badge-title {
            font-size: 16px;
            white-space: normal;
            margin-bottom: 5px;
            
            color: #ffd700; 
            font-weight: bold;
        }
        .badge-info {
            font-size: 12px;
        }
        .badge-container h3{
            justify-content: center;
            align-items: center;

        }
        
</style>
<body>
<main class="lyear-layout-content">
<div class="layui-container">
    <div class="layui-row">
        <div class="layui-col-md12">
            <div class="layui-card">
                <div class="layui-card-header">
                    用户勋谓管理
                </div>
                <div class="layui-card-body">
                    <table id="medalTable" lay-filter="medalTable"></table>
                </div>
            </div>
        </div>
    </div>
    <div class="layui-row">
        <div class="layui-col-md12">
            <div class="layui-card">
                <div class="layui-card-header">
                    勋章操作
                </div>
                <div class="layui-card-body">
                    <form class="layui-form" action="" lay-filter="medalForm">
                        <div class="layui-form-item">
                            <label class="layui-form-label">用户ID</label>
                            <div class="layui-input-block">
                                <input type="text" name="userId" required lay-verify="required" placeholder="请输入用户ID" autocomplete="off" class="layui-input">
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">勋章名称</label>
                            <div class="layui-input-block">
                                <input type="text" name="medalName" required lay-verify="required" placeholder="请输入勋章名称" autocomplete="off" class="layui-input">
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <button class="layui-btn" lay-submit lay-filter="addMedal">添加勋章</button>
                            <button class="layui-btn layui-btn-danger" lay-submit lay-filter="removeMedal">删除勋章</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</main>
<script src="/ast/layui/layui.js"></script>
<script>
    layui.use(['table', 'form'], function(){
        var table = layui.table;
        var form = layui.form;
        table.render({
            elem: '#medalTable',
            url: './medalsget/', 
            lineStyle: 'height: 120px;',
            cols: [[
                {field: 'userId', title: '用户ID', width: 100},
                {field: 'userName', title: '用户名称', width: 200},
                {
                    field: 'medalName', 
                    title: '勋章', 
                    width: 800,
                    templet: function(d) {
                        console.clear();
                        if (!Array.isArray(d.medalName)) {
                        return '<div class="badge-container">数据格式错误</div>';
                    }
                        let html = '<div class="badge-container">';
                        d.medalName.forEach(function(medal) {
                            html += `
                                <div class="badge">
                                    <div class="badge-title">${medal}</div>
                                    <div class="badge-info"><span class="badge-star">★★★</span></div>
                                </div>
                            `;
                        });
                        html += '</div>';
                        return html;
                    }
                }
            ]],
            page: true,
            even: true
        });


        form.on('submit(addMedal)', function(data, formElem, event){
            var formData = data.field;
            $.ajax({
                url: './addmedal/', 
                type: 'POST',
                data: formData,
                success: function(res){
                    var resf = JSON.parse(res);
                    if(resf.code === 0){
                        layer.msg('勋章添加成功', {icon: 1});
                        setTimeout(function() {
                            location.reload();
                        }, 250);
                    } else {
                        layer.msg('勋章添加失败：' + resf.message, {icon: 2});
                        setTimeout(function() {
                            location.reload();
                        }, 250);
                    }
                }
            });
            return false; 
        });


        form.on('submit(removeMedal)', function(data, formElem, event){
            var formData = data.field;
            $.ajax({
                url: './removemedal/', 
                type: 'POST',
                data: formData,
                success: function(res){
                    var resf = JSON.parse(res);
                    if(resf.code === 0){
                        layer.msg('勋章删除成功', {icon: 1});
                        setTimeout(function() {
                            location.reload();
                        }, 250);
                    } else {
                        layer.msg('勋章删除失败：' + resf.message, {icon: 2});
                        setTimeout(function() {
                            location.reload();
                        }, 250);
                    }
                }
            });
            return false; 
        });
    });
</script>
</body>
</html>