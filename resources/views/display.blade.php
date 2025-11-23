<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Internal CSS Table</title>

    <style>
        /* Base styles and centering */
        body {
            background-color: #f7f7f7;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px;
        }

        /* Container for creative styling (shadow, rounded corners) */
        .table-container {
            max-width: 900px;
            margin: 20px auto;
            background-color: white;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); /* Subtle shadow lift */
            border-radius: 10px; /* Rounded corners */
            overflow: hidden; /* Ensures borders/shadows are clean */
        }

        /* Table structure */
        .data-table {
            width: 100%;
            border-collapse: collapse; /* Remove double borders */
        }

        /* Header Row Styling (Creative Dark/Accent Look) */
        .data-table thead tr {
            background-color: #2c3e50; /* Deep blue/grey background */
            color: #ecf0f1; /* Off-white text */
            border-bottom: 5px solid #3498db; /* Accent color underline */
        }

        .data-table th {
            padding: 15px 20px;
            text-align: left;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Cell Styling */
        .data-table td {
            padding: 12px 20px;
            border-bottom: 1px solid #e0e0e0; /* Light border between rows */
            color: #333;
        }

        /* Zebra Striping */
        .data-table .even-row {
            background-color: #f9f9f9; /* Lighter background for even rows */
        }

        /* Hover Effect (Interactive touch) */
        .data-table tbody tr:hover {
            background-color: #e8f6ff; /* Very light blue on hover */
            cursor: pointer;
            transform: scale(1.01); /* Subtle scaling effect */
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        /* Alignment for ID and Age */
        .data-table td:nth-child(1),
        .data-table td:nth-child(3) {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($display_names as $name)
                <tr class="{{ $loop->even ? 'even-row' : 'odd-row' }}">
                    <td>{{ $name->id }}</td>
                    <td>{{ $name->name }}</td>
                    <td>{{ $name->age }}</td>
                    <td>{{ $name->address }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>