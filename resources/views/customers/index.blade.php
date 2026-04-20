<!DOCTYPE html>
<html>
<head>
    <title>Customers</title>
</head>
<body>
    <h1>Customer List</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <h2>Add Customer</h2>

    <form action="{{ route('customers.store') }}" method="POST">
        @csrf

        <p>Name</p>
        <input type="text" name="name">

        <p>Address</p>
        <input type="text" name="address">

        <p>Gender</p>
        <select name="gender">
            <option value="">Select</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <p>Date of Birth</p>
        <input type="date" name="dob">

        <br><br>
        <button type="submit">Save Customer</button>
    </form>

    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Gender</th>
            <th>DOB</th>
            <th>Actions</th>
        </tr>

        @forelse($customers as $customer)
        <tr>
            <td>{{ $customer->id }}</td>
            <td>{{ $customer->name }}</td>
            <td>{{ $customer->address }}</td>
            <td>{{ $customer->gender }}</td>
            <td>{{ $customer->dob }}</td>
            <td>
                <a href="{{ route('customers.edit', $customer->id) }}">Edit</a>

                <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">No customers found.</td>
        </tr>
        @endforelse
    </table>
</body>
</html>