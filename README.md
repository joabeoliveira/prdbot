# AI PRD Generator MVP

SaaS application for generating professional Product Requirements Documents (PRDs) using AI (OpenAI or Google Gemini).

## 🚀 Tech Stack

- **Backend**: PHP 8.2+ (Pure/Vanilla) - Simple MVC structure
- **Database**: Supabase (PostgreSQL)
- **Frontend**: HTML5, Vanilla JavaScript, Tailwind CSS (CDN)
- **Infrastructure**: Docker (Easypanel ready)
- **AI Integration**: OpenAI API & Google Gemini API
- **Automation**: n8n Webhooks
- **PDF Generation**: html2pdf.js (client-side)

## 📋 Features

### User Features
- ✅ Authentication (Login/Logout)
- ✅ Credit-based PRD generation
- ✅ AI-powered PRD creation
- ✅ Download PRDs as PDF
- ✅ Copy PRD to clipboard
- ✅ Generation history

### Admin Features
- ✅ Dynamic AI provider configuration (OpenAI/Gemini)
- ✅ API key management
- ✅ Custom system prompt editor
- ✅ User management
- ✅ Credit management
- ✅ User blocking/activation

## 🛠️ Installation

### Prerequisites
- Docker & Docker Compose
- Supabase account (or PostgreSQL database)
- OpenAI or Google Gemini API key
- (Optional) n8n instance for webhooks

### Setup Steps

1. **Clone the repository**
```bash
git clone <repository-url>
cd prdbot
```

2. **Configure environment variables**
```bash
cp .env.example .env
```

Edit `.env` with your credentials:
- Supabase database credentials
- n8n webhook URLs (optional)

3. **Setup database**

Run the SQL schema in your Supabase SQL editor:
```bash
database/schema.sql
```

This will create:
- All required tables
- Default admin user: `admin@prdbot.com` / `admin123` ⚠️ **CHANGE THIS PASSWORD!**
- Default settings

4. **Build and run with Docker**

```bash
# Build the image
docker-compose build

# Start the container
docker-compose up -d

# View logs
docker-compose logs -f
```

5. **Access the application**
- Local: http://localhost:8080
- Login with: `admin@prdbot.com` / `admin123`

## 🐳 Easypanel Deployment

1. Create a new app in Easypanel
2. Connect your Git repository
3. Set environment variables in Easypanel:
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
   - `DB_PORT`
   - `N8N_WEBHOOK_*` (optional)

4. Deploy!

## 📁 Project Structure

```
/var/www/html
├── Dockerfile
├── docker-compose.yml
├── .env
├── database/
│   └── schema.sql
├── src/
│   ├── Config/
│   │   ├── Database.php
│   │   └── env.php
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── AdminController.php
│   │   ├── UserController.php
│   │   └── AiGeneratorController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Settings.php
│   │   └── Prd.php
│   ├── Services/
│   │   ├── OpenAIService.php
│   │   ├── GeminiService.php
│   │   └── N8nService.php
│   └── Views/
│       ├── layouts/
│       │   ├── header.php
│       │   └── footer.php
│       ├── auth/
│       │   └── login.php
│       ├── admin/
│       │   ├── dashboard.php
│       │   ├── settings.php
│       │   └── users.php
│       └── user/
│           └── dashboard.php
└── public/
    ├── index.php (Router)
    ├── css/
    └── js/
```

## 🔐 Security

- SQL Injection protection via PDO Prepared Statements
- XSS protection with proper output escaping
- Password hashing with bcrypt
- Session-based authentication
- Security headers configured

## 📝 Default Admin Credentials

**⚠️ IMPORTANT: Change these immediately after first login!**

- Email: `admin@prdbot.com`
- Password: `admin123`

## 🔧 Configuration

### AI Provider Setup

1. Login as admin
2. Go to Settings
3. Select AI provider (OpenAI or Gemini)
4. Enter your API key
5. Customize the system prompt (optional)
6. Save settings

### n8n Webhooks (Optional)

Configure webhook URLs in `.env`:
- `N8N_WEBHOOK_NEW_USER`: Triggered on user registration
- `N8N_WEBHOOK_GENERATION`: Triggered on PRD generation
- `N8N_WEBHOOK_LOW_CREDITS`: Triggered when credits reach 0

## 📊 Database Tables

- **users**: User accounts and subscription info
- **settings**: Dynamic system configuration
- **prds**: Generated PRD documents history

## 🤝 Contributing

This is an MVP project. Feel free to fork and customize!

## 📄 License

MIT License

## 🆘 Support

For issues and questions, please open an issue in the repository.
