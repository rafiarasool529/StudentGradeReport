<!DOCTYPE html>
<html>
<head>
    <title>Student Grade Report</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #263b5e;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .container {
            width: 80%;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #263b5e;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .average {
            background-color: #e8f0fe;
            padding: 15px;
            margin-top: 20px;
            font-weight: bold;
        }

        footer {
            background-color: #263b5e;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 30px;
        }
    </style>
</head>

<body>

<header>
    <h1>Student Grade Report</h1>
    <p>PHP Programming Assignment</p>
</header>