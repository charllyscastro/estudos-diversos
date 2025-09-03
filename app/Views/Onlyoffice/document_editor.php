<!DOCTYPE html>
<html>
<head>
    <title>Editor OnlyOffice</title>
    <script type="text/javascript" src="http://localhost:8080/web-apps/apps/api/documents/api.js"></script>
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
        }
        #editor {
            width: 50%;
            height: 90vh;
        }
    </style>
</head>
<body>
    <h2 style="margin: 50px;">Editor de Documentos</h2>
    <div id="editor"></div>

    <script>
        var docEditor = new DocsAPI.DocEditor("editor", <?= $config ?>);
    </script>
</body>
</html>
