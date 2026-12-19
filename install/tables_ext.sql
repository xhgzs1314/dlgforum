-- 阶段1 领域模型扩展表（O-02）
-- 使用 CREATE TABLE IF NOT EXISTS，供全新安装与旧库迁移共用

CREATE TABLE IF NOT EXISTS `role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(64) NOT NULL,
  `slug` varchar(64) NOT NULL,
  `color` varchar(16) DEFAULT NULL,
  `position` int(11) NOT NULL DEFAULT 0,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_role_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `permission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `perm_key` varchar(64) NOT NULL,
  `allowed` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_permission_role_key` (`role_id`, `perm_key`),
  KEY `idx_permission_key` (`perm_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `user_role` (
  `user_id` varchar(64) NOT NULL,
  `role_id` int(11) NOT NULL,
  `assigned_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`, `role_id`),
  KEY `idx_user_role_role` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `message` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `channel` varchar(64) NOT NULL DEFAULT 'lobby',
  `board_id` varchar(255) DEFAULT NULL,
  `thread_id` varchar(255) DEFAULT NULL,
  `author_id` varchar(255) DEFAULT NULL,
  `body` longtext,
  `type` varchar(32) NOT NULL DEFAULT 'text',
  `reply_to` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `edited_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_message_channel_created` (`channel`, `created_at`),
  KEY `idx_message_thread` (`thread_id`),
  KEY `idx_message_author` (`author_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tag` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(64) NOT NULL,
  `slug` varchar(64) NOT NULL,
  `color` varchar(16) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_tag_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `post_tag` (
  `post_id` varchar(255) NOT NULL,
  `tag_id` int(11) NOT NULL,
  PRIMARY KEY (`post_id`, `tag_id`),
  KEY `idx_post_tag_tag` (`tag_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `reaction` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `target_type` varchar(32) NOT NULL DEFAULT 'post',
  `target_id` varchar(255) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `emoji` varchar(32) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_reaction` (`target_type`, `target_id`, `user_id`, `emoji`),
  KEY `idx_reaction_target` (`target_type`, `target_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mention` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `message_id` bigint(20) DEFAULT NULL,
  `post_id` varchar(255) DEFAULT NULL,
  `comment_cid` varchar(255) DEFAULT NULL,
  `mentioned_user_id` varchar(255) DEFAULT NULL,
  `mentioned_role_id` int(11) DEFAULT NULL,
  `actor_id` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_mention_user_read` (`mentioned_user_id`, `is_read`),
  KEY `idx_mention_post` (`post_id`),
  KEY `idx_mention_comment` (`comment_cid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `relationship` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(255) NOT NULL,
  `target_id` varchar(255) NOT NULL,
  `type` varchar(16) NOT NULL DEFAULT 'friend',
  `status` varchar(16) NOT NULL DEFAULT 'pending',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_relationship` (`user_id`, `target_id`, `type`),
  KEY `idx_relationship_target` (`target_id`, `type`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `audit_log` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `actor_id` varchar(255) DEFAULT NULL,
  `action` varchar(64) NOT NULL,
  `target_type` varchar(32) DEFAULT NULL,
  `target_id` varchar(255) DEFAULT NULL,
  `before_json` longtext,
  `after_json` longtext,
  `ip` varchar(64) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_actor_time` (`actor_id`, `created_at`),
  KEY `idx_audit_action_time` (`action`, `created_at`),
  KEY `idx_audit_target` (`target_type`, `target_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `unread` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(255) NOT NULL,
  `scope_type` varchar(32) NOT NULL DEFAULT 'channel',
  `scope_id` varchar(255) NOT NULL,
  `last_read_id` bigint(20) NOT NULL DEFAULT 0,
  `last_read_at` datetime DEFAULT NULL,
  `unread_count` int(11) NOT NULL DEFAULT 0,
  `muted_until` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_unread_scope` (`user_id`, `scope_type`, `scope_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- G-01：板块级权限覆盖（IA-01 频道级权限的论坛形态）
-- role_id = 0 代表 @everyone；mode 1=allow 0=deny；不存在的行 = 继承全局
CREATE TABLE IF NOT EXISTS `board_overwrite` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `board_id` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL DEFAULT 0,
  `perm_key` varchar(32) NOT NULL,
  `mode` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_board_overwrite` (`board_id`, `role_id`, `perm_key`),
  KEY `idx_board_overwrite_board` (`board_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- G-02/G-03/G-05：治理设置、自动审核规则、禁言与慢模式限流
CREATE TABLE IF NOT EXISTS `site_setting` (
  `skey` varchar(64) NOT NULL,
  `svalue` text,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`skey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `automod_rule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `type` varchar(16) NOT NULL DEFAULT 'keyword',
  `pattern` text NOT NULL,
  `scope` varchar(16) NOT NULL DEFAULT 'all',
  `action` varchar(16) NOT NULL DEFAULT 'block',
  `replacement` varchar(255) DEFAULT '***',
  `duration_minutes` int(11) NOT NULL DEFAULT 60,
  `enabled` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_automod_enabled` (`enabled`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `user_mute` (
  `user_id` varchar(255) NOT NULL,
  `muted_until` datetime NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_by` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  KEY `idx_user_mute_until` (`muted_until`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `rate_limit` (
  `scope` varchar(64) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `last_at` datetime NOT NULL,
  PRIMARY KEY (`scope`, `user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- L-02：内容举报（target_type = post / comment / attachment）
CREATE TABLE IF NOT EXISTS `report` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `target_type` varchar(32) NOT NULL,
  `target_id` varchar(255) NOT NULL,
  `reporter_id` varchar(255) DEFAULT NULL,
  `reason` varchar(500) NOT NULL DEFAULT '',
  `status` varchar(16) NOT NULL DEFAULT 'pending',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `handled_at` datetime DEFAULT NULL,
  `handled_by` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_report_status_created` (`status`, `created_at`),
  KEY `idx_report_target` (`target_type`, `target_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- L-03：用户封禁/踢出（until 为空表示永久；保留内容，仅阻断登录与发言）
CREATE TABLE IF NOT EXISTS `user_ban` (
  `user_id` varchar(255) NOT NULL,
  `kind` varchar(16) NOT NULL DEFAULT 'ban',
  `reason` varchar(255) DEFAULT NULL,
  `until` datetime DEFAULT NULL,
  `created_by` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  KEY `idx_user_ban_until` (`until`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 默认角色种子
INSERT IGNORE INTO `role` (`name`, `slug`, `color`, `position`, `is_default`) VALUES
  ('成员', 'member', NULL, 0, 1),
  ('管理员', 'admin', '#5865F2', 100, 0);

-- G-01 默认授权种子：admin 角色持有全部权限键；member 角色持有基础内容权限
INSERT IGNORE INTO `permission` (`role_id`, `perm_key`, `allowed`)
SELECT r.id, k.perm_key, 1
FROM `role` r
JOIN (
  SELECT 'content.post' AS perm_key
  UNION SELECT 'content.comment'
  UNION SELECT 'mod.delete_post'
  UNION SELECT 'mod.ban_user'
  UNION SELECT 'admin.panel'
  UNION SELECT 'admin.settings'
  UNION SELECT 'admin.boards'
  UNION SELECT 'admin.posts'
  UNION SELECT 'admin.roles'
  UNION SELECT 'admin.members'
  UNION SELECT 'admin.tags'
) k ON 1=1
WHERE r.slug = 'admin';

INSERT IGNORE INTO `permission` (`role_id`, `perm_key`, `allowed`)
SELECT r.id, k.perm_key, 1
FROM `role` r
JOIN (
  SELECT 'content.post' AS perm_key
  UNION SELECT 'content.comment'
) k ON 1=1
WHERE r.slug = 'member';
