# MPTI Chatbase AI - Testing Guide

## 🚀 Quick Start Testing

### 1. Start the Intelligent Agent Backend

```bash
# Navigate to python-backend directory
cd wp-content/plugins/mpti-chatbase/python-backend/

# Option A: Use launcher (recommended)
python start_backend.py

# Option B: Direct start
python intelligent_agent.py

# Option C: Windows batch
start_backend.bat
```

### 2. Verify Backend is Running

**Test Health Endpoint:**
```bash
curl http://localhost:5000/health
```

**Expected Response:**
```json
{
  "status": "healthy",
  "timestamp": "2024-01-01T12:00:00",
  "version": "2.0.0-intelligent-agent",
  "intelligence": {
    "pages_analyzed": 12,
    "navigation_structure": true,
    "agent_ready": true
  }
}
```

### 3. Test Chat Endpoint

```bash
curl -X POST http://localhost:5000/chat/intelligent \
  -H "Content-Type: application/json" \
  -d '{"message": "Tell me about MPTI programs"}'
```

**Expected Response:**
```json
{
  "reply": "Great! I'd be happy to help you with MPTI programs...",
  "conversation_id": "default",
  "source": "intelligent_agent",
  "response_time": 1.23,
  "intelligence_level": "high",
  "features": ["content_analysis", "intent_detection", "smart_navigation", "contextual_ctas"]
}
```

## 🔧 WordPress Plugin Testing

### 1. Configure WordPress Settings

1. Go to **WordPress Admin** → **MPTI Chat AI** → **Settings**
2. Set **Backend URL**: `http://localhost:5000`
3. Set **Backend Mode**: `Intelligent Agent`
4. Click **Test Connection** - should show ✅ Connected

### 2. Test from WordPress Admin

1. Go to **Settings** page
2. Enter test message: `"What programs does MPTI offer?"`
3. Select endpoint: `Intelligent Agent - Advanced`
4. Click **Send Test Message**
5. Should receive intelligent response with CTAs

### 3. Test Frontend Chat Widget

1. Visit any page on your WordPress site
2. Chat widget should appear in bottom-right corner
3. Click to open and test with messages like:
   - "Tell me about MPTI"
   - "How do I apply?"
   - "What are the admission requirements?"

## 📋 Test Scenarios

### Basic Functionality Tests

**Test 1: Greeting**
```
Input: "Hello"
Expected: Welcome message with MPTI info and navigation options
```

**Test 2: Program Inquiry**
```
Input: "What programs do you offer?"
Expected: Detailed program list with CTAs to apply/learn more
```

**Test 3: Application Process**
```
Input: "How do I apply?"
Expected: Step-by-step application guidance with direct links
```

**Test 4: TACT Program**
```
Input: "Tell me about TACT program"
Expected: Comprehensive TACT program details with application CTAs
```

### Advanced Intelligence Tests

**Test 5: Intent Detection**
```
Input: "I want to study mechanical engineering"
Expected: Mechanical engineering program details + application CTAs
```

**Test 6: Navigation Assistance**
```
Input: "Where can I find admission requirements?"
Expected: Direct link to admissions page + requirements summary
```

**Test 7: Contextual CTAs**
```
Input: "I'm interested in welding"
Expected: Welding program info + "Apply for Welding Program" CTA
```

## 🔍 Debugging

### Check Backend Logs
```bash
# Backend logs show in terminal
python intelligent_agent.py
# Look for: "🤖 Intelligent response generated in X.XXs"
```

### Check WordPress Logs
```php
// Enable in wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);

// Check: /wp-content/debug.log
```

### Common Issues

**Backend Not Starting:**
```bash
# Install dependencies
pip install flask flask-cors requests beautifulsoup4

# Check port availability
netstat -an | findstr :5000
```

**Connection Failed:**
- Verify backend URL in WordPress settings
- Check Windows Firewall
- Ensure backend is running on correct port

**No AI Responses:**
- Check if Groq API key is configured
- Test with rule-based responses first
- Verify AI provider settings

## ✅ Success Indicators

**Backend Working:**
- ✅ Health endpoint returns 200
- ✅ Chat endpoint returns intelligent responses
- ✅ Logs show "pages_analyzed" > 0

**WordPress Integration:**
- ✅ Connection test passes
- ✅ Admin test interface works
- ✅ Frontend widget displays responses

**Intelligent Features:**
- ✅ Responses include CTAs
- ✅ Context-aware answers
- ✅ Smart navigation suggestions
- ✅ Intent detection working

## 🎯 Performance Benchmarks

**Response Times:**
- Health check: < 100ms
- Simple chat: < 2 seconds
- Complex analysis: < 5 seconds

**Intelligence Metrics:**
- Pages analyzed: 10-15
- CTAs per response: 2-4
- Intent detection: 90%+ accuracy
- Navigation suggestions: Context-relevant

## 🚀 Production Deployment

**Backend:**
```bash
pip install gunicorn
gunicorn -w 4 -b 0.0.0.0:5000 intelligent_agent:app
```

**WordPress:**
- Update backend URL to production server
- Configure SSL/HTTPS
- Set up monitoring and logging