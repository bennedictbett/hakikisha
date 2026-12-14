<?php

/*
| Dashboard layouts per variant (see App\Enums\DashboardVariant).
| "metric" keys are resolved in DashboardController; KPIs without one show "—"
| until the module that feeds them is built. "actions" are permission keys
| from config/modules.php and only render when the viewer holds them.
*/

return [

    'executive' => [
        'title' => 'Company Overview',
        'subtitle' => 'Portfolio health across every region and branch.',
        'actions' => ['reports.browse', 'company.sms', 'setup.products'],
        'kpis' => [
            ['label' => 'Active Loans'],
            ['label' => 'Total Customers'],
            ['label' => 'OLB (KSH)'],
            ['label' => 'Disbursed MTD (KSH)'],
            ['label' => 'Collection Rate MTD'],
            ['label' => 'Portfolio at Risk'],
            ['label' => 'Total Arrears (KSH)'],
            ['label' => 'NPL Amount (KSH)'],
        ],
        'panels' => [
            ['title' => 'Region Performance', 'description' => 'Collection rate, PAR and arrears per region.', 'columns' => ['Region', 'Active Loans', 'OLB', 'Collection %', 'PAR %', 'Arrears']],
            ['title' => 'Awaiting Company Approval', 'description' => 'Applications above the regional approval limit.', 'columns' => ['Customer', 'Branch', 'Product', 'Amount', 'Submitted']],
            ['title' => 'Disbursement Trend', 'description' => 'Daily disbursed vs collected, last 30 days.', 'chart' => true],
            ['title' => 'Product Popularity', 'description' => 'Loans booked per product this month.', 'chart' => true],
        ],
    ],

    'technology' => [
        'title' => 'System Overview',
        'subtitle' => 'Company-wide totals plus platform health.',
        'actions' => ['users.view', 'roles.view', 'setup.devices', 'company.sms'],
        'kpis' => [
            ['label' => 'Active Staff', 'metric' => 'staff_active'],
            ['label' => 'Locked Accounts', 'metric' => 'staff_locked'],
            ['label' => 'Inactive Accounts', 'metric' => 'staff_inactive'],
            ['label' => 'Roles', 'metric' => 'roles'],
            ['label' => 'Suspended Transactions'],
            ['label' => 'Failed SMS (24h)'],
            ['label' => 'SMS Wallet Balance'],
            ['label' => 'Active Loans'],
        ],
        'panels' => [
            ['title' => 'Recently Locked Users', 'description' => 'Accounts locked after failed sign-ins.', 'columns' => ['Username', 'Name', 'Branch', 'Locked At']],
            ['title' => 'Unmatched M-Pesa Payments', 'description' => 'Paybill receipts that did not match a loan.', 'columns' => ['M-Pesa Code', 'Bill Ref', 'Amount', 'Received']],
            ['title' => 'SMS Delivery', 'description' => 'Sent vs failed messages, last 7 days.', 'chart' => true],
        ],
    ],

    'human-resource' => [
        'title' => 'People Overview',
        'subtitle' => 'Headcount and staff status across the company. No loan data.',
        'actions' => ['users.view', 'hr.staff', 'hr.leave'],
        'kpis' => [
            ['label' => 'Active Staff', 'metric' => 'staff_active'],
            ['label' => 'Inactive Staff', 'metric' => 'staff_inactive'],
            ['label' => 'Branches', 'metric' => 'branches'],
            ['label' => 'On Leave Today'],
        ],
        'panels' => [
            ['title' => 'Headcount by Branch', 'description' => 'Staff per branch and role.', 'columns' => ['Branch', 'Region', 'Officers', 'Managers', 'Total']],
            ['title' => 'Leave Requests', 'description' => 'Pending leave awaiting HR sign-off.', 'columns' => ['Staff', 'Type', 'From', 'To', 'Days']],
        ],
    ],

    'regional' => [
        'title' => 'Region Overview',
        'subtitle' => 'How each branch in your region is performing.',
        'actions' => ['reports.browse', 'loan-limits.manage'],
        'kpis' => [
            ['label' => 'Active Loans'],
            ['label' => 'Customers'],
            ['label' => 'OLB (KSH)'],
            ['label' => 'Collection Rate MTD'],
            ['label' => 'Portfolio at Risk'],
            ['label' => 'Total Arrears (KSH)'],
        ],
        'panels' => [
            ['title' => 'Branch League Table', 'description' => 'Branches ranked by collection rate.', 'columns' => ['Branch', 'Active Loans', 'OLB', 'Collection %', 'PAR %', 'Arrears']],
            ['title' => 'Awaiting Region Approval', 'description' => 'Escalated from branches in your region.', 'columns' => ['Customer', 'Branch', 'Product', 'Amount', 'Submitted']],
            ['title' => 'Collections Trend', 'description' => 'Due vs collected, last 7 days.', 'chart' => true],
        ],
    ],

    'regional-collections' => [
        'title' => 'Collections Overview',
        'subtitle' => 'Arrears and recovery across your region.',
        'actions' => ['dashboard.collections', 'accounts.suspended', 'company.sms'],
        'kpis' => [
            ['label' => 'Due Today (KSH)'],
            ['label' => 'Collected Today (KSH)'],
            ['label' => 'Collection Rate MTD'],
            ['label' => 'Total Arrears (KSH)'],
            ['label' => 'Arrears Collected MTD'],
            ['label' => 'Loans in Arrears'],
        ],
        'panels' => [
            ['title' => 'Arrears Ageing', 'description' => 'Outstanding arrears by days past due.', 'columns' => ['Bucket', 'Loans', 'Amount', '% of OLB']],
            ['title' => 'Officer Recovery Ranking', 'description' => 'Arrears collected per officer this month.', 'columns' => ['Officer', 'Branch', 'Assigned', 'Recovered', 'Rate']],
            ['title' => 'Daily Collections', 'description' => 'Due, collected and arrears recovered, last 7 days.', 'chart' => true],
        ],
    ],

    'branch' => [
        'title' => 'Branch Overview',
        'subtitle' => 'Your branch portfolio and the officers behind it.',
        'actions' => ['customers.approve', 'accounts.suspended', 'reports.browse'],
        'kpis' => [
            ['label' => 'Active Loans'],
            ['label' => 'Customers'],
            ['label' => 'OLB (KSH)'],
            ['label' => 'Due Today (KSH)'],
            ['label' => 'Collection Rate MTD'],
            ['label' => 'Total Arrears (KSH)'],
        ],
        'panels' => [
            ['title' => 'Awaiting Branch Approval', 'description' => 'Loan applications submitted by your officers.', 'columns' => ['Customer', 'Officer', 'Product', 'Amount', 'Submitted']],
            ['title' => 'Customers Awaiting KYC', 'description' => 'Registered customers not yet approved.', 'columns' => ['Customer', 'Phone', 'ID No', 'Registered By', 'Date']],
            ['title' => 'Officer Performance', 'description' => 'Portfolio and collection rate per officer.', 'columns' => ['Officer', 'Customers', 'Active Loans', 'OLB', 'Collection %']],
        ],
    ],

    'officer' => [
        'title' => 'My Portfolio',
        'subtitle' => 'Your customers, loans and today’s collections.',
        'actions' => ['customers.register', 'loans.calculator', 'loans.book'],
        'kpis' => [
            ['label' => 'My Customers'],
            ['label' => 'Active Loans'],
            ['label' => 'OLB (KSH)'],
            ['label' => 'Due Today (KSH)'],
            ['label' => 'In Arrears'],
            ['label' => 'Collection Rate MTD'],
        ],
        'panels' => [
            ['title' => 'Due Today — Call List', 'description' => 'Customers with an installment due today.', 'columns' => ['Customer', 'Phone', 'Product', 'Installment', 'Amount Due']],
            ['title' => 'My Applications', 'description' => 'Where each loan you booked sits in the approval chain.', 'columns' => ['Customer', 'Amount', 'Stage', 'Submitted']],
            ['title' => 'In Arrears', 'description' => 'Your customers past due.', 'columns' => ['Customer', 'Phone', 'Days Late', 'Arrears']],
        ],
    ],

    'collections-officer' => [
        'title' => 'My Collections',
        'subtitle' => 'Accounts assigned to you for follow-up.',
        'actions' => ['customers.statement', 'loans.schedule'],
        'kpis' => [
            ['label' => 'Assigned Accounts'],
            ['label' => 'Due Today (KSH)'],
            ['label' => 'Collected Today (KSH)'],
            ['label' => 'Promises to Pay'],
        ],
        'panels' => [
            ['title' => 'Follow-up List', 'description' => 'Ordered by days past due.', 'columns' => ['Customer', 'Phone', 'Days Late', 'Arrears', 'Last Contact']],
            ['title' => 'Promises to Pay', 'description' => 'Commitments falling due this week.', 'columns' => ['Customer', 'Promised', 'Amount', 'Kept?']],
        ],
    ],

    'agent' => [
        'title' => 'Agent Desk',
        'subtitle' => 'Customers you have brought in.',
        'actions' => ['customers.register'],
        'kpis' => [
            ['label' => 'Customers Registered'],
            ['label' => 'Awaiting Approval'],
            ['label' => 'Approved This Month'],
        ],
        'panels' => [
            ['title' => 'My Registrations', 'description' => 'Approval status of customers you registered.', 'columns' => ['Customer', 'Phone', 'Registered', 'Status']],
        ],
    ],

];
