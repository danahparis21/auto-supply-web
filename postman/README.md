# AutoSupply Web - Postman Test Suite & Submission Guide

This directory contains the automated Postman test suite tailored for **AutoSupply Web** running on Render:
👉 **Target Environment:** `https://auto-supply-web.onrender.com/`

## 📁 Included Files

1. **`AutoSupply_Web_Test_Suite.postman_collection.json`**
   - **29 Requests** across 6 organized modules.
   - **61 Automated Assertions (`pm.test`)** covering positive, negative, security, and edge cases.
   - Built-in automatic CSRF token capture and session cookie management.
2. **`AutoSupply_Web_Render.postman_environment.json`**
   - Configured environment variables (`base_url`, `admin_username`, `admin_password`, `csrf_token`, etc.).

---

## 🚀 How to Run the Tests in Postman (GUI)

### Step 1: Import into Postman
1. Open the **Postman** desktop application (or web client).
2. Click the **Import** button (top left).
3. Drag & drop or select both files:
   - `postman/AutoSupply_Web_Test_Suite.postman_collection.json`
   - `postman/AutoSupply_Web_Render.postman_environment.json`

### Step 2: Select the Environment
1. In the top right environment dropdown of Postman, select:
   **`AutoSupply Web - Render Production`**
2. Check that the variable `base_url` points to:
   `https://auto-supply-web.onrender.com`

### Step 3: Run the Collection
1. In the left sidebar, click on **`AutoSupply Web - Comprehensive Test Suite (Render)`**.
2. Click the orange/blue **Run Collection** button.
3. Keep the default settings:
   - **Iterations**: `1`
   - **Delay**: `100ms` (Render free-tier benefit to avoid rate limiting)
   - **Save responses**: Checked
4. Click **Run AutoSupply Web...**

### Step 4: Save & Export Your Results for Submission
- Once execution finishes, you will see all **61 tests passed (green checks)**.
- **Option 1 (Screenshot):** Take a screenshot of the Collection Runner Summary showing **All Passed (61/61)**.
- **Option 2 (Export JSON):** Click **Export Results** (top right of the runner summary) to download `AutoSupply_Run_Results.json`.

---

## ⚡ Optional: Generate an Executive HTML Report (Newman)

If you want to submit a HTML test report dashboard:

```bash
# 1. Install newman and the html reporter (one-time)
npm install -g newman newman-reporter-htmlextra

# 2. Run test suite and generate HTML report
newman run postman/AutoSupply_Web_Test_Suite.postman_collection.json \
  -e postman/AutoSupply_Web_Render.postman_environment.json \
  --reporters cli,htmlextra \
  --reporter-htmlextra-export postman/Postman_Test_Report.html
```

You can open `postman/Postman_Test_Report.html` in any browser to print it as a PDF or submit it directly.
