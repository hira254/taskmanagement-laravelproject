
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management Dashboard</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 64px;
        }

        .nav-title {
            font-size: 1.25rem;
            font-weight: bold;
            color: #111827;
        }

        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background-color: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background-color: #1e40af;
        }

        .btn-danger {
            background-color: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background-color: #dc2626;
        }

        /* Main Content */
        .main-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        /* Welcome Section */
        .welcome-section {
            margin-bottom: 2rem;
        }

        .welcome-title {
            font-size: 1.875rem;
            font-weight: bold;
            color: #111827;
            margin-bottom: 0.5rem;
        }

        .welcome-subtitle {
            color: #6b7280;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        @media (min-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .stat-card {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            padding: 1.5rem;
        }

        .stat-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-text {
            display: flex;
            flex-direction: column;
        }

        .stat-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: #6b7280;
            margin-bottom: 0.25rem;
        }

        .stat-number {
            font-size: 1.875rem;
            font-weight: bold;
        }

        .stat-number.total { color: #111827; }
        .stat-number.completed { color: #059669; }
        .stat-number.progress { color: #d97706; }
        .stat-number.pending { color: #dc2626; }

        .stat-icon {
            padding: 0.75rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon.blue { background-color: #dbeafe; }
        .stat-icon.green { background-color: #d1fae5; }
        .stat-icon.yellow { background-color: #fef3c7; }
        .stat-icon.red { background-color: #fee2e2; }

        .stat-icon svg {
            width: 1.5rem;
            height: 1.5rem;
        }

        .stat-icon.blue svg { color: #2563eb; }
        .stat-icon.green svg { color: #059669; }
        .stat-icon.yellow svg { color: #d97706; }
        .stat-icon.red svg { color: #dc2626; }

        /* Table Styles */
        .table-container {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            overflow: hidden;
        }

        .table-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .table-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #111827;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #f9fafb;
        }

        th {
            padding: 0.75rem 1.5rem;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 500;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #e5e7eb;
        }

        tbody tr {
            border-bottom: 1px solid #e5e7eb;
            transition: background-color 0.2s;
        }

        tbody tr:hover {
            background-color: #f9fafb;
        }

        td {
            padding: 1rem 1.5rem;
            font-size: 0.875rem;
        }

        .task-title {
            font-weight: 500;
            color: #111827;
        }

        .status-badge {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 9999px;
            text-transform: capitalize;
        }

        .status-completed {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-progress {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-pending {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .task-date {
            color: #6b7280;
        }

        .action-buttons {
            display: flex;
            gap: 0.75rem;
        }

        .action-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s;
        }

        .action-btn.edit {
            color: #3b82f6;
        }

        .action-btn.edit:hover {
            color: #1e40af;
        }

        .action-btn.delete {
            color: #dc2626;
        }

        .action-btn.delete:hover {
            color: #991b1b;
        }

        /* Responsive Design */
        @media (max-width: 640px) {
            .nav-container {
                padding: 0 0.5rem;
            }

            .main-container {
                padding: 1rem 0.5rem;
            }

            .nav-buttons {
                gap: 0.5rem;
            }

            .btn {
                padding: 0.375rem 0.75rem;
                font-size: 0.875rem;
            }

            .welcome-title {
                font-size: 1.5rem;
            }

            .stat-card {
                padding: 1rem;
            }

            .table-header {
                padding: 1rem;
            }

            th, td {
                padding: 0.5rem 0.75rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <div>
                <h1 class="nav-title">TaskManager</h1>
            </div>
            <div class="nav-buttons">
                <a href="{{ route('tasks.index') }}" class="btn btn-primary">Tasks</a>

               <form action="{{ route('logout') }}" method="POST" style="display:inline;">
    @csrf
    <button type="submit" class="btn btn-danger">Logout</button>
</form>

            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h2 class="welcome-title">Welcome, {{ $user->name }}</h2>
            <p class="welcome-subtitle">Here's an overview of your tasks and productivity.</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <!-- Total Tasks -->
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-text">
                        <p class="stat-label">Total Tasks</p>
                        <p class="stat-number total">{{ $totalTasks }}</p>
                    </div>
                    <div class="stat-icon blue">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Completed -->
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-text">
                        <p class="stat-label">Completed</p>
                        <p class="stat-number completed">{{ $completedTasks }}</p>
                    </div>
                    <div class="stat-icon green">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- In Progress -->
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-text">
                        <p class="stat-label">In Progress</p>
                        <p class="stat-number progress">{{ $inProgressTasks }}</p>
                    </div>
                    <div class="stat-icon yellow">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Pending -->
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-text">
                        <p class="stat-label">Pending</p>
                        <p class="stat-number pending">{{ $pendingTasks }}</p>
                    </div>
                    <div class="stat-icon red">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tasks Table -->
        <div class="table-container">
            <div class="table-header">
                <h3 class="table-title">Recent Tasks</h3>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Task Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestTasks as $task)
                        <tr>
                            <td class="task-title">{{ $task->title }}</td>
                            <td>{{ $task->description }}</td>
                            <td>
                                <span class="status-badge status-{{ $task->status }}">{{ ucfirst($task->status) }}</span>
                            </td>
                            <td class="task-date">{{ $task->created_at->format('d-m-Y H:i') }}</td>
                           
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>