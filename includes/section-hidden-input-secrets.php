<div class="vuln-card" id="hidden-input-secret">
  <h2>🕵️‍♂️ Secrets in Hidden Form Fields</h2>

  <p>
    This section demonstrates a common frontend mistake: embedding sensitive data such as
    API keys, tokens, or internal IDs inside hidden <code>&lt;input&gt;</code> fields. These fields
    are not visible to users, but are fully exposed in the page source and browser developer tools.
  </p>

  <p>
    Attackers — or automated scanners — can easily extract these values, especially in SPAs
    where the frontend controls all logic.
  </p>

  <form id="hidden-secrets-form">
    <!-- 🚩 Hidden secrets exposed in the DOM -->
    <input type="hidden" name="api_key" value="pk_live_98xYzFakeKey123456">
    <input type="hidden" name="auth_token" value="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.example.token">
    <input type="hidden" name="user_id" value="admin">
    <input type="submit" value="Submit (disabled)" disabled>
  </form>

  <p><strong>Tip:</strong> Open Dev Tools → Elements to inspect the hidden fields.</p>

  <div class="code-preview">
<pre><code>&lt;input type="hidden" name="api_key" value="pk_live_98xYzFakeKey123456"&gt;
&lt;input type="hidden" name="auth_token" value="..."&gt;</code></pre>
  </div>
</div>
