<div class="vuln-card" id="meta-api-key">
  <h2>🧬 API Key Leak via &lt;meta&gt; Tag</h2>

  <p>
    This section highlights a subtle but dangerous issue: exposing sensitive keys or tokens
    through <code>&lt;meta&gt;</code> tags in the page's <code>&lt;head&gt;</code>.
  </p>

  <p>
    These keys are often added for debugging, SPA configuration, or client-side bootstrapping
    — but they remain visible to anyone viewing the page source.
  </p>

  <p><strong>Example meta tag (in &lt;head&gt;):</strong></p>
  <div class="code-preview">
<pre><code>&lt;meta name="api-key" content="pk_live_sk8wl4yL39s0cEXAMPLEKEY"&gt;</code></pre>
  </div>
</div>
