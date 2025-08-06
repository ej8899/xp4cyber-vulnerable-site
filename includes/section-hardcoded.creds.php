<section id="hardcoded-js-creds" class="vuln-card">
  <h2>🛠️ Hardcoded Credentials in JavaScript</h2>
  <p>
    This section focuses on a critical issue where sensitive credentials are hardcoded into a public JavaScript file.
    This includes admin login information, database connection strings, and API tokens — all of which can be easily extracted.
  </p>

  <p>
    These values are embedded in <code>vuln.js</code> and represent a real-world scenario where developers mistakenly include secrets during testing or local development.
  </p>

  <ul>
    <li><strong>Username:</strong> <code>admin</code></li>
    <li><strong>Password:</strong> <code>SuperSecret123!</code></li>
    <li><strong>Database:</strong> <code>mysql://root:rootpass@localhost:3306/insecure_db</code></li>
    <li><strong>API Token:</strong> JWT-style string in <code>credentials.apiToken</code></li>
  </ul>

  <div class="code-preview">
<pre><code>const credentials = {
  username: "admin",
  password: "SuperSecret123!",
  dbConnection: "mysql://root:rootpass@localhost:3306/insecure_db",
  apiToken: "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.fakepayload.sig"
};</code></pre>
  </div>
</section>
