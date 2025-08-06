<div class="vuln-card" id="deprecated-library">
  <h2>📦 Deprecated JavaScript Library Inclusion</h2>

  <p>
    This section highlights the risks of using outdated third-party JavaScript libraries.
    In this case, an old version of jQuery (<strong>1.6.4</strong>) is loaded — a version
    known to have multiple vulnerabilities, including prototype pollution and XSS sink issues.
  </p>

  <p>
    Attackers often scan for specific library versions that match known CVEs, then target
    their weaknesses through DOM manipulation or script injection.
  </p>

  <p><strong>Included in &lt;head&gt;:</strong></p>
  <div class="code-preview">
<pre><code>&lt;script src="https://code.jquery.com/jquery-1.6.4.min.js"&gt;&lt;/script&gt;</code></pre>
  </div>

  <p>
    Always verify third-party libraries against known vulnerability databases and prefer
    dependency pinning with regular updates.
  </p>
</div>
