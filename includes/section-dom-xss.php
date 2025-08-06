<?php
$xss_input = $_GET['msg'] ?? '<em>No input provided</em>';
?>

<div class="vuln-card" id="dom-xss-demo">
  <h2>⚠️ DOM-Based XSS Demonstration</h2>
  <p>
    This section demonstrates a classic <strong>DOM-based Cross-Site Scripting (XSS)</strong> vulnerability.
    Any value passed via the <code>?msg=</code> query string is injected directly into the HTML
    without sanitization.
  </p>

  <p><strong>Try it:</strong></p>
  <ul>
    <li><a href="?msg=Hello+World">Safe input</a></li>
    <li><a href="?msg=%3Cscript%3Ealert('XSS!')%3C%2Fscript%3E">Malicious input</a></li>
  </ul>

  <p><strong>Raw Output:</strong></p>
  <div class="code-preview">
    <?php echo $xss_input; ?>
  </div>
</div>
