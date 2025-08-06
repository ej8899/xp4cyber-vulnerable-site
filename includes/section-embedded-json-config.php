<div class="vuln-card" id="json-config">
  <h2>🧾 Exposed JSON Configuration Block</h2>

  <p>
    This section demonstrates a common issue where frontend applications embed configuration
    data — including secrets — directly in the HTML inside a <code>&lt;script type="application/json"&gt;</code> tag.
  </p>

  <p>
    These tags are often used in single-page apps (SPAs) to preload settings or auth tokens
    into JavaScript, but if not filtered or stripped before deployment, they can leak sensitive information.
  </p>

  <p><strong>Example exposed config:</strong></p>
  <div class="code-preview">
<pre><code>{
  "api_key": "sk_test_abc123xyz456fake",
  "auth_token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.example.signature",
  "db_user": "admin",
  "db_pass": "hunter2"
}</code></pre>
  </div>
</div>
