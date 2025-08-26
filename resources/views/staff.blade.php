<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>List of staff</h1>
    <table>
        <tr>
            <th>Name</th>
            <th>Years of experience</th>
            <th>Salary</th>
            <th>Role</th>
        </tr>
        @foreach ($staffs as $staff )
            <tr>
                <td>{{ $staff["name"] }}</td>
                <td>{{ $staff["experience"] }}</td>
                <td>{{ $staff["salary"] }}</td>
                <td>
                    @if ($staff["experience"]>=2)
                    <p>Senior</p>
                    @else
                    <p>Junior</p>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>