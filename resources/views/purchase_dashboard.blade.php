@extends('layouts.dashboard')

@section('content')
<div class="purchase-dashboard-container">
    <!-- Main Content Column -->
    <div class="main-column">
        <h1 class="page-title">Purchase</h1>

        <div class="dashboard-card-main">
            <!-- Top Controls -->
            <div class="controls-bar">
                <div class="time-selector">
                    <button class="time-btn active">This Week</button>
                    <button class="time-btn">This Month</button>
                    <button class="time-btn">This Quarter</button>
                </div>
            </div>

            <!-- KPI Cards (Merged Style) -->
            <div class="kpi-dashboard-card">
                <div class="kpi-column"> <!-- Profit -->
                    <div class="kpi-label-row">
                        <span class="kpi-label">Profit</span>
                    </div>
                    <div class="kpi-value-row">
                        <span class="kpi-number">0.00</span>
                        <span class="kpi-unit">rs</span>
                    </div>
                </div>
                
                <div class="kpi-divider"></div>

                <div class="kpi-column"> <!-- Revenue -->
                    <div class="kpi-label-row">
                        <span class="kpi-label">Revenue</span>
                    </div>
                    <div class="kpi-value-row">
                        <span class="kpi-number">0.00</span>
                        <span class="kpi-unit">rs</span>
                    </div>
                </div>

                <div class="kpi-divider"></div>

                <div class="kpi-column"> <!-- Income -->
                    <div class="kpi-label-row">
                        <span class="kpi-label">Income</span>
                    </div>
                    <div class="kpi-value-row">
                        <span class="kpi-number">0.00</span>
                        <span class="kpi-unit">rs</span>
                    </div>
                </div>
            </div>

            <!-- Purchase Overview Chart Placeholder -->
            <div class="chart-section">
                <h3 class="section-subtitle">Purchase Overview</h3>
                <div class="chart-placeholder">
                    <!-- Chart visualization would go here -->
                </div>
            </div>
        </div>

        <!-- Top Vendors Section -->
        <div class="vendors-section mt-4">
            <h3 class="section-main-title">Top Vendors</h3>
            
            <div class="data-table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Vendor</th>
                            <th>Invoices</th>
                            <th>Refunds</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-muted">REF-001</td>
                            <td class="font-bold">Raw Materials Company</td>
                            <td>15</td>
                            <td>2</td>
                            <td>SAR 125,000</td>
                            <td><span class="status-badge active">Active</span></td>
                            <td><a href="#" class="action-btn">View</a></td>
                        </tr>
                        <tr>
                            <td class="text-muted">REF-002</td>
                            <td class="font-bold">Smart Supply Company</td>
                            <td>8</td>
                            <td>0</td>
                            <td>SAR 87,500</td>
                            <td><span class="status-badge active">Active</span></td>
                            <td><a href="#" class="action-btn">View</a></td>
                        </tr>
                        <tr>
                            <td class="text-muted">REF-003</td>
                            <td class="font-bold">Advanced Supply Company</td>
                            <td>12</td>
                            <td>1</td>
                            <td>SAR 95,200</td>
                            <td><span class="status-badge active">Active</span></td>
                            <td><a href="#" class="action-btn">View</a></td>
                        </tr>
                        <tr>
                            <td class="text-muted">REF-004</td>
                            <td class="font-bold">Integrated Solutions Supplier</td>
                            <td>6</td>
                            <td>0</td>
                            <td>SAR 52,300</td>
                            <td><span class="status-badge pending">Pending</span></td>
                            <td><a href="#" class="action-btn">View</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Sidebar Column -->
    <div class="right-sidebar">
        <!-- Sales Panel -->
        <div class="panel-card">
            <h3 class="panel-title">Sales Panel</h3>
            
            <div class="panel-group">
                <h4 class="group-title">Customers</h4>
                <a href="#" class="panel-item">
                    <span class="icon-box orange"><i class="ti ti-users"></i></span>
                    My Customers
                </a>
                <a href="#" class="panel-item">
                    <span class="icon-box yellow"><i class="ti ti-file-description"></i></span>
                    Statments
                </a>
                <a href="#" class="panel-item">
                    <span class="icon-box orange-light"><i class="ti ti-cash"></i></span>
                    Advance Payment
                </a>
                <a href="#" class="panel-item">
                    <span class="icon-box yellow-dark"><i class="ti ti-arrows-exchange"></i></span>
                    Payment In Advance Reconciliation
                </a>
                <a href="#" class="panel-item">
                    <span class="icon-box orange-gold"><i class="ti ti-credit-card"></i></span>
                </a>
            </div>

            <div class="panel-group">
                <h4 class="group-title">Sales</h4>
                <a href="#" class="panel-item">
                    <span class="icon-box orange"><i class="ti ti-shopping-cart"></i></span>
                    Sale Quotations(SO)
                </a>
                <a href="#" class="panel-item">
                    <span class="icon-box yellow"><i class="ti ti-file-invoice"></i></span>
                    Invoices
                </a>
                <a href="#" class="panel-item">
                    <span class="icon-box orange-gold"><i class="ti ti-refresh"></i></span>
                    Returns
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .purchase-dashboard-container {
        display: flex;
        gap: 24px;
        align-items: flex-start;
        background: #fff;
    }

    .main-column {
        flex: 1;
        min-width: 0;
    }

    .right-sidebar {
        width: 300px;
        flex-shrink: 0;
    }

    .page-title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 24px;
    }

    .dashboard-card-main {
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 24px;
        background: #fff;
    }

    /* Controls Bar */
    .controls-bar {
        margin-bottom: 24px;
    }

    .time-selector {
        background: #f4f6f8;
        border-radius: 8px;
        padding: 4px;
        display: inline-flex;
    }

    .time-btn {
        background: transparent;
        border: none;
        padding: 6px 16px;
        border-radius: 6px;
        font-weight: 600;
        color: #888;
        cursor: pointer;
        font-size: 0.85rem;
    }

    .time-btn.active {
        background: #fff;
        color: #000;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    /* Merged KPI Card */
    .kpi-dashboard-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 12px;
        display: flex;
        padding: 16px 0;
        margin-bottom: 30px;
    }

    .kpi-column {
        flex: 1;
        padding: 0 24px;
        display: flex;
        flex-direction: column;
    }

    .kpi-divider {
        width: 1px;
        background: #eee;
        margin: 8px 0;
    }

    .kpi-label {
        font-size: 16px;
        font-weight: 500;
        color: #333;
        margin-bottom: 4px;
    }

    .kpi-value-row {
        display: flex;
        align-items: baseline;
        gap: 6px;
    }

    .kpi-number {
        font-size: 22px;
        font-weight: 700;
        color: #000;
    }

    .kpi-unit {
        font-size: 14px;
        font-weight: 500;
        color: #666;
    }

    /* Chart Section */
    .section-subtitle {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 16px;
        color: #000;
    }

    .chart-placeholder {
        height: 120px;
    }

    /* Table Section */
    .vendors-section {
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 24px;
        background: #fff;
    }

    .section-main-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 24px;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table th {
        text-align: left;
        padding: 12px 16px;
        font-size: 11px;
        color: #999;
        font-weight: 600;
        text-transform: uppercase;
        border-bottom: 1px solid #f4f4f4;
    }

    .data-table td {
        padding: 16px;
        font-size: 13.5px;
        border-bottom: 1px solid #f9f9f9;
        color: #333;
    }

    .text-muted { color: #999; }
    .font-bold { font-weight: 600; color: #000; }

    .status-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
    }

    .status-badge.active { background: #e8f5e9; color: #4caf50; }
    .status-badge.pending { background: #fff3e0; color: #ff9800; }

    .action-btn {
        color: #ff9800;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
    }

    /* Sidebar Panels */
    .panel-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 16px;
        padding: 24px;
    }

    .panel-title {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 24px;
    }

    .group-title {
        font-size: 18px;
        font-weight: 700;
        color: #ddd;
        margin: 24px 0 16px 0;
    }

    .panel-group:first-of-type .group-title { margin-top: 0; }

    .panel-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        text-decoration: none;
        color: #444;
        font-weight: 500;
        font-size: 16px;
    }

    .icon-box {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 16px;
    }

    .orange { background: #fff3e0; color: #ff9800; }
    .yellow { background: #fffde7; color: #fbc02d; }
    .orange-light { background: #fff8e1; color: #ffa000; }
    .yellow-dark { background: #fffde7; color: #f9a825; }
    .orange-gold { background: #fff3e0; color: #ff8f00; }

    .mt-4 { margin-top: 24px; }
</style>
@endsection
