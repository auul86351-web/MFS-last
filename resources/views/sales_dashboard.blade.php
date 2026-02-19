@extends('layouts.dashboard')

@section('content')
<div class="sales-dashboard-container">
    <!-- Main Content Column -->
    <div class="main-column">
        <!-- Top Controls -->
        <div class="controls-bar">
            <div class="time-selector">
                <button class="time-btn active">This week</button>
                <button class="time-btn">This Month</button>
                <button class="time-btn">This Quarter</button>
            </div>
        </div>

        <!-- KPI Cards -->
        <div class="kpi-dashboard-card">
            <div class="kpi-column"> <!-- Profit -->
                <div class="kpi-label-row">
                    <span class="kpi-label">Profit</span>
                    <span class="kpi-percent positive">+0% <i class="ti ti-caret-up-filled"></i></span>
                </div>
                <div class="kpi-value-row">
                    <span class="kpi-currency">{{ __('ui.common.currency') }}</span>
                    <span class="kpi-number">0.00</span>
                </div>
            </div>
            
            <div class="kpi-divider"></div>

            <div class="kpi-column"> <!-- Revenue -->
                <div class="kpi-label-row">
                    <span class="kpi-label">Revenue</span>
                    <span class="kpi-percent positive">+0% <i class="ti ti-caret-up-filled"></i></span>
                </div>
                <div class="kpi-value-row">
                    <span class="kpi-currency">{{ __('ui.common.currency') }}</span>
                    <span class="kpi-number">0</span>
                </div>
            </div>

            <div class="kpi-divider"></div>

            <div class="kpi-column"> <!-- Expenses -->
                <div class="kpi-label-row">
                    <span class="kpi-label">Expenses</span>
                    <span class="kpi-percent positive">+0% <i class="ti ti-caret-up-filled"></i></span>
                </div>
                <div class="kpi-value-row">
                    <span class="kpi-currency">{{ __('ui.common.currency') }}</span>
                    <span class="kpi-number">0</span>
                </div>
            </div>
        </div>

        <!-- Sales Overview Chart Placeholder -->
        <div class="chart-section">
            <h3 class="section-title">Sale Overview</h3>
            <div class="chart-placeholder">
                <div class="no-data">
                    No Data Available
                </div>
            </div>
        </div>

        <!-- Products Overview Section -->
        <div class="products-section">
            <h3 class="section-title">Products overview</h3>
            <h2 class="subsection-title">Best selling overview</h2>
            
            <div class="data-table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Customer</th>
                            <th>Invoices</th>
                            <th>Refunds</th>
                            <th>Total - Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="no-data-small">No Data Available</div>
                            </td>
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
            <h3 class="panel-title">sales panel</h3>
            
            <div class="panel-section">
                <h4 class="panel-subtitle">Customers</h4>
                <a href="#" class="panel-link">
                    <i class="ti ti-users"></i>
                    My Customers
                </a>
                <a href="#" class="panel-link">
                    <i class="ti ti-file-description"></i>
                    Statments
                </a>
                <a href="#" class="panel-link">
                    <i class="ti ti-cash"></i>
                    Advance Payment
                </a>
                <a href="#" class="panel-link">
                    <i class="ti ti-receipt-refund"></i>
                    Payment In Advance Reconciliation
                </a>
                <a href="#" class="panel-link">
                    <i class="ti ti-credit-card"></i>
                    Payments
                </a>
            </div>

            <div class="panel-section">
                <h4 class="panel-subtitle">Sales</h4>
                <a href="#" class="panel-link">
                    <i class="ti ti-shopping-cart"></i>
                    Sale Quotations(SO)
                </a>
                <a href="#" class="panel-link">
                    <i class="ti ti-file-invoice"></i>
                    Invoices
                </a>
                <a href="#" class="panel-link">
                    <i class="ti ti-refresh"></i>
                    Returns
                </a>
            </div>
        </div>

        <!-- Draft Invoices -->
        <div class="panel-card mt-4">
            <div class="panel-header-row">
                <h3 class="panel-title mb-0">Draft Invoices</h3>
                <a href="#" class="view-all-link">View All</a>
            </div>
            <div class="panel-content empty">
                 <!-- Content would go here -->
            </div>
        </div>
    </div>
</div>

<style>
    .sales-dashboard-container {
        display: flex;
        gap: 24px;
        align-items: flex-start;
    }

    .main-column {
        flex: 1;
        min-width: 0; /* Prevents flex item from overflowing */
    }

    .right-sidebar {
        width: 300px;
        flex-shrink: 0;
    }

    /* Controls Bar */
    .controls-bar {
        display: flex;
        justify-content: center;
        margin-bottom: 24px;
    }

    .time-selector {
        background: #f0f0f0;
        border-radius: 8px;
        padding: 4px;
        display: inline-flex;
    }

    .time-btn {
        background: transparent;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 600;
        color: #666;
        cursor: pointer;
        font-size: 0.9rem;
    }

    .time-btn.active {
        background: #fff;
        color: #000;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    /* KPI Dashboard Card (Merged) */
    .kpi-dashboard-card {
        background: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        display: flex;
        align-items: stretch;
        margin-bottom: 24px;
        padding: 12px 16px;
        /* Ensure distinct separation */
    }

    .kpi-column {
        flex: 1;
        padding: 0 16px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    
    .kpi-column:first-child { padding-left: 0; }
    .kpi-column:last-child { padding-right: 0; }

    .kpi-divider {
        width: 1px;
        background-color: #e0e0e0;
        margin: 4px 0; /* Slight vertical padding for divider */
    }

    .kpi-label-row {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 4px;
        font-size: 0.9rem;
        color: #757575; /* Gray text for label */
    }

    .kpi-label {
        font-weight: 500;
    }

    .kpi-percent {
        font-size: 0.8rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 2px;
    }
    
    .kpi-percent.positive { color: #4CAF50; } /* Material Green */
    .kpi-percent.negative { color: #F44336; }

    .kpi-value-row {
        display: flex;
        align-items: baseline;
        gap: 4px;
    }

    .kpi-currency {
        font-size: 1.1rem;
        font-weight: 600;
        color: #212121; /* Dark Gray/Black */
        margin-right: 2px;
    }

    .kpi-number {
        font-size: 1.6rem;
        font-weight: 700;
        color: #000;
    }

    /* RTL Support for KPI */
    [dir="rtl"] .kpi-number { order: 2; }
    [dir="rtl"] .kpi-currency { order: 1; margin-left: 4px; margin-right: 0; }


    /* Chart Section */
    .chart-section {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        min-height: 300px;
    }

    .section-title {
        font-size: 1.2rem;
        color: #999;
        font-weight: 500;
        margin-bottom: 24px;
    }

    .chart-placeholder {
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .no-data {
        color: #999;
        font-size: 1.2rem;
        font-weight: 500;
    }
    
    .no-data-small {
        color: #999;
        font-size: 1rem;
        font-weight: 500;
    }

    /* Products Section */
    .products-section {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 24px;
    }

    .subsection-title {
        font-size: 1.4rem;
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
        background: #F4CA5C; /* Using primary yellow */
        color: #000;
        font-weight: 700;
        font-size: 0.95rem;
    }
    
    .data-table th:first-child { border-top-left-radius: 8px; border-bottom-left-radius: 8px; }
    .data-table th:last-child { border-top-right-radius: 8px; border-bottom-right-radius: 8px; }

    /* Right Sidebar Panels */
    .panel-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 20px;
    }

    .panel-title {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 16px;
        color: #000;
    }

    .panel-subtitle {
        font-size: 1rem;
        color: #999;
        margin-bottom: 12px;
        margin-top: 20px;
    }
    
    .panel-subtitle:first-child { margin-top: 0; }

    .panel-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        color: #333;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.95rem;
        transition: color 0.2s;
    }

    .panel-link:hover {
        color: #F4CA5C;
    }
    
    .panel-link i {
        font-size: 1.2rem;
        color: #F4CA5C;
    }
    
    .panel-header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    
    .view-all-link {
        color: #F4CA5C;
        font-weight: 600;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .mt-4 { margin-top: 24px; }
    .mb-0 { margin-bottom: 0; }
    .text-center { text-align: center; }
    .py-5 { padding-top: 3rem; padding-bottom: 3rem; }

    @media (max-width: 1024px) {
        .sales-dashboard-container {
            flex-direction: column;
        }
        .right-sidebar {
            width: 100%;
        }
    }
</style>
@endsection
