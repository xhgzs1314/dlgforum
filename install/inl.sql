-- dgforum 安装数据库结构（V1.53 基线：InnoDB + 事务化安装）
-- 说明：默认管理员账号由 install/call.php 随机生成，不在 SQL 中写死任何口令。

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 勋章/勋谓定义
DROP TABLE IF EXISTS `bar`;
CREATE TABLE `bar` (
  `names` varchar(255) DEFAULT NULL,
  `describeion` varchar(255) DEFAULT NULL,
  `id` varchar(255) DEFAULT NULL,
  KEY `idx_bar_id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `bar` VALUES ('优秀开拓者', '唯有开创盛世之人，方得此称号', 'x01x_2');

-- 评论
DROP TABLE IF EXISTS `comments`;
CREATE TABLE `comments` (
  `comment` longtext,
  `created_at` datetime DEFAULT NULL,
  `post_id` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `likes` varchar(255) DEFAULT NULL,
  `from` varchar(255) DEFAULT NULL,
  `cid` varchar(255) DEFAULT NULL,
  `parent_id` varchar(255) DEFAULT NULL,
  `status` varchar(16) NOT NULL DEFAULT 'approved',
  `deleted_at` datetime DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `reviewed_by` varchar(255) DEFAULT NULL,
  KEY `idx_comments_post` (`post_id`),
  KEY `idx_comments_user` (`user_id`),
  KEY `idx_comments_cid` (`cid`),
  KEY `idx_comments_from` (`from`),
  KEY `idx_comments_parent` (`post_id`, `parent_id`),
  KEY `idx_comments_status` (`status`, `created_at`),
  KEY `idx_comments_deleted` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 卡密
DROP TABLE IF EXISTS `kami`;
CREATE TABLE `kami` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `km` varchar(255) DEFAULT NULL,
  `gs` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_kami_gs` (`gs`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;

-- 站内通知/公告
DROP TABLE IF EXISTS `mail`;
CREATE TABLE `mail` (
  `id` varchar(255) DEFAULT NULL,
  `title` varchar(120) DEFAULT NULL,
  `content` longtext,
  `user_for` longtext,
  KEY `idx_mail_id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 私信会话映射
DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `home` varchar(50) DEFAULT NULL,
  `homelink` varchar(400) DEFAULT NULL,
  `tperson` varchar(40) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_messages_home` (`home`),
  KEY `idx_messages_tperson` (`tperson`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;

-- 公告分类
DROP TABLE IF EXISTS `notice_class`;
CREATE TABLE `notice_class` (
  `titlea` varchar(255) DEFAULT NULL,
  `contentb` varchar(255) DEFAULT NULL,
  `timei` datetime DEFAULT NULL,
  `fromw` varchar(255) DEFAULT NULL,
  `id` varchar(255) DEFAULT NULL,
  KEY `idx_notice_class_fromw` (`fromw`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 帖子
DROP TABLE IF EXISTS `post`;
CREATE TABLE `post` (
  `id` varchar(255) NOT NULL,
  `phead` varchar(120) DEFAULT NULL,
  `pbody` longtext,
  `zt` varchar(1) DEFAULT '0',
  `fromer` varchar(400) DEFAULT NULL,
  `encourage` varchar(255) DEFAULT '0',
  `likes` varchar(255) DEFAULT '0',
  `poot` int(11) DEFAULT '0',
  `timei` datetime DEFAULT NULL,
  `class` varchar(255) DEFAULT NULL,
  `status` varchar(16) NOT NULL DEFAULT 'pending',
  `reviewed_at` datetime DEFAULT NULL,
  `reviewed_by` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_post_class_timei` (`class`, `timei`),
  KEY `idx_post_timei` (`timei`),
  KEY `idx_post_fromer` (`fromer`),
  KEY `idx_post_zt` (`zt`),
  KEY `idx_post_status` (`status`, `timei`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 板块（IA-01：type/parent_id/slug/position 支撑 分类→板块→帖子 三级容器）
DROP TABLE IF EXISTS `post_class`;
CREATE TABLE `post_class` (
  `id` varchar(255) NOT NULL,
  `names` varchar(255) DEFAULT NULL,
  `levels` varchar(255) DEFAULT NULL,
  `describeion` varchar(255) DEFAULT NULL,
  `type` varchar(16) NOT NULL DEFAULT 'board',
  `parent_id` varchar(255) DEFAULT NULL,
  `slug` varchar(128) DEFAULT NULL,
  `position` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_post_class_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 商城商品
DROP TABLE IF EXISTS `shop`;
CREATE TABLE `shop` (
  `spname` varchar(40) DEFAULT NULL,
  `spjs` longtext,
  `spprice` int(11) DEFAULT NULL,
  `spht` varchar(255) DEFAULT NULL,
  `flid` varchar(80) DEFAULT NULL,
  `spkm` varchar(20) DEFAULT NULL,
  KEY `idx_shop_flid` (`flid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `shop` VALUES ('改名卡', '一张可以改变你的名字的卡', 100, 'changename', 'ltzy', 'gmk876');

-- 商城分类
DROP TABLE IF EXISTS `shopspfllist`;
CREATE TABLE `shopspfllist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `flm` varchar(255) DEFAULT NULL,
  `flkey` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO `shopspfllist` VALUES (1, '论坛专业', 'ltzy');

-- 订单/发卡记录
DROP TABLE IF EXISTS `shopsplist`;
CREATE TABLE `shopsplist` (
  `ddh` varchar(255) DEFAULT NULL,
  `ddname` varchar(60) DEFAULT NULL,
  `spkey` varchar(255) DEFAULT NULL,
  `lxfs` varchar(255) DEFAULT NULL,
  KEY `idx_shopsplist_ddh` (`ddh`),
  KEY `idx_shopsplist_lxfs` (`lxfs`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 后台旧商品扩展表（兼容后台插件使用）
DROP TABLE IF EXISTS `shopsp`;
CREATE TABLE `shopsp` (
  `spname` varchar(255) DEFAULT NULL,
  `spjs` text,
  `spjg` varchar(255) DEFAULT NULL,
  `spkm` varchar(255) DEFAULT NULL,
  KEY `idx_shopsp_spkm` (`spkm`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 后台公告扩展表
DROP TABLE IF EXISTS `dlgglist`;
CREATE TABLE `dlgglist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bt` varchar(255) DEFAULT NULL,
  `nr` longtext,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;

-- 后台访问统计
DROP TABLE IF EXISTS `hit`;
CREATE TABLE `hit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;

-- 后台卡密/Key 表
DROP TABLE IF EXISTS `keybn`;
CREATE TABLE `keybn` (
  `keyz` varchar(255) DEFAULT NULL,
  KEY `idx_keybn_keyz` (`keyz`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 前台用户
DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `id` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `tximg` varchar(200) DEFAULT NULL,
  `uname` varchar(10) DEFAULT NULL,
  `spkcin` int(11) DEFAULT '0',
  `qddate` varchar(30) DEFAULT NULL,
  `bdmail` varchar(255) DEFAULT NULL,
  `bars` text,
  `signature` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 后台管理员（安装时写入随机口令哈希，首次登录强制改密）
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `must_change_pw` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;
