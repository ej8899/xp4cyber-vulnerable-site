<section id="inline-js-key" class="vuln-card">
  <h2>🔑 Inline JavaScript Key Exposure</h2>
  <p>
    This section demonstrates a common developer mistake: embedding API keys or secrets directly in client-side JavaScript. These values are exposed to anyone viewing the page source or network traffic.
  </p>

  <p><strong>Vulnerability:</strong> Exposed inline secret key in a <code>&lt;script&gt;</code> block.</p>

  <div class="code-preview">
<pre><code>&lt;script&gt;
  const API_KEY = "sk_live_4f82ba3e9a44ab81234123456789abcd";
  console.log("Using API Key:", API_KEY);
&lt;/script&gt;</code></pre>
  </div>

  <!-- Live vulnerable code -->
  <script>
    const API_KEY = "sk_live_4f82ba3e9a44ab81234123456789abcd";
    console.log("Using API Key:", API_KEY);
  </script>
</section>
