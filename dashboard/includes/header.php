<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LankaTech Admin Portal</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        :root {
            --brand-blue: #0d6efd;
            --brand-dark: #1e293b;
            --bg-light: #f4f7f9;
        }
        
        body {
            background-color: var(--bg-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            color: #334155;
        }

        /* Layout */
        #wrapper { display: flex; width: 100%; align-items: stretch; }
        #page-content-wrapper { min-width: 0; width: 100%; }

        /* Sidebar */
        #sidebar-wrapper {
            min-width: 260px;
            max-width: 260px;
            min-height: 100vh;
            background-color: var(--brand-dark);
            transition: margin 0.25s ease-out;
            z-index: 1000;
        }
        
        @media (max-width: 768px) {
            #sidebar-wrapper { margin-left: -260px; position: absolute; height: 100%; }
            #wrapper.toggled #sidebar-wrapper { margin-left: 0; }
        }

        .sidebar-heading {
            padding: 1.25rem 1rem;
            font-size: 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            background: rgba(0,0,0,0.25);
        }

        /* Sidebar Navigation */
        .sidebar-nav { padding: 0; list-style: none; }
        .sidebar-link {
            display: block;
            padding: 30px 20px;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.25s;
            border-left: 4px solid transparent;
            cursor: pointer;
            font-size: 1rem;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background-color: rgba(255,255,255,0.06);
            color: #ffffff;
            border-left: 4px solid var(--brand-blue);
        }
        .sidebar-link i.main-icon { width: 24px; text-align: center; }
        .sidebar-link .caret { float: right; margin-top: 5px; transition: transform 0.25s; }
        .sidebar-link[aria-expanded="true"] .caret { transform: rotate(90deg); }

        /* Submenu */
        .sidebar-submenu { background-color: #0f172a; list-style: none; padding-left: 0; }
        .sidebar-submenu .sidebar-link { padding-left: 48px; font-size: 0.88rem; }

        /* Topbar */
        .topbar {
            background: #ffffff;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
            height: 70px;
        }
        .search-bar { width: 300px; border-radius: 20px; background: #f1f5f9; border: none; padding-left: 15px;}
        .search-bar:focus { box-shadow: none; background: #e2e8f0; }

        /* Cards */
        .custom-card {
            background: #ffffff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.03);
            margin-bottom: 24px;
        }
        .card-header-custom {
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            padding: 1.25rem 1.5rem;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.03);
            transition: transform 0.25s ease;
        }
        .stat-card:hover { transform: translateY(-4px); }

        .icon-circle {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        /* Form Controls */
        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 14px;
            border: 1px solid #e2e8f0;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
            border-color: #0d6efd;
        }
    </style>
</head>
<body>
    <div id="wrapper">