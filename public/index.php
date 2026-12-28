<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HasanC Language Web IDE</title>
    <style>
        body { font-family: Arial, sans-serif; background: #1e1e1e; color: #fff; margin: 0; padding: 20px; display: flex; flex-direction: column; height: 100vh; box-sizing: border-box; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        h1 { margin: 0; color: #4CAF50; font-size: 24px; }
        .workspace { display: flex; gap: 15px; flex: 1; min-height: 0; }
        .pane { flex: 1; display: flex; flex-direction: column; background: #252526; border: 1px solid #333; border-radius: 6px; overflow: hidden; }
        .pane h3 { background: #333; margin: 0; padding: 10px; font-size: 14px; color: #bbb; }
        textarea, pre, #app-viewport { flex: 1; padding: 15px; margin: 0; background: #1e1e1e; color: #d4d4d4; font-family: monospace; font-size: 14px; border: none; resize: none; overflow: auto; }
        pre { color: #ce9178; }
        #app-viewport { background: #fff; color: #000; }
        button.run-btn { background: #4CAF50; color: white; border: none; padding: 10px 20px; font-size: 14px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button.run-btn:hover { background: #45a049; }
    </style>
</head>
<body>

    <header>
        <h1>HasanC Studio (.hc)</h1>
        <button class="run-btn" onclick="compileCode()">Compile & Run 🚀</button>
    </header>

    <div class="workspace">
        <!-- 1. Code Editor Pane -->
        <div class="pane">
            <h3>HasanC Editor</h3>
            <textarea id="codeEditor">name = "Hasan"
print "Welcome to " + name + " Language!"
button "Click Me"
button "Submit Form"</textarea>
        </div>

        <!-- 2. Transpiled JS Output Pane -->
        <div class="pane">
            <h3>Generated JavaScript Output</h3>
            <pre id="jsOutput">// Compiled output will appear here...</pre>
        </div>

        <!-- 3. Live Preview / App Viewport -->
        <div class="pane">
            <h3>Live App Preview</h3>
            <div id="app-viewport">Click "Compile & Run" to render apps.</div>
        </div>
    </div>

    <script>
        async function compileCode() {
            let code = document.getElementById('codeEditor').value;
            let viewport = document.getElementById('app-viewport');
            viewport.innerHTML = ''; // Clear viewport

            try {
                let response = await fetch('api-compile.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ code: code })
                });

                let result = await response.json();
                
                if (result.success) {
                    // Display generated JS
                    document.getElementById('jsOutput').textContent = result.js;

                    // Safely execute the compiled JS code block
                    let runScript = new Function(result.js);
                    runScript();
                } else {
                    document.getElementById('jsOutput').textContent = "Compilation Error:\n" + result.error;
                    viewport.innerHTML = `<span style="color:red;">Error: ${result.error}</span>`;
                }
            } catch (err) {
                console.error(err);
                viewport.innerHTML = `<span style="color:red;">Network or Script Error: ${err.message}</span>`;
            }
        }
    </script>
</body>
</html>