<div class="vuln-card" id="eval-js-vuln">
  <h2>🧨 JavaScript <code>eval()</code> Vulnerability</h2>

  <p>
    This section demonstrates the risks of using JavaScript's <code>eval()</code> function on user-supplied input.
    When <code>eval()</code> is used without validation or sanitization, it allows arbitrary code execution in the
    user's browser — a serious security flaw.
  </p>

  <p>
    This example takes a <code>?do=</code> query string value and directly evaluates it in JavaScript.
    This can be exploited by attackers to execute malicious scripts.
  </p>

  <p><strong>Try it:</strong></p>
  <ul>
    <li><a href="?do=alert('This+was+evaluated')">Run <code>alert()</code></a></li>
    <li><a href="?do=document.body.style.backgroundColor%3D'red'">Change background color</a></li>
  </ul>

  <div class="code-preview">
<pre><code>&lt;script&gt;
  const q = new URLSearchParams(window.location.search);
  const code = q.get("do");
  if (code) {
    eval(code); // 🚨 Dangerous!
  }
&lt;/script&gt;</code></pre>
  </div>

  <!-- Live vulnerable code -->
  <script>
    const q = new URLSearchParams(window.location.search);
    const code = q.get("do");
    if (code) {
      eval(code); // 🚨 Dangerous!
    }
  </script>
</div>
