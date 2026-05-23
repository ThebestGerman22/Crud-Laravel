<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>DevContacts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #0f111a; --card: #161b22; --cyan: #00f2ff; --purple: #bf5af2; --text: #e6edf3; }
        body { background: var(--bg); color: var(--text); font-family: 'JetBrains Mono', monospace; }
        .navbar { background: var(--card); border-bottom: 2px solid var(--cyan); }
        .btn-cyan { border: 2px solid var(--cyan); color: var(--cyan); background: transparent; }
        .btn-cyan:hover { background: var(--cyan); color: #000; box-shadow: 0 0 15px var(--cyan); }
        .form-control, .form-select { background: var(--card); border: 1px solid #30363d; color: #fff; }
        .form-control:focus { background: var(--card); color: var(--cyan); border-color: var(--cyan); }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark mb-4">
        <div class="container"><a class="navbar-brand" href="{{route('admin.contatos')}}">{ DEV::CONTACTS }</a></div>
    </nav>
    @yield('conteudo')
</body>
</html>
