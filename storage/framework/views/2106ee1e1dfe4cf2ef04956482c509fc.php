<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'SIGRH'); ?> - Sistema de Recursos Humanos</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    
    <style>
        /* ==================== DARK THEME ==================== */
        [data-theme="dark"] {
            --bg-body: #0a0a0f;
            --bg-card: #13131a;
            --bg-card-hover: #1a1a24;
            --bg-input: #1a1a24;
            --bg-dropdown: #151520;
            
            --border-color: #252532;
            --border-light: #1e1e28;
            
            --accent: #3b82f6;
            --accent-hover: #60a5fa;
            --accent-glow: rgba(59, 130, 246, 0.12);
            --accent-soft: rgba(59, 130, 246, 0.06);
            
            --secondary-accent: #8b5cf6;
            --secondary-glow: rgba(139, 92, 246, 0.12);
            
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
            
            --text-primary: #f1f1f1;
            --text-secondary: #9ca3af;
            --text-muted: #6b7280;
            
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.3);
            --shadow-md: 0 8px 30px rgba(0, 0, 0, 0.4);
            --shadow-lg: 0 20px 50px rgba(0, 0, 0, 0.5);
        }

        /* ==================== LIGHT THEME ==================== */
        [data-theme="light"] {
            --bg-body: #f5f7fa;
            --bg-card: #ffffff;
            --bg-card-hover: #f8fafc;
            --bg-input: #f1f5f9;
            --bg-dropdown: #ffffff;
            
            --border-color: #e2e8f0;
            --border-light: #f1f5f9;
            
            --accent: #2563eb;
            --accent-hover: #3b82f6;
            --accent-glow: rgba(37, 99, 235, 0.12);
            --accent-soft: rgba(37, 99, 235, 0.06);
            
            --secondary-accent: #7c3aed;
            --secondary-glow: rgba(124, 58, 237, 0.12);
            
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
            --info: #0891b2;
            
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 4px 15px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        :root {
            --topbar-height: 64px;
            --sidebar-width: 280px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-body);
            color: var(--text-primary);
            font-size: 14px;
            line-height: 1.6;
            min-height: 100vh;
        }

        /* ==================== TOPBAR ==================== */
        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--topbar-height);
            background: var(--bg-card);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            gap: 12px;
            z-index: 1050;
            backdrop-filter: blur(20px);
            box-shadow: var(--shadow-sm);
        }

        .topbar-brand {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            gap: 10px;
        }

        .topbar-brand .logo {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, var(--accent), var(--secondary-accent));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #fff;
            box-shadow: 0 2px 8px var(--accent-glow);
        }

        .topbar-brand .brand-text h1 {
            font-size: 15px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--accent), var(--secondary-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
            letter-spacing: -0.3px;
        }

        .topbar-brand .brand-text span {
            font-size: 10px;
            color: var(--text-muted);
            font-weight: 500;
            letter-spacing: 0.2px;
            display: none;
        }

        /* ==================== MOBILE MENU TOGGLE ==================== */
        .mobile-toggle {
            display: none;
            width: 40px;
            height: 40px;
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            color: var(--text-primary);
            font-size: 20px;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .mobile-toggle:hover {
            background: var(--accent);
            color: var(--bg-body);
            border-color: var(--accent);
        }

        /* ==================== GLOBAL SEARCH ==================== */
        .global-search {
            position: relative;
            width: 200px;
            flex-shrink: 0;
        }

        .global-search .search-input {
            width: 100%;
            height: 36px;
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0 12px 0 36px;
            font-size: 12px;
            color: var(--text-primary);
            transition: all 0.2s;
        }

        .global-search .search-input::placeholder {
            color: var(--text-muted);
        }

        .global-search .search-input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        .global-search .search-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 14px;
            pointer-events: none;
        }

        .global-search .search-shortcut {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            padding: 2px 6px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 10px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .search-results {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            background: var(--bg-dropdown);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            max-height: 400px;
            overflow-y: auto;
            z-index: 1070;
            box-shadow: var(--shadow-lg);
            display: none;
        }

        .search-results.active {
            display: block;
        }

        .search-results-header {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .search-result-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
            color: var(--text-primary);
        }

        .search-result-item:hover {
            background: var(--accent-soft);
        }

        .search-result-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .search-result-icon.empleado { background: rgba(59, 130, 246, 0.1); color: var(--accent); }
        .search-result-icon.contrato { background: rgba(139, 92, 246, 0.1); color: var(--secondary-accent); }
        .search-result-icon.departamento { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .search-result-icon.nomina { background: rgba(245, 158, 11, 0.1); color: var(--warning); }

        .search-result-info h6 {
            font-size: 13px;
            font-weight: 500;
            margin: 0 0 2px 0;
            color: var(--text-primary);
        }

        .search-result-info small {
            font-size: 11px;
            color: var(--text-muted);
        }

        .search-no-results {
            padding: 30px 20px;
            text-align: center;
            color: var(--text-muted);
        }

        .search-no-results i {
            font-size: 32px;
            margin-bottom: 10px;
            opacity: 0.5;
            display: block;
        }

        .search-no-results p {
            margin: 0;
            font-size: 13px;
        }

        .search-category {
            padding: 4px 0;
        }

        .search-category .category-header {
            padding: 8px 16px 6px;
            font-size: 10px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .result-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), var(--secondary-accent));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .result-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--accent-soft);
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .result-info {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .result-title {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .result-subtitle {
            font-size: 11px;
            color: var(--text-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .search-result-item.action-item .result-icon {
            background: var(--success);
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        @media (max-width: 1400px) {
            .global-search { width: 160px; }
            .global-search .search-shortcut { display: none; }
        }

        @media (max-width: 1200px) {
            .global-search { width: 140px; }
        }

        @media (max-width: 1100px) {
            .global-search { display: none; }
        }

        /* ==================== MAIN NAV ==================== */
        .main-nav {
            display: flex;
            align-items: center;
            gap: 2px;
            flex-wrap: nowrap;
        }

        .nav-item {
            position: relative;
            flex-shrink: 0;
        }

        .nav-dropdown {
            position: relative;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 8px 10px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.2s;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        .nav-link:hover {
            background: var(--bg-input);
            color: var(--text-primary);
            border-color: var(--border-color);
        }

        .nav-link.active {
            background: var(--accent);
            color: var(--bg-body);
            font-weight: 600;
        }

        .nav-link i { font-size: 16px; }

        /* Dropdown Menu */
        .nav-dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            min-width: 240px;
            background: var(--bg-dropdown);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 8px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.2s ease;
            z-index: 1060;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        }

        .nav-dropdown:hover .nav-dropdown-menu,
        .nav-dropdown.active .nav-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        /* Ampliar área de hover */
        .nav-dropdown::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            height: 12px;
        }

        .nav-dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            border-radius: 10px;
            transition: all 0.15s;
        }

        .nav-dropdown-menu a:hover {
            background: var(--accent-soft);
            color: var(--accent);
        }

        .nav-dropdown-menu a i {
            font-size: 16px;
            width: 20px;
        }

        .dropdown-divider {
            height: 1px;
            background: var(--border-color);
            margin: 8px 0;
        }

        /* Dropdown ancho para "Más opciones" */
        .nav-dropdown-wide {
            min-width: 220px;
        }

        .dropdown-section-title {
            padding: 8px 14px 4px;
            font-size: 10px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ==================== USER MENU ==================== */
        .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .notification-dropdown {
            position: relative;
        }

        .notification-btn {
            width: 40px;
            height: 40px;
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            font-size: 18px;
        }

        .notification-btn:hover {
            background: var(--accent-soft);
            color: var(--accent);
            border-color: var(--accent);
        }

        .notification-badge {
            position: absolute;
            top: 6px;
            right: 6px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            background: var(--danger);
            border-radius: 9px;
            border: 2px solid var(--bg-card);
            font-size: 10px;
            font-weight: 600;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 340px;
            background: var(--bg-dropdown);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.2s ease;
            z-index: 1060;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }

        .notification-dropdown:hover .notification-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .notification-header {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .notification-header h6 {
            font-size: 14px;
            font-weight: 600;
            margin: 0;
            color: var(--text-primary);
        }

        .notification-header a {
            font-size: 12px;
            color: var(--accent);
            text-decoration: none;
        }

        .notification-list {
            max-height: 320px;
            overflow-y: auto;
        }

        .notification-item {
            display: flex;
            gap: 12px;
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-light);
            transition: all 0.15s;
            cursor: pointer;
        }

        .notification-item:hover {
            background: var(--accent-soft);
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .notification-icon.info { background: rgba(59, 130, 246, 0.1); color: var(--info); }
        .notification-icon.warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .notification-icon.success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .notification-icon.danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }

        .notification-content {
            flex: 1;
            min-width: 0;
        }

        .notification-content p {
            font-size: 13px;
            color: var(--text-primary);
            margin: 0 0 2px 0;
            line-height: 1.4;
        }

        .notification-content small {
            font-size: 11px;
            color: var(--text-muted);
        }

        .notification-footer {
            padding: 12px 16px;
            border-top: 1px solid var(--border-color);
            text-align: center;
        }

        .notification-footer a {
            font-size: 13px;
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
        }

        .notification-empty {
            padding: 30px 20px;
            text-align: center;
            color: var(--text-muted);
        }

        .notification-empty i {
            font-size: 32px;
            margin-bottom: 10px;
            opacity: 0.5;
        }

        .user-dropdown { position: relative; }

        .user-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 14px 6px 6px;
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.2s;
        }

        .user-btn:hover {
            border-color: var(--accent);
            background: var(--bg-card-hover);
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            background: var(--accent);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 13px;
            color: var(--bg-body);
            color: white;
        }

        .user-info .name {
            font-size: 13px;
            font-weight: 600;
        }

        .user-info .role {
            font-size: 11px;
            color: var(--text-muted);
        }

        .user-dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 200px;
            background: var(--bg-dropdown);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 8px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.2s ease;
            z-index: 1060;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        }

        .user-dropdown:hover .user-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .user-dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            border-radius: 10px;
            transition: all 0.15s;
        }

        .user-dropdown-menu a:hover {
            background: var(--accent-soft);
            color: var(--accent);
        }

        .user-dropdown-menu a.text-danger:hover {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        /* ==================== MOBILE SIDEBAR ==================== */
        .mobile-sidebar {
            position: fixed;
            top: 0;
            left: -100%;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--bg-card);
            border-right: 1px solid var(--border-color);
            z-index: 1100;
            transition: left 0.3s ease;
            padding: 24px;
            overflow-y: auto;
        }

        .mobile-sidebar.active { left: 0; }

        .mobile-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1090;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }

        .mobile-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .mobile-sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .mobile-sidebar-close {
            width: 36px;
            height: 36px;
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .mobile-nav-item {
            margin-bottom: 4px;
        }

        .mobile-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 10px;
            transition: all 0.2s;
        }

        .mobile-nav-link:hover, .mobile-nav-link.active {
            background: var(--accent-soft);
            color: var(--accent);
        }

        .mobile-nav-link i { font-size: 18px; width: 24px; }

        .mobile-submenu {
            padding-left: 20px;
            margin-top: 4px;
        }

        .mobile-submenu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 13px;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .mobile-submenu a:hover {
            color: var(--accent);
            background: var(--accent-soft);
        }

        /* ==================== MAIN CONTENT ==================== */
        .main-wrapper {
            margin-top: var(--topbar-height);
            min-height: calc(100vh - var(--topbar-height));
            padding: 28px;
        }

        /* ==================== CARDS ==================== */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        .card:hover {
            border-color: var(--border-light);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
        }

        .card-header {
            padding: 20px 24px;
            background: transparent;
            border-bottom: 1px solid var(--border-color);
        }

        .card-body { padding: 24px; }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }

        .card-footer {
            background: transparent;
            border-top: 1px solid var(--border-color);
            padding: 16px 24px;
        }

        /* ==================== KPI CARDS ==================== */
        .kpi-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--accent);
        }

        .kpi-card.success::before { background: var(--success); }
        .kpi-card.warning::before { background: var(--warning); }
        .kpi-card.danger::before { background: var(--danger); }
        .kpi-card.info::before { background: var(--info); }

        .kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0, 212, 170, 0.15);
            border-color: var(--accent);
        }

        .kpi-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 16px;
        }

        .kpi-icon.primary { background: var(--accent-soft); color: var(--accent); }
        .kpi-icon.success { background: rgba(34, 197, 94, 0.1); color: var(--success); }
        .kpi-icon.warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .kpi-icon.danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .kpi-icon.info { background: rgba(59, 130, 246, 0.1); color: var(--info); }

        .kpi-value {
            font-size: 36px;
            font-weight: 800;
            color: var(--text-primary);
            line-height: 1;
            margin-bottom: 8px;
        }

        .kpi-label {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .kpi-change {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            margin-top: 12px;
        }

        .kpi-change.positive { background: rgba(34, 197, 94, 0.15); color: var(--success); }
        .kpi-change.negative { background: rgba(239, 68, 68, 0.15); color: var(--danger); }

        /* ==================== TABLES ==================== */
        .table-container {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            overflow: hidden;
        }

        .table { 
            margin: 0; 
            color: var(--text-primary);
            background: var(--bg-card);
            --bs-table-bg: var(--bg-card);
            --bs-table-color: var(--text-primary);
            --bs-table-border-color: var(--border-color);
            --bs-table-striped-bg: var(--bg-card);
            --bs-table-hover-bg: var(--bg-card-hover);
            --bs-table-hover-color: var(--text-primary);
        }

        .table thead th {
            background: var(--bg-input);
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            padding: 16px 20px;
            border: none;
        }

        .table tbody td {
            padding: 16px 20px;
            vertical-align: middle;
            border-color: var(--border-color);
            font-size: 13px;
            background: var(--bg-card);
        }

        .table tbody tr {
            transition: all 0.2s;
            background: var(--bg-card);
        }

        .table tbody tr:hover {
            background: var(--bg-card-hover);
        }

        .table tbody tr:hover td {
            background: var(--bg-card-hover);
        }

        .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: transparent;
        }

        /* ==================== BUTTONS ==================== */
        .btn {
            font-weight: 500;
            font-size: 13px;
            padding: 10px 18px;
            border-radius: 10px;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid transparent;
        }

        .btn-primary {
            background: var(--accent);
            border-color: var(--accent);
            color: var(--bg-body);
            box-shadow: 0 4px 15px var(--accent-glow);
        }

        .btn-primary:hover {
            background: var(--accent-hover);
            border-color: var(--accent-hover);
            color: var(--bg-body);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--accent-glow);
        }

        .btn-success {
            background: var(--success);
            border-color: var(--success);
            color: white;
        }

        .btn-danger {
            background: var(--danger);
            border-color: var(--danger);
            color: white;
        }

        .btn-outline-secondary {
            background: transparent;
            border-color: var(--border-color);
            color: var(--text-secondary);
        }

        .btn-outline-secondary:hover {
            background: var(--bg-input);
            border-color: var(--text-muted);
            color: var(--text-primary);
        }

        .btn-outline-primary {
            background: transparent;
            border-color: var(--accent);
            color: var(--accent);
        }

        .btn-outline-primary:hover {
            background: var(--accent);
            color: var(--bg-body);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        .btn-icon.btn-sm {
            width: 32px;
            height: 32px;
        }

        /* ==================== BADGES ==================== */
        .badge {
            font-weight: 600;
            font-size: 11px;
            padding: 6px 12px;
            border-radius: 6px;
        }

        .bg-success { background: rgba(34, 197, 94, 0.15) !important; color: var(--success) !important; }
        .bg-danger { background: rgba(239, 68, 68, 0.15) !important; color: var(--danger) !important; }
        .bg-warning { background: rgba(245, 158, 11, 0.15) !important; color: var(--warning) !important; }
        .bg-info { background: rgba(59, 130, 246, 0.15) !important; color: var(--info) !important; }
        .bg-secondary { background: var(--bg-input) !important; color: var(--text-secondary) !important; }
        .bg-light { background: var(--bg-input) !important; color: var(--text-primary) !important; }
        .bg-primary { background: var(--accent-soft) !important; color: var(--accent) !important; }

        /* Override Bootstrap text utilities for theme compatibility */
        .text-dark { color: var(--text-primary) !important; }
        .text-muted { color: var(--text-muted) !important; }
        .text-secondary { color: var(--text-secondary) !important; }
        .text-body { color: var(--text-primary) !important; }

        /* Badge with bg-light needs theme-aware text */
        .badge.bg-light { 
            background: var(--bg-input) !important; 
            color: var(--text-primary) !important;
            border: 1px solid var(--border-color);
        }

        /* ==================== FORM CONTROLS ==================== */
        .form-control, .form-select {
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            color: var(--text-primary);
            transition: all 0.2s;
        }

        .form-control::placeholder { color: var(--text-muted); }

        .form-control:focus, .form-select:focus {
            background: var(--bg-input);
            border-color: var(--accent);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2371717a' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px 12px;
            padding-right: 40px;
        }

        .form-label {
            font-weight: 500;
            font-size: 13px;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .input-group-text {
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            color: var(--text-muted);
        }

        .form-check-input {
            background-color: var(--bg-input);
            border-color: var(--border-color);
        }

        .form-check-input:checked {
            background-color: var(--accent);
            border-color: var(--accent);
        }

        /* ==================== PAGE HEADER ==================== */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .page-header h1 {
            font-size: 28px;
            font-weight: 800;
            color: var(--text-primary);
            margin: 0;
        }

        .page-header .breadcrumb {
            margin: 0;
            padding: 0;
            background: none;
        }

        .page-header .breadcrumb-item {
            font-size: 13px;
            color: var(--text-muted);
        }

        .page-header .breadcrumb-item a {
            color: var(--text-secondary);
            text-decoration: none;
        }

        .page-header .breadcrumb-item a:hover { color: var(--accent); }

        .breadcrumb-item + .breadcrumb-item::before {
            color: var(--text-muted);
        }

        /* ==================== ALERTS ==================== */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 16px 20px;
            font-size: 14px;
            border-left: 4px solid;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            color: var(--success);
            border-left-color: var(--success);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border-left-color: var(--danger);
        }

        .alert-warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
            border-left-color: var(--warning);
        }

        .alert-info {
            background: rgba(59, 130, 246, 0.1);
            color: var(--info);
            border-left-color: var(--info);
        }

        .btn-close {
            filter: invert(1);
        }

        /* ==================== AVATARS ==================== */
        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--secondary-accent) 100%);
            color: white;
        }

        .avatar-sm { width: 32px; height: 32px; font-size: 12px; border-radius: 8px; }
        .avatar-lg { width: 56px; height: 56px; font-size: 20px; }
        .avatar-xl { width: 80px; height: 80px; font-size: 28px; border-radius: 16px; }

        /* ==================== EMPTY STATE ==================== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: var(--bg-card);
        }

        .empty-state i {
            font-size: 64px;
            color: var(--text-muted);
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 18px;
            color: var(--text-muted);
            margin-bottom: 8px;
            font-weight: 500;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 20px;
        }

        /* Ensure table cells with empty state have correct background */
        .table tbody td:has(.empty-state),
        .table tbody tr:has(.empty-state) td {
            background: var(--bg-card) !important;
        }

        /* ==================== CHARTS ==================== */
        .chart-container {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 24px;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-primary);
        }

        /* ==================== MODAL ==================== */
        .modal-content {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.6);
        }

        .modal-header {
            border-bottom: 1px solid var(--border-color);
            padding: 24px;
        }

        .modal-title { color: var(--text-primary); font-weight: 700; }

        .modal-body { padding: 24px; }

        .modal-footer {
            border-top: 1px solid var(--border-color);
            padding: 20px 24px;
        }

        .modal-backdrop { background: rgba(0, 0, 0, 0.8); }

        .btn-close {
            background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23a1a1aa'%3e%3cpath d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707a1 1 0 010-1.414z'/%3e%3c/svg%3e") center/1em auto no-repeat;
            filter: none;
            opacity: 0.7;
        }

        .btn-close:hover { opacity: 1; }

        /* ==================== PAGINATION ==================== */
        .pagination {
            gap: 6px;
        }

        .page-link {
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            border-radius: 8px !important;
            padding: 8px 14px;
            font-weight: 500;
        }

        .page-link:hover {
            background: var(--accent-soft);
            border-color: var(--accent);
            color: var(--accent);
        }

        .page-item.active .page-link {
            background: var(--accent);
            border-color: var(--accent);
            color: var(--bg-body);
        }

        .page-item.disabled .page-link {
            background: var(--bg-input);
            border-color: var(--border-color);
            color: var(--text-muted);
        }

        /* ==================== NAV TABS ==================== */
        .nav-tabs {
            border: none;
            gap: 6px;
        }

        .nav-tabs .nav-link {
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            padding: 12px 20px;
            font-weight: 500;
            border-radius: 10px;
            background: var(--bg-input);
        }

        .nav-tabs .nav-link:hover {
            color: var(--text-primary);
            background: var(--bg-card-hover);
            border-color: var(--text-muted);
        }

        .nav-tabs .nav-link.active {
            background: var(--accent);
            color: var(--bg-body);
            border-color: var(--accent);
            font-weight: 600;
        }

        /* ==================== QUICK ACTIONS ==================== */
        .quick-action {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px;
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            text-decoration: none;
            color: var(--text-primary);
            transition: all 0.2s;
        }

        .quick-action:hover {
            background: var(--accent);
            color: var(--bg-body);
            border-color: var(--accent);
            transform: translateX(4px);
            box-shadow: 0 4px 20px var(--accent-glow);
        }

        .quick-action:hover .action-icon {
            background: rgba(255, 255, 255, 0.2);
            color: var(--bg-body);
        }

        .action-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--accent-soft);
            color: var(--accent);
            font-size: 18px;
            transition: all 0.2s;
        }

        /* ==================== ACTIVITY ==================== */
        .activity-item {
            display: flex;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .activity-item:last-child { border-bottom: none; }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .activity-content { flex: 1; }

        .activity-title {
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 2px;
        }

        .activity-time {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* ==================== DROPDOWN ==================== */
        .dropdown-menu {
            background: var(--bg-dropdown);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 8px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        }

        .dropdown-item {
            color: var(--text-secondary);
            border-radius: 8px;
            padding: 10px 14px;
        }

        .dropdown-item:hover {
            background: var(--accent-soft);
            color: var(--accent);
        }

        .dropdown-divider { border-color: var(--border-color); }

        /* ==================== TEXT COLORS ==================== */
        .text-muted { color: var(--text-muted) !important; }
        .text-secondary { color: var(--text-secondary) !important; }
        .text-primary-custom { color: var(--accent) !important; }
        .text-success { color: var(--success) !important; }
        .text-danger { color: var(--danger) !important; }
        .text-warning { color: var(--warning) !important; }
        .text-info { color: var(--info) !important; }
        .text-dark { color: var(--text-primary) !important; }

        /* ==================== SCROLLBAR ==================== */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track { background: var(--bg-body); }

        ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1200px) {
            .main-nav { display: none; }
            .mobile-toggle { display: flex; }
        }

        @media (max-width: 1400px) {
            .topbar-brand .brand-text { display: none; }
            .nav-link { padding: 8px 8px; font-size: 11px; }
            .nav-link .nav-text { display: none; }
            .nav-link .bi-chevron-down { display: none; }
            .nav-link i:first-child { font-size: 16px; }
        }

        @media (max-width: 1200px) {
            .main-nav { display: none; }
            .mobile-toggle { display: flex; }
        }

        @media (max-width: 768px) {
            .main-wrapper { padding: 16px; }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-header h1 { font-size: 22px; }

            .user-info { display: none; }

            .topbar { padding: 0 16px; }

            .topbar-brand .brand-text { display: none; }

            .kpi-value { font-size: 28px; }

            .table-responsive { font-size: 12px; }

            .btn { padding: 8px 14px; font-size: 12px; }
        }

        @media (max-width: 576px) {
            .notification-btn { display: none; }
            
            .page-header .btn span { display: none; }
        }

        /* Glow effects */
        .glow-accent { box-shadow: 0 0 20px var(--accent-glow); }
        .glow-success { box-shadow: 0 0 20px rgba(34, 197, 94, 0.3); }
        .glow-danger { box-shadow: 0 0 20px rgba(239, 68, 68, 0.3); }

        /* ==================== THEME TOGGLE ==================== */
        .theme-toggle {
            width: 44px;
            height: 44px;
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 18px;
            position: relative;
            overflow: hidden;
        }

        .theme-toggle:hover {
            background: var(--accent-soft);
            color: var(--accent);
            border-color: var(--accent);
        }

        .theme-toggle i {
            transition: all 0.3s ease;
        }

        .theme-toggle .bi-sun-fill {
            display: none;
        }

        .theme-toggle .bi-moon-stars-fill {
            display: block;
        }

        [data-theme="light"] .theme-toggle .bi-sun-fill {
            display: block;
        }

        [data-theme="light"] .theme-toggle .bi-moon-stars-fill {
            display: none;
        }

        /* ==================== LIGHT THEME SPECIFIC OVERRIDES ==================== */
        [data-theme="light"] .card:hover {
            box-shadow: var(--shadow-md);
        }

        [data-theme="light"] .nav-dropdown-menu,
        [data-theme="light"] .user-dropdown-menu {
            box-shadow: var(--shadow-lg);
        }

        [data-theme="light"] .modal-content {
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.15);
        }

        [data-theme="light"] .modal-backdrop {
            background: rgba(0, 0, 0, 0.5);
        }

        [data-theme="light"] .btn-close {
            filter: none;
            opacity: 0.5;
        }

        [data-theme="light"] .btn-close:hover {
            opacity: 0.8;
        }

        [data-theme="light"] ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        [data-theme="light"] ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
        }

        [data-theme="light"] ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        [data-theme="light"] .topbar-brand .logo {
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        [data-theme="light"] .mobile-sidebar {
            box-shadow: var(--shadow-lg);
        }

        [data-theme="light"] .alert {
            border: 1px solid var(--border-color);
        }

        [data-theme="light"] .btn-primary {
            color: #ffffff;
        }

        [data-theme="light"] .btn-primary:hover {
            color: #ffffff;
        }

        [data-theme="light"] .nav-link.active {
            color: #ffffff;
        }

        [data-theme="light"] .table thead th {
            background: var(--bg-body);
        }

        [data-theme="light"] .stat-card,
        [data-theme="light"] .chart-card,
        [data-theme="light"] .section-card,
        [data-theme="light"] .kpi-card {
            box-shadow: var(--shadow-sm);
        }

        [data-theme="light"] .stat-card:hover,
        [data-theme="light"] .chart-card:hover,
        [data-theme="light"] .kpi-card:hover {
            box-shadow: var(--shadow-md);
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Mobile Sidebar -->
    <aside class="mobile-sidebar" id="mobileSidebar">
        <div class="mobile-sidebar-header">
            <div class="d-flex align-items-center gap-3">
                <div class="logo" style="width:36px;height:36px;background:linear-gradient(135deg,var(--accent),#00a388);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#0a0a0f;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <span class="fw-bold">SIGRH</span>
            </div>
            <button class="mobile-sidebar-close" id="closeSidebar">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav>
            <div class="mobile-nav-item">
                <a href="<?php echo e(route('dashboard')); ?>" class="mobile-nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
            </div>

            <div class="mobile-nav-item">
                <a href="#" class="mobile-nav-link" data-bs-toggle="collapse" data-bs-target="#mobileEmpleados">
                    <i class="bi bi-people-fill"></i> Empleados
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <div class="collapse mobile-submenu" id="mobileEmpleados">
                    <a href="<?php echo e(route('empleados.index')); ?>"><i class="bi bi-list"></i> Lista</a>
                    <a href="<?php echo e(route('empleados.create')); ?>"><i class="bi bi-plus"></i> Nuevo</a>
                    <a href="<?php echo e(route('departamentos.index')); ?>"><i class="bi bi-building"></i> Departamentos</a>
                    <a href="<?php echo e(route('cargos.index')); ?>"><i class="bi bi-briefcase"></i> Cargos</a>
                </div>
            </div>

            <div class="mobile-nav-item">
                <a href="#" class="mobile-nav-link" data-bs-toggle="collapse" data-bs-target="#mobileContratos">
                    <i class="bi bi-file-earmark-text-fill"></i> Contratos
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <div class="collapse mobile-submenu" id="mobileContratos">
                    <a href="<?php echo e(route('contratos.index')); ?>"><i class="bi bi-files"></i> Todos</a>
                    <a href="<?php echo e(route('contratos.create')); ?>"><i class="bi bi-plus"></i> Nuevo</a>
                    <a href="<?php echo e(route('tipos-contrato.index')); ?>"><i class="bi bi-tags"></i> Tipos</a>
                </div>
            </div>

            <div class="mobile-nav-item">
                <a href="#" class="mobile-nav-link" data-bs-toggle="collapse" data-bs-target="#mobileAsistencia">
                    <i class="bi bi-clock-fill"></i> Asistencia
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <div class="collapse mobile-submenu" id="mobileAsistencia">
                    <a href="<?php echo e(route('asistencia.index')); ?>"><i class="bi bi-calendar-check"></i> Registros</a>
                    <a href="<?php echo e(route('asistencia.create')); ?>"><i class="bi bi-plus"></i> Registrar</a>
                    <a href="<?php echo e(route('vacaciones.index')); ?>"><i class="bi bi-calendar-heart"></i> Vacaciones</a>
                </div>
            </div>

            <div class="mobile-nav-item">
                <a href="#" class="mobile-nav-link" data-bs-toggle="collapse" data-bs-target="#mobileNomina">
                    <i class="bi bi-cash-stack"></i> Nómina
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <div class="collapse mobile-submenu" id="mobileNomina">
                    <a href="<?php echo e(route('nomina.index')); ?>"><i class="bi bi-receipt"></i> Nóminas</a>
                    <a href="<?php echo e(route('nomina.create')); ?>"><i class="bi bi-plus"></i> Generar</a>
                </div>
            </div>

            <div class="mobile-nav-item">
                <a href="#" class="mobile-nav-link" data-bs-toggle="collapse" data-bs-target="#mobileDesempeno">
                    <i class="bi bi-graph-up-arrow"></i> Desempeño
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <div class="collapse mobile-submenu" id="mobileDesempeno">
                    <a href="<?php echo e(route('evaluaciones.index')); ?>"><i class="bi bi-star"></i> Evaluaciones</a>
                    <a href="<?php echo e(route('capacitaciones.index')); ?>"><i class="bi bi-mortarboard"></i> Capacitaciones</a>
                </div>
            </div>

            <div class="mobile-nav-item">
                <a href="#" class="mobile-nav-link" data-bs-toggle="collapse" data-bs-target="#mobileReportes">
                    <i class="bi bi-file-bar-graph-fill"></i> Reportes
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <div class="collapse mobile-submenu" id="mobileReportes">
                    <a href="<?php echo e(route('reportes.empleados')); ?>"><i class="bi bi-people"></i> Empleados</a>
                    <a href="<?php echo e(route('reportes.nomina')); ?>"><i class="bi bi-cash-coin"></i> Nómina</a>
                    <a href="<?php echo e(route('reportes.asistencia')); ?>"><i class="bi bi-calendar3"></i> Asistencia</a>
                </div>
            </div>

            <div class="mobile-nav-item">
                <a href="<?php echo e(route('calendario.index')); ?>" class="mobile-nav-link <?php echo e(request()->routeIs('calendario.*') ? 'active' : ''); ?>">
                    <i class="bi bi-calendar-event-fill"></i> Calendario
                </a>
            </div>

            <div class="mobile-nav-item">
                <a href="<?php echo e(route('actividades.index')); ?>" class="mobile-nav-link <?php echo e(request()->routeIs('actividades.*') ? 'active' : ''); ?>">
                    <i class="bi bi-activity"></i> Actividad
                </a>
            </div>
        </nav>
    </aside>

    <!-- Topbar -->
    <nav class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="mobile-toggle" id="mobileToggle">
                <i class="bi bi-list"></i>
            </button>
            <div class="topbar-brand">
                <div class="logo">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="brand-text d-none d-md-block">
                    <h1>SIGRH</h1>
                    <span>Sistema de Recursos Humanos</span>
                </div>
            </div>
            
            <!-- Global Search -->
            <div class="global-search" id="globalSearch">
                <i class="bi bi-search search-icon"></i>
                <input type="text" class="search-input" id="searchInput" placeholder="Buscar..." autocomplete="off">
                <span class="search-shortcut">Ctrl+K</span>
                <div class="search-results" id="searchResults"></div>
            </div>
        </div>

        <nav class="main-nav">
            <div class="nav-item">
                <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>"
                   title="Dashboard">
                    <i class="bi bi-grid-1x2-fill"></i><span class="nav-text">Dashboard</span>
                </a>
            </div>

            <div class="nav-item nav-dropdown">
                <a href="#" class="nav-link <?php echo e(request()->routeIs('empleados.*', 'departamentos.*', 'cargos.*') ? 'active' : ''); ?>" title="Empleados">
                    <i class="bi bi-people-fill"></i><span class="nav-text">Empleados</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px;"></i>
                </a>
                <div class="nav-dropdown-menu">
                    <a href="<?php echo e(route('empleados.index')); ?>"><i class="bi bi-list-ul"></i> Lista de Empleados</a>
                    <a href="<?php echo e(route('empleados.create')); ?>"><i class="bi bi-person-plus"></i> Nuevo Empleado</a>
                    <div class="dropdown-divider"></div>
                    <a href="<?php echo e(route('departamentos.index')); ?>"><i class="bi bi-building"></i> Departamentos</a>
                    <a href="<?php echo e(route('cargos.index')); ?>"><i class="bi bi-briefcase"></i> Cargos</a>
                </div>
            </div>

            <div class="nav-item nav-dropdown">
                <a href="#" class="nav-link <?php echo e(request()->routeIs('contratos.*', 'tipos-contrato.*') ? 'active' : ''); ?>" title="Contratos">
                    <i class="bi bi-file-earmark-text-fill"></i><span class="nav-text">Contratos</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px;"></i>
                </a>
                <div class="nav-dropdown-menu">
                    <a href="<?php echo e(route('contratos.index')); ?>"><i class="bi bi-files"></i> Todos los Contratos</a>
                    <a href="<?php echo e(route('contratos.create')); ?>"><i class="bi bi-file-plus"></i> Nuevo Contrato</a>
                    <div class="dropdown-divider"></div>
                    <a href="<?php echo e(route('tipos-contrato.index')); ?>"><i class="bi bi-tags"></i> Tipos de Contrato</a>
                </div>
            </div>

            <div class="nav-item nav-dropdown">
                <a href="#" class="nav-link <?php echo e(request()->routeIs('asistencia.*', 'vacaciones.*') ? 'active' : ''); ?>" title="Asistencia">
                    <i class="bi bi-clock-fill"></i><span class="nav-text">Asistencia</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px;"></i>
                </a>
                <div class="nav-dropdown-menu">
                    <a href="<?php echo e(route('asistencia.index')); ?>"><i class="bi bi-calendar-check"></i> Registros</a>
                    <a href="<?php echo e(route('asistencia.create')); ?>"><i class="bi bi-plus-circle"></i> Registrar</a>
                    <div class="dropdown-divider"></div>
                    <a href="<?php echo e(route('vacaciones.index')); ?>"><i class="bi bi-calendar-heart"></i> Vacaciones</a>
                </div>
            </div>

            <div class="nav-item nav-dropdown">
                <a href="#" class="nav-link <?php echo e(request()->routeIs('nomina.*') ? 'active' : ''); ?>" title="Nómina">
                    <i class="bi bi-cash-stack"></i><span class="nav-text">Nómina</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px;"></i>
                </a>
                <div class="nav-dropdown-menu">
                    <a href="<?php echo e(route('nomina.index')); ?>"><i class="bi bi-receipt"></i> Nóminas</a>
                    <a href="<?php echo e(route('nomina.create')); ?>"><i class="bi bi-plus-circle"></i> Generar Nómina</a>
                </div>
            </div>

            <!-- Dropdown "Más" para opciones adicionales -->
            <div class="nav-item nav-dropdown">
                <a href="#" class="nav-link <?php echo e(request()->routeIs('evaluaciones.*', 'capacitaciones.*', 'reportes.*', 'calendario.*', 'actividades.*') ? 'active' : ''); ?>" title="Más opciones">
                    <i class="bi bi-three-dots"></i><span class="nav-text">Más</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px;"></i>
                </a>
                <div class="nav-dropdown-menu nav-dropdown-wide">
                    <div class="dropdown-section-title">Desempeño</div>
                    <a href="<?php echo e(route('evaluaciones.index')); ?>"><i class="bi bi-star"></i> Evaluaciones</a>
                    <a href="<?php echo e(route('capacitaciones.index')); ?>"><i class="bi bi-mortarboard"></i> Capacitaciones</a>
                    <div class="dropdown-divider"></div>
                    <div class="dropdown-section-title">Reportes</div>
                    <a href="<?php echo e(route('reportes.empleados')); ?>"><i class="bi bi-people"></i> Reporte Empleados</a>
                    <a href="<?php echo e(route('reportes.nomina')); ?>"><i class="bi bi-cash-coin"></i> Reporte Nómina</a>
                    <a href="<?php echo e(route('reportes.asistencia')); ?>"><i class="bi bi-calendar3"></i> Reporte Asistencia</a>
                    <div class="dropdown-divider"></div>
                    <div class="dropdown-section-title">Herramientas</div>
                    <a href="<?php echo e(route('calendario.index')); ?>"><i class="bi bi-calendar-event"></i> Calendario</a>
                    <a href="<?php echo e(route('actividades.index')); ?>"><i class="bi bi-activity"></i> Log de Actividad</a>
                </div>
            </div>
        </nav>
        <div class="user-menu">
            <button class="theme-toggle" id="themeToggle" title="Cambiar tema">
                <i class="bi bi-moon-stars-fill"></i>
                <i class="bi bi-sun-fill"></i>
            </button>

            <div class="notification-dropdown">
                <button class="notification-btn">
                    <i class="bi bi-bell"></i>
                    <?php
                        $notifCount = 0;
                        $notifications = [];
                        
                        // Contratos por vencer
                        $contratosVencer = \App\Models\Contrato::where('fecha_vencimiento', '<=', now()->addDays(30))
                            ->where('fecha_vencimiento', '>=', now())
                            ->count();
                        if($contratosVencer > 0) {
                            $notifications[] = ['icon' => 'file-earmark-text', 'type' => 'warning', 'text' => $contratosVencer . ' contrato(s) por vencer en 30 días', 'time' => 'Contratos'];
                            $notifCount += $contratosVencer;
                        }
                        
                        // Vacaciones pendientes
                        $vacacionesPendientes = \App\Models\SolicitudVacaciones::where('estado', 'pendiente')->count();
                        if($vacacionesPendientes > 0) {
                            $notifications[] = ['icon' => 'calendar-event', 'type' => 'info', 'text' => $vacacionesPendientes . ' solicitud(es) de vacaciones pendientes', 'time' => 'Vacaciones'];
                            $notifCount += $vacacionesPendientes;
                        }
                        
                        // Empleados nuevos este mes
                        $nuevosEmpleados = \App\Models\Empleado::whereMonth('fecha_ingreso', now()->month)
                            ->whereYear('fecha_ingreso', now()->year)
                            ->count();
                        if($nuevosEmpleados > 0) {
                            $notifications[] = ['icon' => 'person-plus', 'type' => 'success', 'text' => $nuevosEmpleados . ' empleado(s) nuevo(s) este mes', 'time' => 'Empleados'];
                        }
                        
                        // Evaluaciones pendientes
                        $evalPendientes = \App\Models\EvaluacionDesempenio::where('estado', 'pendiente')->count();
                        if($evalPendientes > 0) {
                            $notifications[] = ['icon' => 'star', 'type' => 'warning', 'text' => $evalPendientes . ' evaluación(es) pendientes', 'time' => 'Evaluaciones'];
                            $notifCount += $evalPendientes;
                        }
                    ?>
                    <?php if($notifCount > 0): ?>
                        <span class="notification-badge"><?php echo e($notifCount > 9 ? '9+' : $notifCount); ?></span>
                    <?php endif; ?>
                </button>
                <div class="notification-menu">
                    <div class="notification-header">
                        <h6><i class="bi bi-bell me-2"></i>Notificaciones</h6>
                        <?php if($notifCount > 0): ?>
                            <span class="badge bg-primary"><?php echo e($notifCount); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="notification-list">
                        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="notification-item">
                                <div class="notification-icon <?php echo e($notif['type']); ?>">
                                    <i class="bi bi-<?php echo e($notif['icon']); ?>"></i>
                                </div>
                                <div class="notification-content">
                                    <p><?php echo e($notif['text']); ?></p>
                                    <small><i class="bi bi-folder me-1"></i><?php echo e($notif['time']); ?></small>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="notification-empty">
                                <i class="bi bi-bell-slash d-block"></i>
                                <p class="mb-0">No hay notificaciones</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if(count($notifications) > 0): ?>
                    <div class="notification-footer">
                        <a href="<?php echo e(route('dashboard')); ?>"><i class="bi bi-grid me-1"></i>Ver Dashboard</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="user-dropdown">
                <button class="user-btn">
                    <div class="user-avatar">
                        <?php echo e(strtoupper(substr(Auth::user()->name ?? 'U', 0, 2))); ?>

                    </div>
                    <div class="user-info d-none d-lg-block">
                        <div class="name"><?php echo e(Auth::user()->name ?? 'Usuario'); ?></div>
                        <div class="role">Administrador</div>
                    </div>
                    <i class="bi bi-chevron-down d-none d-lg-block" style="font-size: 12px;"></i>
                </button>
                <div class="user-dropdown-menu">
                    <a href="#"><i class="bi bi-person"></i> Mi Perfil</a>
                    <a href="#"><i class="bi bi-gear"></i> Configuración</a>
                    <div class="dropdown-divider"></div>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                        <?php echo csrf_field(); ?>
                        <a href="#" onclick="this.closest('form').submit()" class="text-danger">
                            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-wrapper">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Por favor corrija los siguientes errores:</strong>
                <ul class="mb-0 mt-2">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <script>
        // Theme Toggle
        (function() {
            const html = document.documentElement;
            const savedTheme = localStorage.getItem('theme') || 'dark';
            html.setAttribute('data-theme', savedTheme);
        })();
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Theme Toggle Functionality
        const themeToggle = document.getElementById('themeToggle');
        
        themeToggle?.addEventListener('click', function() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            
            // Dispatch event for charts and other components
            window.dispatchEvent(new CustomEvent('themeChanged', { detail: { theme: newTheme } }));
        });

        // Mobile Menu Toggle
        const mobileToggle = document.getElementById('mobileToggle');
        const mobileSidebar = document.getElementById('mobileSidebar');
        const mobileOverlay = document.getElementById('mobileOverlay');
        const closeSidebar = document.getElementById('closeSidebar');

        function openMobileMenu() {
            mobileSidebar.classList.add('active');
            mobileOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            mobileSidebar.classList.remove('active');
            mobileOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        mobileToggle?.addEventListener('click', openMobileMenu);
        closeSidebar?.addEventListener('click', closeMobileMenu);
        mobileOverlay?.addEventListener('click', closeMobileMenu);

        // Auto-dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    bsAlert.close();
                }, 5000);
            });
        });

        // Global Search Functionality
        (function() {
            const searchInput = document.getElementById('searchInput');
            const searchResults = document.getElementById('searchResults');
            const globalSearch = document.getElementById('globalSearch');
            let searchTimeout;

            // Keyboard shortcut (Ctrl+K)
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                    e.preventDefault();
                    searchInput.focus();
                }
                if (e.key === 'Escape') {
                    searchInput.blur();
                    searchResults.classList.remove('active');
                }
            });

            searchInput?.addEventListener('focus', function() {
                if (this.value.length >= 2) {
                    searchResults.classList.add('active');
                }
            });

            searchInput?.addEventListener('blur', function() {
                setTimeout(() => searchResults.classList.remove('active'), 200);
            });

            searchInput?.addEventListener('input', function() {
                const query = this.value.trim();
                clearTimeout(searchTimeout);

                if (query.length < 2) {
                    searchResults.classList.remove('active');
                    return;
                }

                searchTimeout = setTimeout(() => {
                    fetch(`<?php echo e(route('buscar')); ?>?q=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            renderSearchResults(data);
                        })
                        .catch(error => {
                            console.error('Error en búsqueda:', error);
                        });
                }, 300);
            });

            function renderSearchResults(data) {
                let html = '';

                // Empleados
                if (data.empleados && data.empleados.length > 0) {
                    html += `<div class="search-category">
                        <div class="category-header"><i class="bi bi-people me-2"></i>Empleados</div>`;
                    data.empleados.forEach(emp => {
                        html += `<a href="/empleados/${emp.id}" class="search-result-item">
                            <div class="result-avatar">${emp.nombre.charAt(0)}${emp.apellido.charAt(0)}</div>
                            <div class="result-info">
                                <span class="result-title">${emp.nombre} ${emp.apellido}</span>
                                <span class="result-subtitle">${emp.cargo || ''} ${emp.departamento ? '• ' + emp.departamento : ''}</span>
                            </div>
                        </a>`;
                    });
                    html += '</div>';
                }

                // Departamentos
                if (data.departamentos && data.departamentos.length > 0) {
                    html += `<div class="search-category">
                        <div class="category-header"><i class="bi bi-building me-2"></i>Departamentos</div>`;
                    data.departamentos.forEach(dep => {
                        html += `<a href="/departamentos/${dep.id}" class="search-result-item">
                            <div class="result-icon"><i class="bi bi-building"></i></div>
                            <div class="result-info">
                                <span class="result-title">${dep.nombre}</span>
                                <span class="result-subtitle">${dep.total_empleados || 0} empleados</span>
                            </div>
                        </a>`;
                    });
                    html += '</div>';
                }

                // Contratos
                if (data.contratos && data.contratos.length > 0) {
                    html += `<div class="search-category">
                        <div class="category-header"><i class="bi bi-file-text me-2"></i>Contratos</div>`;
                    data.contratos.forEach(con => {
                        html += `<a href="/contratos/${con.id}" class="search-result-item">
                            <div class="result-icon"><i class="bi bi-file-text"></i></div>
                            <div class="result-info">
                                <span class="result-title">${con.numero_contrato || 'Contrato #' + con.id}</span>
                                <span class="result-subtitle">${con.empleado || ''}</span>
                            </div>
                        </a>`;
                    });
                    html += '</div>';
                }

                // Acciones rápidas
                if (data.acciones && data.acciones.length > 0) {
                    html += `<div class="search-category">
                        <div class="category-header"><i class="bi bi-lightning me-2"></i>Acciones Rápidas</div>`;
                    data.acciones.forEach(acc => {
                        html += `<a href="${acc.url}" class="search-result-item action-item">
                            <div class="result-icon"><i class="bi bi-${acc.icon}"></i></div>
                            <div class="result-info">
                                <span class="result-title">${acc.texto}</span>
                            </div>
                        </a>`;
                    });
                    html += '</div>';
                }

                if (!html) {
                    html = `<div class="search-no-results">
                        <i class="bi bi-search"></i>
                        <p>No se encontraron resultados</p>
                    </div>`;
                }

                searchResults.innerHTML = html;
                searchResults.classList.add('active');
            }
        })();

        // Nav Dropdown Click Support (fallback para hover)
        document.querySelectorAll('.nav-dropdown > .nav-link').forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const dropdown = this.closest('.nav-dropdown');
                const isActive = dropdown.classList.contains('active');
                
                // Cerrar otros dropdowns
                document.querySelectorAll('.nav-dropdown.active').forEach(function(d) {
                    d.classList.remove('active');
                });
                
                // Toggle este dropdown
                if (!isActive) {
                    dropdown.classList.add('active');
                }
            });
        });

        // Cerrar dropdown al hacer click fuera
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.nav-dropdown')) {
                document.querySelectorAll('.nav-dropdown.active').forEach(function(d) {
                    d.classList.remove('active');
                });
            }
        });
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\sistema recursos humanos\resources\views/layouts/app.blade.php ENDPATH**/ ?>