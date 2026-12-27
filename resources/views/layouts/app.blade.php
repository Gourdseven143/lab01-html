
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Campus Events Portal')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f6f9;
            color: #333;
            line-height: 1.6;
        }

        /* Header */
        header {
            background-color: #243b55;
            color: white;
            padding: 20px 40px;
        }

        header h1 {
            margin: 0;
        }

        nav {
            margin-top: 12px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        /* Main content */
        main {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        /* Event cards */
        .event-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            background-color: #fff;
        }

        /* Buttons */
        .button {
            display: inline-block;
            background-color: #243b55;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        .button:hover {
            background-color: #365574;
        }

        /* Registration form */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

.form-group input[type="text"],
.form-group input[type="email"],
.form-group input[type="number"],
.form-group input[type="datetime-local"],
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 15px;
    font-family: Arial, sans-serif;
}

.form-group textarea {
    resize: vertical;
}


        .form-group input[type="checkbox"] {
            margin-right: 8px;
        }

        /* Validation errors */
        .error {
            color: #dc3545;
            font-size: 14px;
            margin-top: 6px;
        }


        /* Pagination */
main nav[role="navigation"] {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 20px;
}

main nav[role="navigation"] a,
main nav[role="navigation"] span {
    color: #243b55;
    margin: 0;
    text-decoration: none;
}

main nav[role="navigation"] svg {
    width: 20px;
    height: 20px;
    display: inline-block;
}

main nav[role="navigation"] a {
    padding: 6px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

main nav[role="navigation"] a:hover {
    background-color: #f4f6f9;
}

main nav[role="navigation"] p {
    margin: 0;
}

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            color: #666;
        }

        /* Responsive layout */
        @media (max-width: 600px) {
            header {
                padding: 20px;
            }

            main {
                margin: 20px auto;
                padding: 0 12px;
            }

            .container {
                padding: 18px;
            }

            .event-card {
                padding: 15px;
            }

            nav a {
                margin-right: 12px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h1>Campus Events Portal</h1>

        <nav>
            <a href="{{ route('events.index') }}">Home</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; 2026 Campus Events Portal</p>
    </footer>

</body>
</html>
