<div class="pageoverflow">

  <h3>{$mod->Lang('settings_heading')}</h3>

  {$mod->CreateFormStart($id, 'defaultadmin', $returnid)}

  {* ---- Loading mode ---- *}
  <fieldset>
    <legend>{$mod->Lang('legend_loading')}</legend>
    <div class="pagerow">
      <label>
        <input type="checkbox" name="autoload" value="1"{if $autoload} checked="checked"{/if}>
        {$mod->Lang('autoload_label')}
      </label>
      <p class="pageinput">
        {$mod->Lang('autoload_desc_on')} <code>{ldelim}mobiledetect{rdelim}</code>
        {$mod->Lang('autoload_desc_between')} <code>{ldelim}mobiledetect{rdelim}</code>
        {$mod->Lang('autoload_desc_off')}
      </p>
    </div>
  </fieldset>

  {* ---- Core (always assigned) ---- *}
  <fieldset>
    <legend>{$mod->Lang('legend_core')}</legend>
    <p class="pageinput">{$mod->Lang('core_intro')}</p>
    <ul>
      <li><code>$device-&gt;type</code> &mdash; string: <em>computer</em>, <em>phone</em>, or <em>tablet</em></li>
      <li><code>$device-&gt;isMobile</code> &mdash; bool</li>
      <li><code>$device-&gt;isTablet</code> &mdash; bool</li>
      <li><code>$device-&gt;isPhone</code> &mdash; bool</li>
      <li><code>$devicetype</code> &mdash; global Smarty var, mirrors <code>$device-&gt;type</code></li>
    </ul>
  </fieldset>

  {* ---- Optional data ---- *}
  <fieldset>
    <legend>{$mod->Lang('legend_optional')}</legend>

    <div class="pagerow">
      <label>
        <input type="checkbox" name="assign_ua" value="1"{if $assign_ua} checked="checked"{/if}>
        {$mod->Lang('ua_label')}
      </label>
    </div>

    <div class="pagerow">
      <label>
        <input type="checkbox" name="assign_platform" value="1"{if $assign_platform} checked="checked"{/if}>
        {$mod->Lang('platform_label')}
      </label>
      <p class="pageinput">{$mod->Lang('platform_desc')}</p>
    </div>

    <div class="pagerow">
      <label>
        <input type="checkbox" name="assign_os_rules" value="1"{if $assign_os_rules} checked="checked"{/if}>
        {$mod->Lang('os_rules_label')}
      </label>
      <p class="pageinput">{$mod->Lang('os_rules_desc')}</p>
    </div>

    <div class="pagerow">
      <label>
        <input type="checkbox" name="assign_brand_rules" value="1"{if $assign_brand_rules} checked="checked"{/if}>
        {$mod->Lang('brand_rules_label')}
      </label>
      <p class="pageinput">{$mod->Lang('brand_rules_desc')}</p>
    </div>

    <div class="pagerow">
      <label>
        <input type="checkbox" name="assign_version" value="1"{if $assign_version} checked="checked"{/if}>
        {$mod->Lang('version_label')}
      </label>
      <p class="pageinput">{$mod->Lang('version_desc')}</p>
    </div>

  </fieldset>

  <div class="pagerow">
    <input type="submit" name="submit" class="submit" value="{$mod->Lang('btn_save')}">
  </div>

  {$mod->CreateFormEnd()}

</div>
