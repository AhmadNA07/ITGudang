<?php
// styles.php - CSS untuk sistem
?>
<style>
    /* Reset dan base styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background-color: #f5f5f5;
        color: #333;
        line-height: 1.6;
    }
    
    /* Container utama dengan sidebar */
    .app-container {
        display: flex;
        min-height: 100vh;
    }
    
    /* Sidebar */
    .sidebar {
        width: 250px;
        background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
        color: white;
        padding: 20px 0;
        position: fixed;
        height: 100vh;
        left: 0;
        top: 0;
        z-index: 100;
        overflow-y: auto;
    }
    
    .logo {
        padding: 0 20px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        margin-bottom: 20px;
    }
    
    .logo h1 {
        font-size: 20px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .logo h1 i {
        color: #3498db;
    }
    
    .nav-menu {
        list-style: none;
        padding: 0 15px;
    }
    
    .nav-item {
        margin-bottom: 5px;
    }
    
    .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        color: #bdc3c7;
        text-decoration: none;
        transition: all 0.3s;
        border-radius: 5px;
    }
    
    .nav-link:hover, .nav-link.active {
        background: rgba(255,255,255,0.1);
        color: white;
    }
    
    .nav-link i {
        width: 20px;
        text-align: center;
    }
    
    /* Main Content */
    .main-content {
        flex: 1;
        margin-left: 250px;
        padding: 20px;
        min-height: 100vh;
        width: calc(100% - 250px);
    }
    
    /* Content Box */
    .content-box {
        background: white;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    
    /* Search Section */
    .search-section {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        position: relative;
    }
    
    .search-form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 15px;
    }
    
    .search-input-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
        position: relative;
    }
    
    .search-label {
        font-weight: 500;
        color: #2c3e50;
        font-size: 14px;
    }
    
    .search-input {
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
        transition: border-color 0.3s;
        width: 100%;
        position: relative;
        z-index: 101;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    }
    
    .search-button {
        background: #3498db;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background-color 0.3s;
        height: 42px;
    }
    
    .search-button:hover {
        background: #2980b9;
    }
    
    .reset-button {
        background: #95a5a6;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background-color 0.3s;
        height: 42px;
    }
    
    .reset-button:hover {
        background: #7f8c8d;
    }
    
    /* Search Suggestions - YouTube Style */
    .search-suggestions-container {
        position: relative;
        width: 100%;
    }
    
    .search-suggestions {
        position: absolute;
        top: calc(100% - 5px);
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #e0e6ed;
        border-top: none;
        border-radius: 0 0 8px 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        max-height: 350px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
        animation: fadeIn 0.2s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .suggestion-item {
        padding: 12px 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        transition: background-color 0.2s;
        border-bottom: 1px solid #f5f5f5;
        text-decoration: none;
        color: #333;
    }
    
    .suggestion-item:hover {
        background-color: #f8f9fa;
    }
    
    .suggestion-item:last-child {
        border-bottom: none;
    }
    
    .suggestion-icon {
        color: #7f8c8d;
        font-size: 16px;
        width: 24px;
        text-align: center;
    }
    
    .suggestion-content {
        flex: 1;
    }
    
    .suggestion-text {
        font-size: 14px;
        color: #2c3e50;
        line-height: 1.4;
    }
    
    .suggestion-highlight {
        color: #3498db;
        font-weight: 600;
        background-color: #e3f2fd;
        padding: 1px 4px;
        border-radius: 3px;
    }
    
    .suggestion-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 4px;
        font-size: 12px;
        color: #7f8c8d;
    }
    
    .suggestion-history {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    .suggestion-divider {
        padding: 8px 15px;
        background: #f8f9fa;
        font-size: 12px;
        color: #7f8c8d;
        border-bottom: 1px solid #e0e6ed;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .suggestion-divider i {
        font-size: 11px;
    }
    
    /* Loading spinner */
    .suggestion-loading {
        padding: 20px;
        text-align: center;
        color: #7f8c8d;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    
    .suggestion-loading i {
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    /* Empty suggestions */
    .suggestion-empty {
        padding: 20px;
        text-align: center;
        color: #7f8c8d;
    }
    
    .suggestion-empty i {
        font-size: 24px;
        margin-bottom: 8px;
        display: block;
    }
    
    /* Stats Cards */
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }
    
    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        border: 1px solid #e0e6ed;
        text-align: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 20px;
    }
    
    .stat-icon.total {
        background: #3498db;
        color: white;
    }
    
    .stat-icon.workshop {
        background: #3498db;
        color: white;
    }
    
    .stat-icon.gudang {
        background: #27ae60;
        color: white;
    }
    
    .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 14px;
        color: #7f8c8d;
    }
    
    /* Items Grid */
    .items-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    
    .item-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        border: 1px solid #e0e6ed;
        transition: transform 0.3s, box-shadow 0.3s;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .item-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .item-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    
    .item-name {
        font-size: 18px;
        font-weight: 600;
        color: #2c3e50;
        margin: 0;
    }
    
    .item-details {
        margin-bottom: 15px;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #f8f9fa;
    }
    
    .detail-label {
        font-weight: 500;
        color: #7f8c8d;
        font-size: 13px;
    }
    
    .detail-value {
        color: #2c3e50;
        font-weight: 500;
    }
    
    .item-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }
    
    .item-actions {
        display: flex;
        gap: 8px;
    }
    
    .action-btn {
        padding: 6px 12px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: all 0.3s;
        border: none;
        cursor: pointer;
    }
    
    .action-btn-primary {
        background: #3498db;
        color: white;
    }
    
    .action-btn-primary:hover {
        background: #2980b9;
    }
    
    /* Empty State */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 50px 20px;
        background: #f8f9fa;
        border-radius: 10px;
        border: 2px dashed #dee2e6;
        margin-top: 20px;
    }
    
    .empty-state-icon {
        font-size: 48px;
        color: #adb5bd;
        margin-bottom: 15px;
    }
    
    .empty-state-title {
        font-size: 18px;
        color: #6c757d;
        margin-bottom: 10px;
    }
    
    .empty-state-text {
        color: #868e96;
        max-width: 400px;
        margin: 0 auto;
    }
    
    /* Cards */
    .card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        border: 1px solid #e0e6ed;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .card-title {
        font-size: 18px;
        color: #2c3e50;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #3498db;
    }
    
    /* Buttons */
    .btn {
        display: inline-block;
        padding: 10px 20px;
        border-radius: 5px;
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        border: none;
        transition: all 0.3s;
    }
    
    .btn-primary {
        background: #3498db;
        color: white;
    }
    
    .btn-primary:hover {
        background: #2980b9;
    }
    
    /* Alerts */
    .alert {
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .alert-error {
        background: #fee;
        color: #c33;
        border: 1px solid #fcc;
    }
    
    /* Quick Search Tips */
    .quick-search-tips {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-top: 20px;
    }
    
    .tips-title {
        font-size: 16px;
        color: #2c3e50;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .tips-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 10px;
        margin-top: 10px;
    }
    
    .tip-item {
        padding: 8px 12px;
        background: white;
        border-radius: 5px;
        border: 1px solid #e0e6ed;
        font-size: 14px;
        color: #495057;
        cursor: pointer;
        transition: all 0.3s;
        text-align: left;
    }
    
    .tip-item:hover {
        background: #e3f2fd;
        border-color: #3498db;
        transform: translateX(5px);
    }
    
    /* Results Info */
    .results-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
    }
    
    .results-count {
        font-size: 16px;
        color: #2c3e50;
    }
    
    .results-count strong {
        color: #3498db;
    }
    
    .results-filters {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    
    .filter-tag {
        background: #e3f2fd;
        color: #1976d2;
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .app-container {
            flex-direction: column;
        }
        
        .sidebar {
            width: 100%;
            position: static;
            height: auto;
            margin-bottom: 20px;
        }
        
        .main-content {
            margin-left: 0;
            padding: 15px;
            width: 100%;
        }
        
        .search-form {
            grid-template-columns: 1fr;
        }
        
        .items-grid {
            grid-template-columns: 1fr;
        }
        
        .stats-cards {
            grid-template-columns: 1fr;
        }
        
        .search-suggestions {
            position: fixed;
            top: auto;
            left: 15px;
            right: 15px;
            width: calc(100% - 30px);
            max-height: 60vh;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
    }
    
    /* Additional Styles */
    .item-badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        margin-left: 10px;
        vertical-align: middle;
    }
    
    .badge-workshop {
        background-color: #3498db;
        color: white;
    }
    
    .badge-gudang {
        background-color: #27ae60;
        color: white;
    }
    
    .location-info {
        font-size: 12px;
        color: #7f8c8d;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .location-info i {
        font-size: 11px;
    }
    
    .suggestion-type {
        display: inline-block;
        padding: 2px 6px;
        border-radius: 10px;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        margin-left: 8px;
        letter-spacing: 0.5px;
    }
    
    .suggestion-type.exact-match {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .suggestion-type.starts-with {
        background-color: #cce5ff;
        color: #004085;
        border: 1px solid #b8daff;
    }
    
    .suggestion-type.contains-match {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
    }
</style>