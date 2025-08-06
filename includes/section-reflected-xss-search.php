<?php
$search = $_GET['q'] ?? '';
?>

<div class="vuln-card" id="reflected-xss-search">
  <h2>🔍 Reflected XSS in Search Field</h2>

  <p>
    This section demonstrates a classic <strong>reflected Cross-Site Scripting (XSS)</strong> vulnerability,
    where user-supplied input (via a search box) is echoed into the page without sanitization.
  </p>

  <p>
    An attacker could trick a user into clicking a crafted URL containing JavaScript, which gets executed
    when the page reflects it directly into the DOM.
  </p>

  <form method="GET" action="">
    <label for="search">Search term:</label><br>
    <input type="text" id="search" name="q" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
  </form>

  <p><strong>Search results for:</strong></p>
  <div class="code-preview">
    <?php
      if ($search !== '') {
        // 🚩 Vulnerable: output is NOT escaped properly
        echo $search;
      } else {
        echo '<em>No query provided</em>';
      }
    ?>
  </div>

  <p><strong>Try it:</strong></p>
  <ul>
    <li><a href="?q=cat">Search for "cat"</a></li>
    <li><a href="?q=%3Cscript%3Ealert('XSS')%3C%2Fscript%3E" style="color:red;">Inject script</a></li>
  </ul>
</div>
