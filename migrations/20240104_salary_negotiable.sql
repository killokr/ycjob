USE ycjob;

-- 为岗位表添加薪资面议字段
ALTER TABLE jobs ADD COLUMN IF NOT EXISTS salary_negotiable TINYINT(1) NOT NULL DEFAULT 0 COMMENT '是否薪资面议：0-否，1-是';