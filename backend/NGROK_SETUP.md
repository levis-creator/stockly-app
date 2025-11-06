# ngrok Setup Guide - Cross-Network Access

## Overview

ngrok creates a secure tunnel to your local backend, providing a public URL that works across **all networks** (same network, different Wi-Fi, mobile data, etc.). This allows your Android app to access the backend from anywhere.

## Benefits

- ✅ **Same URL across all networks** - Works on any network
- ✅ **HTTPS included** - Secure connection
- ✅ **No firewall configuration** - Works out of the box
- ✅ **Easy to use** - Just start and get a URL

## Setup Steps

### 1. Create ngrok Account (Free)

1. Go to: https://dashboard.ngrok.com/signup
2. Sign up for a free account
3. Verify your email

### 2. Get Your Auth Token

1. After signing up, go to: https://dashboard.ngrok.com/get-started/your-authtoken
2. Copy your authtoken (looks like: `2abc123def456ghi789jkl012mno345pq_6r7s8t9u0v1w2x3y4z5`)

### 3. Configure ngrok (Secure Method)

**Option 1: Using setup script (Recommended)**
```cmd
cd backend
setup-ngrok.bat
```
This will prompt you to add `NGROK_AUTHTOKEN` to your `.env` file.

**Option 2: Manual setup**
1. Open `backend/.env` (or create it from `.env.docker.example`)
2. Add your ngrok authtoken:
   ```env
   NGROK_AUTHTOKEN=2abc123def456ghi789jkl012mno345pq_6r7s8t9u0v1w2x3y4z5
   ```
3. The `ngrok.yml` file will be automatically generated from your `.env` file when you run `start-with-ngrok.bat`

**Security Note:** 
- `ngrok.yml` is in `.gitignore` and will not be committed to git
- Your token is stored in `.env` which is also in `.gitignore`
- Never commit your `.env` file or `ngrok.yml` to version control

### 4. Start Services with ngrok

**Windows:**
```cmd
cd backend
start-with-ngrok.bat
```

**Linux/Mac:**
```bash
cd backend
chmod +x start-with-ngrok.sh
./start-with-ngrok.sh
```

### 5. Get Your Public URL

1. Open ngrok web interface: http://localhost:4040
2. You'll see your public URL (e.g., `https://abc123.ngrok.io`)
3. Copy this URL

### 6. Update Flutter App

Update `frontend/.env.dev`:

```env
API_BASE_URL=https://abc123.ngrok.io
```

Replace `abc123.ngrok.io` with your actual ngrok URL.

## Usage

### Start with ngrok

```cmd
cd backend
start-with-ngrok.bat
```

This will:
- Start Docker services (app, postgres, redis, queue)
- Start ngrok tunnel
- Display access information

### Get ngrok URL

1. Open: http://localhost:4040
2. Copy the "Forwarding" URL
3. Use it in your Flutter app

### View ngrok Logs

```cmd
docker-compose -f docker-compose.yml -f docker-compose.ngrok.yml logs -f ngrok
```

### Stop Services

```cmd
docker-compose down
docker-compose -f docker-compose.yml -f docker-compose.ngrok.yml down
```

## ngrok URL Behavior

### Free Tier
- URL changes each time you restart ngrok
- You'll need to update your Flutter app with the new URL

### Paid Tier (Optional)
- Static domain (e.g., `stockly.ngrok.io`)
- URL stays the same
- No need to update Flutter app

## Troubleshooting

### ngrok URL Not Working

1. **Check ngrok is running:**
   ```cmd
   docker-compose -f docker-compose.yml -f docker-compose.ngrok.yml ps
   ```

2. **Check ngrok logs:**
   ```cmd
   docker-compose -f docker-compose.yml -f docker-compose.ngrok.yml logs ngrok
   ```

3. **Verify authtoken:**
   - Make sure your authtoken is correct in `ngrok.yml`
   - Get a new token from: https://dashboard.ngrok.com/get-started/your-authtoken

### App Can't Connect

1. **Verify ngrok URL:**
   - Check http://localhost:4040 for the current URL
   - Make sure it matches your Flutter app configuration

2. **Check backend is running:**
   ```cmd
   docker-compose ps
   ```

3. **Test ngrok URL:**
   - Open the ngrok URL in a browser
   - You should see your Laravel app

## Alternative: Static ngrok Domain (Paid)

If you want a static domain that never changes:

1. Upgrade to ngrok paid plan
2. Reserve a domain: https://dashboard.ngrok.com/cloud-edge/domains
3. Update `ngrok.yml`:

```yaml
version: "2"
authtoken: YOUR_AUTH_TOKEN
tunnels:
  stockly-backend:
    proto: http
    addr: app:8000
    domain: stockly.ngrok.io  # Your reserved domain
    inspect: true
```

## Quick Reference

| Task | Command |
|------|---------|
| Start with ngrok | `start-with-ngrok.bat` |
| View ngrok interface | http://localhost:4040 |
| View ngrok logs | `docker-compose -f docker-compose.yml -f docker-compose.ngrok.yml logs -f ngrok` |
| Stop all services | `docker-compose down` |

## Summary

With ngrok, you get:
- ✅ Same URL across all networks
- ✅ Works on any device, any network
- ✅ HTTPS included
- ✅ No firewall configuration needed

Your Flutter app can now access the backend from anywhere! 🚀



