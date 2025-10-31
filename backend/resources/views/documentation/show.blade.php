<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - Stockly Documentation</title>
    <style>
        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --bg-sidebar: #1e293b;
            --bg-sidebar-header: #0f172a;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-sidebar: #cbd5e1;
            --text-sidebar-secondary: #94a3b8;
            --border-color: #e2e8f0;
            --border-sidebar: #334155;
            --accent-color: #3b82f6;
            --accent-hover: #1e40af;
            --shadow: rgba(0, 0, 0, 0.1);
        }
        
        [data-theme="dark"] {
            --bg-primary: #0f172a;
            --bg-secondary: #1e293b;
            --bg-sidebar: #0f172a;
            --bg-sidebar-header: #020617;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-sidebar: #cbd5e1;
            --text-sidebar-secondary: #64748b;
            --border-color: #334155;
            --border-sidebar: #1e293b;
            --accent-color: #60a5fa;
            --accent-hover: #3b82f6;
            --shadow: rgba(0, 0, 0, 0.3);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: var(--text-primary);
            background: var(--bg-secondary);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        .top-navbar {
            background: var(--bg-primary);
            border-bottom: 1px solid var(--border-color);
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1001;
            backdrop-filter: blur(10px);
            box-shadow: 0 1px 3px var(--shadow);
        }
        
        .navbar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .navbar-brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
            text-decoration: none;
        }
        
        .navbar-nav {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .nav-link {
            color: var(--text-secondary);
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.2s ease;
            font-size: 0.9rem;
        }
        
        .nav-link:hover {
            background: var(--bg-secondary);
            color: var(--text-primary);
        }
        
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .theme-toggle {
            background: none;
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .theme-toggle:hover {
            background: var(--bg-secondary);
            color: var(--text-primary);
            border-color: var(--accent-color);
        }
        
        .main-container {
            display: flex;
            flex: 1;
        }
        
        .sidebar {
            width: 280px;
            background: var(--bg-sidebar);
            color: var(--text-sidebar);
            position: fixed;
            height: calc(100vh - 60px);
            top: 60px;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        
        .sidebar-header {
            padding: 20px;
            background: var(--bg-sidebar-header);
            border-bottom: 1px solid var(--border-sidebar);
        }
        
        .sidebar-header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: white;
        }
        
        .sidebar-header p {
            font-size: 0.875rem;
            color: var(--text-sidebar-secondary);
        }
        
        .sidebar-nav {
            padding: 20px 0;
        }
        
        .nav-section {
            margin-bottom: 30px;
        }
        
        .nav-section-title {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-sidebar-secondary);
            padding: 0 20px 10px;
            margin-bottom: 10px;
        }
        
        .nav-item {
            display: block;
            padding: 12px 20px;
            color: var(--text-sidebar);
            text-decoration: none;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
            font-size: 0.9rem;
        }
        
        .nav-item:hover {
            background: var(--border-sidebar);
            color: white;
            border-left-color: var(--accent-color);
        }
        
        .nav-item.active {
            background: var(--accent-hover);
            color: white;
            border-left-color: var(--accent-color);
            font-weight: 500;
        }
        
        .main-content {
            flex: 1;
            margin-left: 280px;
            background: var(--bg-primary);
            min-height: calc(100vh - 60px);
            transition: background-color 0.3s ease;
        }
        
        .content-header {
            background: var(--bg-primary);
            border-bottom: 1px solid var(--border-color);
            padding: 20px 30px;
            position: sticky;
            top: 60px;
            z-index: 100;
            backdrop-filter: blur(10px);
        }
        
        .content-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 5px;
        }
        
        .breadcrumb {
            font-size: 0.875rem;
            color: var(--text-secondary);
        }
        
        .breadcrumb a {
            color: var(--accent-color);
            text-decoration: none;
        }
        
        .breadcrumb a:hover {
            text-decoration: underline;
        }
        
        .content-body {
            padding: 30px;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .content h1 {
            color: var(--text-primary);
            font-size: 2rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--border-color);
        }
        
        .content h2 {
            color: var(--text-primary);
            font-size: 1.5rem;
            margin: 30px 0 15px;
            font-weight: 600;
        }
        
        .content h3 {
            color: var(--text-primary);
            font-size: 1.25rem;
            margin: 25px 0 12px;
            font-weight: 600;
        }
        
        .content p {
            margin: 15px 0;
            line-height: 1.7;
            color: var(--text-primary);
        }
        
        .content ul {
            margin: 15px 0;
            padding-left: 25px;
        }
        
        .content li {
            margin: 8px 0;
            line-height: 1.6;
            color: var(--text-primary);
        }
        
        .content strong {
            color: var(--text-primary);
            font-weight: 600;
        }
        
        .content em {
            color: var(--text-secondary);
            font-style: italic;
        }
        
        .mobile-toggle {
            display: none;
            position: fixed;
            top: 80px;
            left: 20px;
            z-index: 1001;
            background: var(--bg-sidebar);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
        }
        
        .footer {
            background: var(--bg-secondary);
            padding: 30px;
            text-align: center;
            color: var(--text-secondary);
            border-top: 1px solid var(--border-color);
            margin-top: 50px;
            transition: background-color 0.3s ease;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .mobile-toggle {
                display: block;
            }
            
            .navbar-nav {
                display: none;
            }
            
            .content-header {
                padding: 15px 20px;
            }
            
            .content-body {
                padding: 20px;
            }
        }
        
        /* Code blocks styling */
        .content pre {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 15px;
            overflow-x: auto;
            margin: 15px 0;
        }
        
        .content code {
            background: var(--bg-secondary);
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
            font-size: 0.875rem;
        }
        
        /* Highlight boxes */
        .highlight-box {
            background: var(--bg-secondary);
            border-left: 4px solid var(--accent-color);
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 0 6px 6px 0;
        }
        
        .highlight-box.warning {
            background: #fef3c7;
            border-left-color: #f59e0b;
        }
        
        .highlight-box.success {
            background: #ecfdf5;
            border-left-color: #10b981;
        }
        
        /* Theme transition */
        * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }
    </style>
</head>
<body>
    <nav class="top-navbar">
        <div class="navbar-left">
            <a href="{{ route('docs.show', ['version' => $version, 'page' => 'introduction']) }}" class="navbar-brand">
                📚 Stockly Documentation
            </a>
            <div class="navbar-nav">
                <a href="{{ route('docs.show', ['version' => $version, 'page' => 'introduction']) }}" class="nav-link">Home</a>
                <a href="{{ route('docs.show', ['version' => $version, 'page' => 'getting-started']) }}" class="nav-link">Getting Started</a>
                <a href="{{ route('docs.show', ['version' => $version, 'page' => 'products']) }}" class="nav-link">Products</a>
                <a href="{{ route('docs.show', ['version' => $version, 'page' => 'sales']) }}" class="nav-link">Sales</a>
            </div>
        </div>
        
        <div class="navbar-right">
            <button class="theme-toggle" onclick="toggleTheme()" id="themeToggle">
                <span id="themeIcon">🌙</span>
                <span id="themeText">Dark</span>
            </button>
        </div>
    </nav>
    
    <button class="mobile-toggle" onclick="toggleSidebar()">☰</button>
    
    <div class="main-container">
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h1>📚 Stockly Docs</h1>
                <p>Version {{ $version }}</p>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Getting Started</div>
                    <a href="{{ route('docs.show', ['version' => $version, 'page' => 'introduction']) }}" 
                       class="nav-item {{ $page === 'introduction' ? 'active' : '' }}">
                        🏠 Introduction
                    </a>
                    <a href="{{ route('docs.show', ['version' => $version, 'page' => 'getting-started']) }}" 
                       class="nav-item {{ $page === 'getting-started' ? 'active' : '' }}">
                        🚀 Getting Started
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Core Features</div>
                    <a href="{{ route('docs.show', ['version' => $version, 'page' => 'products']) }}" 
                       class="nav-item {{ $page === 'products' ? 'active' : '' }}">
                        📦 Product Management
                    </a>
                    <a href="{{ route('docs.show', ['version' => $version, 'page' => 'inventory']) }}" 
                       class="nav-item {{ $page === 'inventory' ? 'active' : '' }}">
                        📊 Inventory Management
                    </a>
                    <a href="{{ route('docs.show', ['version' => $version, 'page' => 'sales']) }}" 
                       class="nav-item {{ $page === 'sales' ? 'active' : '' }}">
                        💰 Sales Processing
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Analytics & Reports</div>
                    <a href="{{ route('docs.show', ['version' => $version, 'page' => 'analytics']) }}" 
                       class="nav-item {{ $page === 'analytics' ? 'active' : '' }}">
                        📈 Analytics & Reports
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Administration</div>
                    <a href="{{ route('docs.show', ['version' => $version, 'page' => 'user-management']) }}" 
                       class="nav-item {{ $page === 'user-management' ? 'active' : '' }}">
                        👥 User Management
                    </a>
                    <a href="{{ route('docs.show', ['version' => $version, 'page' => 'settings']) }}" 
                       class="nav-item {{ $page === 'settings' ? 'active' : '' }}">
                        ⚙️ Settings & Configuration
                    </a>
                </div>
            </nav>
        </div>
        
        <div class="main-content">
            <div class="content-header">
                <h1>{{ $title }}</h1>
                <div class="breadcrumb">
                    <a href="{{ route('docs.show', ['version' => $version, 'page' => 'introduction']) }}">Documentation</a> 
                    / {{ $title }}
                </div>
            </div>
            
            <div class="content-body">
                <div class="content">
                    {!! $content !!}
                </div>
            </div>
            
            <div class="footer">
                <p>&copy; {{ date('Y') }} Stockly. All rights reserved. | Need help? Contact your system administrator.</p>
            </div>
        </div>
    </div>
    
    <script>
        // Theme management
        function toggleTheme() {
            const body = document.body;
            const themeIcon = document.getElementById('themeIcon');
            const themeText = document.getElementById('themeText');
            
            if (body.getAttribute('data-theme') === 'dark') {
                body.removeAttribute('data-theme');
                themeIcon.textContent = '🌙';
                themeText.textContent = 'Dark';
                localStorage.setItem('theme', 'light');
            } else {
                body.setAttribute('data-theme', 'dark');
                themeIcon.textContent = '☀️';
                themeText.textContent = 'Light';
                localStorage.setItem('theme', 'dark');
            }
        }
        
        // Load saved theme
        function loadTheme() {
            const savedTheme = localStorage.getItem('theme');
            const body = document.body;
            const themeIcon = document.getElementById('themeIcon');
            const themeText = document.getElementById('themeText');
            
            if (savedTheme === 'dark') {
                body.setAttribute('data-theme', 'dark');
                themeIcon.textContent = '☀️';
                themeText.textContent = 'Light';
            } else {
                themeIcon.textContent = '🌙';
                themeText.textContent = 'Dark';
            }
        }
        
        // Sidebar management
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('open');
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const mobileToggle = document.querySelector('.mobile-toggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(event.target) && 
                !mobileToggle.contains(event.target)) {
                sidebar.classList.remove('open');
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth > 768) {
                sidebar.classList.remove('open');
            }
        });
        
        // Initialize theme on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadTheme();
        });
    </script>
</body>
</html>
