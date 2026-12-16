CREATE DATABASE IF NOT EXISTS dataflow_pro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dataflow_pro;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS audit_logs, job_failures, job_queue, processed_records, workflow_steps, workflows,
 api_request_logs, api_connections, scheduled_tasks, reports, notifications, tenant_users, role_permissions,
 permissions, roles, users, tenants;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE tenants (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 slug VARCHAR(160) NOT NULL UNIQUE,
 plan VARCHAR(40) NOT NULL DEFAULT 'starter',
 status ENUM('active','suspended','cancelled') NOT NULL DEFAULT 'active',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 status ENUM('active','invited','disabled') NOT NULL DEFAULT 'active',
 last_login_at DATETIME NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE roles (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 tenant_id BIGINT UNSIGNED NULL,
 name VARCHAR(80) NOT NULL,
 slug VARCHAR(80) NOT NULL,
 is_system TINYINT(1) NOT NULL DEFAULT 0,
 UNIQUE KEY uq_role_tenant_slug (tenant_id, slug),
 CONSTRAINT fk_roles_tenant FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE permissions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 permission_key VARCHAR(120) NOT NULL UNIQUE,
 description VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE role_permissions (
 role_id BIGINT UNSIGNED NOT NULL,
 permission_id BIGINT UNSIGNED NOT NULL,
 PRIMARY KEY(role_id, permission_id),
 FOREIGN KEY(role_id) REFERENCES roles(id) ON DELETE CASCADE,
 FOREIGN KEY(permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tenant_users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 tenant_id BIGINT UNSIGNED NOT NULL,
 user_id BIGINT UNSIGNED NOT NULL,
 role_id BIGINT UNSIGNED NOT NULL,
 status ENUM('active','invited','disabled') NOT NULL DEFAULT 'active',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_tenant_user (tenant_id,user_id),
 KEY idx_tenant_users_user (user_id),
 FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE api_connections (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 tenant_id BIGINT UNSIGNED NOT NULL,
 name VARCHAR(150) NOT NULL,
 base_url VARCHAR(2048) NOT NULL,
 auth_type ENUM('none','api_key','bearer','basic') NOT NULL DEFAULT 'none',
 credentials_encrypted TEXT NULL,
 default_headers JSON NULL,
 status ENUM('active','disabled','error') NOT NULL DEFAULT 'active',
 last_tested_at DATETIME NULL,
 created_by BIGINT UNSIGNED NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
 KEY idx_api_connections_tenant_status(tenant_id,status),
 FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
 FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE api_request_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 tenant_id BIGINT UNSIGNED NOT NULL,
 connection_id BIGINT UNSIGNED NULL,
 http_method VARCHAR(10) NOT NULL,
 endpoint VARCHAR(2048) NOT NULL,
 response_code SMALLINT UNSIGNED NULL,
 duration_ms INT UNSIGNED NULL,
 request_meta JSON NULL,
 response_excerpt TEXT NULL,
 error_message TEXT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 KEY idx_api_logs_tenant_created(tenant_id,created_at),
 FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
 FOREIGN KEY(connection_id) REFERENCES api_connections(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE workflows (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 tenant_id BIGINT UNSIGNED NOT NULL,
 name VARCHAR(160) NOT NULL,
 description TEXT NULL,
 status ENUM('draft','active','paused','archived') NOT NULL DEFAULT 'draft',
 definition_json JSON NOT NULL,
 created_by BIGINT UNSIGNED NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
 KEY idx_workflows_tenant_status(tenant_id,status),
 FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
 FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE workflow_steps (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 workflow_id BIGINT UNSIGNED NOT NULL,
 step_order SMALLINT UNSIGNED NOT NULL,
 step_type VARCHAR(80) NOT NULL,
 config_json JSON NOT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_workflow_step_order(workflow_id,step_order),
 FOREIGN KEY(workflow_id) REFERENCES workflows(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE scheduled_tasks (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 tenant_id BIGINT UNSIGNED NOT NULL,
 workflow_id BIGINT UNSIGNED NOT NULL,
 cron_expression VARCHAR(100) NOT NULL,
 timezone VARCHAR(80) NOT NULL DEFAULT 'UTC',
 next_run_at DATETIME NULL,
 last_run_at DATETIME NULL,
 status ENUM('active','paused') NOT NULL DEFAULT 'active',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 KEY idx_scheduled_due(status,next_run_at),
 FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
 FOREIGN KEY(workflow_id) REFERENCES workflows(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE job_queue (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 tenant_id BIGINT UNSIGNED NOT NULL,
 job_type VARCHAR(100) NOT NULL,
 payload_json JSON NOT NULL,
 status ENUM('queued','running','completed','failed','cancelled') NOT NULL DEFAULT 'queued',
 attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
 max_attempts TINYINT UNSIGNED NOT NULL DEFAULT 3,
 available_at DATETIME NOT NULL,
 reserved_at DATETIME NULL,
 reserved_by VARCHAR(120) NULL,
 started_at DATETIME NULL,
 finished_at DATETIME NULL,
 error_message TEXT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
 KEY idx_queue_claim(status,available_at,id),
 KEY idx_queue_tenant(tenant_id,status,created_at),
 FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE job_failures (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 tenant_id BIGINT UNSIGNED NOT NULL,
 job_id BIGINT UNSIGNED NOT NULL,
 attempt_number TINYINT UNSIGNED NOT NULL,
 error_message TEXT NOT NULL,
 context_json JSON NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 KEY idx_job_failures_tenant(tenant_id,created_at),
 FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
 FOREIGN KEY(job_id) REFERENCES job_queue(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE processed_records (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 tenant_id BIGINT UNSIGNED NOT NULL,
 source_key VARCHAR(190) NULL,
 source_name VARCHAR(150) NULL,
 record_hash CHAR(64) NULL,
 data_json JSON NOT NULL,
 quality_score DECIMAL(5,2) NULL,
 processed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 KEY idx_records_tenant_processed(tenant_id,processed_at),
 KEY idx_records_tenant_source(tenant_id,source_key),
 UNIQUE KEY uq_tenant_record_hash(tenant_id,record_hash),
 FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reports (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 tenant_id BIGINT UNSIGNED NOT NULL,
 name VARCHAR(160) NOT NULL,
 report_type VARCHAR(80) NOT NULL,
 parameters_json JSON NULL,
 generated_path VARCHAR(500) NULL,
 generated_at DATETIME NULL,
 created_by BIGINT UNSIGNED NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
 FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE notifications (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 tenant_id BIGINT UNSIGNED NOT NULL,
 user_id BIGINT UNSIGNED NULL,
 title VARCHAR(180) NOT NULL,
 message TEXT NOT NULL,
 type ENUM('info','success','warning','error') NOT NULL DEFAULT 'info',
 read_at DATETIME NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 KEY idx_notifications_user(user_id,read_at),
 FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 tenant_id BIGINT UNSIGNED NOT NULL,
 user_id BIGINT UNSIGNED NULL,
 action VARCHAR(120) NOT NULL,
 entity_type VARCHAR(100) NOT NULL,
 entity_id BIGINT UNSIGNED NULL,
 metadata_json JSON NULL,
 ip_address VARCHAR(45) NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 KEY idx_audit_tenant_created(tenant_id,created_at),
 KEY idx_audit_entity(tenant_id,entity_type,entity_id),
 FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Global roles: tenant_id NULL. MySQL permits multiple NULL values in a unique key.
INSERT INTO roles (tenant_id,name,slug,is_system) VALUES
(NULL,'Owner','owner',1),(NULL,'Administrator','administrator',1),
(NULL,'Analyst','analyst',1),(NULL,'Member','member',1);

INSERT INTO permissions(permission_key,description) VALUES
('dashboard.view','View workspace dashboard'),
('connections.view','View API connections'),
('connections.manage','Create and manage API connections'),
('data.import','Import and process data'),
('data.export','Export data'),
('workflows.view','View automation workflows'),
('workflows.manage','Create and manage workflows'),
('analytics.view','View analytics and reports'),
('users.manage','Manage workspace users'),
('settings.manage','Manage workspace settings'),
('audit.view','View audit logs');
