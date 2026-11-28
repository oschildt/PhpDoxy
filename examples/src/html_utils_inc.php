<?php
/**
 * This file contains the implementation of the auxiliary functions
 * for placement of the form fields values of which can be automatically bound to
 * the request variables with the corresponding name.
 *
 * Furthermore, it provides the function for creating a table from an array.
 *
 * @package HTML Utils
 *
 * @author Oleg Schildt
 */

namespace SmartFactory;

/**
 * Function for getting value of a request variable.
 *
 * This function checks weather the request variable exists and
 * returns its value. If the request variable does not exist,
 * an empty value is returned.
 *
 * @param string $name
 * Name of the request variable how it is written in the form fields.
 *
 * @return mixed
 * The value of the request variable or an empty string.
 *
 * @author Oleg Schildt
 */
function reqvar_value(string $name): mixed
{
    if (empty($name)) {
        return "";
    }

    $name = preg_replace("/([^\[\]]+)(.*)/i", "\$_REQUEST[\\1]\\2", $name);
    $name = preg_replace("/\[([^\[\]]+)\]/i", "[\"\\1\"]", $name);
    $name = str_replace("[]", "", $name);

    $val = "";
    // protection against the php injection
    $name = preg_replace("/[;,\\(\\)\\?]+/", "", $name);

    eval("\$val = isset($name) ? $name : '';");

    return $val;
} // reqvar_value

/**
 * Function for rendering the text input field.
 *
 * This function renders a text input field that is bound to
 * the request variable with the corresponding name.
 *
 * @param array{
 *     id?: scalar|\Stringable|null,
 *     name?: scalar|\Stringable|null,
 *     value?: scalar|\Stringable|null,
 *     formatter?: (callable(mixed): (scalar|\Stringable|null))|null,
 *     ...<string, scalar|\Stringable|null>
 * } $parameters
 * Field options. Additional string keys are rendered as HTML attributes with escaped values.
 *
 * - $parameters["id"] - the optional HTML id attribute. An empty value omits the attribute.
 *
 * - $parameters["name"] - the HTML name attribute and request variable to read. An empty value omits the attribute
 *   and leaves the field unbound.
 *
 * - $parameters["value"] - a nonempty explicit field value. An omitted or empty value uses the request value if
 *   a name was supplied, or an empty string otherwise.
 *
 * - $parameters["formatter"] - an optional callback that receives the chosen value and returns the value to render.
 *   The result is escaped as HTML.
 *
 * Here, empty is determined by PHP's empty() semantics, which include 0 and "0".
 *
 * Example:
 * ```php
 * input_text(["id" => "data_input_text",
 *             "name" => "data[input_text]",
 *             "class" => "my_class",
 *             "style" => "width: 300px",
 *             "placeholder" => "enter the data",
 *             "title" => "enter the data",
 *             "data-prop" => "some-prop",
 *             "onblur" => "alert('Hello & Buy!')"
 *            ]);
 * ```
 *
 * @param bool $echo
 * Whether to echo the HTML directly. Set to false to pass the returned HTML to another renderer.
 *
 * @return string|null
 * Returns the generated HTML if $echo is false, or null after echoing it.
 *
 * @throws \Throwable
 * If the formatter throws an exception or error, it is propagated to the caller.
 *
 * @see \SmartFactory\input_password()
 * @see \SmartFactory\input_hidden()
 * @see \SmartFactory\textarea()
 * @see \SmartFactory\select()
 * @see \SmartFactory\checkbox()
 * @see \SmartFactory\radiobutton()
 *
 * @author Oleg Schildt
 */
function input_text(array $parameters, bool $echo = true): string|null
{
    $val = "";

    $html = "<input type=\"text\"";

    $sys_fields = ["id", "name", "value", "formatter"];

    if (!empty($parameters["id"])) {
        $html .= " id=\"" . escape_html($parameters["id"]) . "\"";
    }
    if (!empty($parameters["name"])) {
        $html .= " name=\"" . escape_html($parameters["name"]) . "\"";
        $val = reqvar_value($parameters["name"]);
    }

    // Value setting logic:
    //
    // If explicitly set in value, then take it, otherwise take it from the request variable with that name.

    if (!empty($parameters["value"])) {
        $val = $parameters["value"];
    }

    if (!empty($parameters["formatter"]) && is_callable($parameters["formatter"])) {
        $val = call_user_func($parameters["formatter"], $val);
    }

    $html .= " value=\"" . escape_html($val) . "\"";

    foreach ($parameters as $name => $data) {
        if (in_array($name, $sys_fields)) {
            continue;
        }

        $html .= " " . escape_html($name) . "=\"" . escape_html($data) . "\"";
    }

    $html .= ">";

    if (!$echo) {
        return $html;
    }

    //echo("<pre>" . escape_html($html) . "</pre>");
    echo($html);

    return null;
} // input_text

/**
 * Function for rendering the password input field.
 *
 * This function renders a password input field that is bound to
 * the request variable with the corresponding name.
 *
 * @param array{
 *     id?: scalar|\Stringable|null,
 *     name?: scalar|\Stringable|null,
 *     value?: scalar|\Stringable|null,
 *     formatter?: (callable(mixed): (scalar|\Stringable|null))|null,
 *     ...<string, scalar|\Stringable|null>
 * } $parameters
 * Field options. Additional string keys are rendered as HTML attributes with escaped values.
 *
 * - $parameters["id"] - the optional HTML id attribute. An empty value omits the attribute.
 *
 * - $parameters["name"] - the HTML name attribute and request variable to read. An empty value omits the attribute
 *   and leaves the field unbound.
 *
 * - $parameters["value"] - a nonempty explicit field value. An omitted or empty value uses the request value if
 *   a name was supplied, or an empty string otherwise.
 *
 * - $parameters["formatter"] - an optional callback that receives the chosen value and returns the value to render.
 *   The result is escaped as HTML.
 *
 * Here, empty is determined by PHP's empty() semantics, which include 0 and "0".
 *
 * Example:
 * ```php
 * input_password(["id" => "data_input_password",
 *                 "name" => "data[input_password]",
 *                 "class" => "my_class",
 *                 "style" => "width: 300px",
 *                 "placeholder" => "enter the password",
 *                 "title" => "enter the password",
 *                 "data-prop" => "some-prop"
 *                ]);
 * ```
 *
 * @param bool $echo
 * Whether to echo the HTML directly. Set to false to pass the returned HTML to another renderer.
 *
 * @return string|null
 * Returns the generated HTML if $echo is false, or null after echoing it.
 *
 * @throws \Throwable
 * If the formatter throws an exception or error, it is propagated to the caller.
 *
 * @see \SmartFactory\input_text()
 * @see \SmartFactory\input_hidden()
 * @see \SmartFactory\textarea()
 * @see \SmartFactory\select()
 * @see \SmartFactory\checkbox()
 * @see \SmartFactory\radiobutton()
 *
 * @author Oleg Schildt
 */
function input_password(array $parameters, bool $echo = true): string|null
{
    $val = "";

    $html = "<input type=\"password\"";

    $sys_fields = ["id", "name", "value", "formatter"];

    if (!empty($parameters["id"])) {
        $html .= " id=\"" . escape_html($parameters["id"]) . "\"";
    }
    if (!empty($parameters["name"])) {
        $html .= " name=\"" . escape_html($parameters["name"]) . "\"";
        $val = reqvar_value($parameters["name"]);
    }

    // Value setting logic:
    //
    // If explicitly set in value, then take it, otherwise take it from the request variable with that name.

    if (!empty($parameters["value"])) {
        $val = $parameters["value"];
    }

    if (!empty($parameters["formatter"]) && is_callable($parameters["formatter"])) {
        $val = call_user_func($parameters["formatter"], $val);
    }

    $html .= " value=\"" . escape_html($val) . "\"";

    foreach ($parameters as $name => $data) {
        if (in_array($name, $sys_fields)) {
            continue;
        }

        $html .= " " . escape_html($name) . "=\"" . escape_html($data) . "\"";
    }

    $html .= ">";

    if (!$echo) {
        return $html;
    }

    //echo("<pre>" . escape_html($html) . "</pre>");
    echo($html);

    return null;
} // input_password

/**
 * Function for rendering the hidden input field.
 *
 * This function renders a hidden input field that is bound to
 * the request variable with the corresponding name.
 *
 * @param array{
 *     id?: scalar|\Stringable|null,
 *     name?: scalar|\Stringable|null,
 *     value?: scalar|\Stringable|null,
 *     formatter?: (callable(mixed): (scalar|\Stringable|null))|null,
 *     ...<string, scalar|\Stringable|null>
 * } $parameters
 * Field options. Additional string keys are rendered as HTML attributes with escaped values.
 *
 * - $parameters["id"] - the optional HTML id attribute. An empty value omits the attribute.
 *
 * - $parameters["name"] - the HTML name attribute and request variable to read. An empty value omits the attribute
 *   and leaves the field unbound.
 *
 * - $parameters["value"] - a nonempty explicit field value. An omitted or empty value uses the request value if
 *   a name was supplied, or an empty string otherwise.
 *
 * - $parameters["formatter"] - an optional callback that receives the chosen value and returns the value to render.
 *   The result is escaped as HTML.
 *
 * Here, empty is determined by PHP's empty() semantics, which include 0 and "0".
 *
 * Example:
 * ```php
 * input_hidden(["id" => "data_input_hidden",
 *               "name" => "data[input_hidden]",
 *               "data-prop" => "some-prop"
 *              ]);
 * ```
 *
 * @param bool $echo
 * Whether to echo the HTML directly. Set to false to pass the returned HTML to another renderer.
 *
 * @return string|null
 * Returns the generated HTML if $echo is false, or null after echoing it.
 *
 * @throws \Throwable
 * If the formatter throws an exception or error, it is propagated to the caller.
 *
 * @see \SmartFactory\input_text()
 * @see \SmartFactory\input_password()
 * @see \SmartFactory\textarea()
 * @see \SmartFactory\select()
 * @see \SmartFactory\checkbox()
 * @see \SmartFactory\radiobutton()
 *
 * @author Oleg Schildt
 */
function input_hidden(array $parameters, bool $echo = true): string|null
{
    $val = "";

    $html = "<input type=\"hidden\"";

    $sys_fields = ["id", "name", "value", "formatter"];

    if (!empty($parameters["id"])) {
        $html .= " id=\"" . escape_html($parameters["id"]) . "\"";
    }
    if (!empty($parameters["name"])) {
        $html .= " name=\"" . escape_html($parameters["name"]) . "\"";
        $val = reqvar_value($parameters["name"]);
    }

    // Value setting logic:
    //
    // If explicitly set in value, then take it, otherwise take it from the request variable with that name.

    if (!empty($parameters["value"])) {
        $val = $parameters["value"];
    }

    if (!empty($parameters["formatter"]) && is_callable($parameters["formatter"])) {
        $val = call_user_func($parameters["formatter"], $val);
    }

    $html .= " value=\"" . escape_html($val) . "\"";

    foreach ($parameters as $name => $data) {
        if (in_array($name, $sys_fields)) {
            continue;
        }

        $html .= " " . escape_html($name) . "=\"" . escape_html($data) . "\"";
    }

    $html .= ">";

    if (!$echo) {
        return $html;
    }

    echo($html);

    return null;
} // input_hidden

/**
 * Function for rendering the text area field.
 *
 * This function renders a text area field that is bound to
 * the request variable with the corresponding name.
 *
 * @param array{
 *     id?: scalar|\Stringable|null,
 *     name?: scalar|\Stringable|null,
 *     value?: scalar|\Stringable|null,
 *     formatter?: (callable(mixed): (scalar|\Stringable|null))|null,
 *     ...<string, scalar|\Stringable|null>
 * } $parameters
 * Field options. Additional string keys are rendered as HTML attributes with escaped values.
 *
 * - $parameters["id"] - the optional HTML id attribute. An empty value omits the attribute.
 *
 * - $parameters["name"] - the HTML name attribute and request variable to read. An empty value omits the attribute
 *   and leaves the field unbound.
 *
 * - $parameters["value"] - a nonempty explicit field value. An omitted or empty value uses the request value if
 *   a name was supplied, or an empty string otherwise.
 *
 * - $parameters["formatter"] - an optional callback that receives the chosen value and returns the value to render.
 *   The result is escaped as HTML.
 *
 * Here, empty is determined by PHP's empty() semantics, which include 0 and "0".
 *
 * Example:
 * ```php
 * textarea(["id" => "data_textarea",
 *           "name" => "data[textarea]",
 *           "class" => "my_class",
 *           "style" => "width: 300px; height: 150px;",
 *           "placeholder" => "enter the text",
 *           "title" => "enter the text",
 *           "data-prop" => "some-prop",
 *           "onblur" => "alert('Hello & Buy!')"
 *          ]);
 * ```
 *
 * @param bool $echo
 * Whether to echo the HTML directly. Set to false to pass the returned HTML to another renderer.
 *
 * @return string|null
 * Returns the generated HTML if $echo is false, or null after echoing it.
 *
 * @throws \Throwable
 * If the formatter throws an exception or error, it is propagated to the caller.
 *
 * @see \SmartFactory\input_text()
 * @see \SmartFactory\input_password()
 * @see \SmartFactory\input_hidden()
 * @see \SmartFactory\select()
 * @see \SmartFactory\checkbox()
 * @see \SmartFactory\radiobutton()
 *
 * @author Oleg Schildt
 */
function textarea(array $parameters, bool $echo = true): string|null
{
    $val = "";

    $html = "<textarea";

    $sys_fields = ["id", "name", "value", "formatter"];

    if (!empty($parameters["id"])) {
        $html .= " id=\"" . escape_html($parameters["id"]) . "\"";
    }
    if (!empty($parameters["name"])) {
        $html .= " name=\"" . escape_html($parameters["name"]) . "\"";
        $val = reqvar_value($parameters["name"]);
    }

    // Value setting logic:
    //
    // If explicitly set in value, then take it, otherwise take it from the request variable with that name.

    if (!empty($parameters["value"])) {
        $val = $parameters["value"];
    }

    if (!empty($parameters["formatter"]) && is_callable($parameters["formatter"])) {
        $val = call_user_func($parameters["formatter"], $val);
    }

    foreach ($parameters as $name => $data) {
        if (in_array($name, $sys_fields)) {
            continue;
        }

        $html .= " " . escape_html($name) . "=\"" . escape_html($data) . "\"";
    }

    $html .= ">" . escape_html($val);
    $html .= "</textarea>";

    if (!$echo) {
        return $html;
    }

    echo($html);

    return null;
} // textarea

/**
 * Function for rendering the select field.
 *
 * This function renders a select field that is bound to
 * the request variable with the corresponding name.
 *
 * @param array{
 *     id?: scalar|\Stringable|null,
 *     name?: scalar|\Stringable|null,
 *     value?: scalar|\Stringable|null|array<array-key, scalar|null>,
 *     options?: array<array-key, scalar|\Stringable|null>|null,
 *     multiple?: mixed,
 *     ...<string, scalar|\Stringable|null>
 * } $parameters
 * Field options. Additional string keys are rendered as HTML attributes with escaped values.
 *
 * - $parameters["id"] - the optional HTML id attribute. An empty value omits the attribute.
 *
 * - $parameters["name"] - the HTML name attribute and request variable to read. An empty value omits the attribute
 *   and leaves the field unbound.
 *
 * - $parameters["value"] - a nonempty option value or array of selected option values. An omitted or empty value uses
 *   the request value if a name was supplied, or an empty string otherwise.
 *
 * - $parameters["options"] - the map from option values to displayed labels. The keys and labels are escaped as HTML.
 *   An omitted or empty map renders no options. A nonempty value that is not an array triggers E_USER_WARNING.
 *
 * - $parameters["multiple"] - enables multiple selection whenever this key exists with a value other than null.
 *
 * Here, empty is determined by PHP's empty() semantics, which include 0 and "0".
 *
 * Example:
 * ```php
 * $options = [
 *   "yellow" => "Yellow",
 *   "blue" => "Blue",
 *   "red" => "Red",
 *   "brown" => "Brown",
 *   "black" => "Black",
 *   "white" => "White",
 *   "green" => "Green"
 * ];
 *
 * select(["id" => "data_multiselect",
 *         "name" => "data[multiselect][]",
 *         "multiple" => "multiple",
 *         "class" => "my_class",
 *         "style" => "width: 300px; height: 180px",
 *         "title" => "select multi value",
 *         "data-prop" => "some-prop",
 *         "options" => $options
 *        ]);
 * ```
 *
 * @param bool $echo
 * Whether to echo the HTML directly. Set to false to pass the returned HTML to another renderer.
 *
 * @return string|null
 * Returns the generated HTML if $echo is false, or null after echoing it.
 *
 * @see \SmartFactory\input_text()
 * @see \SmartFactory\input_password()
 * @see \SmartFactory\input_hidden()
 * @see \SmartFactory\textarea()
 * @see \SmartFactory\checkbox()
 * @see \SmartFactory\radiobutton()
 *
 * @author Oleg Schildt
 */
function select(array $parameters, bool $echo = true): string|null
{
    $val = "";

    $html = "<select";

    $sys_fields = ["id", "name", "value", "options", "multiple"];

    if (!empty($parameters["id"])) {
        $html .= " id=\"" . escape_html($parameters["id"]) . "\"";
    }
    if (!empty($parameters["name"])) {
        $html .= " name=\"" . escape_html($parameters["name"]) . "\"";
        $val = reqvar_value($parameters["name"]);
    }

    // Value setting logic:
    //
    // If explicitly set in value, then take it, otherwise take it from the request variable with that name.

    if (!empty($parameters["value"])) {
        $val = $parameters["value"];
    }

    foreach ($parameters as $name => $data) {
        if (in_array($name, $sys_fields)) {
            continue;
        }

        $html .= " " . escape_html($name) . "=\"" . escape_html($data) . "\"";
    }

    if (isset($parameters["multiple"])) {
        $html .= " multiple";
    }

    $html .= ">" . PHP_EOL;

    if (!empty($parameters["options"])) {
        if (!is_array($parameters["options"])) {
            trigger_error("The parameter options must be an array val => text!", E_USER_WARNING);
        } else {
            foreach ($parameters["options"] as $optval => $text) {
                $selected = "";

                if (!is_array($val) && $optval == $val) {
                    $selected = "selected";
                }
                if (is_array($val) && in_array($optval, $val)) {
                    $selected = "selected";
                }

                $html .= "<option value=\"" . escape_html($optval) . "\" $selected>" . escape_html($text) . "</option>" . PHP_EOL;
            }
        }
    }

    $html .= "</select>";

    if (!$echo) {
        return $html;
    }

    //echo("<pre>" . escape_html($html) . "</pre>");
    echo($html);

    return null;
} // select

/**
 * Function for rendering the checkbox field.
 *
 * This function renders a checkbox field that is bound to
 * the request variable with the corresponding name.
 *
 * @param array{
 *     id?: scalar|\Stringable|null,
 *     name?: scalar|\Stringable|null,
 *     value?: scalar|\Stringable|null,
 *     checked?: mixed,
 *     ...<string, scalar|\Stringable|null>
 * } $parameters
 * Field options. Additional string keys are rendered as HTML attributes with escaped values.
 *
 * - $parameters["id"] - the optional HTML id attribute. An empty value omits the attribute.
 *
 * - $parameters["name"] - the HTML name attribute and request variable to read. An empty value omits the attribute
 *   and leaves the field unbound.
 *
 * - $parameters["value"] - the value submitted when the control is checked. An omitted or empty value skips the
 *   HTML value attribute.
 *
 * - $parameters["checked"] - a nonempty value checks the control. A nonempty scalar request value also checks the box. For an array request value,
 *   the box is checked when the configured value is in that array.
 *
 * Here, empty is determined by PHP's empty() semantics, which include 0 and "0".
 *
 * Example:
 * ```php
 * checkbox(["id" => "data_checkbox",
 *           "name" => "data[checkbox]",
 *           "class" => "my_class",
 *           "value" => "1",
 *           "title" => "select checkbox",
 *           "data-prop" => "some-prop"
 *          ]);
 * ```
 *
 * @param bool $echo
 * Whether to echo the HTML directly. Set to false to pass the returned HTML to another renderer.
 *
 * @return string|null
 * Returns the generated HTML if $echo is false, or null after echoing it.
 *
 * @see \SmartFactory\input_text()
 * @see \SmartFactory\input_password()
 * @see \SmartFactory\input_hidden()
 * @see \SmartFactory\textarea()
 * @see \SmartFactory\select()
 * @see \SmartFactory\radiobutton()
 *
 * @author Oleg Schildt
 */
function checkbox(array $parameters, bool $echo = true): string|null
{
    $val = "";

    $html = "<input type=\"checkbox\"";

    $sys_fields = ["id", "name", "value", "checked"];

    if (!empty($parameters["id"])) {
        $html .= " id=\"" . escape_html($parameters["id"]) . "\"";
    }
    if (!empty($parameters["name"])) {
        $html .= " name=\"" . escape_html($parameters["name"]) . "\"";
        $val = reqvar_value($parameters["name"]);
    }

    if (!empty($parameters["value"])) {
        $html .= " value=\"" . escape_html($parameters["value"]) . "\"";
    }

    // Checked setting logic:
    //
    // If explicitly set in checked, then take it, otherwise take it from the request variable with that name.

    $checked = "";

    if (!is_array($val) && !empty($val)) {
        $checked = " checked";
    }
    if (is_array($val) && in_array($parameters["value"] ?? "", $val)) {
        $checked = " checked";
    }

    if (!empty($parameters["checked"])) {
        $checked = " checked";
    }

    $html .= $checked;

    foreach ($parameters as $name => $data) {
        if (in_array($name, $sys_fields)) {
            continue;
        }

        $html .= " " . escape_html($name) . "=\"" . escape_html($data) . "\"";
    }

    $html .= ">";

    if (!$echo) {
        return $html;
    }

    //echo("<pre>" . escape_html($html) . "</pre>");
    echo($html);

    return null;
} // checkbox

/**
 * Function for rendering the radiobutton field.
 *
 * This function renders a radiobutton field that is bound to
 * the request variable with the corresponding name.
 *
 * @param array{
 *     id?: scalar|\Stringable|null,
 *     name?: scalar|\Stringable|null,
 *     value?: scalar|\Stringable|null,
 *     checked?: mixed,
 *     ...<string, scalar|\Stringable|null>
 * } $parameters
 * Field options. Additional string keys are rendered as HTML attributes with escaped values.
 *
 * - $parameters["id"] - the optional HTML id attribute. An empty value omits the attribute.
 *
 * - $parameters["name"] - the HTML name attribute and request variable to read. An empty value omits the attribute
 *   and leaves the field unbound.
 *
 * - $parameters["value"] - the value submitted when the control is checked. An omitted or empty value skips the
 *   HTML value attribute.
 *
 * - $parameters["checked"] - a nonempty value checks the control. A nonempty request value also checks the button when it loosely matches the configured value.
 *
 * Here, empty is determined by PHP's empty() semantics, which include 0 and "0".
 *
 * Example:
 * ```php
 * radiobutton(["id" => "data_radiocolor_red",
 *              "name" => "data[radiocolor]",
 *              "value" => "red"
 *             ]);
 *
 * radiobutton(["id" => "data_radiocolor_green",
 *              "name" => "data[radiocolor]",
 *              "value" => "green"
 *             ]);
 * ```
 *
 * @param bool $echo
 * Whether to echo the HTML directly. Set to false to pass the returned HTML to another renderer.
 *
 * @return string|null
 * Returns the generated HTML if $echo is false, or null after echoing it.
 *
 * @see \SmartFactory\input_text()
 * @see \SmartFactory\input_password()
 * @see \SmartFactory\input_hidden()
 * @see \SmartFactory\textarea()
 * @see \SmartFactory\select()
 * @see \SmartFactory\checkbox()
 *
 * @author Oleg Schildt
 */
function radiobutton(array $parameters, bool $echo = true): string|null
{
    $val = "";

    $html = "<input type=\"radio\"";

    $sys_fields = ["id", "name", "value", "checked"];

    if (!empty($parameters["id"])) {
        $html .= " id=\"" . escape_html($parameters["id"]) . "\"";
    }
    if (!empty($parameters["name"])) {
        $html .= " name=\"" . escape_html($parameters["name"]) . "\"";
        $val = reqvar_value($parameters["name"]);
    }

    if (!empty($parameters["value"])) {
        $html .= " value=\"" . escape_html($parameters["value"]) . "\"";
    }

    // Checked setting logic:
    //
    // If explicitly set in checked, then take it, otherwise take it from the request variable with that name.

    $checked = "";

    if (!empty($val) && ($parameters["value"] ?? "") == $val) {
        $checked = " checked";
    }

    if (!empty($parameters["checked"])) {
        $checked = " checked";
    }

    $html .= $checked;

    foreach ($parameters as $name => $data) {
        if (in_array($name, $sys_fields)) {
            continue;
        }

        $html .= " " . escape_html($name) . "=\"" . escape_html($data) . "\"";
    }

    $html .= ">";

    if (!$echo) {
        return $html;
    }

    //echo("<pre>" . escape_html($html) . "</pre>");
    echo($html);

    return null;
} // radiobutton

/**
 * Renders an HTML table from rows in an array.
 *
 * @param array<array-key, iterable<array-key, mixed>> $array
 * Rows in display order, each containing column keys and values. The original values must
 * be renderable as strings unless a formatter converts them first.
 *
 * @param array{
 *     class?: scalar|\Stringable|null,
 *     style?: scalar|\Stringable|null,
 *     captions?: iterable<array-key, scalar|\Stringable|null>|null,
 *     col_class_from_keys?: mixed,
 *     no_escape_html?: mixed,
 *     formatter?: (callable(positive-int, positive-int, array-key, mixed): (scalar|\Stringable|null))|null,
 *     ...<array-key, mixed>
 * } $parameters
 * Table rendering options.
 *
 * - $parameters["class"] - the optional CSS class attribute on the table.
 *
 * - $parameters["style"] - the optional inline style attribute on the table.
 *
 * - $parameters["captions"] - the column captions in display order, keyed by column name or index.
 *   Omit this option or pass an empty array to omit the header row.
 *
 * - $parameters["col_class_from_keys"] - a nonempty value uses each caption key for its header's CSS class and
 *   each row's column key for the corresponding cell's CSS class. Defaults to false.
 *
 * - $parameters["no_escape_html"] - a nonempty value renders captions and cell values as raw HTML. Both are escaped by default.
 *
 * - $parameters["formatter"] - an optional callback for each data cell. It receives the one-based row and column numbers,
 *   the column key from that row, and the original value. Return the formatted value, or the original value
 *   to render it unchanged.
 *
 * Additional keys are ignored.
 *
 * Example:
 * ```php
 * $rows = [
 *    ["name" => "DB design", "employee" => "Alex", ... ],
 *    ["name" => "Mask implementation", "employee" => "Boris", ... ],
 *    ["name" => "Validation", "employee" => "Alex", ... ],
 *    ["name" => "Settings", "employee" => "Boris", ... ],
 *    ["name" => "About", "employee" => "Robert", ... ],
 *    ["name" => "Initialization", "employee" => "Alon", ... ]
 * ];
 *
 * $captions = [
 *   "name" => "Task name",
 *   "employee" => "Employee",
 *   "time_estimation" => "Time estimation",
 *   "deadline" => "Deadline",
 *   "comments" => "Comments"
 * ];
 *
 * $formatter = function ($rownum, $colnum, $colname, $val) {
 *   if($colname == "time_estimation") return format_number($val, 2);
 *   if($colname == "deadline") return date("Y-m-d H:i", $val);
 *   return $val;
 * };
 *
 * table($rows,
 *       ["captions" => $captions,
 *        "class" => "my_table",
 *        "style" => "background-color: #dddddd",
 *        "col_class_from_keys" => true,
 *        "no_escape_html" => false,
 *        "formatter" => $formatter
 *       ]);
 * ```
 *
 * @param bool $echo
 * Whether to echo the HTML directly. Set to false to pass the returned HTML to another renderer.
 *
 * @return string|null
 * Returns the generated HTML if $echo is false, or null after echoing it.
 *
 * @throws \Throwable
 * If the formatter throws an exception or error, it is propagated to the caller.
 *
 * @author Oleg Schildt
 */
function table(array $array, array $parameters = [], bool $echo = true): string|null
{
    if (!is_array($array)) {
        trigger_error("An array expected!", E_USER_WARNING);
    }

    $html = "<table";

    if (!empty($parameters["class"])) {
        $html .= " class=\"" . escape_html($parameters["class"]) . "\"";
    }
    if (!empty($parameters["style"])) {
        $html .= " style=\"" . escape_html($parameters["style"]) . "\"";
    }

    $html .= ">" . PHP_EOL;

    if (!empty($parameters["captions"])) {
        $html .= "<tr>" . PHP_EOL;

        foreach ($parameters["captions"] as $key => $value) {
            $html .= "<th";

            if (!empty($parameters["col_class_from_keys"])) {
                $html .= " class=\"" . escape_html($key) . "\"";
            }

            $html .= ">" . PHP_EOL;

            if (empty($parameters["no_escape_html"])) {
                $value = escape_html($value);
            }

            $html .= $value;

            $html .= PHP_EOL . "</th>" . PHP_EOL;
        }

        $html .= "</tr>" . PHP_EOL;
    }

    $rownum = 0;
    foreach ($array as $row) {
        $rownum++;

        $html .= "<tr>" . PHP_EOL;

        $colnum = 0;
        foreach ($row as $key => $value) {
            $colnum++;

            $html .= "<td";

            if (!empty($parameters["col_class_from_keys"])) {
                $html .= " class=\"" . escape_html($key) . "\"";
            }

            $html .= ">" . PHP_EOL;

            if (!empty($parameters["formatter"]) && is_callable($parameters["formatter"])) {
                $value = call_user_func($parameters["formatter"], $rownum, $colnum, $key, $value);
            }

            if (empty($parameters["no_escape_html"])) {
                $value = escape_html($value);
            }

            $html .= $value;

            $html .= PHP_EOL . "</td>" . PHP_EOL;
        }

        $html .= "</tr>" . PHP_EOL;
    }

    $html .= "</table>";

    if (!$echo) {
        return $html;
    }

    echo($html);

    return null;
} // table
