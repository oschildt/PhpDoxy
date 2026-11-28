<!-- if constants -->
  <table class="table table-responsive table-bordered table-striped class_multicolumn">
      <tr><th colspan="2">{constant_member_heading}</th></tr>

      <!-- foreach constants -->
      <tr>
          <td>
              <div style='float:left'><a href="{object_link}">{object_name}</a></div>

              <div style='float:right'>
              <!-- if object_labels -->
              <!-- foreach object_labels -->
              <span class="label {object_label_class}">{object_label_text}</span>
              <!-- endforeach object_labels -->
              <!-- endif object_labels -->
              {object_visibility}
              </div>
              <div style="clear:both"></div>
          </td>
          <td class="description_column">
              {object_description}
          </td>
      </tr>
      <!-- endforeach constants -->

  </table>
<!-- endif constants -->

<!-- if properties -->
  <table class="table table-responsive table-bordered table-striped class_multicolumn">
      <tr><th colspan="2">Properties</th></tr>

      <!-- foreach properties -->
      <tr>
          <td>
              <div style='float:left'><a href="{object_link}">{object_name}</a></div>

              <div style='float:right'>
              <!-- if object_labels -->
              <!-- foreach object_labels -->
              <span class="label {object_label_class}">{object_label_text}</span>
              <!-- endforeach object_labels -->
              <!-- endif object_labels -->
              {object_visibility}
              </div>
              <div style="clear:both"></div>
          </td>
          <td class="description_column">
              {object_description}
          </td>
      </tr>
      <!-- endforeach properties -->

  </table>
<!-- endif properties -->

<!-- if methods -->
  <table class="table table-responsive table-bordered table-striped class_multicolumn">
      <tr><th colspan="2">Methods</th></tr>

      <!-- foreach methods -->
      <tr>
          <td>
              <div style='float:left'><a href="{object_link}">{object_name}</a></div>

              <div style='float:right'>
              <!-- if object_labels -->
              <!-- foreach object_labels -->
              <span class="label {object_label_class}">{object_label_text}</span>
              <!-- endforeach object_labels -->
              <!-- endif object_labels -->
              {object_visibility}
              </div>
              <div style="clear:both"></div>
          </td>
          <td class="description_column">
              {object_description}
          </td>
      </tr>
      <!-- endforeach methods -->

  </table>
<!-- endif methods -->

<!-- if detailed_constants -->
  <!-- foreach detailed_constants -->
  <hr id="{object_anchor}">

  <h1>{object_title}</h1>

  <div class="definition">{object_definition}</div>
  {object_type_parameters}

  <!-- if object_description -->
  <div class="short-description">
  {object_description}
  </div>
  <!-- endif object_description -->

  <!-- if object_long_description -->
  <div class="long_description">
  <h2>Details</h2>
  {object_long_description}
  </div>
  <!-- endif object_long_description -->

  <!-- if object_type -->
  <h2>Type</h2>
  <div class="item_list">
  {object_type}
  </div>
  <!-- endif object_type -->

  <!-- if object_internal -->
  <h2>Internal usage</h2>
  <div class="item_list">
  {object_internal}
  </div>
  <!-- endif object_internal -->

  <!-- if object_authors -->
  <h2>Authors</h2>
  <div class="item_list">
  <!-- foreach object_authors -->
  <div class='item'>{object_author}</div>
  <!-- endforeach object_authors -->
  </div>
  <!-- endif object_authors -->

  <!-- if object_copyright -->
  <h2>Copyright</h2>
  <div class="item_list">
  {object_copyright}
  </div>
  <!-- endif object_copyright -->

  <!-- if object_license -->
  <h2>License</h2>
  <div class="item_list">
  {object_license}
  </div>
  <!-- endif object_license -->

  <!-- if object_source-file -->
  <h2>Source code</h2>
  <div class="item_list">
  {object_source-file}
  </div>
  <!-- endif object_source-file -->

  <!-- if object_see -->
  <h2>See also</h2>
  <div class="item_list">
  <!-- foreach object_see -->
  {object_item}<br>
  <!-- if object_description -->
  <div class="item_description">{object_description}</div>
  <!-- endif object_description -->
  <!-- endforeach object_see -->
  </div>
  <!-- endif object_see -->

  <!-- if object_links -->
  <h2>Links</h2>
  <div class="item_list">
  <!-- foreach object_links -->
  {object_tag_link}<br>
  <!-- if object_description -->
  <div class="item_description">{object_description}</div>
  <!-- endif object_description -->
  <!-- endforeach object_links -->
  </div>
  <!-- endif object_links -->

  <!-- if object_uses -->
  <h2>Uses</h2>
  <div class="item_list">
  <!-- foreach object_uses -->
  {object_item}<br>
  <!-- if object_description -->
  <div class="item_description">{object_description}</div>
  <!-- endif object_description -->
  <!-- endforeach object_uses -->
  </div>
  <!-- endif object_uses -->

  <!-- if object_used_by -->
  <h2>Used by</h2>
  <div class="item_list">
  <!-- foreach object_used_by -->
  {object_item}<br>
  <!-- if object_description -->
  <div class="item_description">{object_description}</div>
  <!-- endif object_description -->
  <!-- endforeach object_used_by -->
  </div>
  <!-- endif object_used_by -->

  <!-- if object_version -->
  <h2>Version</h2>
  {object_version}<br>
  <!-- if object_version_description -->
  <span class="item_description">{object_version_description}</span>
  <!-- endif object_version_description -->
  <!-- endif object_version -->

  <!-- if object_since -->
  <h2>Change log</h2>
  <div class="item_list">
  <ul>
  <!-- foreach object_since -->
  <li>{object_version}<br>
  <!-- if object_description -->
  <span class="item_description">{object_description}</span></li>
  <!-- endif object_description -->
  <!-- endforeach object_since -->
  </ul>
  </div>
  <!-- endif object_since -->

  <!-- if object_deprecated -->
  <h2>Deprecated</h2>
  <div class="item_list">
  <!-- if object_deprecated_version -->
  {object_deprecated_version}<br>
  <!-- endif object_deprecated_version -->
  <!-- if object_deprecated_description -->
  <div class="item_description">{object_deprecated_description}</div>
  <!-- endif object_deprecated_description -->
  </div>
  <!-- endif object_deprecated -->

  <!-- if object_todos -->
  <h2>Todo</h2>
  <div class="item_list">
  <ul>
  <!-- foreach object_todos -->
  <li>{object_description}</li>
  <!-- endforeach object_todos -->
  </ul>
  </div>
  <!-- endif object_todos -->

  <!-- endforeach detailed_constants -->
<!-- endif detailed_constants -->

<!-- if detailed_properties -->
  <!-- foreach detailed_properties -->
  <hr id="{object_anchor}">

  <h1>{object_title}</h1>

  <div class="definition">{object_definition}</div>
  {object_type_parameters}

  <!-- if object_description -->
  <div class="short-description">
  {object_description}
  </div>
  <!-- endif object_description -->

  <!-- if object_long_description -->
  <div class="long_description">
  <h2>Details</h2>
  {object_long_description}
  </div>
  <!-- endif object_long_description -->

  <!-- if object_type -->
  <h2>Type</h2>
  <div class="item_list">
  {object_type}
  </div>
  <!-- endif object_type -->

  <!-- if object_internal -->
  <h2>Internal usage</h2>
  <div class="item_list">
  {object_internal}
  </div>
  <!-- endif object_internal -->

  <!-- if object_authors -->
  <h2>Authors</h2>
  <div class="item_list">
  <!-- foreach object_authors -->
  <div class='item'>{object_author}</div>
  <!-- endforeach object_authors -->
  </div>
  <!-- endif object_authors -->

  <!-- if object_copyright -->
  <h2>Copyright</h2>
  <div class="item_list">
  {object_copyright}
  </div>
  <!-- endif object_copyright -->

  <!-- if object_license -->
  <h2>License</h2>
  <div class="item_list">
  {object_license}
  </div>
  <!-- endif object_license -->

  <!-- if object_source-file -->
  <h2>Source code</h2>
  <div class="item_list">
  {object_source-file}
  </div>
  <!-- endif object_source-file -->

  <!-- if object_see -->
  <h2>See also</h2>
  <div class="item_list">
  <!-- foreach object_see -->
  {object_item}<br>
  <!-- if object_description -->
  <div class="item_description">{object_description}</div>
  <!-- endif object_description -->
  <!-- endforeach object_see -->
  </div>
  <!-- endif object_see -->

  <!-- if object_links -->
  <h2>Links</h2>
  <div class="item_list">
  <!-- foreach object_links -->
  {object_tag_link}<br>
  <!-- if object_description -->
  <div class="item_description">{object_description}</div>
  <!-- endif object_description -->
  <!-- endforeach object_links -->
  </div>
  <!-- endif object_links -->

  <!-- if object_uses -->
  <h2>Uses</h2>
  <div class="item_list">
  <!-- foreach object_uses -->
  {object_item}<br>
  <!-- if object_description -->
  <div class="item_description">{object_description}</div>
  <!-- endif object_description -->
  <!-- endforeach object_uses -->
  </div>
  <!-- endif object_uses -->

  <!-- if object_used_by -->
  <h2>Used by</h2>
  <div class="item_list">
  <!-- foreach object_used_by -->
  {object_item}<br>
  <!-- if object_description -->
  <div class="item_description">{object_description}</div>
  <!-- endif object_description -->
  <!-- endforeach object_used_by -->
  </div>
  <!-- endif object_used_by -->

  <!-- if object_version -->
  <h2>Version</h2>
  {object_version}<br>
  <!-- if object_version_description -->
  <span class="item_description">{object_version_description}</span>
  <!-- endif object_version_description -->
  <!-- endif object_version -->

  <!-- if object_since -->
  <h2>Change log</h2>
  <div class="item_list">
  <ul>
  <!-- foreach object_since -->
  <li>{object_version}<br>
  <!-- if object_description -->
  <span class="item_description">{object_description}</span></li>
  <!-- endif object_description -->
  <!-- endforeach object_since -->
  </ul>
  </div>
  <!-- endif object_since -->

  <!-- if object_deprecated -->
  <h2>Deprecated</h2>
  <div class="item_list">
  <!-- if object_deprecated_version -->
  {object_deprecated_version}<br>
  <!-- endif object_deprecated_version -->
  <!-- if object_deprecated_description -->
  <div class="item_description">{object_deprecated_description}</div>
  <!-- endif object_deprecated_description -->
  </div>
  <!-- endif object_deprecated -->

  <!-- if object_todos -->
  <h2>Todo</h2>
  <div class="item_list">
  <ul>
  <!-- foreach object_todos -->
  <li>{object_description}</li>
  <!-- endforeach object_todos -->
  </ul>
  </div>
  <!-- endif object_todos -->

  <!-- endforeach detailed_properties -->
<!-- endif detailed_properties -->

<!-- if detailed_methods -->
  <!-- foreach detailed_methods -->
  <hr id="{object_anchor}">

  <h1>{object_title}</h1>

  <div class="definition">{object_definition}</div>
  {object_type_parameters}

  <!-- if object_description -->
  <div class="short-description">
  {object_description}
  </div>
  <!-- endif object_description -->

  <!-- if object_long_description -->
  <div class="long_description">
  <h2>Details</h2>
  {object_long_description}
  </div>
  <!-- endif object_long_description -->

  <!-- if object_internal -->
  <h2>Internal usage</h2>
  <div class="item_list">
  {object_internal}
  </div>
  <!-- endif object_internal -->

  <!-- if object_parameters -->
  <h2>Parameters</h2>

  <div class="parameter-table">
    <table class="table table-bordered table-striped param_multicolumn">
        <tr>
            <th scope="col">Name</th>
            <th scope="col">Value type / Description</th>
        </tr>

        <!-- foreach object_parameters -->
        <tr>
            <td>
                <div class="param-name">{object_param_name}</div>
                <div class="param-pass-type">{object_pass_type}</div>
            </td>
            <td>
                {object_param_type}
                <!-- if object_has_param_default -->
                <div class="param-detail">
                    <strong>Default value</strong>
                    <code class="php-type">{object_param_default}</code>
                </div>
                <!-- endif object_has_param_default -->
                <!-- if object_has_param_description -->
                <div class="param-detail">
                    <strong>Description</strong>
                    <div class="description_column">{object_description}</div>
                </div>
                <!-- endif object_has_param_description -->
            </td>
        </tr>
        <!-- endforeach object_parameters -->

    </table>
  </div>
  <!-- endif object_parameters -->

  <!-- if object_return_type -->
  <h2>Returns</h2>
  <div class="item_list">
  {object_return_type}<br>
  <!-- if object_return_description -->
  <div class="item_description">{object_return_description}</div>
  <!-- endif object_return_description -->
  </div>
  <!-- endif object_return_type -->

  <!-- if object_throws -->
  <h2>Throws</h2>
  <div class="item_list">
  <!-- foreach object_throws -->
  {object_item}<br>
  <!-- if object_description -->
  <div class="item_description">{object_description}</div>
  <!-- endif object_description -->
  <!-- endforeach object_throws -->
  </div>
  <!-- endif object_throws -->

  <!-- if object_overrides -->
  <h2>Overrides</h2>
  <div class="item_list">
  {object_overrides}
  </div>
  <!-- endif object_overrides -->

  <!-- if object_authors -->
  <h2>Authors</h2>
  <div class="item_list">
  <!-- foreach object_authors -->
  <div class='item'>{object_author}</div>
  <!-- endforeach object_authors -->
  </div>
  <!-- endif object_authors -->

  <!-- if object_copyright -->
  <h2>Copyright</h2>
  <div class="item_list">
  {object_copyright}
  </div>
  <!-- endif object_copyright -->

  <!-- if object_license -->
  <h2>License</h2>
  <div class="item_list">
  {object_license}
  </div>
  <!-- endif object_license -->

  <!-- if object_source-file -->
  <h2>Source code</h2>
  <div class="item_list">
  {object_source-file}
  </div>
  <!-- endif object_source-file -->

  <!-- if object_see -->
  <h2>See also</h2>
  <div class="item_list">
  <!-- foreach object_see -->
  {object_item}<br>
  <!-- if object_description -->
  <div class="item_description">{object_description}</div>
  <!-- endif object_description -->
  <!-- endforeach object_see -->
  </div>
  <!-- endif object_see -->

  <!-- if object_links -->
  <h2>Links</h2>
  <div class="item_list">
  <!-- foreach object_links -->
  {object_tag_link}<br>
  <!-- if object_description -->
  <div class="item_description">{object_description}</div>
  <!-- endif object_description -->
  <!-- endforeach object_links -->
  </div>
  <!-- endif object_links -->

  <!-- if object_uses -->
  <h2>Uses</h2>
  <div class="item_list">
  <!-- foreach object_uses -->
  {object_item}<br>
  <!-- if object_description -->
  <div class="item_description">{object_description}</div>
  <!-- endif object_description -->
  <!-- endforeach object_uses -->
  </div>
  <!-- endif object_uses -->

  <!-- if object_used_by -->
  <h2>Used by</h2>
  <div class="item_list">
  <!-- foreach object_used_by -->
  {object_item}<br>
  <!-- if object_description -->
  <div class="item_description">{object_description}</div>
  <!-- endif object_description -->
  <!-- endforeach object_used_by -->
  </div>
  <!-- endif object_used_by -->

  <!-- if object_version -->
  <h2>Version</h2>
  {object_version}<br>
  <!-- if object_version_description -->
  <span class="item_description">{object_version_description}</span>
  <!-- endif object_version_description -->
  <!-- endif object_version -->

  <!-- if object_since -->
  <h2>Change log</h2>
  <div class="item_list">
  <ul>
  <!-- foreach object_since -->
  <li>{object_version}<br>
  <!-- if object_description -->
  <span class="item_description">{object_description}</span></li>
  <!-- endif object_description -->
  <!-- endforeach object_since -->
  </ul>
  </div>
  <!-- endif object_since -->

  <!-- if object_deprecated -->
  <h2>Deprecated</h2>
  <div class="item_list">
  <!-- if object_deprecated_version -->
  {object_deprecated_version}<br>
  <!-- endif object_deprecated_version -->
  <!-- if object_deprecated_description -->
  <div class="item_description">{object_deprecated_description}</div>
  <!-- endif object_deprecated_description -->
  </div>
  <!-- endif object_deprecated -->

  <!-- if object_todos -->
  <h2>Todo</h2>
  <div class="item_list">
  <ul>
  <!-- foreach object_todos -->
  <li>{object_description}</li>
  <!-- endforeach object_todos -->
  </ul>
  </div>
  <!-- endif object_todos -->

  <!-- endforeach detailed_methods -->
<!-- endif detailed_methods -->
