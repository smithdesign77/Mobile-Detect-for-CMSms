<div class="pageoverflow">

  <h3>Mobile Detect &mdash; Help</h3>

  <p>{$mod->Lang('help_intro')}</p>

  <hr>
  <h4>Smarty tags</h4>

  <table class="pagetable">
    <thead><tr><th>Tag</th><th>Purpose</th></tr></thead>
    <tbody>
      <tr>
        <td><code>{ldelim}mobiledetect{rdelim}</code></td>
        <td>
          Triggers detection and assigns all configured variables globally.<br>
          Only needed when <em>Auto-load</em> is <strong>disabled</strong> in settings.<br>
          When auto-load is on this tag is a safe no-op if present in a template.
        </td>
      </tr>
      <tr>
        <td><code>{ldelim}mobileswitcher{rdelim}</code></td>
        <td>
          Renders a link that lets mobile visitors toggle between mobile and desktop layout.<br>
          Stores the choice in <code>$_SESSION['cmsms_layout']</code>.<br>
          Only outputs anything when the visitor is on a mobile device.
        </td>
      </tr>
    </tbody>
  </table>

  <h4><code>{ldelim}mobileswitcher{rdelim}</code> parameters</h4>
  <table class="pagetable">
    <thead><tr><th>Parameter</th><th>Default</th><th>Description</th></tr></thead>
    <tbody>
      <tr><td>desktoptext</td><td>{$mod->Lang('desktop_version')}</td><td>Link text shown on a mobile device</td></tr>
      <tr><td>mobiletext</td><td>{$mod->Lang('mobile_version')}</td><td>Link text when desktop mode is active</td></tr>
      <tr><td>hrefonly</td><td>0</td><td>Return URL only, no &lt;a&gt; tag</td></tr>
      <tr><td>class</td><td>&nbsp;</td><td>CSS class for the &lt;a&gt; tag</td></tr>
      <tr><td>title</td><td>&nbsp;</td><td>title attribute</td></tr>
      <tr><td>tabindex</td><td>&nbsp;</td><td>tabindex attribute</td></tr>
      <tr><td>accesskey</td><td>&nbsp;</td><td>accesskey attribute</td></tr>
      <tr><td>assign</td><td>&nbsp;</td><td>Assign output to a named Smarty variable</td></tr>
    </tbody>
  </table>

  <h4>The <code>$device</code> Smarty object</h4>
  <table class="pagetable">
    <thead><tr><th>Property</th><th>Type</th><th>Description</th><th>Always set</th></tr></thead>
    <tbody>
      <tr><td><code>$device-&gt;type</code></td><td>string</td><td><em>computer</em>, <em>phone</em>, or <em>tablet</em></td><td>Yes</td></tr>
      <tr><td><code>$device-&gt;isMobile</code></td><td>bool</td><td>true for phones and tablets</td><td>Yes</td></tr>
      <tr><td><code>$device-&gt;isTablet</code></td><td>bool</td><td>true for tablets only</td><td>Yes</td></tr>
      <tr><td><code>$device-&gt;isPhone</code></td><td>bool</td><td>true for phones (mobile and not tablet)</td><td>Yes</td></tr>
      <tr><td><code>$device-&gt;ua</code></td><td>string</td><td>Raw User-Agent string</td><td>Optional</td></tr>
      <tr><td><code>$device-&gt;browser</code></td><td>string</td><td>Browser name (e.g. Chrome)</td><td>Optional</td></tr>
      <tr><td><code>$device-&gt;os</code></td><td>string</td><td>OS string (e.g. Android, iPhone)</td><td>Optional</td></tr>
      <tr><td><code>$device-&gt;isAndroidOS</code>&nbsp;etc.</td><td>bool</td><td>OS/platform rule flags</td><td>Optional</td></tr>
      <tr><td><code>$device-&gt;isSamsung</code>&nbsp;etc.</td><td>bool</td><td>Browser &amp; brand rule flags</td><td>Optional</td></tr>
      <tr><td><code>$device-&gt;version</code></td><td>array</td><td>Detected software versions</td><td>Optional</td></tr>
    </tbody>
  </table>

  <p>
    The global Smarty variable <code>$devicetype</code> mirrors <code>$device-&gt;type</code>
    and is always assigned. Use it directly in templates:
  </p>
  <pre><code>{ldelim}if $devicetype == 'computer'{rdelim}...{ldelim}/if{rdelim}</code></pre>

  <p>
    The global <code>$os</code> Smarty variable mirrors <code>$device-&gt;os</code>
    (requires the <em>Platform</em> option to be enabled in settings).
  </p>

  <h4>Session override</h4>
  <p>
    If <code>$_SESSION['cmsms_layout']</code> is set to <code>'desktop'</code>
    (via <code>{ldelim}mobileswitcher{rdelim}</code>), <code>$device-&gt;isMobile</code> is forced
    to <code>false</code> and all device-type properties reflect desktop mode.
  </p>

</div>
