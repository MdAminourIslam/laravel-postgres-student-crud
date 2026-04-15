<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f4f4f4; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
        h1 { color: #333; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .btn { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn-back { background: #6c757d; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Student</h1>

        <form method="POST" action="{{ route('students.update', $student->id) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Student ID</label>
                <input type="text" name="student_id" value="{{ $student->student_id }}" required>
            </div>
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ $student->name }}" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" value="{{ $student->phone }}" required>
            </div>
            <div class="form-group">
                <label>Age</label>
                <input type="number" name="age" value="{{ $student->age }}" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ $student->email }}" required>
            </div>
            <div class="form-group">
                <label>District</label>
                <input type="text" name="district" value="{{ $student->district }}" required>
            </div>
            <button type="submit" class="btn">Update</button>
            <a href="{{ route('students.index') }}" class="btn btn-back">Back</a>
        </form>
    </div>
</body>
</html>