<?php
namespace HasanC;

class Lexer {
    public static function tokenize($code, $base_dir = '') {
        $lines = explode("\n", $code);
        $tokens = [];
        
        foreach ($lines as $line) {
            $line = trim($line);
            
            // Skip empty lines & comments
            if ($line === '' || strpos($line, '//') === 0) {
                continue;
            }
            
            // 1. File Imports: import "filename.hc"
            if (strpos($line, 'import ') === 0) {
                preg_match('/"(.*?)"/', $line, $matches);
                if (!empty($matches[1])) {
                    $import_file = $base_dir . '/' . $matches[1];
                    if (file_exists($import_file)) {
                        $imported_code = file_get_contents($import_file);
                        $sub_tokens = self::tokenize($imported_code, $base_dir);
                        $tokens = array_merge($tokens, $sub_tokens);
                    }
                }
            }
            // 2. Alert Box: alert "Hello World"
            elseif (strpos($line, 'alert ') === 0) {
                $content = substr($line, 6);
                $tokens[] = [
                    'type' => 'ALERT',
                    'value' => trim($content)
                ];
            }
            // 3. Console Print: print "Text"
            elseif (strpos($line, 'print ') === 0) {
                $tokens[] = [
                    'type' => 'PRINT',
                    'value' => trim(substr($line, 6))
                ];
            }
            // 4. Interactive Button: button "Label" -> alert "Clicked!"
            elseif (strpos($line, 'button ') === 0) {
                $parts = explode('->', $line, 2);
                preg_match('/"(.*?)"/', $parts[0], $btn_matches);
                $btn_text = $btn_matches[1] ?? 'Button';
                $action = isset($parts[1]) ? trim($parts[1]) : '';

                $tokens[] = [
                    'type' => 'BUTTON',
                    'value' => $btn_text,
                    'action' => $action
                ];
            }
            // 5. Dynamic Input Field: input "Placeholder" -> varName
            elseif (strpos($line, 'input ') === 0) {
                $parts = explode('->', $line, 2);
                preg_match('/"(.*?)"/', $parts[0], $input_matches);
                $placeholder = $input_matches[1] ?? 'Enter text...';
                $var_target = isset($parts[1]) ? trim($parts[1]) : 'inputValue';

                $tokens[] = [
                    'type' => 'INPUT',
                    'placeholder' => $placeholder,
                    'target' => $var_target
                ];
            }
            // 6. Text Header / Label: text "Header Text"
            elseif (strpos($line, 'text ') === 0) {
                $tokens[] = [
                    'type' => 'TEXT',
                    'value' => trim(substr($line, 5))
                ];
            }
            // 7. Variable Assignment: x = 10 or msg = "Hello"
            elseif (strpos($line, '=') !== false) {
                $parts = explode('=', $line, 2);
                $tokens[] = [
                    'type' => 'ASSIGN',
                    'name' => trim($parts[0]),
                    'value' => trim($parts[1])
                ];
            }
        }
        
        return $tokens;
    }
}