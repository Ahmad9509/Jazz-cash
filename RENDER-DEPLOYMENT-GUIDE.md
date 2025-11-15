# 🚀 Render Deployment Guide for JazzCash Payment Page

## Step-by-Step Instructions

### Step 1: Prepare Your Files

Make sure you have these files ready:
- ✅ `jazzcash-payment.php`
- ✅ `payment-success.php` (redirects to canva.com)
- ✅ `payment-failure.php` (redirects to youtube.com)
- ✅ `render.yaml` (deployment config)

---

### Step 2: Create GitHub Repository (Recommended)

1. **Create a new repository on GitHub:**
   - Go to [github.com](https://github.com)
   - Click "New repository"
   - Name it: `jazzcash-payment` (or any name)
   - Make it **Public** (free tier on Render requires public repos)
   - Click "Create repository"

2. **Upload your files:**
   ```bash
   # If you have Git installed:
   git init
   git add .
   git commit -m "Initial commit"
   git branch -M main
   git remote add origin https://github.com/YOUR_USERNAME/jazzcash-payment.git
   git push -u origin main
   ```

   **OR** use GitHub Desktop or upload files directly via GitHub web interface.

---

### Step 3: Deploy on Render

#### Option A: Connect GitHub Repository (Recommended)

1. **Sign up/Login to Render:**
   - Go to [render.com](https://render.com)
   - Sign up with GitHub (easiest way)

2. **Create New Web Service:**
   - Click **"New +"** button
   - Select **"Web Service"**

3. **Connect Repository:**
   - Click **"Connect GitHub"** or **"Connect GitLab"**
   - Authorize Render to access your repositories
   - Select your repository: `jazzcash-payment`
   - Click **"Connect"**

4. **Configure Service:**
   - **Name:** `jazzcash-payment` (or any name)
   - **Environment:** `PHP`
   - **Build Command:** Leave empty (or: `composer install` if you have dependencies)
   - **Start Command:** `php -S 0.0.0.0:$PORT -t .`
   - **Plan:** Select **Free** (or paid if needed)

5. **Environment Variables (Optional):**
   - You can add environment variables here if needed
   - For now, merchant ID is hardcoded in the file

6. **Click "Create Web Service"**

7. **Wait for Deployment:**
   - Render will automatically build and deploy
   - This takes 2-5 minutes
   - You'll see build logs in real-time

8. **Get Your URL:**
   - Once deployed, you'll get a URL like: `https://jazzcash-payment.onrender.com`
   - This is your live payment page URL!

---

#### Option B: Manual Deploy (Without GitHub)

1. **Create New Web Service:**
   - Click **"New +"** → **"Web Service"**

2. **Manual Deploy:**
   - Select **"Public Git repository"**
   - Or use **"Deploy from public Git repository"**
   - Enter your repository URL

---

### Step 4: Update Return URLs (Important!)

After deployment, you need to update the return URLs in JazzCash merchant dashboard:

1. **Get your Render URL:**
   - Example: `https://jazzcash-payment.onrender.com`

2. **Update in JazzCash Dashboard:**
   - Success URL: `https://your-app-name.onrender.com/payment-success.php`
   - Failure URL: `https://your-app-name.onrender.com/payment-failure.php`

3. **Or update in code (if needed):**
   - The code auto-detects the URL, but you can hardcode if needed

---

### Step 5: Test Your Deployment

1. **Visit your payment page:**
   - Go to: `https://your-app-name.onrender.com/jazzcash-payment.php`

2. **Test the flow:**
   - Fill in payment form
   - Submit payment
   - Test success redirect (should go to canva.com)
   - Test failure redirect (should go to youtube.com)

---

## Render Configuration Details

### File Structure on Render:
```
/
├── jazzcash-payment.php    (Main payment page)
├── payment-success.php      (Success → canva.com)
├── payment-failure.php      (Failure → youtube.com)
└── render.yaml             (Deployment config)
```

### render.yaml Explained:
```yaml
services:
  - type: web
    name: jazzcash-payment
    env: php                    # PHP environment
    buildCommand: ""            # No build needed
    startCommand: php -S 0.0.0.0:$PORT -t .
    # This starts PHP built-in server on Render's port
```

---

## Important Notes for Render

### ✅ What Works:
- PHP 8.1+ support
- HTTPS automatically enabled (free SSL)
- Auto-deploy from GitHub
- Free tier available
- Custom domain support

### ⚠️ Limitations (Free Tier):
- **Spins down after 15 minutes of inactivity**
  - First request after inactivity takes ~30 seconds
  - Consider upgrading to paid plan for always-on service
  
- **No persistent storage** (sessions work, but data resets on restart)

### 💡 Solutions:
1. **Keep service awake:**
   - Use uptime monitoring service (UptimeRobot - free)
   - Set to ping your URL every 5 minutes

2. **Upgrade to paid plan:**
   - $7/month for always-on service
   - Better performance

---

## Custom Domain Setup (Optional)

1. **In Render Dashboard:**
   - Go to your service
   - Click **"Settings"**
   - Scroll to **"Custom Domains"**
   - Click **"Add Custom Domain"**
   - Enter your domain (e.g., `payments.yourdomain.com`)

2. **Update DNS:**
   - Add CNAME record pointing to Render's provided hostname
   - Wait for DNS propagation (5-30 minutes)

---

## Troubleshooting

### Issue: Service not starting
**Solution:** Check build logs in Render dashboard

### Issue: 404 errors
**Solution:** Make sure files are in root directory, not in subfolder

### Issue: Sessions not working
**Solution:** Render supports sessions, but check file permissions

### Issue: cURL errors
**Solution:** cURL is enabled by default on Render

### Issue: Slow first load
**Solution:** This is normal on free tier (spins down after inactivity)

---

## Quick Checklist

- [ ] Files uploaded to GitHub
- [ ] Render account created
- [ ] Web service created and connected to repo
- [ ] Deployment successful
- [ ] Tested payment page loads
- [ ] Tested success redirect (canva.com)
- [ ] Tested failure redirect (youtube.com)
- [ ] Updated JazzCash return URLs (if needed)
- [ ] Set up uptime monitoring (optional)

---

## Support

If you encounter issues:
1. Check Render build logs
2. Check Render service logs
3. Verify all files are in repository
4. Ensure PHP version compatibility

---

## Your URLs After Deployment:

- **Payment Page:** `https://your-app-name.onrender.com/jazzcash-payment.php`
- **Success Page:** `https://your-app-name.onrender.com/payment-success.php` → Redirects to canva.com
- **Failure Page:** `https://your-app-name.onrender.com/payment-failure.php` → Redirects to youtube.com

---

**🎉 You're all set! Your payment page is now live on Render!**

