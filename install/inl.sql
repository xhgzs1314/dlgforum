CREATE TABLE users (username VARCHAR(255),password VARCHAR(255));  
INSERT INTO users (username, password) VALUES ('admin', '123456');
CREATE TABLE user (id VARCHAR(255),username VARCHAR(255),password VARCHAR(255),tximg VARCHAR(200),uname VARCHAR(10));  
INSERT INTO user (id, username, password,tximg,uname) VALUES ('1675291','user', '123456','https://www.keaitupian.cn/cjpic/frombd/2/253/374108623/3369529135.jpg','一枚小可爱用户');
CREATE TABLE post (id VARCHAR(255),phead VARCHAR(120),pbody LONGTEXT,zt VARCHAR(1),fromer VARCHAR(400));  
INSERT INTO post (id, phead, pbody,zt,fromer) VALUES ('02935382','我的故乡', '这是一篇测试帖子','1','1675291');
CREATE TABLE mail (id VARCHAR(255),title VARCHAR(120),content LONGTEXT,user_for LONGTEXT);  
INSERT INTO mail (id,title, content, user_for) VALUES ('1000','Agrt-邀请函','Json配置文件在首页就可以找到哦', '0');
CREATE TABLE messages (id INT AUTO_INCREMENT PRIMARY KEY,home VARCHAR(50),homelink VARCHAR(400),tperson VARCHAR(40));