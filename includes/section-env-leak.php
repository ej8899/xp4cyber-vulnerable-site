<div class="vuln-card" id="env-file-leak">
  <h2>📂 Public .env File Exposure</h2>
  <p>
    Many modern applications store sensitive configuration details such as database credentials,
    API keys, and mail server credentials in an environment file (typically <code>.env</code>).
    These files should never be accessible from the web.
  </p>

  <p>
    In a secure production environment, a request to <code>/.env</code> should return a
    <strong>403 Forbidden</strong> response. However, misconfigurations — especially on shared hosting or
    poorly configured Apache/Nginx setups — may allow full access to these files.
  </p>

  <p>
    For demo purposes, we're simulating this vulnerability using an accessible file named <code>env.txt</code> in the <code>/public</code> folder:
  </p>

  <p><strong>Accessible URL:</strong> <code>https://testsite.xp4cyber.com/public/env.txt</code></p>

  <div class="code-preview">
<pre><code>DB_HOST=127.0.0.1
DB_USERNAME=root
DB_PASSWORD=simplepass123
MAIL_USERNAME=mailuser
MAIL_PASSWORD=supersecretmailpass</code></pre>
  </div>
</div>
