-- SEO Optimization Tool Database Schema
-- Run this SQL to set up the database

CREATE DATABASE IF NOT EXISTS seo_tool CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE seo_tool;

CREATE TABLE IF NOT EXISTS seo_analyses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    url VARCHAR(2048) NOT NULL,
    page_title VARCHAR(512),
    meta_description TEXT,
    meta_keywords TEXT,
    canonical_url VARCHAR(2048),
    robots_meta VARCHAR(255),
    viewport_meta VARCHAR(255),
    og_title VARCHAR(512),
    og_description TEXT,
    og_image VARCHAR(2048),
    h1_count INT DEFAULT 0,
    h2_count INT DEFAULT 0,
    h3_count INT DEFAULT 0,
    h4_count INT DEFAULT 0,
    h5_count INT DEFAULT 0,
    h6_count INT DEFAULT 0,
    h1_tags TEXT,
    total_images INT DEFAULT 0,
    images_without_alt INT DEFAULT 0,
    internal_links INT DEFAULT 0,
    external_links INT DEFAULT 0,
    word_count INT DEFAULT 0,
    page_size_kb DECIMAL(10,2),
    load_time_ms INT,
    https_enabled TINYINT(1) DEFAULT 0,
    schema_markup TINYINT(1) DEFAULT 0,
    sitemap_found TINYINT(1) DEFAULT 0,
    robots_txt_found TINYINT(1) DEFAULT 0,
    overall_score INT DEFAULT 0,
    issues_json TEXT,
    keywords_json TEXT,
    analyzed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_url (url(255)),
    INDEX idx_analyzed_at (analyzed_at)
);

CREATE TABLE IF NOT EXISTS keyword_analysis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    analysis_id INT NOT NULL,
    keyword VARCHAR(255) NOT NULL,
    frequency INT DEFAULT 0,
    density DECIMAL(5,2) DEFAULT 0,
    FOREIGN KEY (analysis_id) REFERENCES seo_analyses(id) ON DELETE CASCADE,
    INDEX idx_analysis_id (analysis_id)
);
