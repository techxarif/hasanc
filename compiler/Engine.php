<?php
namespace HasanC;

class Engine {
    public static function compile($hasan_code) {
        $js_output = [];
        $lines = explode("\n", $hasan_code);
        
        foreach ($lines as $line) {
            $line = trim($line);
            
            if ($line === '' || strpos($line, '//') === 0) {
                continue;
            }
            
            if (strpos($line, 'print ') === 0) {
                $content = substr($line, 6);
                $js_output[] = 'console.log(' . $content . ');';
            }
            elseif (strpos($line, '=') !== false) {
                $parts = explode('=', $line, 2);
                $var_name = trim($parts[0]);
                $var_val = trim($parts[1]);
                $js_output[] = 'let ' . $var_name . ' = ' . $var_val . ';';
            }
            elseif (strpos($line, 'button ') === 0) {
                preg_match('/"(.*?)"/', $line, $matches);
                $btn_text = $matches[1] ?? 'Button';
                // Using explicit concatenation to avoid any PHP backslash or interpolation bugs
                $js_output[] = 'document.getElementById("app-viewport").innerHTML += \'<button style="padding:10px 20px; background:#4CAF50; color:white; border:none; border-radius:4px; cursor:pointer; margin:5px;">' . $btn_text . '</button><br>\';';
            }
        }
        
        return implode("\n", $js_output);
    }
}