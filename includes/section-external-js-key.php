<section id="external-js-key" class="vuln-card">
  <h2>📦 External JavaScript with Leaked Secrets</h2>
  <p>
    This section loads an external JavaScript file (<code>vuln.js</code>) that contains sensitive data such as API keys and database credentials.
    These files are publicly accessible and often overlooked by developers and scanners alike.
  </p>

  <p><strong>Vulnerability:</strong> Secret values embedded in a remote JavaScript file.</p>

  <p><strong>File affected:</strong> <code>vuln.js</code></p>

  <div class="code-preview">
<pre><code>// vuln.js
var config = {
  secretKey: "ghp_abcdEFGHijklMNOPqrstUVWXyzaa123456789"
};

const credentials = {
  username: "admin",
  password: "SuperSecret123!",
  dbConnection: "mysql://root:rootpass@localhost:3306/insecure_db",
  apiToken: "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.fakepayload.sig"
};</code></pre>
  </div>

  <!-- Live vulnerable code -->
  <script src="vuln.js?v=1"></script>
</section>
