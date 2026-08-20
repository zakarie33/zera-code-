-- Run once on existing Zeracode databases (phpMyAdmin or mysql CLI)
USE zeracode;

ALTER TABLE projects ADD COLUMN live_demo_url VARCHAR(255) NULL AFTER demo_url;
ALTER TABLE projects ADD COLUMN youtube_demo_url VARCHAR(255) NULL AFTER live_demo_url;
ALTER TABLE projects ADD COLUMN demo_video_file VARCHAR(255) NULL AFTER youtube_demo_url;

UPDATE projects SET live_demo_url = demo_url WHERE (live_demo_url IS NULL OR live_demo_url = '') AND demo_url IS NOT NULL AND demo_url != '';
