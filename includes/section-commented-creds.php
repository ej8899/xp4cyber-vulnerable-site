<div class="vuln-card" id="html-comment-secrets">
  <h2>🗒️ Credentials Leaked in HTML Comments</h2>

  <p>
    This section simulates a classic mistake: leaving sensitive data such as login credentials,
    API keys, or internal IPs in HTML comments. While not visible on the page itself,
    they are fully exposed to anyone viewing the page source.
  </p>

  <p>
    These often appear during testing or debugging and are forgotten in production deployments.
    Attackers routinely search for these using automated scanners.
  </p>

  <p><strong>Open page source to view the comment block.</strong></p>

  <!-- 
    🚩 Developer note:
    admin_user = "admin"
    admin_pass = "SuperSecret123!"
    internal_api = "http://192.168.1.50:3000"
  -->

  <div class="code-preview">
<pre><code>&lt;!--
  admin_user = "admin"
  admin_pass = "SuperSecret123!"
  internal_api = "http://192.168.1.50:3000"
--&gt;</code></pre>
  </div>
</div>
