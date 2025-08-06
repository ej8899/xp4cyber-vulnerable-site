<div class="vuln-card" id="debug-log">
  <h2>📝 Exposed Debug Log File</h2>

  <p>
    This section demonstrates a common oversight — leaving a <code>debug.log</code> file accessible
    in a public web directory. These files often contain stack traces, database credentials,
    environment information, and other internal details that can help attackers.
  </p>

  <p>
    Debug logs are commonly generated during development or troubleshooting and are often forgotten
    or misconfigured during deployment.
  </p>

  <p><strong>Accessible log file:</strong> <code>/public/debug.log</code></p>

  <p><strong>Sample entries:</strong></p>
  <div class="code-preview">
<pre><code>[2025-07-01 14:05:32] ERROR: Uncaught PDOException...
[2025-07-01 14:05:34] DEBUG: DB_USER=root
[2025-07-01 14:05:34] DEBUG: DB_PASS=admin123</code></pre>
  </div>
</div>
