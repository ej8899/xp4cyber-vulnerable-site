<div class="vuln-card" id="open-redirect">
  <h2>🚪 Open Redirect Vulnerability</h2>

  <p>
    This section demonstrates an <strong>open redirect</strong>, a flaw that allows attackers
    to craft links pointing to your domain — which then silently redirect to another destination,
    including malicious websites.
  </p>

  <p>
    These types of redirects are sometimes found in login flows, SSO systems, email campaign tracking,
    or user "return to previous page" features, using parameters like <code>?to=</code> or <code>?next=</code>.
  </p>

  <p>
    Attackers use open redirects to abuse the trust of your domain. For example, a phishing link like:
    <br>
    <code>https://testsite.xp4cyber.com/redirect.php?to=https://badactor.biz/login</code>
    <br>
    may appear legitimate to a user or bypass email filters — but instantly sends the victim to a malicious site.
  </p>

  <p>
    On this test site, <code>redirect.php</code> accepts a <code>to=</code> parameter and performs no validation:
  </p>

  <ul>
    <li>
      <a href="redirect.php?to=https://example.com" target="_blank">
        Safe-looking link → example.com
      </a>
    </li>
    <li>
      <a href="redirect.php?to=https://phishing.badactor.biz" target="_blank" style="color: red;">
        Suspicious link → phishing.badactor.biz
      </a>
    </li>
  </ul>

  <div class="code-preview">
<pre><code>// redirect.php
$to = $_GET['to'] ?? '';
header("Location: $to");
exit;</code></pre>
  </div>
</div>
