<div class="vuln-card" id="mixed-content">
  <h2>🌐 Mixed Content: Insecure Resource on HTTPS Page</h2>

  <p>
    This section demonstrates a <strong>mixed content warning</strong>, which happens when
    a secure HTTPS page loads a resource (like an image, script, or stylesheet) over plain HTTP.
  </p>

  <p>
    Mixed content weakens page security and may cause browsers to block resources or downgrade protections.
    Attackers can tamper with HTTP-loaded content if it traverses an untrusted network.
  </p>

  <p><strong>Image loaded via HTTP:</strong></p>
  <img src="http://picsum.photos/300/200" alt="Insecurely loaded kitten" style="border: 1px solid #ccc; max-width: 100%;">

  <div class="code-preview">
<pre><code>&lt;img src="http://picsum.photos/300/200" alt="Insecurely loaded kitten"&gt;</code></pre>
  </div>
</div>
