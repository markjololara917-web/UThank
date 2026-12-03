<!DOCTYPE html>
<html>
<head>
    <title>UThank Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/debtor">UThank</a>

        <div>
            <a href="/debtor" class="btn btn-outline-light btn-sm">Debtors</a>
            <a href="/loans" class="btn btn-outline-light btn-sm">Loans</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>