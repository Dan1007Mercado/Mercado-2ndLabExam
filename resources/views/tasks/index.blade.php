<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --secondary: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --light: #f8fafc;
            --dark: #1e293b;
            --border: #e2e8f0;
        }
        
        body { 
            font-family: 'Segoe UI', system-ui, sans-serif; 
            max-width: 1200px; 
            margin: 0 auto; 
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: var(--dark);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        .header h4 {
            margin: 8px 0 0 0;
            font-weight: 400;
            opacity: 0.8;
        }
        
        .content {
            padding: 30px;
        }
        
        .alert {
            background: var(--success);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert::before {
            content: "✓";
            font-weight: bold;
        }
        
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }
        
        .btn-warning {
            background: var(--warning);
            color: white;
            padding: 8px 16px;
            font-size: 14px;
        }
        
        .btn-danger {
            background: var(--danger);
            color: white;
            padding: 8px 16px;
            font-size: 14px;
            border: none;
        }
        
        .search-box {
            display: flex;
            align-items: center;
            background: var(--light);
            border-radius: 8px;
            padding: 10px 15px;
            min-width: 300px;
        }
        
        .search-box input {
            border: none;
            background: transparent;
            padding: 5px 10px;
            width: 100%;
            font-size: 14px;
            outline: none;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        th {
            background: var(--light);
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: var(--dark);
            border-bottom: 2px solid var(--border);
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
        }
        
        tr:hover {
            background: #f8fafc;
        }
        
        .actions {
            display: flex;
            gap: 8px;
        }
        
        form {
            margin: 0;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--secondary);
        }
        
        .empty-state h3 {
            margin: 20px 0 10px;
            color: var(--dark);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Task Manager</h1>
            <h4>Hikari no Nanashi</h4>
        </div>
        
        <div class="content">
            @if(session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            <div class="toolbar">
                <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                    <span>+</span> Add New Task
                </a>
                
                <div class="search-box">
                    <span>🔍</span>
                    <input type="text" placeholder="Search tasks...">
                </div>
            </div>

            @if(count($tasks) > 0)
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $task)
                        <tr>
                            <td><strong>#{{ $task->id }}</strong></td>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->description ?: 'No description' }}</td>
                            <td class="actions">
                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning">
                                    Edit
                                </a>
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <h3>No tasks found</h3>
                    <p>Get started by creating your first task</p>
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary" style="margin-top: 20px;">
                        Create Your First Task
                    </a>
                </div>
            @endif
        </div>
    </div>
</body>
</html>