
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Task - Task Management Dashboard</title>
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

        .btn-secondary {
            background-color: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #4b5563;
        }

        /* Main Content */
        .main-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 1.875rem;
            font-weight: bold;
            color: #111827;
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: #6b7280;
        }

        /* Form Container */
        .form-container {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            padding: 2rem;
            max-width: 800px;
        }

        /* Error Messages */
        .error-container {
            background-color: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .error-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .error-item {
            color: #dc2626;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .error-item:last-child {
            margin-bottom: 0;
        }

        /* Form Styles */
        .form-grid {
            display: grid;
            gap: 1.5rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        @media (min-width: 768px) {
            .form-row.two-columns {
                grid-template-columns: 1fr 1fr;
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .form-label.required::after {
            content: " *";
            color: #dc2626;
        }

        .form-input,
        .form-textarea,
        .form-select {
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            background-color: white;
        }

        .form-input:focus,
        .form-textarea:focus,
        .form-select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-select {
            cursor: pointer;
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }

        @media (max-width: 640px) {
            .form-actions {
                flex-direction: column;
            }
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

            .page-title {
                font-size: 1.5rem;
            }

            .form-container {
                padding: 1.5rem;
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
           
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <h2 class="page-title">Create New Task</h2>
            <p class="page-subtitle">Add a new task to your task management system.</p>
        </div>

        <!-- Form Container -->
        <div class="form-container">
            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="error-container">
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                            <li class="error-item">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Create Task Form --}}
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf
                
                <div class="form-grid">
                    <!-- Title Field -->
                    <div class="form-group">
                        <label for="title" class="form-label required">Task Title</label>
                        <input type="text" id="title" name="title" class="form-input" value="{{ old('title') }}" required placeholder="Enter task title">
                    </div>

                    <!-- Description Field -->
                    <div class="form-group">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" class="form-textarea" placeholder="Enter task description">{{ old('description') }}</textarea>
                    </div>

                    <!-- Status and Priority Row -->
                    <div class="form-row two-columns">
                        <div class="form-group">
                            <label for="status" class="form-label required">Status</label>
                            <select id="status" name="status" class="form-select" required>
                                <option value="">Select Status</option>
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>

                        {{-- <div class="form-group">
                            <label for="priority" class="form-label">Priority</label>
                            <select id="priority" name="priority" class="form-select">
                                <option value="">Select Priority</option>
                                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                            </select>
                        </div> --}}
                    </div>

                    <!-- Due Date and Category Row -->
                    <div class="form-row two-columns">
                        <div class="form-group">
                            <label for="due_date" class="form-label">Created At</label>
                            <input type="date" id="due_date" name="due_date" class="form-input" value="{{ old('due_date') }}">
                        </div>

                        {{-- <div class="form-group">
                            <label for="category" class="form-label">Category</label>
                            <select id="category" name="category" class="form-select">
                                <option value="">Select Category</option>
                                <option value="work" {{ old('category') == 'work' ? 'selected' : '' }}>Work</option>
                                <option value="personal" {{ old('category') == 'personal' ? 'selected' : '' }}>Personal</option>
                                <option value="project" {{ old('category') == 'project' ? 'selected' : '' }}>Project</option>
                                <option value="meeting" {{ old('category') == 'meeting' ? 'selected' : '' }}>Meeting</option>
                                <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div> --}}
                    </div>

                    <!-- Assigned To and Estimated Hours Row -->
                    {{-- <div class="form-row two-columns">
                        <div class="form-group">
                            <label for="assigned_to" class="form-label">Assigned To</label>
                            <input type="text" id="assigned_to" name="assigned_to" class="form-input" value="{{ old('assigned_to') }}" placeholder="Enter assignee name">
                        </div>

                        <div class="form-group">
                            <label for="estimated_hours" class="form-label">Estimated Hours</label>
                            <input type="number" id="estimated_hours" name="estimated_hours" class="form-input" value="{{ old('estimated_hours') }}" min="0" step="0.5" placeholder="0.0">
                        </div>
                    </div> --}}

                    <!-- Tags Field -->
                    {{-- <div class="form-group">
                        <label for="tags" class="form-label">Tags</label>
                        <input type="text" id="tags" name="tags" class="form-input" value="{{ old('tags') }}" placeholder="Enter tags separated by commas (e.g., urgent, client, review)">
                    </div> --}}
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Task</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>

