<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
</head>
<body>
    <h1>Edit Customer</h1>

    <a href="{{ route('customers.index') }}">Back</a>

    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p>Name</p>
        <input type="text" name="name" value="{{ $customer->name }}">

        <p>Address</p>
        <input type="text" name="address" value="{{ $customer->address }}">

        <p>Gender</p>
        <select name="gender">
            <option value="Male" {{ $customer->gender == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ $customer->gender == 'Female' ? 'selected' : '' }}>Female</option>
        </select>

        <p>Date of Birth</p>
        <input type="date" name="dob" value="{{ $customer->dob }}">

        <br><br>
        <button type="submit">Update Customer</button>
    </form>
</body>
</html>