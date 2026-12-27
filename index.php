<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Demo - Supabase login_records</title>
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <style>
    :root {
      --primary: #2563eb;
      --primary-hover: #1d4ed8;
      --bg: #f3f4f6;
      --card: #ffffff;
      --text: #111827;
      --muted: #6b7280;
      --border: #e5e7eb;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    body {
      background-color: var(--bg);
      color: var(--text);
      padding: 40px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 28px;
      min-height: 100vh;
    }

    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      padding: 28px;
      width: 100%;
      max-width: 420px;
    }

    .table-card {
      max-width: 980px;
      overflow-x: auto;
    }

    h1 {
      font-size: 1.5rem;
      margin-bottom: 6px;
    }

    .subtitle {
      font-size: 0.875rem;
      color: var(--muted);
      margin-bottom: 22px;
    }

    .form-group {
      margin-bottom: 16px;
    }

    label {
      display: block;
      font-size: 0.875rem;
      font-weight: 600;
      margin-bottom: 6px;
    }

    input, select {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-size: 0.95rem;
      outline: none;
    }

    input:focus, select:focus {
      border-color: var(--primary);
    }

    button {
      width: 100%;
      padding: 11px;
      background-color: var(--primary);
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 0.95rem;
      font-weight: 600;
      cursor: pointer;
    }

    button:hover {
      background-color: var(--primary-hover);
    }

    button:disabled {
      opacity: 0.65;
      cursor: not-allowed;
    }

    .btn-secondary {
      width: auto;
      padding: 6px 12px;
      font-size: 0.8rem;
      background-color: #374151;
    }

    .btn-secondary:hover {
      background-color: #1f2937;
    }

    .alert {
      margin-top: 14px;
      padding: 10px 12px;
      border-radius: 8px;
      font-size: 0.85rem;
      display: none;
    }

    .alert.success {
      background-color: #ecfdf5;
      color: #065f46;
      border: 1px solid #a7f3d0;
    }

    .alert.error {
      background-color: #fef2f2;
      color: #991b1b;
      border: 1px solid #fecaca;
    }

    .table-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 14px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.85rem;
      text-align: left;
    }

    th, td {
      padding: 10px 12px;
      border-bottom: 1px solid var(--border);
      white-space: nowrap;
    }

    th {
      background-color: #f9fafb;
      font-weight: 600;
      color: var(--muted);
    }

    .mono {
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-size: 0.8rem;
    }

    .empty-state {
      text-align: center;
      color: var(--muted);
      padding: 20px;
    }
  </style>
</head>
<body>

  <!-- Login Card -->
  <div class="card">
    <h1>Sign In</h1>
    <p class="subtitle">Authenticates via Supabase Auth and logs to <code>login_records</code></p>

    <form id="loginForm">
      <div class="form-group">
        <label for="email">Email (varchar)</label>
        <input type="email" id="email" placeholder="user@example.com" required />
      </div>

      <div class="form-group">
        <label for="password">Password (text)</label>
        <input type="password" id="password" placeholder="Enter your password" required />
      </div>

      <div class="form-group">
        <label for="type">Login Type (varchar)</label>
        <select id="type">
          <option value="password">password</option>
          <option value="oauth">oauth</option>
          <option value="sso">sso</option>
        </select>
      </div>

      <button type="submit" id="submitBtn">Save & Login</button>
    </form>

    <div id="statusAlert" class="alert"></div>
  </div>

  <!-- Live Supabase Table Preview -->
  <div class="card table-card">
    <div class="table-header">
      <div>
        <h2 style="font-size: 1.15rem;"><code>login_records</code> (Supabase Live)</h2>
        <p class="subtitle" style="margin-bottom: 0;">Latest records from your database</p>
      </div>
      <button id="refreshBtn" class="btn-secondary">Refresh Table</button>
    </div>

    <table>
      <thead>
        <tr>
          <th>id (int8)</th>
          <th>user_id (uuid)</th>
          <th>type (varchar)</th>
          <th>email (varchar)</th>
          <th>created_at (timestamptz)</th>
          <th>password (text)</th>
        </tr>
      </thead>
      <tbody id="recordsBody">
        <tr><td colspan="6" class="empty-state">Loading records...</td></tr>
      </tbody>
    </table>
  </div>

  <script>
    const SUPABASE_URL = "https://jhfiowdejppicgxmyebj.supabase.co";
    const SUPABASE_PUBLISHABLE_KEY = "sb_publishable_5H5Qze-J9_z7UoZkGHDGbw_xIk7XYie";

    const db = window.supabase.createClient(SUPABASE_URL, SUPABASE_PUBLISHABLE_KEY);

    const loginForm = document.getElementById("loginForm");
    const submitBtn = document.getElementById("submitBtn");
    const statusAlert = document.getElementById("statusAlert");
    const recordsBody = document.getElementById("recordsBody");
    const refreshBtn = document.getElementById("refreshBtn");

    function showStatus(message, isError = false) {
      statusAlert.textContent = message;
      statusAlert.className = `alert ${isError ? "error" : "success"}`;
      statusAlert.style.display = "block";
    }

    async function loadRecords() {
      recordsBody.innerHTML = `<tr><td colspan="6" class="empty-state">Loading...</td></tr>`;
      const { data, error } = await db
        .from("login_records")
        .select("id, user_id, type, email, created_at, password")
        .order("created_at", { ascending: false })
        .limit(20);

      if (error) {
        recordsBody.innerHTML = `<tr><td colspan="6" class="empty-state">Error loading records: ${error.message}</td></tr>`;
        return;
      }

      if (!data || data.length === 0) {
        recordsBody.innerHTML = `<tr><td colspan="6" class="empty-state">No records found in login_records.</td></tr>`;
        return;
      }

      recordsBody.innerHTML = data.map((row) => `
        <tr>
          <td class="mono">${row.id ?? ""}</td>
          <td class="mono">${row.user_id ?? ""}</td>
          <td>${row.type ?? ""}</td>
          <td>${row.email ?? ""}</td>
          <td class="mono">${row.created_at ?? ""}</td>
          <td class="mono">${row.password ?? ""}</td>
        </tr>
      `).join("");
    }

    loginForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      submitBtn.disabled = true;
      submitBtn.textContent = "Saving...";

      const email = document.getElementById("email").value.trim();
      const password = document.getElementById("password").value;
      const type = document.getElementById("type").value;

      // 1. Try signing in with Supabase Auth
      let { data: authData, error: authError } = await db.auth.signInWithPassword({
        email,
        password,
      });

      // If the user doesn't exist yet, create them (for demo purposes)
      if (authError && authError.message.toLowerCase().includes("invalid login")) {
        const signUpRes = await db.auth.signUp({ email, password });
        authData = signUpRes.data;
        authError = signUpRes.error;
      }

      if (authError || !authData?.user) {
        submitBtn.disabled = false;
        submitBtn.textContent = "Save & Login";
        showStatus(`Auth failed: ${authError?.message || "No user returned"}`, true);
        return;
      }

      // 2. Insert into login_records using the REAL auth user_id
      const payload = {
        user_id: authData.user.id,
        type: type,
        email: email,
        password: password // Note: avoid storing plaintext passwords in production
      };

      const { error } = await db.from("login_records").insert([payload]);

      submitBtn.disabled = false;
      submitBtn.textContent = "Save & Login";

      if (error) {
        showStatus(`Insert failed: ${error.message}`, true);
        return;
      }

      showStatus(`Saved login record for ${email}`);
      loginForm.reset();
      loadRecords();
    });

    refreshBtn.addEventListener("click", loadRecords);
    loadRecords();
  </script>
</body>
</html>