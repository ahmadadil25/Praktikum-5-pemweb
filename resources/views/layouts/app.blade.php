<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <title>ToDo App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background: #f4f6f9;
        }

        .card {
            border: none;
            border-radius: 12px;
        }
    </style>

</head>

<body>

    <nav class="navbar navbar-dark bg-dark shadow">
        <div class="container">

            <span class="navbar-brand">
                <i class="fa-solid fa-list-check"></i>
                ToDo List
            </span>

        </div>
    </nav>

    <div class="container mt-4">

        @yield('content')

    </div>

</body>

</html>