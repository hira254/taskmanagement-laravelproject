
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management - Tasks</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f9fafb;
            min-height: 100vh;
            line-height: 1.6;
        }

        /* Navigation Styles */
        .navbar {
            background-color: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid #e5e7eb;
        }

        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 64px;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .nav-title {
            font-size: 1.25rem;
            font-weight: bold;
            color: #111827;
        }

        .nav-links {
            display: flex;
            gap: 1rem;
        }

        .nav-link {
            color: #6b7280;
            text-decoration: none;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-link:hover {
            color: #3b82f6;
        }

        .nav-link.active {
            background-color: #3b82f6;
            color: white;
        }

        .logout-btn {
            background-color: #ef4444;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .logout-btn:hover {
            background-color: #dc2626;
        }

        /* Main Content */
        .main-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        /* Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 1.875rem;
            font-weight: bold;
            color: #111827;
            margin-bottom: 0.25rem;
        }

        .page-subtitle {
            color: #6b7280;
        }

        .add-task-btn {
            background-color: #3b82f6;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: background-color 0.2s;
        }

        .add-task-btn:hover {
            background-color: #1e40af;
        }

        .add-icon {
            width: 20px;
            height: 20px;
        }

        /* Filters */
        .filters-container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .filters-content {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .filter-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: #374151;
        }

        .filter-select, .search-input {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 0.25rem 0.75rem;
            font-size: 0.875rem;
        }

        .search-group {
            flex: 1;
            max-width: 384px;
        }

        .search-input {
            width: 100%;
        }

        /* Table Styles */
        .table-container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            overflow: hidden;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .tasks-table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-header {
            background-color: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }

        .table-header th {
            padding: 0.75rem 1.5rem;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 500;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .table-body tr {
            border-bottom: 1px solid #e5e7eb;
            transition: background-color 0.2s;
        }

        .table-body tr:hover {
            background-color: #f9fafb;
        }

        .table-body td {
            padding: 1rem 1.5rem;
        }

        .task-title {
            font-size: 0.875rem;
            font-weight: 500;
            color: #111827;
            margin-bottom: 0.25rem;
        }

        .task-description {
            font-size: 0.875rem;
            color: #6b7280;
        }

        /* Badge Styles */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.125rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-high {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .badge-medium {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-low {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-completed {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-in-progress {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .badge-pending {
            background-color: #f3f4f6;
            color: #374151;
        }

        /* Action Buttons */
        .actions-container {
            display: flex;
            gap: 0.5rem;
        }

        .action-btn {
            color: #3b82f6;
            text-decoration: none;
            padding: 0.25rem;
            border-radius: 4px;
            transition: color 0.2s;
        }

        .action-btn:hover {
            color: #1e40af;
        }

        .action-btn.delete {
            color: #ef4444;
        }

        .action-btn.delete:hover {
            color: #dc2626;
        }

        .action-icon {
            width: 16px;
            height: 16px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-content {
                flex-direction: column;
                height: auto;
                padding: 1rem 0;
                gap: 1rem;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .filters-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .search-group {
                max-width: 100%;
            }

            .main-container {
                padding: 1rem;
            }
        }

        @media (max-width: 640px) {
            .nav-left {
                flex-direction: column;
                gap: 1rem;
            }

            .table-wrapper {
                font-size: 0.875rem;
            }

            .table-header th,
            .table-body td {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-content">
                <div class="nav-left">
                    <h1 class="nav-title">Task Manager</h1>
                    <div class="nav-links">
                        <a href="{{ url('dashboard') }}" class="nav-link">Dashboard</a>
                      
                    </div>
                </div>
               
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Header -->
        <div class="page-header">
            <div>
                <h2 class="page-title">Tasks</h2>
                <p class="page-subtitle">Manage your tasks efficiently</p>
            </div>
            <!-- <CHANGE> Replaced JavaScript button with Laravel route link -->
            <a href="{{ route('tasks.create') }}" class="add-task-btn">
                <svg class="add-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Add New Task</span>
            </a>
        </div>

        <!-- Filters -->
        <div class="filters-container">
            <form method="GET" action="/tasks" class="filters-content">
                <div class="filter-group">
                    <label class="filter-label">Status:</label>
                    <select name="status" class="filter-select" onchange="this.form.submit()">
                        <option value="">All</option>
                        <option value="pending">Pending</option>

                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Priority:</label>
                    <select name="priority" class="filter-select" onchange="this.form.submit()">
                        <option value="">All</option>
                        <option value="high">High</option>
                        <option value="medium">Medium</option>
                        <option value="low">Low</option>
                    </select>
                </div>
                <div class="search-group">
                    <input type="text" name="search" placeholder="Search tasks..." class="search-input" value="{{ request('search') }}">
                </div>
                <button type="submit" style="display: none;"></button>
            </form>
        </div>

        <!-- Tasks Table -->
        <div class="table-container">
            <div class="table-wrapper">
                <table class="tasks-table">
                    <thead class="table-header">
                        <tr>
                            <th>Task</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-body">
                        <!-- Sample tasks - replace with Laravel Blade loop -->
                        @foreach($tasks as $task)
                        <tr>
                            <td>
                                <div>
                                    <div class="task-title">{{ $task->title }}</div>
                                    
                                </div>
                            </td>
                            <td>
                                <div class="task-description">{{ $task->description }}</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ str_replace('-', '-', $task->status) }}">
                                    {{ ucwords(str_replace('-', ' ', $task->status)) }}
                                </span>
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($task->due_date)->format('M j, Y') }}
                            </td>
                            <td>
                                <div class="actions-container">
                                    <a href="{{ route('tasks.edit', $task->id) }}" class="action-btn">
                                        <svg class="action-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('tasks.destroy', $task->id) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this task?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn delete" style="border: none; background: none; cursor: pointer;">
                                            <svg class="action-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
