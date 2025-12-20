-- AI PRD Generator Database Schema
-- PostgreSQL / Supabase

-- Enable UUID extension
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'subscriber' CHECK (role IN ('admin', 'subscriber')),
    credits INTEGER NOT NULL DEFAULT 10,
    subscription_status VARCHAR(50) NOT NULL DEFAULT 'active' CHECK (subscription_status IN ('active', 'inactive', 'trial')),
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Settings table (Dynamic configuration)
CREATE TABLE IF NOT EXISTS settings (
    key VARCHAR(255) PRIMARY KEY,
    value TEXT
);

-- PRDs table
CREATE TABLE IF NOT EXISTS prds (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    title VARCHAR(500) NOT NULL,
    input_text TEXT NOT NULL,
    output_html TEXT NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_prds_user_id ON prds(user_id);
CREATE INDEX IF NOT EXISTS idx_prds_created_at ON prds(created_at DESC);
CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);

-- Insert default settings
INSERT INTO settings (key, value) VALUES
    ('ai_provider', 'openai'),
    ('openai_key', ''),
    ('gemini_key', ''),
    ('system_prompt', 'You are an expert Product Manager. Generate a comprehensive, professional PRD (Product Requirements Document) based on the user''s input. The PRD should include: Executive Summary, Product Vision, Target Audience, Key Features, User Stories, Technical Requirements, Success Metrics, and Timeline. Format the output in clean, structured Markdown.')
ON CONFLICT (key) DO NOTHING;

-- Insert default admin user (password: admin123 - CHANGE THIS!)
-- Password hash for 'admin123'
INSERT INTO users (email, password, role, credits, subscription_status) VALUES
    ('admin@prdbot.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 999999, 'active')
ON CONFLICT (email) DO NOTHING;

-- Comments
COMMENT ON TABLE users IS 'Stores user accounts and subscription information';
COMMENT ON TABLE settings IS 'Dynamic system configuration managed by admin';
COMMENT ON TABLE prds IS 'Generated PRD documents history';
