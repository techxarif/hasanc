<?php
namespace HasanC;

class Transpiler {
    public static function generateJS($tokens) {
        $js_output = [];$js_output[] = '// HasanC Runtime Engine Engine Initialized';

        foreach ($tokens as$token) {
            switch ($token['type']) {
                case 'PRINT':
                    $js_output[] = 'console.log(' .$token['value'] . ');';
                    break;

                case 'ASSIGN':
                    $js_output[] = 'window.' . $token['name'] . ' = ' .$token['value'] . ';';
                    break;

                case 'ALERT':
                    $js_output[] = 'alert(' .$token['value'] . ');';
                    break;

                case 'TEXT':
                    $val =$token['value'];
                    // Evaluate variable expressions or string literals
                    $js_output[] = 'document.getElementById("app-viewport").innerHTML += `<div style="font-size:16px; font-weight:600; color:#222; margin:10px 0;">${eval(' . $val . ')}</div>`;';
                    break;

                case 'INPUT':
                    $placeholder = addslashes($token['placeholder']);$target = addslashes($token['target']);$js_output[] = 'document.getElementById("app-viewport").innerHTML += `<input type="text" placeholder="' . $placeholder . '" oninput="window.' . $target . ' = this.value; console.log(\'Updated ' . $target . ':\', this.value)" style="width:90%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:6px; font-size:14px;"><br>`;';
                    break;

                case 'BUTTON':
                    $btn_text = addslashes($token['value']);$action = $token['action'];$js_action = '';

                    if (!empty($action)) {
                        if (strpos($action, 'alert ') === 0) {
                            $alert_msg = trim(substr($action, 6));
                            $js_action = 'alert(' .$alert_msg . ');';
                        } else {
                            $js_action =$action . ';';
                        }
                    }

                    $js_output[] = 'document.getElementById("app-viewport").innerHTML += `<button onclick="' . addslashes($js_action) . '" style="padding:10px 18px; background:#4CAF50; color:white; border:none; border-radius:6px; font-weight:bold; cursor:pointer; margin:6px 0; transition:0.2s;" onmouseover="this.style.background=\'#45a049\'" onmouseout="this.style.background=\'#4CAF50\'">' . $btn_text . '</button><br>`;';
                    break;
            }
        }

        return implode("\n", $js_output);
    }
}