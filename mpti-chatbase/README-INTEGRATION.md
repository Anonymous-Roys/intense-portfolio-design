# MPTI Chatbase AI - Python Backend Integration

## Overview

The MPTI Chatbase AI WordPress plugin has been fully integrated with the Python backend to provide advanced AI-powered chatbot capabilities for MPTI Technical Institute. The plugin now supports multiple backend modes and AI providers.

## 🚀 Features

### WordPress Plugin Features
- **Dual Backend Modes**: Choose between Enhanced Chatbot or Intelligent Agent
- **AI Provider Support**: Groq (recommended), Ollama (local), or Rule-based responses
- **Enhanced Chat Widget**: Supports CTAs, external links, and rich message formatting
- **Real-time Analytics**: Track conversations and performance metrics
- **Admin Dashboard**: Comprehensive settings and testing interface

### Python Backend Features
- **Enhanced Backend (enhanced_chatbot.py)**: External links and forms integration
- **Intelligent Agent (intelligent_agent.py)**: Advanced website analysis with smart CTAs

## 📁 Project Structure

```
mpti-chatbase/
├── 📄 mpti-chatbase.php                 (Main plugin file)
├── 🔧 uninstall.php                     (Cleanup script)
├── 📊 admin/
│   ├── 🎛️ admin-settings.php            (Main settings page)
│   ├── 🤖 ai-settings-new.php           (AI configuration)
│   ├── 📚 knowledge-base.php            (Document management)
│   └── 📈 analytics.php                 (Analytics dashboard)
├── 🔌 includes/
│   ├── 🏗️ class-mpti-chatbase.php       (Main plugin class)
│   ├── 🔄 class-api-handler.php         (REST API handler)
│   ├── 🧠 class-ai-integration.php      (AI model integration)
│   ├── 📖 class-knowledge-base.php      (Vector database)
│   ├── 😊 class-sentiment-analyzer.php  (Sentiment analysis)
│   └── 🎯 class-chat-widget.php         (Frontend widget)
├── 🌐 public/
│   ├── 🎨 css/
│   │   └── chat-widget.css              (Enhanced chat UI styles)
│   ├── ⚡ js/
│   │   ├── chat-widget.js               (Enhanced frontend logic)
│   │   └── admin-advanced.js            (Admin JS)
│   └── 📁 views/
│       └── chat-widget.php              (Chat HTML template)
├── 🐍 python-backend/
│   ├── 🚀 start_backend.py              (Backend launcher)
│   ├── 🪟 start_backend.bat             (Windows launcher)
│   ├── 🔗 enhanced_chatbot.py           (Enhanced - External links)
│   ├── 🧠 intelligent_agent.py          (Intelligent - Advanced analysis)
│   ├── ⚙️ config.py                     (Configuration)
│   └── 📋 requirements.txt              (Python dependencies)
└── 📝 README-INTEGRATION.md             (This file)
```

## 🛠️ Installation & Setup

### 1. WordPress Plugin Installation

1. Upload the plugin folder to `/wp-content/plugins/`
2. Activate the plugin in WordPress admin
3. Go to **MPTI Chat AI** → **Settings** in the admin menu

### 2. Python Backend Setup

#### Option A: Using the Launcher (Recommended)

```bash
# Navigate to the python-backend directory
cd wp-content/plugins/mpti-chatbase/python-backend/

# Windows
start_backend.bat enhanced

# Linux/Mac
python start_backend.py --backend enhanced --port 5000
```

#### Option B: Manual Setup

```bash
# Install dependencies
pip install flask flask-cors requests beautifulsoup4 python-dotenv

# Start the enhanced backend
python enhanced_chatbot.py
```

### 3. Configuration

#### WordPress Settings

1. **Backend Configuration**:
   - Backend URL: `http://localhost:5000`
   - Backend Mode: Choose from Enhanced or Intelligent
   - Test the connection

2. **AI Settings**:
   - AI Provider: Groq (recommended)
   - Get free API key from [console.groq.com](https://console.groq.com/keys)
   - AI Model: Llama 3 8B (recommended)

#### Environment Variables (.env)

```env
# AI Provider Configuration
AI_PROVIDER=groq
AI_MODEL=llama3-8b-8192

# Groq API Configuration
GROQ_API_KEY=your_groq_api_key_here
GROQ_BASE_URL=https://api.groq.com/openai/v1

# Server Configuration
HOST=0.0.0.0
PORT=5000
DEBUG=True
```

## 🎯 Backend Modes

### Enhanced Backend (enhanced_chatbot.py) - Default
- **Best for**: External links and forms integration
- **Features**: Intelligent link extraction, application forms, CTAs
- **Endpoints**: `/chat`, `/health`, `/refresh`

### Intelligent Agent (intelligent_agent.py)
- **Best for**: Advanced website analysis and smart navigation
- **Features**: Comprehensive page analysis, contextual CTAs, intelligent routing
- **Endpoints**: `/chat/intelligent`, `/health`, `/refresh-intelligence`

## 🔧 API Endpoints

### WordPress REST API
- `POST /wp-json/mpti/v1/ask` - Main chat endpoint
- `GET /wp-json/mpti/v1/analytics` - Analytics data
- `POST /wp-json/mpti/v1/knowledge/search` - Knowledge base search
- `POST /wp-json/mpti/v1/website/refresh` - Refresh website content

### Python Backend API
- `GET /health` - Health check
- `POST /chat` - Enhanced chat (enhanced_chatbot.py)
- `POST /chat/intelligent` - Intelligent agent (intelligent_agent.py)
- `POST /refresh` - Refresh enhanced backend
- `POST /refresh-intelligence` - Refresh intelligent agent

## 🎨 Frontend Features

### Enhanced Chat Widget
- **Rich Message Formatting**: Supports bold text, lists, and links
- **CTAs**: Action buttons for quick navigation
- **External Links**: Direct links to forms and applications
- **Source Indicators**: Shows which backend/AI provided the response
- **Sentiment Analysis**: Visual indicators for user emotions
- **Responsive Design**: Works on all devices

### Admin Interface
- **Connection Testing**: Test backend connectivity
- **AI Testing**: Test AI responses directly from admin
- **Analytics Dashboard**: View conversation metrics
- **Knowledge Base Management**: Refresh MPTI website content

## 🔍 Testing

### Backend Testing
```bash
# Test health endpoint
curl http://localhost:5000/health

# Test enhanced chat endpoint
curl -X POST http://localhost:5000/chat \
  -H "Content-Type: application/json" \
  -d '{"message": "Tell me about MPTI programs"}'
```

### WordPress Testing
1. Go to **MPTI Chat AI** → **Settings**
2. Click "Test Connection" to verify backend connectivity
3. Use the "Quick Test" interface to test chat responses
4. Go to **AI Settings** to test AI responses directly

## 🚀 Deployment

### Production Deployment

1. **Backend Deployment**:
   ```bash
   # Use production WSGI server
   pip install gunicorn
   gunicorn -w 4 -b 0.0.0.0:5000 enhanced_chatbot:app
   ```

2. **WordPress Configuration**:
   - Update backend URL to production server
   - Configure proper API keys
   - Enable caching if needed

3. **Security**:
   - Use HTTPS for production
   - Secure API keys in environment variables
   - Configure proper CORS settings

## 🔧 Troubleshooting

### Common Issues

1. **Backend Connection Failed**:
   - Check if Python backend is running
   - Verify the backend URL in WordPress settings
   - Check firewall settings

2. **AI Responses Not Working**:
   - Verify Groq API key is configured
   - Check AI provider settings
   - Test API key in AI Settings page

3. **Database Errors**:
   - Check database table creation
   - Verify WordPress database permissions
   - Reactivate plugin to recreate tables

### Debug Mode
Enable debug mode in WordPress `wp-config.php`:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

Check logs in `/wp-content/debug.log` and Python backend logs.

## 📊 Performance

### Optimization Tips
- Use Groq for fastest AI responses
- Enable caching for knowledge base
- Optimize database queries
- Use CDN for static assets

### Monitoring
- Monitor backend health endpoint
- Track response times in analytics
- Monitor API usage limits
- Set up error logging

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

GPL v2 or later - Same as WordPress

## 🆘 Support

For support and questions:
- Check the troubleshooting section
- Review WordPress and Python logs
- Test individual components
- Contact the MPTI AI Team

---

**MPTI Chatbase AI** - Empowering MPTI Technical Institute with intelligent conversational AI.