# Securing Your ngrok API Key

## ⚠️ Important Security Update

Your ngrok authtoken has been moved from `ngrok.yml` (which was exposed) to your `.env` file (which is in `.gitignore`).

## What Changed

1. ✅ `ngrok.yml` is now in `.gitignore` - it won't be committed to git
2. ✅ Created `ngrok.yml.example` - a template without your actual token
3. ✅ Token is now stored in `.env` file as `NGROK_AUTHTOKEN`
4. ✅ Scripts automatically generate `ngrok.yml` from your `.env` file

## Migration Steps

### Step 1: Add Token to .env

Open `backend/.env` and add your ngrok authtoken:

```env
# ngrok Configuration
NGROK_AUTHTOKEN=3568B4LvYuRVuu8wIxEoKdIZSmV_4f9uXR92f7QBfDUnVtXq7
```

**Replace the token above with your actual ngrok authtoken.**

### Step 2: Remove Old ngrok.yml (Optional)

The old `ngrok.yml` file with your exposed token can be deleted - it will be regenerated automatically:

```cmd
cd backend
del ngrok.yml
```

### Step 3: Verify Setup

Run the setup script to verify everything works:

```cmd
cd backend
setup-ngrok.bat
```

Or just start ngrok normally - it will automatically create `ngrok.yml` from your `.env`:

```cmd
cd backend
start-with-ngrok.bat
```

## Security Best Practices

✅ **DO:**
- Store secrets in `.env` file (already in `.gitignore`)
- Use `setup-ngrok.bat` to set up ngrok
- Keep your `.env` file private and never commit it

❌ **DON'T:**
- Commit `ngrok.yml` to git (now in `.gitignore`)
- Commit `.env` to git (already in `.gitignore`)
- Share your ngrok authtoken publicly
- Hardcode tokens in source code

## If Your Token Was Already Exposed

If you've already committed `ngrok.yml` to git with your token:

1. **Revoke the exposed token:**
   - Go to: https://dashboard.ngrok.com/get-started/your-authtoken
   - Click "Revoke" on the exposed token
   - Generate a new token

2. **Update your .env with the new token:**
   ```env
   NGROK_AUTHTOKEN=your_new_token_here
   ```

3. **Remove the token from git history (if needed):**
   ```cmd
   git filter-branch --force --index-filter "git rm --cached --ignore-unmatch backend/ngrok.yml" --prune-empty --tag-name-filter cat -- --all
   ```

## Files Changed

- ✅ `.gitignore` - Added `ngrok.yml`
- ✅ `ngrok.yml.example` - Template file (safe to commit)
- ✅ `start-with-ngrok.bat` - Now reads token from `.env`
- ✅ `setup-ngrok.bat` - New helper script
- ✅ `.env.docker.example` - Added `NGROK_AUTHTOKEN` placeholder

