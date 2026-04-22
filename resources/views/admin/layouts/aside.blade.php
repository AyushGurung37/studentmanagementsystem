  <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>SMS</h2>
                <span class="role-badge admin">Admin</span>
            </div>
            
            <div class="sidebar-content">
                <nav class="sidebar-nav">
                    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Home</a>
                    
                    <div class="nav-item-group {{ request()->routeIs('admin.students.*') ? 'open' : '' }}">
                        <a href="#" class="nav-item has-submenu {{ request()->routeIs('admin.students.*') ? 'active' : '' }}" onclick="toggleSubmenu(event)">
                            Students
                            <span class="arrow">›</span>
                        </a>
                        <div class="sub-nav">
                            <a href="{{ route('admin.students.all') }}" class="sub-nav-item {{ request()->routeIs('admin.students.all') ? 'active' : '' }}">All Students</a>
                            <!-- <a href="{{ route('admin.students.details') }}" class="sub-nav-item {{ request()->routeIs('admin.students.details') ? 'active' : '' }}">Student Details</a> -->
                            <a href="{{ route('admin.students.admission') }}" class="sub-nav-item {{ request()->routeIs('admin.students.admission') ? 'active' : '' }}">Admission Form</a>
                        </div>
                    </div>
                    
                    <div class="nav-item-group {{ request()->routeIs('admin.subjects*') ? 'open' : '' }}">
                        <a href="#" class="nav-item has-submenu {{ request()->routeIs('admin.subjects*') ? 'active' : '' }}" onclick="toggleSubmenu(event)">
                            Subject
                            <span class="arrow">›</span>
                        </a>
                        <div class="sub-nav">
                            <a href="{{ route('admin.subjects') }}" class="sub-nav-item {{ request()->routeIs('admin.subjects') && !request()->routeIs('admin.subjects.admission') ? 'active' : '' }}">All Subjects</a>
                            <a href="{{ route('admin.subjects.admission') }}" class="sub-nav-item {{ request()->routeIs('admin.subjects.admission') ? 'active' : '' }}">Add Subject</a>
                        </div>
                    </div>
                    
                    <div class="nav-item-group {{ request()->routeIs('admin.classes*') ? 'open' : '' }}">
                        <a href="#" class="nav-item has-submenu {{ request()->routeIs('admin.classes*') ? 'active' : '' }}" onclick="toggleSubmenu(event)">
                            Class
                            <span class="arrow">›</span>
                        </a>
                        <div class="sub-nav">
                            <a href="{{ route('admin.classes') }}" class="sub-nav-item {{ request()->routeIs('admin.classes') && !request()->routeIs('admin.classes.create') ? 'active' : '' }}">View Classes</a>
                            <a href="{{ route('admin.classes.create') }}" class="sub-nav-item {{ request()->routeIs('admin.classes.create') ? 'active' : '' }}">Add Class</a>
                        </div>
                    </div>
                    
                    <div class="nav-item-group {{ request()->routeIs('admin.attendance*') ? 'open' : '' }}">
                        <a href="#" class="nav-item has-submenu {{ request()->routeIs('admin.attendance*') ? 'active' : '' }}" onclick="toggleSubmenu(event)">
                            Attendance
                            <span class="arrow">›</span>
                        </a>
                        <div class="sub-nav">
                            <a href="{{ route('admin.attendance') }}" class="sub-nav-item {{ request()->routeIs('admin.attendance') && !request()->routeIs('admin.attendance.daily') && !request()->routeIs('admin.attendance.analytics') ? 'active' : '' }}">View Attendance</a>
                            <a href="{{ route('admin.attendance.daily') }}" class="sub-nav-item {{ request()->routeIs('admin.attendance.daily') ? 'active' : '' }}">Mark Daily</a>
                            <a href="{{ route('admin.attendance.analytics') }}" class="sub-nav-item {{ request()->routeIs('admin.attendance.analytics') ? 'active' : '' }}">Analytics</a>
                        </div>
                    </div>
                    
                    <a href="{{ route('admin.class-subjects') }}" class="nav-item {{ request()->routeIs('admin.class-subjects*') ? 'active' : '' }}">Class Subjects</a>
                    
                    <div class="nav-item-group {{ request()->routeIs('admin.exams*') ? 'open' : '' }}">
                        <a href="#" class="nav-item has-submenu {{ request()->routeIs('admin.exams*') ? 'active' : '' }}" onclick="toggleSubmenu(event)">
                            Exams
                            <span class="arrow">›</span>
                        </a>
                        <div class="sub-nav">
                            <a href="{{ route('admin.exams.index') }}" class="sub-nav-item {{ request()->routeIs('admin.exams.index') ? 'active' : '' }}">All Exams</a>
                            <a href="{{ route('admin.exams.create') }}" class="sub-nav-item {{ request()->routeIs('admin.exams.create') ? 'active' : '' }}">Add Exam</a>
                        </div>
                    </div>
                    
                    <div class="nav-item-group {{ request()->routeIs('admin.grades*') ? 'open' : '' }}">
                        <a href="#" class="nav-item has-submenu {{ request()->routeIs('admin.grades*') ? 'active' : '' }}" onclick="toggleSubmenu(event)">
                            Grades
                            <span class="arrow">›</span>
                        </a>
                        <div class="sub-nav">
                            <a href="{{ route('admin.grades.index') }}" class="sub-nav-item {{ request()->routeIs('admin.grades.index') ? 'active' : '' }}">All Grades</a>
                            <a href="{{ route('admin.grades.create') }}" class="sub-nav-item {{ request()->routeIs('admin.grades.create') ? 'active' : '' }}">Add Grade</a>
                        </div>
                    </div>
                    
                    <a href="{{ route('admin.messages.index') }}" class="nav-item {{ request()->routeIs('admin.messages*') ? 'active' : '' }}">Messages</a>
                    
                    <div class="nav-item-group {{ request()->routeIs('admin.routine*') ? 'open' : '' }}">
                        <a href="#" class="nav-item has-submenu {{ request()->routeIs('admin.routine*') ? 'active' : '' }}" onclick="toggleSubmenu(event)">
                            Routine
                            <span class="arrow">›</span>
                        </a>
                        <div class="sub-nav">
                            <a href="{{ route('admin.routine.index') }}" class="sub-nav-item {{ request()->routeIs('admin.routine.index') ? 'active' : '' }}">View Routines</a>
                            <a href="{{ route('admin.routine.create') }}" class="sub-nav-item {{ request()->routeIs('admin.routine.create') ? 'active' : '' }}">Add Routine</a>
                        </div>
                    </div>
                    
                    <div class="nav-item-group {{ request()->routeIs('admin.reports*') ? 'open' : '' }}">
                        <a href="#" class="nav-item has-submenu {{ request()->routeIs('admin.reports*') ? 'active' : '' }}" onclick="toggleSubmenu(event)">
                            Reports
                            <span class="arrow">›</span>
                        </a>
                        <div class="sub-nav">
                            <a href="{{ route('admin.reports.view') }}" class="sub-nav-item {{ request()->routeIs('admin.reports.view') ? 'active' : '' }}">View Reports</a>
                            <a href="{{ route('admin.reports.generate') }}" class="sub-nav-item {{ request()->routeIs('admin.reports.generate') ? 'active' : '' }}">Generate Report</a>
                        </div>
                    </div>
                    
                    <div class="nav-item-group {{ request()->routeIs('admin.payments*') ? 'open' : '' }}">
                        <a href="#" class="nav-item has-submenu {{ request()->routeIs('admin.payments*') ? 'active' : '' }}" onclick="toggleSubmenu(event)">
                            Payments
                            <span class="arrow">›</span>
                        </a>
                        <div class="sub-nav">
                            <a href="{{ route('admin.payments.assign') }}" class="sub-nav-item {{ request()->routeIs('admin.payments.assign') ? 'active' : '' }}">Assign Payment</a>
                            <a href="{{ route('admin.payments.list') }}" class="sub-nav-item {{ request()->routeIs('admin.payments.list') ? 'active' : '' }}">Payment List</a>
                        </div>
                    </div>
                    
                    <a href="{{ route('admin.fee-structure.index') }}" class="nav-item {{ request()->routeIs('admin.fee-structure*') ? 'active' : '' }}">Fee Structure</a>
                </nav>
            </div>
            
            <form method="POST" action="{{ route('logout') }}" class="sidebar-footer">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </aside>

        <script>
        function toggleSubmenu(event) {
            event.preventDefault();
            const navGroup = event.target.closest('.nav-item-group');
            navGroup.classList.toggle('open');
        }
        </script>

        <style>
        .sidebar {
            display: flex;
            flex-direction: column;
            height: 100vh;
            width: 280px;
            background: #1a1d2e;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
        }

        .sidebar-header {
            flex-shrink: 0;
            padding: 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: #1a1d2e;
        }

        .sidebar-content {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 0;
            background: #1a1d2e;
        }

        .sidebar-content::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-content::-webkit-scrollbar-track {
            background: #1a1d2e;
        }

        .sidebar-content::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }

        .sidebar-content::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .sidebar-footer {
            flex-shrink: 0;
            padding: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            background: #1a1d2e;
        }

        .nav-item {
            display: block;
            padding: 1rem 2rem;
            color: #b8bcc8;
            text-decoration: none;
            transition: all 0.3s;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }

        .nav-item:hover,
        .nav-item.active {
            background: rgba(102, 126, 234, 0.1);
            color: white;
            border-left: 3px solid #667eea;
        }

        .nav-item.has-submenu {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .arrow {
            transition: transform 0.2s ease;
        }

        .nav-item-group.open .arrow {
            transform: rotate(90deg);
        }

        .sub-nav {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: rgba(0, 0, 0, 0.2);
        }

        .nav-item-group.open .sub-nav {
            max-height: 200px;
        }

        .sub-nav-item {
            display: block;
            padding: 0.75rem 3rem;
            color: #9ca3af;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.875rem;
        }

        .sub-nav-item:hover,
        .sub-nav-item.active {
            background: rgba(102, 126, 234, 0.1);
            color: white;
            border-left: 3px solid #667eea;
        }

        .btn-logout {
            width: 100%;
            padding: 0.75rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .role-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .sidebar-header h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        </style>