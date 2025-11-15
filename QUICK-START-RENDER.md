# ⚡ Quick Start: Deploy to Render in 5 Minutes

## 🎯 What You Have Now:
- ✅ Payment success → **Redirects to canva.com**
- ✅ Payment failure → **Redirects to youtube.com**
- ✅ All files ready for Render deployment

---

## 🚀 Deploy in 3 Simple Steps:

### Step 1: Upload to GitHub (2 minutes)

1. Go to [github.com](https://github.com) and create new repository
2. Upload these files:
   - `jazzcash-payment.php`
   - `payment-success.php`
   - `payment-failure.php`
   - `render.yaml`
   - `.htaccess` (optional)

### Step 2: Connect to Render (2 minutes)

1. Go to [render.com](https://render.com)
2. Sign up with GitHub
3. Click **"New +"** → **"Web Service"**
4. Connect your GitHub repository
5. Settings:
   - **Name:** `jazzcash-payment`
   - **Environment:** `PHP`
   - **Start Command:** `php -S 0.0.0.0:$PORT -t .`
   - **Plan:** Free
6. Click **"Create Web Service"**

### Step 3: Wait & Test (1 minute)

1. Wait 2-5 minutes for deployment
2. Get your URL: `https://your-app-name.onrender.com`
3. Test: Visit `https://your-app-name.onrender.com/jazzcash-payment.php`

---

## ✅ That's It!

Your payment page is now live:
- **Payment Page:** `https://your-app-name.onrender.com/jazzcash-payment.php`
- **Success →** Automatically redirects to **canva.com**
- **Failure →** Automatically redirects to **youtube.com**

---

## 📝 Important Notes:

1. **Free tier spins down after 15 min inactivity**
   - First request after inactivity takes ~30 seconds
   - Use [UptimeRobot](https://uptimerobot.com) (free) to keep it awake

2. **Update JazzCash Return URLs:**
   - Success: `https://your-app-name.onrender.com/payment-success.php`
   - Failure: `https://your-app-name.onrender.com/payment-failure.php`

---

## 🆘 Need Help?

Check `RENDER-DEPLOYMENT-GUIDE.md` for detailed instructions!

