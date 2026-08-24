<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Laravel Route Report</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #fff;
            color: #111827;
            margin: 30px;
        }

        h1 {
            margin-bottom: 5px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 25px;
        }

        .summary {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th,
        td {
            border: 1px solid #d1d5db;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f3f4f6;
            font-weight: bold;
        }

        .method {
            font-weight: bold;
        }

        .footer {
            margin-top: 25px;
            color: #6b7280;
            font-size: 12px;
        }

        @media print {

            body {
                margin: 10mm;
            }

            .no-print {
                display: none !important;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            thead {
                display: table-header-group;
            }

        }
    </style>

</head>

<body>

    <div class="no-print">

        <button
            onclick="window.print()"
            style="
                padding: 10px 18px;
                background: #2563eb;
                color: white;
                border: 0;
                border-radius: 6px;
                cursor: pointer;
                margin-bottom: 20px;
            ">
            🖨️ Print Report
        </button>

    </div>


    <h1>
        Laravel Route Report
    </h1>


    <div class="subtitle">
        Generated at:
        {{ $generatedAt->format('M d, Y H:i:s') }}
    </div>


    <div class="summary">

        <strong>
            Total Routes:
        </strong>

        {{ count($routes) }}

    </div>


    <table>

        <thead>

            <tr>

                <th>
                    #
                </th>

                <th>
                    Methods
                </th>

                <th>
                    URI
                </th>

                <th>
                    Name
                </th>

                <th>
                    Action
                </th>

                <th>
                    Controller
                </th>

                <th>
                    Middleware
                </th>

            </tr>

        </thead>


        <tbody>

            @foreach($routes as $index => $route)

            <tr>

                <td>
                    {{ $index + 1 }}
                </td>

                <td class="method">
                    {{ implode(', ', $route['methods']) }}
                </td>

                <td>
                    {{ $route['uri'] }}
                </td>

                <td>
                    {{ $route['name'] ?: '—' }}
                </td>

                <td>
                    {{ $route['action'] }}
                </td>

                <td>
                    {{ $route['controller'] }}
                </td>

                <td>
                    {{ count($route['middleware'])
                            ? implode(', ', $route['middleware'])
                            : '—'
                        }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>


    <div class="footer">

        Laravel Route Management System

    </div>


    <script>
        window.addEventListener(
            'load',
            function() {

                setTimeout(
                    function() {
                        window.print();
                    },
                    500
                );

            }
        );
    </script>

</body>

</html>