-- 阶段4 附件元数据（D-06）
-- 使用 CREATE TABLE IF NOT EXISTS，供全新安装与旧库迁移共用
CREATE TABLE IF NOT EXISTS `attachment` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `owner_id` varchar(255) NOT NULL,
  `path` varchar(512) NOT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `mime` varchar(128) DEFAULT NULL,
  `size` int(11) unsigned NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_attachment_owner` (`owner_id`),
  KEY `idx_attachment_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
