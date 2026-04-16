<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f4f4f4; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { color: #333; margin-bottom: 20px; }
        .btn { padding: 8px 16px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; display: inline-block; transition: all 0.3s ease; cursor: pointer; border: none; }
        .btn-add { background: #28a745; }
        .btn-add:hover { background: #218838; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
        .btn-edit { background: #ffc107; color: #000; }
        .btn-edit:hover { background: #e0a800; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
        .btn-delete { background: #dc3545; }
        .btn-delete:hover { background: #c82333; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
        .btn-home { background: #6c757d; }
        .btn-home:hover { background: #5a6268; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
        .btn-bulk-delete { background: #dc3545; }
        .btn-bulk-delete:hover { background: #c82333; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
        .btn-bulk-delete:disabled { background: #ccc; cursor: not-allowed; transform: none; box-shadow: none; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #007bff; color: white; }
        th a { color: white; text-decoration: none; display: flex; align-items: center; gap: 5px; }
        th a:hover { text-decoration: underline; }
        .sort-icon { font-size: 12px; }
        tr:hover { background: #f5f5f5; }
        .alert { padding: 10px 15px; background: #d4edda; color: #155724; border-radius: 4px; position: fixed; top: 20px; right: 20px; z-index: 1000; }
        .alert-error { padding: 10px 15px; background: #f8d7da; color: #721c24; border-radius: 4px; position: fixed; top: 20px; right: 20px; z-index: 1000; }
        .alert.hide { display: none; }
        .header-links { float: right; margin-top: -45px; }
        .pagination-wrapper { margin-top: 20px; display: flex; justify-content: space-between; align-items: center; }
        .pagination-info { color: #666; }
        .pagination-links { display: flex; gap: 5px; }
        .pagination a { padding: 8px 16px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; transition: all 0.3s ease; }
        .pagination a:hover { background: #0056b3; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
        .pagination a.disabled { background: #ccc; pointer-events: none; }
        .pagination span { padding: 8px 16px; background: #0056b3; color: white; border-radius: 4px; }
        .pagination .active { background: #0056b3; }
        .search-form { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-form input { padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; width: 300px; }
        .search-form button { background: #007bff; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; }
        .search-form button:hover { background: #0056b3; }
        .actions-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .bulk-actions { display: flex; gap: 10px; align-items: center; }
        .checkbox { width: 18px; height: 18px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Student List</h1>
        <div class="header-links">
            <a href="/" class="btn btn-home" style="margin-right: 10px;">Home</a>
            <a href="{{ route('students.create') }}" class="btn btn-add">Add New Student</a>
        </div>
        <div style="clear: both;"></div>

        <div class="actions-bar">
            <form method="GET" action="{{ route('students.index') }}" class="search-form">
                @if(request('sort_by'))
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                @endif
                @if(request('sort_order'))
                    <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
                @endif
                <input type="text" name="search" placeholder="Search students..." value="{{ request('search') }}">
                <button type="submit">Search</button>
                @if(request('search'))
                    <a href="{{ route('students.index') }}" class="btn" style="background: #6c757d;">Clear</a>
                @endif
            </form>
            <form method="POST" action="{{ route('students.bulkDelete') }}" id="bulkDeleteForm">
                @csrf
                <div class="bulk-actions">
                    <button type="submit" class="btn btn-bulk-delete" id="bulkDeleteBtn" disabled>Delete Selected (<span id="selectedCount">0</span>)</button>
                </div>
            </form>
        </div>

        @if(session('success'))
            <div class="alert" id="success-message">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert-error" id="error-message">{{ session('error') }}</div>
        @endif

        <script>
            setTimeout(function() {
                var successMsg = document.getElementById('success-message');
                var errorMsg = document.getElementById('error-message');
                if(successMsg) successMsg.style.display = 'none';
                if(errorMsg) errorMsg.style.display = 'none';
            }, 2000);
        </script>

        <table>
            <thead>
                <tr>
                    <th style="width: 40px;">
                        <input type="checkbox" id="selectAll" class="checkbox">
                    </th>
                    <th>
                        @php
                            $currentSort = request('sort_by');
                            $currentOrder = request('sort_order');
                            $nextOrder = ($currentSort === 'student_id' && $currentOrder === 'asc') ? 'desc' : 'asc';
                        @endphp
                        <a href="{{ route('students.index', array_merge(request()->query(), ['sort_by' => 'student_id', 'sort_order' => $nextOrder])) }}">
                            Student ID
                            @if($currentSort === 'student_id')
                                <span class="sort-icon">{{ $currentOrder === 'asc' ? '▲' : '▼' }}</span>
                            @endif
                        </a>
                    </th>
                    <th>
                        @php
                            $nextOrder = ($currentSort === 'name' && $currentOrder === 'asc') ? 'desc' : 'asc';
                        @endphp
                        <a href="{{ route('students.index', array_merge(request()->query(), ['sort_by' => 'name', 'sort_order' => $nextOrder])) }}">
                            Name
                            @if($currentSort === 'name')
                                <span class="sort-icon">{{ $currentOrder === 'asc' ? '▲' : '▼' }}</span>
                            @endif
                        </a>
                    </th>
                    <th>
                        @php
                            $nextOrder = ($currentSort === 'phone' && $currentOrder === 'asc') ? 'desc' : 'asc';
                        @endphp
                        <a href="{{ route('students.index', array_merge(request()->query(), ['sort_by' => 'phone', 'sort_order' => $nextOrder])) }}">
                            Phone
                            @if($currentSort === 'phone')
                                <span class="sort-icon">{{ $currentOrder === 'asc' ? '▲' : '▼' }}</span>
                            @endif
                        </a>
                    </th>
                    <th>
                        @php
                            $nextOrder = ($currentSort === 'age' && $currentOrder === 'asc') ? 'desc' : 'asc';
                        @endphp
                        <a href="{{ route('students.index', array_merge(request()->query(), ['sort_by' => 'age', 'sort_order' => $nextOrder])) }}">
                            Age
                            @if($currentSort === 'age')
                                <span class="sort-icon">{{ $currentOrder === 'asc' ? '▲' : '▼' }}</span>
                            @endif
                        </a>
                    </th>
                    <th>
                        @php
                            $nextOrder = ($currentSort === 'email' && $currentOrder === 'asc') ? 'desc' : 'asc';
                        @endphp
                        <a href="{{ route('students.index', array_merge(request()->query(), ['sort_by' => 'email', 'sort_order' => $nextOrder])) }}">
                            Email
                            @if($currentSort === 'email')
                                <span class="sort-icon">{{ $currentOrder === 'asc' ? '▲' : '▼' }}</span>
                            @endif
                        </a>
                    </th>
                    <th>
                        @php
                            $nextOrder = ($currentSort === 'district' && $currentOrder === 'asc') ? 'desc' : 'asc';
                        @endphp
                        <a href="{{ route('students.index', array_merge(request()->query(), ['sort_by' => 'district', 'sort_order' => $nextOrder])) }}">
                            District
                            @if($currentSort === 'district')
                                <span class="sort-icon">{{ $currentOrder === 'asc' ? '▲' : '▼' }}</span>
                            @endif
                        </a>
                    </th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                    <tr>
                        <td>
                            <input type="checkbox" class="student-checkbox checkbox" value="{{ $student->id }}">
                        </td>
                        <td>{{ $student->student_id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>{{ $student->age }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->district }}</td>
                        <td style="white-space: nowrap;">
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-edit" style="margin-right: 5px;">Edit</a>
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrapper">
            <div class="pagination-info">
                Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of {{ $students->total() }} students
            </div>
            <div class="pagination-links">
                @if($students->onFirstPage())
                    <span class="disabled">Previous</span>
                @else
                    <a href="{{ $students->previousPageUrl() }}">Previous</a>
                @endif

                @foreach($students->getUrlRange(1, $students->lastPage()) as $page => $url)
                    @if($page == $students->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if($students->hasMorePages())
                    <a href="{{ $students->nextPageUrl() }}">Next</a>
                @else
                    <span class="disabled">Next</span>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.getElementById('selectAll').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.student-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateSelectedCount();
        });

        document.querySelectorAll('.student-checkbox').forEach(cb => {
            cb.addEventListener('change', updateSelectedCount);
        });

        function updateSelectedCount() {
            const checked = document.querySelectorAll('.student-checkbox:checked');
            document.getElementById('selectedCount').textContent = checked.length;
            document.getElementById('bulkDeleteBtn').disabled = checked.length === 0;
        }

        document.getElementById('bulkDeleteForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const checked = document.querySelectorAll('.student-checkbox:checked');
            if (checked.length === 0) return;
            if (!confirm('Are you sure you want to delete ' + checked.length + ' student(s)?')) return;

            checked.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = cb.value;
                this.appendChild(input);
            });

            this.submit();
        });
    </script>
</body>
</html>
