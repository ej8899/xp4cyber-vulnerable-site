<section id="insecure-login" class="vuln-card">
  <h2>🔓 Insecure Login Form</h2>
  <p>
    This section demonstrates several common authentication security issues:
  </p>
  <ul>
    <li>Use of <code>type="text"</code> instead of <code>type="password"</code> for password fields</li>
    <li><code>autocomplete</code> is enabled, risking stored credentials on shared machines</li>
    <li>The form submits credentials to a non-HTTPS endpoint</li>
  </ul>

  <form method="POST" action="http://example.com/insecure-endpoint" autocomplete="on">
    <label>
      Username:
      <input type="text" name="username" value="admin" />
    </label><br><br>

    <!-- 🚩 Insecure: should be type="password" -->
    <label>
      Password:
      <input type="text" name="password" value="P@ssword123!" />
    </label><br><br>

    <input type="submit" value="Login (Fake)" />
  </form>

  <div class="code-preview">
<pre><code>&lt;form method="POST" action="http://example.com/insecure-endpoint" autocomplete="on"&gt;
  &lt;input type="text" name="username" value="admin" /&gt;
  &lt;input type="text" name="password" value="P@ssword123!" /&gt;
&lt;/form&gt;</code></pre>
  </div>
</section>
