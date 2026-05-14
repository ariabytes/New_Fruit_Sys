<!DOCTYPE html>
<html lang="en">
<head>
    <title>Fruits PDF</title>
</head>
<body>
    <table >
                        <head>
                            <tr >
                                <th>ID</th>
                                <th>Fruit Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Availability</th>
                                <th>Description</th>
                            </tr>
                        </head>
                        <tbody>
                            @forelse ($fruits as $fruit)
                                <tr>
                                    <td>{{ $fruit->id }}</td>
                                    <td>{{ $fruit->fruit_name }}</td>
                                    <td>{{ $fruit->category }}</td>
                                    <td>{{ $fruit->price }}</td>
                                    <td>{{ $fruit->stock }}</td>
                                    <td>{{ $fruit->availability }}</td>
                                    <td>{{ $fruit->description }}</td>
                                    
                                </tr>
                            @empty
                                <tr ><td colspan="8" >No data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
    
</body>
</html>