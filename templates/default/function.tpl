<h1>{header_title}</h1>

<div class="definition">{definition}</div>
{type_parameters}

<!-- if description -->
<div class="short-description">
{description}
</div>
<!-- endif description -->

<!-- if long_description -->
<div class="long_description">
<h2>Details</h2>
{long_description}
</div>
<!-- endif long_description -->

<!-- if internal -->
<h2>Internal usage</h2>
<div class="item_list">
{internal}
</div>
<!-- endif internal -->

<!-- if parameters -->
<h2>Parameters</h2>

<div class="parameter-table">
  <table class="table table-bordered table-striped param_multicolumn">
      <tr>
          <th scope="col">Name</th>
          <th scope="col">Value type / Description</th>
      </tr>

      <!-- foreach parameters -->
      <tr>
          <td>
              <div class="param-name">{param_name}</div>
              <div class="param-pass-type">{pass_type}</div>
          </td>
          <td>
              {param_type}
              <!-- if has_param_default -->
              <div class="param-detail">
                  <strong>Default value</strong>
                  <code class="php-type">{param_default}</code>
              </div>
              <!-- endif has_param_default -->
              <!-- if has_param_description -->
              <div class="param-detail">
                  <strong>Description</strong>
                  <div class="description_column">{description}</div>
              </div>
              <!-- endif has_param_description -->
          </td>
      </tr>
      <!-- endforeach parameters -->

  </table>
</div>
<!-- endif parameters -->

<!-- if return_type -->
<h2>Returns</h2>
<div class="item_list">
{return_type}<br>
<!-- if return_description -->
<div class="item_description">{return_description}</div>
<!-- endif return_description -->
</div>
<!-- endif return_type -->

<!-- if throws -->
<h2>Throws</h2>
<div class="item_list">
<!-- foreach throws -->
{item}<br>
<!-- if description -->
<div class="item_description">{description}</div>
<!-- endif description -->
<!-- endforeach throws -->
</div>
<!-- endif throws -->

<!-- if authors -->
<h2>Authors</h2>
<div class="item_list">
<!-- foreach authors -->
<div class='item'>{author}</div>
<!-- endforeach authors -->
</div>
<!-- endif authors -->

<!-- if copyright -->
<h2>Copyright</h2>
<div class="item_list">
{copyright}
</div>
<!-- endif copyright -->

<!-- if license -->
<h2>License</h2>
<div class="item_list">
{license}
</div>
<!-- endif license -->

<!-- if package -->
<h2>Package</h2>
<div class="item_list">
{package}
</div>
<!-- endif package -->

<!-- if source-file -->
<h2>Source code</h2>
<div class="item_list">
{source-file}
</div>
<!-- endif source-file -->

<!-- if see -->
<h2>See also</h2>
<div class="item_list">
<!-- foreach see -->
{item}<br>
<!-- if description -->
<div class="item_description">{description}</div>
<!-- endif description -->
<!-- endforeach see -->
</div>
<!-- endif see -->

<!-- if links -->
<h2>Links</h2>
<div class="item_list">
<!-- foreach links -->
{tag_link}<br>
<!-- if description -->
<div class="item_description">{description}</div>
<!-- endif description -->
<!-- endforeach links -->
</div>
<!-- endif links -->

<!-- if uses -->
<h2>Uses</h2>
<div class="item_list">
<!-- foreach uses -->
{item}<br>
<!-- if description -->
<div class="item_description">{description}</div>
<!-- endif description -->
<!-- endforeach uses -->
</div>
<!-- endif uses -->

<!-- if used_by -->
<h2>Used by</h2>
<div class="item_list">
<!-- foreach used_by -->
{item}<br>
<!-- if description -->
<div class="item_description">{description}</div>
<!-- endif description -->
<!-- endforeach used_by -->
</div>
<!-- endif used_by -->

<!-- if version -->
<h2>Version</h2>
{version}<br>
<!-- if version_description -->
<span class="item_description">{version_description}</span>
<!-- endif version_description -->
<!-- endif version -->

<!-- if since -->
<h2>Change log</h2>
<div class="item_list">
<ul>
<!-- foreach since -->
<li>{version}<br>
<!-- if description -->
<span class="item_description">{description}</span></li>
<!-- endif description -->
<!-- endforeach since -->
</ul>
</div>
<!-- endif since -->

<!-- if deprecated -->
<h2>Deprecated</h2>
<div class="item_list">
<!-- if deprecated_version -->
{deprecated_version}<br>
<!-- endif deprecated_version -->
<!-- if deprecated_description -->
<div class="item_description">{deprecated_description}</div>
<!-- endif deprecated_description -->
</div>
<!-- endif deprecated -->

<!-- if todos -->
<h2>Todo</h2>
<div class="item_list">
<ul>
<!-- foreach todos -->
<li>{description}</li>
<!-- endforeach todos -->
</ul>
</div>
<!-- endif todos -->
