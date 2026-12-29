<?php
if (!defined('WEB_ROOT')) {
	header('Location: ../index.php');
	exit;
}

if (!canUser('transaction_view')) {
	if (!headers_sent()) {
		header('Location: ' . WEB_ROOT . '?error=' . urlencode('Access denied. You do not have permission to view transactions.'));
	} else {
		echo "<script>window.location.href = '" . WEB_ROOT . "?error=" . urlencode('Access denied. You do not have permission to view transactions.') . "';</script>";
	}
	exit;
}

include 'modal-transaction.php';
include 'modal-edit-transaction.php';
include 'modal-edit-sub-account.php';
?>

<style>
	/* Neumorphic Hover & Click Animation for Add Transaction Button (/animate) */
	#btn-add-transaction-modal,
	.neu-btn-press {
		transition: transform 0.16s cubic-bezier(0.23, 1, 0.32, 1), box-shadow 0.16s cubic-bezier(0.23, 1, 0.32, 1), background-color 0.16s ease !important;
		will-change: transform, box-shadow;
		outline: none !important;
	}

	/* Neumorphic Receipt Badge Button */
	.neu-receipt-btn {
		background: #e6e7ee !important;
		border: 1px solid rgba(255, 255, 255, 0.9) !important;
		box-shadow: 2px 2px 5px #b8b9be, -2px -2px 5px #ffffff !important;
		border-radius: 6px !important;
		padding: 0.15rem 0.55rem !important;
		color: #1e293b !important;
		display: inline-flex !important;
		align-items: center !important;
		font-size: 0.72rem !important;
		font-weight: 700 !important;
		line-height: 1.2 !important;
		cursor: pointer !important;
		transition: transform 0.15s ease, box-shadow 0.15s ease, color 0.15s ease !important;
		vertical-align: middle !important;
		user-select: none !important;
	}

	.neu-receipt-btn:hover {
		transform: translateY(-1px) !important;
		box-shadow: 3px 3px 7px #b8b9be, -3px -3px 7px #ffffff !important;
		color: #21AC4D !important;
	}

	.neu-receipt-btn:active {
		transform: scale(0.96) !important;
		box-shadow: inset 1px 1px 3px #b8b9be, inset -1px -1px 3px #ffffff !important;
	}

	#btn-add-transaction-modal:hover,
	#btn-add-transaction-modal:active,
	#btn-add-transaction-modal.pressed,
	.neu-btn-press:hover,
	.neu-btn-press:active,
	.neu-btn-press.pressed {
		box-shadow: inset 3px 3px 6px #b8b9be, inset -3px -3px 6px #ffffff !important;
		transform: scale(0.95) translate3d(0, 2px, 0) !important;
		background-color: #e0e4ee !important;
	}

	/* Dark mode button styling */
	body.dark-mode #btn-add-transaction-modal,
	body.dark-mode .neu-btn-press {
		background: #18191c !important;
		border: 1px solid rgba(255, 255, 255, 0.08) !important;
		box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3), -2px -2px 5px rgba(255, 255, 255, 0.05) !important;
		color: #e2e8f0 !important;
	}

	body.dark-mode #btn-add-transaction-modal .fas,
	body.dark-mode #btn-add-transaction-modal .text-primary-dark {
		color: #4ade80 !important;
	}

	body.dark-mode #btn-add-transaction-modal:hover,
	body.dark-mode .neu-btn-press:hover {
		background: #232428 !important;
		box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.4), -2px -2px 6px rgba(255, 255, 255, 0.07) !important;
	}

	body.dark-mode #btn-add-transaction-modal:active,
	body.dark-mode #btn-add-transaction-modal.pressed,
	body.dark-mode .neu-btn-press:active,
	body.dark-mode .neu-btn-press.pressed {
		box-shadow: inset 2px 2px 4px rgba(0, 0, 0, 0.5), inset -2px -2px 4px rgba(255, 255, 255, 0.05) !important;
		transform: scale(0.95) translate3d(0, 2px, 0) !important;
		background: #141416 !important;
	}

	/* Existing Attachments Remove Button - Solid Red with White Icon */
	.btn-remove-existing-att,
	body.dark-mode .btn-remove-existing-att {
		background-color: #dc2626 !important;
		background: #dc2626 !important;
		color: #ffffff !important;
		border: none !important;
		box-shadow: 0 2px 6px rgba(220, 38, 38, 0.4) !important;
		display: inline-flex !important;
		align-items: center !important;
		justify-content: center !important;
		transition: all 0.16s cubic-bezier(0.23, 1, 0.32, 1) !important;
	}

	.btn-remove-existing-att i,
	body.dark-mode .btn-remove-existing-att i {
		color: #ffffff !important;
	}

	.btn-remove-existing-att:hover,
	body.dark-mode .btn-remove-existing-att:hover {
		background-color: #b91c1c !important;
		background: #b91c1c !important;
		color: #ffffff !important;
		box-shadow: 0 4px 12px rgba(220, 38, 38, 0.5) !important;
		transform: translateY(-1px) scale(1.05) !important;
	}

	.btn-remove-existing-att:active,
	body.dark-mode .btn-remove-existing-att:active {
		transform: scale(0.95) !important;
	}

	/* Subtle Premium Summary KPI Cards Hover Animation (/animate) */
	.kpi-card-animate {
		position: relative;
		overflow: hidden;
		transition: transform 0.25s cubic-bezier(0.23, 1, 0.32, 1), box-shadow 0.25s cubic-bezier(0.23, 1, 0.32, 1) !important;
		will-change: transform, box-shadow;
		cursor: pointer !important;
	}

	.kpi-card-animate::before {
		content: '';
		position: absolute;
		top: 0;
		left: -100%;
		width: 100%;
		height: 100%;
		background: linear-gradient(90deg,
				rgba(255, 255, 255, 0) 0%,
				rgba(255, 255, 255, 0.12) 50%,
				rgba(255, 255, 255, 0) 100%);
		transform: skewX(-20deg) translate3d(0, 0, 0);
		transition: transform 0.75s cubic-bezier(0.23, 1, 0.32, 1);
		pointer-events: none;
		z-index: 2;
	}

	.kpi-card-animate:hover {
		transform: translate3d(0, -3px, 0) !important;
		box-shadow: 0 14px 28px -4px rgba(15, 23, 42, 0.3) !important;
	}

	.kpi-card-animate:hover::before {
		transform: skewX(-20deg) translate3d(250%, 0, 0);
	}

	.kpi-card-animate:active {
		transform: scale(0.99) translate3d(0, 1px, 0) !important;
		box-shadow: 0 6px 12px -4px rgba(15, 23, 42, 0.2) !important;
	}

	/* Preserve KPI card colors in dark mode - prevent global overrides */
	body.dark-mode .kpi-inflow-card,
	body.dark-mode .kpi-inflow-card.card {
		background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #022c22 100%) !important;
		background-color: #064e3b !important;
	}

	body.dark-mode .kpi-outflow-card,
	body.dark-mode .kpi-outflow-card.card {
		background: linear-gradient(135deg, #7f1d1d 0%, #b91c1c 50%, #450a0a 100%) !important;
		background-color: #7f1d1d !important;
	}

	body.dark-mode .kpi-balance-card,
	body.dark-mode .kpi-balance-card.card {
		background: linear-gradient(135deg, #1e1b4b 0%, #178338 50%, #0f172a 100%) !important;
		background-color: #1e1b4b !important;
	}

	body.dark-mode .kpi-card-animate span,
	body.dark-mode .kpi-card-animate strong,
	body.dark-mode .kpi-card-animate h3,
	body.dark-mode .kpi-card-animate i,
	body.dark-mode .kpi-card-animate div {
		color: inherit !important;
	}

	body.dark-mode .kpi-card-animate .text-white {
		color: #ffffff !important;
	}

	/* Desktop Table Amount & Running Balance Styling */
	@media (min-width: 769px) {

		.tx-card-top,
		.tx-card-bottom {
			display: none !important;
		}

		#dataTable thead th {
			padding: 0.75rem 1rem !important;
			white-space: nowrap !important;
		}

		#dataTable tbody tr td {
			padding: 0.75rem 1rem !important;
		}

		#dataTable tbody tr td.cell-amount {
			font-size: 0.95rem !important;
			font-weight: 700 !important;
			white-space: nowrap !important;
		}

		#dataTable tbody tr td.cell-amount.text-danger {
			color: #e11d48 !important;
		}

		#dataTable tbody tr td.cell-amount.text-success {
			color: #15803d !important;
		}

		#dataTable tbody tr td.cell-balance {
			font-size: 0.95rem !important;
			font-weight: 800 !important;
			color: #0f172a !important;
			white-space: nowrap !important;
		}
	}

	/* =========================================================
	   MOBILE RESPONSIVE TRANSACTION CARDS (@media max-width: 768px)
	   Transforms squished table into an app-like feed on mobile
	   Zero alterations to desktop display (min-width: 769px)
	   ========================================================= */
	@media (max-width: 768px) {
		.card-transaction-table {
			padding: 1.15rem 0.85rem !important;
			border-radius: 1.25rem !important;
		}

		/* Search & Length Controls Layout */
		.dataTables_wrapper .row:first-child {
			display: flex !important;
			flex-direction: column-reverse !important;
			gap: 12px !important;
			margin-bottom: 1.15rem !important;
			margin-left: 0 !important;
			margin-right: 0 !important;
		}

		.dataTables_wrapper .dataTables_filter {
			width: 100% !important;
			text-align: left !important;
			float: none !important;
			padding: 0 !important;
		}

		.dataTables_wrapper .dataTables_filter label {
			display: flex !important;
			align-items: center !important;
			width: 100% !important;
			margin-bottom: 0 !important;
			font-size: 0.82rem !important;
			font-weight: 700 !important;
			color: #475569 !important;
			gap: 8px !important;
		}

		.dataTables_wrapper .dataTables_filter input {
			flex: 1 1 0 !important;
			width: 100% !important;
			min-width: 0 !important;
			margin-left: 0 !important;
			height: 42px !important;
			padding: 0.5rem 1rem !important;
			font-size: 0.88rem !important;
			background: #e6e7ee !important;
			box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff !important;
			border: 1px solid rgba(255, 255, 255, 0.7) !important;
			border-radius: 50px !important;
			color: #0f172a !important;
			font-weight: 600 !important;
			outline: none !important;
			transition: box-shadow 0.2s ease, border-color 0.2s ease !important;
		}

		.dataTables_wrapper .dataTables_filter input:focus {
			border-color: #21AC4D !important;
			box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff, 0 0 0 3px rgba(33, 172, 77, 0.2) !important;
		}

		.dataTables_wrapper .dataTables_length {
			width: 100% !important;
			text-align: center !important;
			float: none !important;
			padding: 0 !important;
			display: flex !important;
			justify-content: center !important;
		}

		.dataTables_wrapper .dataTables_length label {
			display: inline-flex !important;
			align-items: center !important;
			justify-content: center !important;
			width: auto !important;
			margin-bottom: 0 !important;
			font-size: 0.84rem !important;
			font-weight: 600 !important;
			color: #64748b !important;
			gap: 8px !important;
			letter-spacing: -0.01em;
		}

		.dataTables_wrapper .dataTables_length select {
			height: 36px !important;
			min-width: 68px !important;
			background-color: #e6e7ee !important;
			background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23475569'%3E%3Cpath fill-rule='evenodd' d='M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z' clip-rule='evenodd'/%3E") !important;
			background-repeat: no-repeat !important;
			background-position: right 8px center !important;
			background-size: 13px 13px !important;
			border: 1px solid rgba(255, 255, 255, 0.8) !important;
			box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff !important;
			border-radius: 12px !important;
			color: #1e293b !important;
			font-size: 0.86rem !important;
			font-weight: 700 !important;
			text-align: center !important;
			text-align-last: center !important;
			padding: 0.25rem 1.4rem 0.25rem 0.8rem !important;
			outline: none !important;
			margin: 0 !important;
			cursor: pointer !important;
			-webkit-appearance: none !important;
			-moz-appearance: none !important;
			appearance: none !important;
			transition: all 0.2s cubic-bezier(0.23, 1, 0.32, 1) !important;
		}

		.dataTables_wrapper .dataTables_length select:hover {
			background-color: #dee0e7 !important;
			box-shadow: inset 1px 1px 3px #b8b9be, inset -1px -1px 3px #ffffff !important;
		}

		.dataTables_wrapper .dataTables_length select:focus {
			border-color: #21AC4D !important;
			box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff, 0 0 0 3px rgba(33, 172, 77, 0.18) !important;
		}

		/* Hide the rigid desktop table header on mobile */
		#dataTable thead {
			display: none !important;
		}

		/* Reset table display */
		#dataTable,
		#dataTable tbody {
			display: block !important;
			width: 100% !important;
			border: none !important;
		}

		/* Remove DataTables row striping and hover inset box-shadow on cells in mobile */
		#dataTable tbody tr>*,
		#dataTable tbody tr td,
		#dataTable.table-striped tbody tr.odd>*,
		#dataTable.table-striped tbody tr.even>*,
		#dataTable.table-striped tbody tr:nth-of-type(odd)>*,
		#dataTable.table-striped tbody tr:nth-of-type(even)>*,
		table.dataTable.table-striped>tbody>tr:nth-of-type(odd)>*,
		table.dataTable.table-striped>tbody>tr:nth-of-type(even)>*,
		table.dataTable.table-striped>tbody>tr.odd>*,
		table.dataTable.table-striped>tbody>tr.even>*,
		table.dataTable>tbody>tr>*,
		table.dataTable.table-hover>tbody>tr:hover>* {
			box-shadow: none !important;
			background-color: transparent !important;
			background: transparent !important;
		}

		/* Each row becomes a refined Neumorphic Transaction Card */
		#dataTable tbody tr.transaction-row,
		#dataTable tbody tr {
			display: flex !important;
			flex-direction: column !important;
			width: 100% !important;
			box-sizing: border-box !important;
			background: #e6e7ee !important;
			border-radius: 16px !important;
			box-shadow: 2px 3px 6px rgba(184, 185, 190, 0.45), -2px -2px 6px rgba(255, 255, 255, 0.85) !important;
			border: 1px solid rgba(255, 255, 255, 0.7) !important;
			margin-bottom: 0.85rem !important;
			padding: 1rem 1.1rem !important;
			gap: 8px !important;
			transition: transform 0.15s ease, box-shadow 0.15s ease !important;
		}

		#dataTable tbody tr:active {
			transform: scale(0.99) !important;
		}

		/* Hide index on mobile cards */
		#dataTable tbody tr td.cell-index,
		#dataTable tbody tr td:nth-child(1) {
			display: none !important;
		}

		/* Top Row: Date Pill (Left) & Prominent Amount (Right) */
		.tx-card-top {
			display: flex !important;
			align-items: center !important;
			justify-content: space-between !important;
			width: 100% !important;
		}

		#dataTable tbody tr td.cell-date,
		#dataTable tbody tr td:nth-child(2) {
			display: contents !important;
			padding: 0 !important;
			border: none !important;
			background: transparent !important;
		}

		#dataTable tbody tr td.cell-amount,
		#dataTable tbody tr td:nth-child(5) {
			display: contents !important;
			padding: 0 !important;
			border: none !important;
			background: transparent !important;
		}

		/* Date Pill with Calendar Icon */
		.tx-date-pill {
			display: inline-flex !important;
			align-items: center !important;
			gap: 6px !important;
			font-size: 0.76rem !important;
			font-weight: 600 !important;
			color: #475569 !important;
			letter-spacing: -0.01em !important;
		}

		.tx-date-pill i {
			color: #21AC4D !important;
			font-size: 0.82rem !important;
		}

		/* Amount Typography */
		.tx-amount-display {
			font-size: 1.18rem !important;
			font-weight: 800 !important;
			letter-spacing: -0.02em !important;
			line-height: 1 !important;
		}

		.tx-amount-display.is-out {
			color: #e11d48 !important;
		}

		.tx-amount-display.is-in {
			color: #15803d !important;
		}

		/* Middle: Details, Category, and Badges */
		#dataTable tbody tr td.cell-details,
		#dataTable tbody tr td:nth-child(4) {
			display: block !important;
			padding: 0 !important;
			border: none !important;
			background: transparent !important;
			width: 100% !important;
		}

		#dataTable tbody tr td.cell-details .tx-desc {
			font-size: 0.96rem !important;
			font-weight: 700 !important;
			color: #0f172a !important;
			line-height: 1.35 !important;
			margin-bottom: 3px !important;
			letter-spacing: -0.015em !important;
		}

		#dataTable tbody tr td.cell-details .tx-cat {
			font-size: 0.75rem !important;
			color: #64748b !important;
			font-weight: 500 !important;
			margin-bottom: 6px !important;
		}

		/* Neumorphic Out/In and Receipt Badges */
		.tx-tag {
			display: inline-flex !important;
			align-items: center !important;
			padding: 0.2rem 0.55rem !important;
			border-radius: 6px !important;
			font-size: 0.68rem !important;
			font-weight: 700 !important;
			letter-spacing: 0.03em !important;
			text-transform: uppercase !important;
			line-height: 1.2 !important;
		}

		.tx-tag-credit {
			background: rgba(225, 29, 72, 0.08) !important;
			color: #be123c !important;
			border: 1px solid rgba(225, 29, 72, 0.22) !important;
		}

		.tx-tag-debit {
			background: rgba(21, 128, 61, 0.08) !important;
			color: #15803d !important;
			border: 1px solid rgba(21, 128, 61, 0.22) !important;
		}

		.neu-receipt-btn {
			background: #e6e7ee !important;
			border: 1px solid rgba(255, 255, 255, 0.8) !important;
			box-shadow: 1px 1px 3px rgba(184, 185, 190, 0.5), -1px -1px 3px rgba(255, 255, 255, 0.9) !important;
			border-radius: 6px !important;
			padding: 0.2rem 0.55rem !important;
			font-size: 0.68rem !important;
			font-weight: 700 !important;
			color: #334155 !important;
			gap: 4px !important;
		}

		/* Bottom Row: Account Hierarchy (Left) & Running Balance (Right) */
		.tx-card-bottom {
			display: flex !important;
			align-items: center !important;
			justify-content: space-between !important;
			width: 100% !important;
			padding-top: 8px !important;
			margin-top: 2px !important;
			border-top: 1px solid rgba(203, 213, 225, 0.65) !important;
		}

		#dataTable tbody tr td.cell-account,
		#dataTable tbody tr td:nth-child(3) {
			display: contents !important;
			padding: 0 !important;
			border: none !important;
			background: transparent !important;
		}

		#dataTable tbody tr td.cell-balance,
		#dataTable tbody tr td:nth-child(6) {
			display: contents !important;
			padding: 0 !important;
			border: none !important;
			background: transparent !important;
		}

		.tx-account-badge {
			display: inline-flex !important;
			align-items: center !important;
			gap: 6px !important;
			font-size: 0.77rem !important;
			color: #64748b !important;
			font-weight: 500 !important;
		}

		.tx-account-badge i {
			font-size: 0.78rem !important;
			color: #94a3b8 !important;
		}

		.tx-account-badge strong {
			color: #1e293b !important;
			font-weight: 600 !important;
		}

		.tx-balance-display {
			display: inline-flex !important;
			align-items: baseline !important;
			gap: 4px !important;
			font-size: 0.86rem !important;
			font-weight: 700 !important;
			color: #0f172a !important;
		}

		.tx-balance-display .bal-label {
			font-size: 0.67rem !important;
			font-weight: 700 !important;
			color: #64748b !important;
			text-transform: uppercase !important;
			letter-spacing: 0.05em !important;
		}

		/* Handle empty table state */
		#dataTable tbody tr td.dataTables_empty {
			display: block !important;
			text-align: center !important;
			padding: 2rem 1rem !important;
			font-weight: 600 !important;
			color: #64748b !important;
			border: none !important;
		}

		/* Hide duplicate desktop amount and balance cells on mobile cards */
		#dataTable tbody tr td.cell-amount,
		#dataTable tbody tr td.cell-balance {
			display: none !important;
		}

		/* Pagination controls on mobile */
		.dataTables_wrapper .row:last-child {
			display: flex !important;
			flex-direction: column !important;
			align-items: center !important;
			gap: 12px !important;
			margin-top: 1.25rem !important;
			margin-left: 0 !important;
			margin-right: 0 !important;
		}

		.dataTables_wrapper .dataTables_info {
			text-align: center !important;
			font-size: 0.8rem !important;
			font-weight: 600 !important;
			color: #64748b !important;
			padding-top: 0 !important;
			width: 100% !important;
		}

		.dataTables_wrapper .dataTables_paginate {
			display: flex !important;
			justify-content: center !important;
			width: 100% !important;
			padding: 0 !important;
		}

		.dataTables_wrapper .dataTables_paginate .pagination {
			display: flex !important;
			gap: 8px !important;
			justify-content: center !important;
			flex-wrap: wrap !important;
			margin: 0 !important;
		}

		.dataTables_wrapper .dataTables_paginate .page-item .page-link {
			border-radius: 50px !important;
			background: #e6e7ee !important;
			box-shadow: 2px 2px 5px #b8b9be, -2px -2px 5px #ffffff !important;
			border: 1px solid rgba(255, 255, 255, 0.9) !important;
			color: #1e293b !important;
			font-weight: 700 !important;
			font-size: 0.82rem !important;
			padding: 0.45rem 1rem !important;
			transition: all 0.16s ease !important;
		}

		.dataTables_wrapper .dataTables_paginate .page-item.active .page-link {
			background: #21AC4D !important;
			color: #ffffff !important;
			box-shadow: 2px 2px 6px rgba(33, 172, 77, 0.4) !important;
			border-color: #21AC4D !important;
		}

		.dataTables_wrapper .dataTables_paginate .page-item.disabled .page-link {
			opacity: 0.55 !important;
			box-shadow: inset 1px 1px 2px #b8b9be, inset -1px -1px 2px #ffffff !important;
			background: #e6e7ee !important;
			color: #94a3b8 !important;
			cursor: not-allowed !important;
		}
	}

	/* Desktop & Dark Mode Table Styling */
	body.dark-mode .card-transaction-table {
		background-color: #18191c !important;
		border: 1px solid rgba(255, 255, 255, 0.08) !important;
		box-shadow: none !important;
	}

	body.dark-mode .card-transaction-table #dataTable,
	body.dark-mode .card-transaction-table #dataTable thead,
	body.dark-mode .card-transaction-table #dataTable thead th,
	body.dark-mode .card-transaction-table #dataTable tbody,
	body.dark-mode .card-transaction-table #dataTable tbody tr,
	body.dark-mode .card-transaction-table #dataTable tbody tr td {
		background-color: transparent !important;
		background: transparent !important;
		border-color: rgba(255, 255, 255, 0.08) !important;
		box-shadow: none !important;
		color: #cbd5e1 !important;
	}

	body.dark-mode .card-transaction-table #dataTable thead th {
		background-color: #141416 !important;
		color: #94a3b8 !important;
		border-bottom: 2px solid #334155 !important;
		padding: 0.75rem 1rem !important;
	}

	body.dark-mode .card-transaction-table #dataTable tbody tr:hover td {
		background-color: rgba(255, 255, 255, 0.04) !important;
	}

	/* Preserve amount colors in dark mode */
	body.dark-mode #dataTable tbody tr td.cell-amount.text-danger,
	body.dark-mode #dataTable tbody tr td.text-danger,
	body.dark-mode .tx-amount-display.is-out {
		color: #e11d48 !important;
	}

	body.dark-mode #dataTable tbody tr td.cell-amount.text-success,
	body.dark-mode #dataTable tbody tr td.text-success,
	body.dark-mode .tx-amount-display.is-in {
		color: #15803d !important;
	}

	body.dark-mode #dataTable tbody tr td.cell-balance {
		color: #cbd5e1 !important;
	}

	/* Filter dropdown styling - fix arrow positioning */
	#filter-account,
	#filter-sub-account {
		-webkit-appearance: none !important;
		-moz-appearance: none !important;
		appearance: none !important;
		background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23475569'%3E%3Cpath fill-rule='evenodd' d='M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z' clip-rule='evenodd'/%3E%3C/svg%3E") !important;
		background-repeat: no-repeat !important;
		background-position: right 1rem center !important;
		background-size: 1.25rem 1.25rem !important;
		padding-right: 3rem !important;
	}

	/* Dark mode filter bar styling */
	body.dark-mode #filter-account,
	body.dark-mode #filter-sub-account {
		background-color: #141416 !important;
		color: #e2e8f0 !important;
		border-color: rgba(255, 255, 255, 0.08) !important;
		box-shadow: inset 2px 2px 4px rgba(0, 0, 0, 0.3), inset -2px -2px 4px rgba(255, 255, 255, 0.03) !important;
		background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%2394a3b8'%3E%3Cpath fill-rule='evenodd' d='M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z' clip-rule='evenodd'/%3E%3C/svg%3E") !important;
	}

	body.dark-mode #filter-account:focus,
	body.dark-mode #filter-sub-account:focus {
		background-color: #1a2332 !important;
		border-color: #21AC4D !important;
		box-shadow: inset 2px 2px 4px rgba(0, 0, 0, 0.3), inset -2px -2px 4px rgba(255, 255, 255, 0.03), 0 0 0 3px rgba(33, 172, 77, 0.2) !important;
	}

	body.dark-mode #filter-account option,
	body.dark-mode #filter-sub-account option {
		background-color: #141416 !important;
		color: #e2e8f0 !important;
	}

	/* Neumorphic Select2 Search Dropdown Styling inside Modals */
	.modal .select2-container {
		width: 100% !important;
	}

	.modal .select2-container--default .select2-selection--single {
		height: 44px !important;
		background-color: #e6e7ee !important;
		border: 0 !important;
		border-radius: 0.75rem !important;
		box-shadow: inset 2px 2px 5px #b8b9be, inset -3px -3px 7px #FFFFFF !important;
		display: flex !important;
		align-items: center !important;
		padding: 0.5rem 0.85rem !important;
		font-size: 0.92rem !important;
		font-weight: 700 !important;
		color: #0f172a !important;
	}

	.modal .select2-container--default .select2-selection--single .select2-selection__rendered {
		color: #0f172a !important;
		font-weight: 700 !important;
		line-height: normal !important;
		padding-left: 0 !important;
	}

	.modal .select2-container--default .select2-selection--single .select2-selection__arrow {
		height: 44px !important;
		top: 0 !important;
		right: 12px !important;
	}

	.modal .select2-dropdown {
		border: 1px solid rgba(255, 255, 255, 0.8) !important;
		border-radius: 0.85rem !important;
		background-color: #e6e7ee !important;
		box-shadow: 0 12px 28px -4px rgba(15, 23, 42, 0.22), 4px 4px 10px #b8b9be, -4px -4px 10px #ffffff !important;
		z-index: 99999 !important;
		overflow: hidden !important;
		padding: 6px !important;
	}

	.modal .select2-container--default .select2-search--dropdown {
		padding: 6px !important;
	}

	.modal .select2-container--default .select2-search--dropdown .select2-search__field {
		border-radius: 0.6rem !important;
		background-color: #e6e7ee !important;
		border: 1px solid #D1D9E6 !important;
		box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff !important;
		color: #0f172a !important;
		font-weight: 600 !important;
		padding: 7px 12px !important;
		outline: none !important;
	}

	.modal .select2-container--default .select2-results__option {
		border-radius: 0.5rem !important;
		padding: 7px 12px !important;
		font-weight: 600 !important;
		font-size: 0.9rem !important;
		color: #334155 !important;
	}

	.modal .select2-container--default .select2-results__option[aria-selected="true"] {
		background-color: rgba(33, 172, 77, 0.12) !important;
		color: #15803d !important;
		font-weight: 700 !important;
		box-shadow: none !important;
	}

	.modal .select2-container--default .select2-results__option--highlighted[aria-selected] {
		background-color: #21AC4D !important;
		color: #ffffff !important;
		box-shadow: none !important;
	}

	/* Dark mode for Select2 in modal */
	body.dark-mode .modal .select2-container--default .select2-selection--single {
		background-color: #141416 !important;
		box-shadow: inset 2px 2px 4px rgba(0, 0, 0, 0.5), inset -2px -2px 4px rgba(255, 255, 255, 0.05) !important;
		color: #f8fafc !important;
		border: 1px solid rgba(255, 255, 255, 0.08) !important;
	}

	body.dark-mode .modal .select2-container--default .select2-selection--single .select2-selection__rendered {
		color: #f8fafc !important;
	}

	body.dark-mode .modal .select2-dropdown {
		background-color: #18191c !important;
		border: 1px solid rgba(255, 255, 255, 0.08) !important;
		box-shadow: 0 14px 28px rgba(0, 0, 0, 0.5) !important;
	}

	body.dark-mode .modal .select2-container--default .select2-search--dropdown .select2-search__field {
		background-color: #141416 !important;
		border: 1px solid rgba(255, 255, 255, 0.08) !important;
		box-shadow: inset 2px 2px 4px rgba(0, 0, 0, 0.4), inset -1px -1px 2px rgba(255, 255, 255, 0.05) !important;
		color: #f8fafc !important;
	}

	body.dark-mode .modal .select2-container--default .select2-results__option {
		color: #cbd5e1 !important;
		background-color: transparent !important;
	}

	/* Remove that white background when choosing another option */
	body.dark-mode .modal .select2-container--default .select2-results__option[aria-selected="true"] {
		background-color: transparent !important;
		color: #21AC4D !important;
		font-weight: 700 !important;
		box-shadow: none !important;
	}

	body.dark-mode .modal .select2-container--default .select2-results__option[aria-selected="true"]:not(.select2-results__option--highlighted) {
		background-color: transparent !important;
		color: #21AC4D !important;
		font-weight: 700 !important;
		box-shadow: none !important;
	}

	body.dark-mode .modal .select2-container--default .select2-results__option--highlighted[aria-selected] {
		background-color: #21AC4D !important;
		color: #ffffff !important;
		box-shadow: none !important;
	}

	/* Action Column & Button Styles */
	#dataTable tbody tr td.cell-action {
		text-align: center !important;
		vertical-align: middle !important;
		white-space: nowrap !important;
	}

	@media (max-width: 768px) {
		#dataTable tbody tr td.cell-action {
			display: flex !important;
			align-items: center !important;
			justify-content: flex-end !important;
			padding: 8px 0 0 0 !important;
			border-top: 1px dashed rgba(203, 213, 225, 0.7) !important;
			background: transparent !important;
			width: 100% !important;
			margin-top: 4px !important;
			gap: 8px !important;
		}

		body.dark-mode #dataTable tbody tr td.cell-action {
			border-top-color: #334155 !important;
		}
	}
</style>
<div class="section bg-primary text-dark section-lg py-4 py-md-5">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-12">

				<!-- Module Header Title & Action Bar -->
				<div class="mb-4">
					<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between">
						<div>
							<h1 class="h3 font-weight-bold text-dark mb-1">Transaction Page</h1>
							<p class="text-gray-500 mb-0 font-weight-normal">Overview of financial activity across your
								accounts and sub-accounts</p>
						</div>
						<?php if (canUser('transaction_add')): ?>
						<div class="mt-3 mt-md-0">
							<button
								class="btn btn-primary btn-pill shadow-soft border-light px-4 py-2 font-weight-bold d-inline-flex align-items-center neu-btn-press"
								type="button" id="btn-add-transaction-modal">
								<span class="fas fa-plus mr-2 text-primary-dark"></span> Add Transaction
							</button>
						</div>
						<?php endif; ?>
					</div>
				</div>

				<!-- Summary KPI Cards -->
				<div class="row mb-4">

					<!-- Inflow Card (Dark Emerald Gradient) -->
					<div class="col-12 col-md-4 mb-3 mb-md-0">
						<div class="card border-0 rounded-2xl p-4 position-relative text-white overflow-hidden shadow-lg h-100 kpi-card-animate kpi-inflow-card"
							style="background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #022c22 100%) !important; background-color: #064e3b !important; box-shadow: 0 10px 25px -5px rgba(6, 78, 59, 0.4) !important;">
							<div class="d-flex align-items-center justify-content-between mb-3">
								<span class="uppercase tracking-wider text-xs"
									style="font-size: 0.72rem; color: #6ee7b7 !important; font-weight: 600;">TOTAL
									INFLOW
									(<strong class="text-white font-weight-black"
										style="font-size: 0.88rem; letter-spacing: 0.05em; color: #ffffff !important;">DEBITS</strong>)</span>
								<div class="d-flex align-items-center justify-content-center rounded-circle"
									style="width: 32px; height: 32px; background: rgba(255,255,255,0.15);">
									<i class="fas fa-arrow-down text-white"
										style="font-size: 0.95rem; color: #ffffff !important;"></i>
								</div>
							</div>
							<div class="mt-auto">
								<h3 class="font-weight-black mb-0 font-fira-code text-white" id="stat-inflow"
									style="font-size: 1.5rem; color: #ffffff !important;">+₱0.00</h3>
							</div>
						</div>
					</div>

					<!-- Outflow Card (Dark Ruby/Crimson Gradient) -->
					<div class="col-12 col-md-4 mb-3 mb-md-0">
						<div class="card border-0 rounded-2xl p-4 position-relative text-white overflow-hidden shadow-lg h-100 kpi-card-animate kpi-outflow-card"
							style="background: linear-gradient(135deg, #7f1d1d 0%, #b91c1c 50%, #450a0a 100%) !important; background-color: #7f1d1d !important; box-shadow: 0 10px 25px -5px rgba(127, 29, 29, 0.4) !important;">
							<div class="d-flex align-items-center justify-content-between mb-3">
								<span class="uppercase tracking-wider text-xs"
									style="font-size: 0.72rem; color: #fca5a5 !important; font-weight: 600;">TOTAL
									OUTFLOW
									(<strong class="text-white font-weight-black"
										style="font-size: 0.88rem; letter-spacing: 0.05em; color: #ffffff !important;">CREDITS</strong>)</span>
								<div class="d-flex align-items-center justify-content-center rounded-circle"
									style="width: 32px; height: 32px; background: rgba(255,255,255,0.15);">
									<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 16 16"
										fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round"
										stroke-linejoin="round">
										<path d="m3.75 7.25l4.5-4.5l4.5 4.5m-4.5 6V2.75" />
									</svg>
								</div>
							</div>
							<div class="mt-auto">
								<h3 class="font-weight-black mb-0 font-fira-code text-white" id="stat-outflow"
									style="font-size: 1.5rem; color: #ffffff !important;">-₱0.00</h3>
							</div>
						</div>
					</div>

					<!-- Net Balance Card (Dark Royal Navy/Indigo Gradient) -->
					<div class="col-12 col-md-4">
						<div class="card border-0 rounded-2xl p-4 position-relative text-white overflow-hidden shadow-lg h-100 kpi-card-animate kpi-balance-card"
							style="background: linear-gradient(135deg, #1e1b4b 0%, #178338 50%, #0f172a 100%) !important; background-color: #1e1b4b !important; box-shadow: 0 10px 25px -5px rgba(30, 27, 75, 0.4) !important;">
							<div class="d-flex align-items-center justify-content-between mb-3">
								<span class="font-weight-black uppercase tracking-wider text-xs"
									style="font-size: 0.72rem; color: #a5b4fc !important;">NET LEDGER BALANCE</span>
								<div class="d-flex align-items-center justify-content-center rounded-circle"
									style="width: 32px; height: 32px; background: rgba(255,255,255,0.15);">
									<i class="fas fa-wallet text-white"
										style="font-size: 0.95rem; color: #ffffff !important;"></i>
								</div>
							</div>
							<div class="mt-auto">
								<h3 class="font-weight-black mb-0 font-fira-code text-white" id="stat-net-balance"
									style="font-size: 1.5rem; color: #ffffff !important;">₱0.00</h3>
							</div>
						</div>
					</div>

				</div>

				<!-- Account & Sub-Account Filter Bar -->
				<div class="card bg-primary border-light shadow-soft rounded-2xl p-3 mb-4">
					<div class="row align-items-center">
						<div class="col-12 col-md-6 mb-3 mb-md-0">
							<label class="font-weight-bold text-dark mb-2 d-flex align-items-center"
								style="font-size: 0.88rem;">
								<i class="fas fa-wallet text-success mr-2"></i> Filter by Account
							</label>
							<select id="filter-account"
								class="form-control form-control-lg shadow-inset border-light rounded-pill">
								<option value="all">All Accounts</option>
							</select>
						</div>
						<div class="col-12 col-md-6">
							<label class="font-weight-bold text-dark mb-2 d-flex align-items-center"
								style="font-size: 0.88rem;">
								<i class="fas fa-layer-group text-success mr-2"></i> Filter by Sub-Account
							</label>
							<select id="filter-sub-account"
								class="form-control form-control-lg shadow-inset border-light rounded-pill">
								<option value="all">All Sub-Accounts</option>
							</select>
						</div>
					</div>
				</div>

				<!-- Master Transactions Data Table -->
				<div class="card bg-primary border-light shadow-soft rounded-2xl p-4 card-transaction-table">
					<div class="table-responsive-sm">
						<table id="dataTable" class="table table-striped w-100 align-items-center">
							<thead>
								<tr>
									<th class="border-0 rounded-start">#</th>
									<th class="border-0">Date</th>
									<th class="border-0">Account & Sub-Account</th>
									<th class="border-0">Details & Category</th>
									<th class="border-0">Amount</th>
									<th class="border-0">Running Balance</th>
									<th class="border-0 rounded-end text-center" style="width: 100px;">Action</th>
								</tr>
							</thead>
							<tbody>
							</tbody>
						</table>
					</div>
				</div>

			</div>
		</div>
	</div>

	<script>
		window.WEB_ROOT = "<?= WEB_ROOT; ?>";
		window.canUserEditTx = <?= canUser('transaction_edit') ? 'true' : 'false'; ?>;
		window.canUserDeleteTx = <?= canUser('transaction_delete') ? 'true' : 'false'; ?>;
		window.canUserDeleteTransfer = <?= canUser('transfer_delete') ? 'true' : 'false'; ?>;

		document.addEventListener("DOMContentLoaded", function () {
			// Add Transaction Modal Trigger with Tactile Press Animation (/animate)
			$('#btn-add-transaction-modal').on('click', function (e) {
				e.preventDefault();
				const $btn = $(this);
				$btn.addClass('pressed');
				setTimeout(function () {
					$btn.removeClass('pressed');
					$('#modal-transaction').modal('show');
				}, 130);
			});
		});
	</script>
	<script src="<?= WEB_ROOT; ?>assets/js/imageViewer.js"></script>
	<script src="<?= WEB_ROOT; ?>assets/js/formatNumber.js"></script>
	<script src="<?= WEB_ROOT; ?>assets/js/setupValidation.js"></script>
	<script src="<?= WEB_ROOT; ?>assets/js/sweetAlert.js?v=<?= APP_VERSION; ?>"></script>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
			let accountsData = [];
			let currentAccountId = sessionStorage.getItem('a_id') || 'all';
			let currentSubAccountId = sessionStorage.getItem('sa_id') || 'all';

			// Handle full dropzone attachment preview & click-to-enlarge viewer
			function handleFilePreview(inputId, previewId, modalSelector = '#modal-transaction') {
				const fileInput = document.getElementById(inputId);
				const previewContainer = document.getElementById(previewId);
				if (!fileInput || !previewContainer) return function () { };

				const dropzone = fileInput.closest('.custom-file-dropzone');
				const dropzoneContent = dropzone ? dropzone.querySelector('.dropzone-content') : null;

				function resetDropzone() {
					fileInput.value = '';
					previewContainer.innerHTML = '';
					if (dropzone) {
						dropzone.classList.remove('has-preview');
						dropzone.style.padding = '';
						dropzone.style.border = '';
					}
					if (dropzoneContent) dropzoneContent.style.display = 'block';
				}

				fileInput.addEventListener('change', function () {
					previewContainer.innerHTML = '';
					const files = Array.from(this.files);

					if (files.length === 0) {
						resetDropzone();
						return;
					}

					if (dropzoneContent) dropzoneContent.style.display = 'none';
					if (dropzone) {
						dropzone.classList.add('has-preview');
						dropzone.style.padding = '0';
					}

					// Single file upload (standard receipt attachment)
					if (files.length === 1) {
						const file = files[0];
						if (file.type.startsWith('image/')) {
							const reader = new FileReader();
							reader.onload = function (e) {
								const coverWrapper = document.createElement('div');
								coverWrapper.className = 'dropzone-cover-wrapper position-relative w-100';
								coverWrapper.innerHTML = `
									<img src="${e.target.result}" class="dropzone-cover-img" alt="Attached Document" title="Click to view full image">
									
									<div class="dropzone-actions-bar position-absolute d-flex align-items-center" style="top: 10px; right: 10px; gap: 8px; z-index: 25;">
										<button type="button" class="btn-dropzone-action btn-dropzone-preview" title="View Fullscreen">
											<i class="fas fa-expand-alt mr-1"></i> Preview
										</button>
										<button type="button" class="btn-dropzone-action btn-dropzone-remove" title="Remove attachment">
											<i class="fas fa-trash-alt mr-1"></i> Remove
										</button>
									</div>

									<div class="dropzone-bottom-bar pointer-events-none">
										<div class="d-flex align-items-center text-truncate text-white font-weight-bold" style="font-size: 0.8rem; max-width: 75%;">
											<i class="fas fa-image text-success mr-2"></i>
											<span class="text-truncate" title="${file.name}">${file.name}</span>
											<span class="ml-2 font-weight-normal text-white-50" style="font-size: 0.72rem;">(${(file.size / 1024).toFixed(1)} KB)</span>
										</div>
										<span class="text-white-50 text-xs d-flex align-items-center"><i class="fas fa-search-plus mr-1"></i> Expand</span>
									</div>
								`;

								// Click anywhere on the cover image opens fullscreen viewer
								coverWrapper.querySelector('.dropzone-cover-img').addEventListener('click', function (evt) {
									evt.stopPropagation();
									if (typeof openViewer === 'function') {
										openViewer(e.target.result);
									}
								});

								// Preview action button
								coverWrapper.querySelector('.btn-dropzone-preview').addEventListener('click', function (evt) {
									evt.stopPropagation();
									if (typeof openViewer === 'function') {
										openViewer(e.target.result);
									}
								});

								// Remove action button
								coverWrapper.querySelector('.btn-dropzone-remove').addEventListener('click', function (evt) {
									evt.stopPropagation();
									resetDropzone();
								});

								previewContainer.appendChild(coverWrapper);
							};
							reader.readAsDataURL(file);
						} else {
							// Single Document (e.g. PDF)
							let iconClass = 'fa-file-alt text-secondary';
							if (file.type === 'application/pdf') iconClass = 'fa-file-pdf text-danger';

							const docWrapper = document.createElement('div');
							docWrapper.className = 'position-relative w-100 d-flex align-items-center justify-content-between p-3';
							docWrapper.style.cssText = 'height: 120px; background: #e6e7ee; border-radius: calc(1rem - 2px);';
							docWrapper.innerHTML = `
								<div class="d-flex align-items-center" style="max-width: 70%;">
									<div class="rounded-circle d-flex align-items-center justify-content-center mr-3 shadow-soft" style="width: 48px; height: 48px; background: #e6e7ee; flex-shrink: 0;">
										<i class="fas ${iconClass}" style="font-size: 1.5rem;"></i>
									</div>
									<div class="text-left overflow-hidden">
										<div class="font-weight-bold text-dark text-xs text-truncate" title="${file.name}">${file.name}</div>
										<span class="text-muted text-xs">${(file.size / 1024).toFixed(1)} KB</span>
									</div>
								</div>
								<div>
									<button type="button" class="btn-dropzone-action btn-dropzone-remove" title="Remove attachment">
										<i class="fas fa-trash-alt mr-1"></i> Remove
									</button>
								</div>
							`;

							docWrapper.querySelector('.btn-dropzone-remove').addEventListener('click', function (evt) {
								evt.stopPropagation();
								resetDropzone();
							});

							previewContainer.appendChild(docWrapper);
						}
					} else {
						// Multiple files uploaded
						const gridWrapper = document.createElement('div');
						gridWrapper.className = 'position-relative w-100 p-2';
						gridWrapper.style.cssText = 'display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 8px; max-height: 220px; overflow-y: auto; background: #0f172a; border-radius: calc(1rem - 2px);';

						const clearAllBar = document.createElement('div');
						clearAllBar.className = 'w-100 text-right mb-1';
						clearAllBar.style.gridColumn = '1 / -1';
						clearAllBar.innerHTML = `
							<button type="button" class="btn-dropzone-action btn-dropzone-remove py-1 px-3" style="font-size: 0.7rem;">
								<i class="fas fa-trash-alt mr-1"></i> Clear All (${files.length})
							</button>
						`;
						clearAllBar.querySelector('button').addEventListener('click', function (evt) {
							evt.stopPropagation();
							resetDropzone();
						});
						gridWrapper.appendChild(clearAllBar);

						files.forEach((file) => {
							const itemCard = document.createElement('div');
							itemCard.className = 'position-relative overflow-hidden rounded-xl';
							itemCard.style.cssText = 'height: 120px; background: #1e293b;';

							if (file.type.startsWith('image/')) {
								const reader = new FileReader();
								reader.onload = function (e) {
									itemCard.innerHTML = `
										<img src="${e.target.result}" class="w-100 h-100 dropzone-cover-img" style="object-fit: cover; cursor: pointer;">
										<div class="position-absolute d-flex align-items-center justify-content-between w-100 px-2 pb-1" style="bottom: 0; left: 0; z-index: 20; background-color: rgba(15, 23, 42, 0.88); pointer-events: none;">
											<span class="text-truncate text-white text-xs font-weight-bold" style="max-width: 90px;" title="${file.name}">${file.name}</span>
											<i class="fas fa-search-plus text-white-50 text-xs"></i>
										</div>
									`;
									itemCard.querySelector('.dropzone-cover-img').addEventListener('click', function (evt) {
										evt.stopPropagation();
										if (typeof openViewer === 'function') {
											openViewer(e.target.result);
										}
									});
								};
								reader.readAsDataURL(file);
							} else {
								let iconClass = 'fa-file-alt text-secondary';
								if (file.type === 'application/pdf') iconClass = 'fa-file-pdf text-danger';

								itemCard.innerHTML = `
									<div class="d-flex flex-column align-items-center justify-content-center h-100 p-2 text-center" style="background: #e6e7ee;">
										<i class="fas ${iconClass} mb-1" style="font-size: 1.5rem;"></i>
										<span class="text-truncate text-dark text-xs font-weight-bold w-100" title="${file.name}">${file.name}</span>
										<span class="text-muted text-xs">${(file.size / 1024).toFixed(1)} KB</span>
									</div>
								`;
							}
							gridWrapper.appendChild(itemCard);
						});

						previewContainer.appendChild(gridWrapper);
					}
				});

				// Reset dropzone whenever modal is closed
				if (window.$ && modalSelector && $(modalSelector).length) {
					$(modalSelector).on('hidden.bs.modal', function () {
						resetDropzone();
					});
				}

				return resetDropzone;
			}

			handleFilePreview('transactionAttachment', 'transactionPreview', '#modal-transaction');
			const resetEditDropzone = handleFilePreview('editTransactionAttachment', 'editTransactionPreview', '#modal-edit-transaction');

			// Set default transaction date to today (YYYY-MM-DD)
			const today = new Date();
			const month = String(today.getMonth() + 1).padStart(2, '0');
			const day = String(today.getDate()).padStart(2, '0');
			const year = today.getFullYear();
			const todayFormatted = `${year}-${month}-${day}`;
			if (document.getElementById('transactionDate')) {
				document.getElementById('transactionDate').value = todayFormatted;
			}

			// Prevent Bootstrap 4 modal from stealing focus from Select2 search input
			if (window.$ && $.fn.modal && $.fn.modal.Constructor) {
				$.fn.modal.Constructor.prototype._enforceFocus = function () { };
			}

			// Load Category Options for Modal (with Select2 searchable dropdown)
			function loadCategoryOptions(targetSelect = '#transactionCategory', selectedId = null, modalParent = '#modal-transaction') {
				return fetch('process.php?action=categories')
					.then(res => res.json())
					.then(res => {
						const select = $(targetSelect);
						if (!select.length) return res.data;

						select.html('<option value="" disabled selected>Choose category...</option>');
						if (res.status && Array.isArray(res.data)) {
							res.data.forEach(cat => {
								const isSelected = (selectedId && selectedId == cat.c_id) ? ' selected' : '';
								select.append(`<option value="${cat.c_id}"${isSelected}>${cat.category_name}</option>`);
							});
						}
						if (selectedId) {
							select.val(selectedId);
						}
						if ($.fn.select2) {
							if (select.hasClass('select2-hidden-accessible')) {
								select.select2('destroy');
							}
							select.select2({
								dropdownParent: $(modalParent),
								width: '100%',
								placeholder: 'Search category...'
							});
						}
						return res.data;
					})
					.catch(err => console.error('Error loading category options:', err));
			}
			loadCategoryOptions();

			// Load Account and Sub-Account options
			function loadAccountOptions() {
				fetch('process.php?action=fetch_account_options')
					.then(res => res.json())
					.then(res => {
						if (res.status && Array.isArray(res.data)) {
							accountsData = res.data;
							populateFilterDropdowns();
							syncModalHiddenInputs();
						}
					})
					.catch(err => console.error('Error loading account options:', err));
			}

			// Populate Account & Sub-Account Filter Dropdowns
			function populateFilterDropdowns() {
				const accountSelect = $('#filter-account');
				const subAccountSelect = $('#filter-sub-account');

				// Populate accounts dropdown
				accountSelect.html('<option value="all">All Accounts</option>');
				accountsData.forEach(acc => {
					accountSelect.append(`<option value="${acc.a_id}">${acc.account_name}</option>`);
				});

				// Set saved value from sessionStorage
				if (currentAccountId && currentAccountId !== 'all') {
					accountSelect.val(currentAccountId);
				}

				// Populate sub-accounts based on selected account
				updateSubAccountOptions();
				syncAddButtonVisibility();
			}

			// Dynamically toggle Add Transaction button depending on whether selected account allows adding
			function syncAddButtonVisibility() {
				const selectedAccountId = $('#filter-account').val();
				const $btnWrapper = $('#btn-add-transaction-modal').closest('div');
				if (selectedAccountId && selectedAccountId !== 'all') {
					const selectedAccount = accountsData.find(a => a.a_id == selectedAccountId);
					if (selectedAccount && selectedAccount.can_add === false) {
						$btnWrapper.hide();
						return;
					}
				} else if (accountsData.length > 0) {
					const hasAnyAddAccess = accountsData.some(a => a.can_add !== false);
					if (!hasAnyAddAccess) {
						$btnWrapper.hide();
						return;
					}
				}
				$btnWrapper.show();
			}

			// Update Sub-Account dropdown based on selected account
			function updateSubAccountOptions() {
				const subAccountSelect = $('#filter-sub-account');
				const selectedAccountId = $('#filter-account').val();

				subAccountSelect.html('<option value="all">All Sub-Accounts</option>');

				if (selectedAccountId === 'all') {
					// Show all sub-accounts from all accounts
					accountsData.forEach(acc => {
						if (Array.isArray(acc.sub_accounts) && acc.sub_accounts.length > 0) {
							acc.sub_accounts.forEach(sa => {
								subAccountSelect.append(`<option value="${sa.sa_id}">${acc.account_name} / ${sa.sub_account_name}</option>`);
							});
						}
					});
				} else {
					// Show only sub-accounts from selected account
					const selectedAccount = accountsData.find(a => a.a_id == selectedAccountId);
					if (selectedAccount && Array.isArray(selectedAccount.sub_accounts)) {
						selectedAccount.sub_accounts.forEach(sa => {
							subAccountSelect.append(`<option value="${sa.sa_id}">${sa.sub_account_name}</option>`);
						});
					}
				}

				// Set saved value from sessionStorage
				if (currentSubAccountId && currentSubAccountId !== 'all') {
					subAccountSelect.val(currentSubAccountId);
				}
			}

			// Account filter change handler
			$('#filter-account').on('change', function () {
				currentAccountId = $(this).val();
				sessionStorage.setItem('a_id', currentAccountId);

				// Reset sub-account filter when account changes
				currentSubAccountId = 'all';
				sessionStorage.setItem('sa_id', 'all');

				updateSubAccountOptions();
				syncAddButtonVisibility();
				loadTransactionTable();
			});

			// Sub-Account filter change handler
			$('#filter-sub-account').on('change', function () {
				currentSubAccountId = $(this).val();
				sessionStorage.setItem('sa_id', currentSubAccountId);
				loadTransactionTable();
			});

			function syncModalHiddenInputs() {
				const hiddenA = document.getElementById('transaction-a-id');
				const hiddenSa = document.getElementById('transaction-sa-id');

				// Get values from visible modal dropdowns if they exist
				const modalAccountSelect = document.getElementById('modal-transaction-account');
				const modalSubAccountSelect = document.getElementById('modal-transaction-sub-account');

				let targetAId = modalAccountSelect ? modalAccountSelect.value : currentAccountId;
				let targetSaId = modalSubAccountSelect ? modalSubAccountSelect.value : currentSubAccountId;

				// If no account selected or 'all', use filter or first account
				if (!targetAId || targetAId === 'all') {
					const filterVal = $('#filter-account').val();
					if (filterVal && filterVal !== 'all') {
						targetAId = filterVal;
					} else if (currentAccountId && currentAccountId !== 'all') {
						targetAId = currentAccountId;
					} else if (accountsData.length > 0) {
						targetAId = accountsData[0].a_id;
					}
				}

				// If no sub-account selected or 'all', use filter or first sub-account
				if (!targetSaId || targetSaId === 'all') {
					const filterSubVal = $('#filter-sub-account').val();
					if (filterSubVal && filterSubVal !== 'all') {
						targetSaId = filterSubVal;
					} else if (currentSubAccountId && currentSubAccountId !== 'all') {
						targetSaId = currentSubAccountId;
					} else if (accountsData.length > 0) {
						const targetAcc = accountsData.find(a => a.a_id == targetAId) || accountsData[0];
						if (targetAcc && Array.isArray(targetAcc.sub_accounts) && targetAcc.sub_accounts.length > 0) {
							targetSaId = targetAcc.sub_accounts[0].sa_id;
						}
					}
				}

				if (hiddenA) hiddenA.value = targetAId || '';
				if (hiddenSa) hiddenSa.value = targetSaId || '';
			}

			// Populate modal account and sub-account dropdowns (if present)
			function populateModalDropdowns() {
				const modalAccountSelect = $('#modal-transaction-account');
				const modalSubAccountSelect = $('#modal-transaction-sub-account');

				if (!modalAccountSelect.length) {
					syncModalHiddenInputs();
					return;
				}

				// Populate accounts
				modalAccountSelect.html('<option value="" disabled selected>Select account...</option>');
				accountsData.forEach(acc => {
					const disabledAttr = (acc.can_add === false) ? 'disabled' : '';
					const suffix = (acc.can_add === false) ? ' (View Only)' : '';
					modalAccountSelect.append(`<option value="${acc.a_id}" ${disabledAttr}>${acc.account_name}${suffix}</option>`);
				});

				// Pre-select based on filter (if specific account is selected)
				if (currentAccountId && currentAccountId !== 'all') {
					modalAccountSelect.val(currentAccountId);
				} else if (accountsData.length > 0) {
					modalAccountSelect.val(accountsData[0].a_id);
				}

				// Update sub-accounts based on selected account
				updateModalSubAccounts();
			}

			// Update modal sub-account dropdown based on selected account
			function updateModalSubAccounts() {
				const modalAccountSelect = $('#modal-transaction-account');
				const modalSubAccountSelect = $('#modal-transaction-sub-account');
				if (!modalAccountSelect.length) {
					syncModalHiddenInputs();
					return;
				}
				const selectedAccountId = modalAccountSelect.val();

				modalSubAccountSelect.html('<option value="" disabled selected>Select sub-account...</option>');

				if (selectedAccountId) {
					const selectedAccount = accountsData.find(a => a.a_id == selectedAccountId);
					if (selectedAccount && Array.isArray(selectedAccount.sub_accounts)) {
						selectedAccount.sub_accounts.forEach(sa => {
							modalSubAccountSelect.append(`<option value="${sa.sa_id}">${sa.sub_account_name}</option>`);
						});

						// Pre-select based on filter (if specific sub-account is selected and it belongs to this account)
						if (currentSubAccountId && currentSubAccountId !== 'all') {
							const hasSubAccount = selectedAccount.sub_accounts.some(sa => sa.sa_id == currentSubAccountId);
							if (hasSubAccount) {
								modalSubAccountSelect.val(currentSubAccountId);
							} else if (selectedAccount.sub_accounts.length > 0) {
								modalSubAccountSelect.val(selectedAccount.sub_accounts[0].sa_id);
							}
						} else if (selectedAccount.sub_accounts.length > 0) {
							modalSubAccountSelect.val(selectedAccount.sub_accounts[0].sa_id);
						}
					}
				}

				syncModalHiddenInputs();
			}

			// Modal account change handler
			$(document).on('change', '#modal-transaction-account', function () {
				updateModalSubAccounts();
			});

			// Modal sub-account change handler
			$(document).on('change', '#modal-transaction-sub-account', function () {
				syncModalHiddenInputs();
			});

			// Ensure clicking or focusing Date input opens the native date picker
			$(document).on('click focus', '#transactionDate', function () {
				try {
					if (typeof this.showPicker === 'function') {
						this.showPicker();
					}
				} catch (e) { }
			});

			// Sync hidden parameters before form submission
			$('#form').on('submit', function () {
				syncModalHiddenInputs();
			});

			$('#modal-transaction').on('show.bs.modal', function () {
				syncModalHiddenInputs();
				if ($('#modal-transaction-account').length) {
					populateModalDropdowns();
				}
				loadCategoryOptions();
			});

			function loadTransactionTable() {
				if ($.fn.DataTable.isDataTable('#dataTable')) {
					$('#dataTable').DataTable().clear().destroy();
				}

				// Render skeleton loading shimmer placeholders
				document.getElementById('stat-inflow').innerHTML = '<span class="skeleton-line" style="width: 90px; height: 1.5rem;"></span>';
				document.getElementById('stat-outflow').innerHTML = '<span class="skeleton-line" style="width: 90px; height: 1.5rem;"></span>';
				document.getElementById('stat-net-balance').innerHTML = '<span class="skeleton-line" style="width: 90px; height: 1.5rem;"></span>';

				const tbody = $('#dataTable tbody');
				tbody.html(`
				<tr class="transaction-row">
					<td class="cell-index"><span class="skeleton-dark-line" style="width: 18px;"></span></td>
					<td class="cell-date"><span class="skeleton-dark-line" style="width: 75px;"></span></td>
					<td class="cell-account"><span class="skeleton-dark-line" style="width: 140px;"></span></td>
					<td class="cell-details"><span class="skeleton-dark-line" style="width: 170px;"></span></td>
					<td class="cell-amount"><span class="skeleton-dark-line" style="width: 70px;"></span></td>
					<td class="cell-balance"><span class="skeleton-dark-line" style="width: 85px;"></span></td>
					<td class="cell-action text-center"><span class="skeleton-dark-line" style="width: 50px;"></span></td>
				</tr>
				<tr class="transaction-row">
					<td class="cell-index"><span class="skeleton-dark-line" style="width: 18px;"></span></td>
					<td class="cell-date"><span class="skeleton-dark-line" style="width: 75px;"></span></td>
					<td class="cell-account"><span class="skeleton-dark-line" style="width: 140px;"></span></td>
					<td class="cell-details"><span class="skeleton-dark-line" style="width: 170px;"></span></td>
					<td class="cell-amount"><span class="skeleton-dark-line" style="width: 70px;"></span></td>
					<td class="cell-balance"><span class="skeleton-dark-line" style="width: 85px;"></span></td>
					<td class="cell-action text-center"><span class="skeleton-dark-line" style="width: 50px;"></span></td>
				</tr>
				<tr class="transaction-row">
					<td class="cell-index"><span class="skeleton-dark-line" style="width: 18px;"></span></td>
					<td class="cell-date"><span class="skeleton-dark-line" style="width: 75px;"></span></td>
					<td class="cell-account"><span class="skeleton-dark-line" style="width: 140px;"></span></td>
					<td class="cell-details"><span class="skeleton-dark-line" style="width: 170px;"></span></td>
					<td class="cell-amount"><span class="skeleton-dark-line" style="width: 70px;"></span></td>
					<td class="cell-balance"><span class="skeleton-dark-line" style="width: 85px;"></span></td>
					<td class="cell-action text-center"><span class="skeleton-dark-line" style="width: 50px;"></span></td>
				</tr>
			`);

				const aId = currentAccountId || 'all';
				const saId = currentSubAccountId || 'all';
				const type = 'all';

				fetch(`process.php?action=fetch_transaction&a_id=${encodeURIComponent(aId)}&sa_id=${encodeURIComponent(saId)}&type=${encodeURIComponent(type)}`)
					.then(response => response.json())
					.then(res => {
						setTimeout(() => {
							tbody.empty();

							let transactions = [];
							if (res.status && Array.isArray(res.data)) {
								transactions = res.data;
							} else if (Array.isArray(res)) {
								transactions = res; // fallback
							}

							// Update Summary KPI Metrics with smooth crossfade (/animate)
							if (res.summary) {
								const inEl = document.getElementById('stat-inflow');
								const outEl = document.getElementById('stat-outflow');
								const netEl = document.getElementById('stat-net-balance');

								if (inEl) {
									inEl.className = 'font-weight-black mb-0 font-fira-code text-white content-fade-in';
									inEl.textContent = '+₱' + Number(res.summary.total_inflow).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
								}
								if (outEl) {
									outEl.className = 'font-weight-black mb-0 font-fira-code text-white content-fade-in';
									outEl.textContent = '-₱' + Number(res.summary.total_outflow).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
								}
								if (netEl) {
									netEl.className = 'font-weight-black mb-0 font-fira-code text-white content-fade-in';
									const netVal = Number(res.summary.net_balance);
									netEl.textContent = (netVal < 0 ? '-₱' : '₱') + Math.abs(netVal).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
								}
							}

							if (transactions.length > 0) {
								let balance = 0;
								// Step 1: Compute running balance chronologically
								const calculatedRows = transactions.map((transaction) => {
									const amount = Number(transaction.amount || 0);
									const isOut = transaction.type == 1;
									if (isOut) {
										balance -= amount;
									} else {
										balance += amount;
									}
									return {
										transaction: transaction,
										amount: amount,
										isOut: isOut,
										runningBalance: balance
									};
								});

								// Step 2: Reverse array so newest entries show at top
								const reversedRows = calculatedRows.reverse();

								reversedRows.forEach((row, index) => {
									const t = row.transaction;
									const accLabel = t.account_name ? `${$('<span>').text(t.account_name).html()} <span class="text-gray-400">/</span> <strong class="text-dark">${$('<span>').text(t.sub_account_name || '').html()}</strong>` : '-';

									let attachmentBadge = '';
									if (t.attachments && t.attachments.length > 0) {
										const count = t.attachments.length;
										const firstImg = t.attachments[0];
										const attachmentsJson = encodeURIComponent(JSON.stringify(t.attachments));
										attachmentBadge = `
											<button type="button" class="neu-receipt-btn ml-1" data-attachments="${attachmentsJson}" data-url="${firstImg.url}" data-ext="${firstImg.ext}" title="View ${count} Receipt(s)">
												<i class="fas fa-receipt mr-1" style="color: #21AC4D;"></i>
												<span>${count > 1 ? count + ' Receipts' : 'Receipt'}</span>
											</button>
										`;
									}

									tbody.append(`
								<tr class="transaction-row">
									<td class="cell-index">${index + 1}</td>

									<td class="cell-date">
										<div class="d-none d-md-block">${formatDate(t.tt_date || '')}</div>
										<div class="tx-card-top d-md-none">
											<div class="tx-date-pill">
												<i class="far fa-calendar-alt"></i>
												<span>${formatDate(t.tt_date || '')}</span>
											</div>
											<div class="tx-amount-display ${row.isOut ? 'is-out' : 'is-in'}">
												${row.isOut ? '-' : '+'}${row.amount.toLocaleString('en-US', {
										minimumFractionDigits: 2,
										maximumFractionDigits: 2
									})}
											</div>
										</div>
									</td>

									<td class="cell-account">
										<div class="d-none d-md-block">${accLabel}</div>
										<div class="tx-card-bottom d-md-none">
											<div class="tx-account-badge">
												<i class="fas fa-wallet"></i>
												<span>${accLabel}</span>
											</div>
											<div class="tx-balance-display">
												<span class="bal-label">Bal:</span>
												<span>₱${row.runningBalance.toLocaleString('en-US', {
										minimumFractionDigits: 2,
										maximumFractionDigits: 2
									})}</span>
											</div>
										</div>
									</td>

									<td class="cell-details">
										<div class="font-weight-bold tx-desc">${$('<span>').text(t.description || '').html()}</div>
										<div class="tx-cat">${$('<span>').text(t.category_name || '').html()}</div>
										<div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
											<span class="tx-tag ${row.isOut ? 'tx-tag-credit' : 'tx-tag-debit'}">
												${row.isOut ? 'OUT (Credit)' : 'IN (Debit)'}
											</span>
											${attachmentBadge}
										</div>
									</td>

									<td class="cell-amount ${row.isOut ? 'text-danger font-weight-bold' : 'text-success font-weight-bold'}">
										${row.isOut ? '-' : '+'}${row.amount.toLocaleString('en-US', {
										minimumFractionDigits: 2,
										maximumFractionDigits: 2
									})}
									</td>

									<td class="cell-balance font-weight-bold text-dark">
										₱${row.runningBalance.toLocaleString('en-US', {
										minimumFractionDigits: 2,
										maximumFractionDigits: 2
									})}
									</td>

									<td class="cell-action text-center" style="white-space: nowrap;">
										${(() => {
											let desktopActions = '';
											let mobileActions = '';
											const isTransfer = (Number(t.transaction_type) === 1);
											const canEditThis = !isTransfer && ((t.can_edit !== undefined) ? t.can_edit : window.canUserEditTx);
											const canDeleteThis = isTransfer 
												? ((t.can_delete !== undefined) ? t.can_delete : window.canUserDeleteTransfer)
												: ((t.can_delete !== undefined) ? t.can_delete : window.canUserDeleteTx);

											if (canEditThis) {
												desktopActions += `
													<button type="button" class="btn btn-sm btn-icon-only btn-primary shadow-soft rounded-circle btn-edit-tx neu-btn-press" data-id="${t.tt_id}" title="Edit Transaction" style="width: 32px; height: 32px;">
														<i class="fas fa-edit" style="color: #21AC4D; font-size: 0.85rem;"></i>
													</button>
												`;
												mobileActions += `
													<button type="button" class="btn btn-sm btn-pill btn-primary shadow-soft py-1 px-3 btn-edit-tx neu-btn-press text-primary font-weight-bold d-inline-flex align-items-center" data-id="${t.tt_id}" style="font-size: 0.78rem;">
														<i class="fas fa-edit mr-1.5" style="color: #21AC4D;"></i> Edit
													</button>
												`;
											}

											if (canDeleteThis) {
												desktopActions += `
													<button type="button" class="btn btn-sm btn-icon-only btn-primary shadow-soft rounded-circle btn-delete-tx neu-btn-press" data-id="${t.tt_id}" title="Delete Transaction" style="width: 32px; height: 32px;">
														<i class="fas fa-trash-alt text-danger" style="font-size: 0.85rem;"></i>
													</button>
												`;
												mobileActions += `
													<button type="button" class="btn btn-sm btn-pill btn-primary shadow-soft py-1 px-3 btn-delete-tx neu-btn-press text-danger font-weight-bold d-inline-flex align-items-center" data-id="${t.tt_id}" style="font-size: 0.78rem;">
														<i class="fas fa-trash-alt mr-1.5"></i> Delete
													</button>
												`;
											}

											if (!desktopActions) {
												return '<span class="text-muted" style="font-size: 0.8rem;">-</span>';
											}

											return `
												<div class="d-none d-md-inline-flex align-items-center" style="gap: 6px;">
													${desktopActions}
												</div>
												<div class="tx-card-actions d-md-none d-flex align-items-center justify-content-end w-100" style="gap: 8px;">
													${mobileActions}
												</div>
											`;
										})()}
									</td>
								</tr>
							`);
								});
							}

							// Initialize DataTable
							$('#dataTable').DataTable({
								pageLength: 10,
								responsive: true,
								destroy: true,
								columnDefs: [
									{ orderable: false, targets: [6] }
								],
								language: {
									search: "Search:",
									lengthMenu: "Show _MENU_ entries",
									info: "Showing _START_ to _END_ of _TOTAL_ entries",
									paginate: {
										first: "First",
										last: "Last",
										next: "Next",
										previous: "Previous"
									}
								}
							});
						}, 350);
					})
					.catch(error => {
						console.error('Error fetching transactions:', error);
					});
			}

			function formatDate(dateStr) {
				const date = new Date(dateStr);
				if (isNaN(date)) return dateStr;
				return date.toLocaleDateString('en-US', {
					month: 'short',
					day: '2-digit',
					year: 'numeric'
				});
			}

			// Initial loads
			loadAccountOptions();
			loadTransactionTable();

			// Expose globally
			window.loadTransactionTable = loadTransactionTable;

			// Click handler to view transaction receipts
			$(document).on('click', '.neu-receipt-btn', function (e) {
				e.preventDefault();
				e.stopPropagation();

				const rawData = $(this).attr('data-attachments');
				let attachments = [];
				try {
					attachments = JSON.parse(decodeURIComponent(rawData));
				} catch (err) {
					const fallbackUrl = $(this).data('url');
					const fallbackExt = $(this).data('ext');
					if (fallbackUrl) attachments = [{ url: fallbackUrl, ext: fallbackExt }];
				}

				if (!attachments.length) return;

				if (attachments.length === 1) {
					const file = attachments[0];
					if (file.ext === 'pdf') {
						window.open(file.url, '_blank');
					} else if (typeof openViewer === 'function') {
						openViewer(file.url);
					} else {
						window.open(file.url, '_blank');
					}
				} else {
					let modalHtml = '<div class="d-flex flex-wrap justify-content-center p-2" style="gap: 12px;">';
					attachments.forEach((att, i) => {
						if (att.ext === 'pdf') {
							modalHtml += `<a href="${att.url}" target="_blank" class="btn btn-sm btn-primary d-inline-flex align-items-center"><i class="fas fa-file-pdf mr-1"></i> Document ${i + 1}</a>`;
						} else {
							modalHtml += `<div class="position-relative" style="cursor: pointer;" onclick="openViewer('${att.url}'); Swal.close();"><img src="${att.url}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px; border: 2px solid #21AC4D; box-shadow: 0 4px 10px rgba(0,0,0,0.15);" title="Click to enlarge"><div class="text-xs text-muted text-center mt-1">Receipt ${i + 1}</div></div>`;
						}
					});
					modalHtml += '</div>';

					Swal.fire({
						title: 'Attached Receipts',
						html: modalHtml,
						showConfirmButton: false,
						showCloseButton: true,
						customClass: {
							popup: 'rounded-2xl'
						}
					});
				}
			});

			// --- Edit Transaction Modal Handlers ---
			function setEditType(val) {
				const isOut = (val == 1);
				$('#editTransactionTypeIn').prop('checked', !isOut);
				$('#editTransactionTypeOut').prop('checked', isOut);
				if (isOut) {
					$('#edit-label-type-credit').addClass('active-pill');
					$('#edit-label-type-debit').removeClass('active-pill');
				} else {
					$('#edit-label-type-debit').addClass('active-pill');
					$('#edit-label-type-credit').removeClass('active-pill');
				}
			}

			$(document).on('click', '#edit-label-type-debit', function (e) {
				e.preventDefault();
				setEditType(0);
			});

			$(document).on('click', '#edit-label-type-credit', function (e) {
				e.preventDefault();
				setEditType(1);
			});

			// Reset edit dropzone & state when edit modal is closed
			$('#modal-edit-transaction').on('hidden.bs.modal', function () {
				if (typeof resetEditDropzone === 'function') resetEditDropzone();
				$('#edit-existing-attachments-list').empty();
				$('#edit-existing-attachments-container').addClass('d-none');
				$('#edit-deleted-attachment-ids').val('');
				$('#editSubmitBtn').removeClass('d-none');
				$('#editLoadingBtn').addClass('d-none');
			});

			// Open Edit Transaction Modal
			$(document).on('click', '.btn-edit-tx', function (e) {
				e.preventDefault();
				e.stopPropagation();

				const ttId = $(this).data('id');
				if (!ttId) return;

				const editBtn = $(this);
				editBtn.prop('disabled', true);

				fetch(`process.php?action=fetch_single_transaction&tt_id=${encodeURIComponent(ttId)}`)
					.then(res => res.json())
					.then(res => {
						editBtn.prop('disabled', false);
						if (!res.status || !res.data) {
							Swal.fire({
								icon: 'error',
								title: 'Error',
								text: res.message || 'Unable to load transaction details'
							});
							return;
						}

						const tx = res.data;
						$('#edit-tt-id').val(tx.tt_id);
						$('#editTransactionDate').val(tx.tt_date || '');
						$('#editTransactionDescription').val(tx.description || '');

						// Format amount with commas
						const amt = Number(tx.amount || 0);
						$('#editTransactionAmount').val(amt.toLocaleString('en-US', {
							minimumFractionDigits: 2,
							maximumFractionDigits: 2
						}));

						// Set active pill
						setEditType(tx.type);

						// Populate and re-init Select2 category dropdown
						loadCategoryOptions('#editTransactionCategory', tx.c_id, '#modal-edit-transaction');

						// Populate existing attachments
						const attContainer = $('#edit-existing-attachments-container');
						const attList = $('#edit-existing-attachments-list');
						attList.empty();
						$('#edit-deleted-attachment-ids').val('');

						if (tx.attachments && tx.attachments.length > 0) {
							attContainer.removeClass('d-none');
							tx.attachments.forEach(att => {
								let previewHtml = '';
								if (att.ext === 'pdf') {
									previewHtml = `
										<div class="d-flex align-items-center justify-content-between p-2 rounded-xl shadow-inset w-100 existing-att-item" data-id="${att.ti_id}" style="background: #e6e7ee;">
											<a href="${att.url}" target="_blank" class="d-flex align-items-center text-dark text-decoration-none text-truncate mr-2" style="max-width: 80%;">
												<i class="fas fa-file-pdf text-danger fa-2x mr-2"></i>
												<span class="text-xs font-weight-bold text-truncate" title="${att.original_name}">${att.original_name}</span>
											</a>
											<button type="button" class="btn btn-sm btn-icon-only btn-remove-existing-att rounded-circle shadow-soft border-0" data-id="${att.ti_id}" title="Remove attachment" style="width: 32px; height: 32px; flex-shrink: 0; background-color: #dc2626 !important; color: #ffffff !important;">
												<i class="fas fa-trash-alt text-white" style="font-size: 0.8rem; color: #ffffff !important;"></i>
											</button>
										</div>
									`;
								} else {
									previewHtml = `
										<div class="d-flex align-items-center justify-content-between p-2 rounded-xl shadow-inset w-100 existing-att-item" data-id="${att.ti_id}" style="background: #e6e7ee;">
											<div class="d-flex align-items-center text-truncate mr-2" style="cursor: pointer; max-width: 80%;" onclick="if(typeof openViewer === 'function') openViewer('${att.url}'); else window.open('${att.url}', '_blank');">
												<img src="${att.url}" class="rounded-lg mr-2" style="width: 44px; height: 44px; object-fit: cover; border: 1px solid #21AC4D; flex-shrink: 0;">
												<div class="text-truncate">
													<div class="text-xs font-weight-bold text-dark text-truncate" title="${att.original_name}">${att.original_name}</div>
													<span class="text-gray-500 font-weight-bold" style="font-size: 0.7rem;"><i class="fas fa-search-plus mr-1"></i>Click to view</span>
												</div>
											</div>
											<button type="button" class="btn btn-sm btn-icon-only btn-remove-existing-att rounded-circle shadow-soft border-0" data-id="${att.ti_id}" title="Remove attachment" style="width: 32px; height: 32px; flex-shrink: 0; background-color: #dc2626 !important; color: #ffffff !important;">
												<i class="fas fa-trash-alt text-white" style="font-size: 0.8rem; color: #ffffff !important;"></i>
											</button>
										</div>
									`;
								}
								attList.append(previewHtml);
							});
						} else {
							attContainer.addClass('d-none');
						}

						if (typeof resetEditDropzone === 'function') {
							resetEditDropzone();
						}

						$('#modal-edit-transaction').modal('show');
					})
					.catch(err => {
						editBtn.prop('disabled', false);
						console.error('Error fetching transaction:', err);
						Swal.fire({
							icon: 'error',
							title: 'Error',
							text: 'Failed to communicate with server.'
						});
					});
			});

			// Delete existing attachment inside edit modal
			$(document).on('click', '.btn-remove-existing-att', function (e) {
				e.preventDefault();
				const attId = $(this).data('id');
				const item = $(this).closest('.existing-att-item');

				let currentDeleted = $('#edit-deleted-attachment-ids').val();
				let deletedArr = currentDeleted ? currentDeleted.split(',').filter(Boolean) : [];
				if (!deletedArr.includes(String(attId))) {
					deletedArr.push(attId);
				}
				$('#edit-deleted-attachment-ids').val(deletedArr.join(','));

				item.fadeOut(250, function () {
					$(this).remove();
					if ($('#edit-existing-attachments-list').children().length === 0) {
						$('#edit-existing-attachments-container').addClass('d-none');
					}
				});
			});

			// AJAX Submission for Edit Transaction Form
			$('#editTransactionForm').on('submit', function (e) {
				e.preventDefault();

				const submitBtn = $('#editSubmitBtn');
				const loadingBtn = $('#editLoadingBtn');

				submitBtn.addClass('d-none');
				loadingBtn.removeClass('d-none');

				const formEl = this;
				const formData = new FormData(formEl);

				fetch('process.php?action=edit_transaction', {
					method: 'POST',
					headers: {
						'X-Requested-With': 'XMLHttpRequest'
					},
					body: formData
				})
					.then(res => res.json())
					.then(data => {
						submitBtn.removeClass('d-none');
						loadingBtn.addClass('d-none');

						if (data.status) {
							$('#modal-edit-transaction').modal('hide');
							if (typeof showLottieSuccessAlert === 'function') {
								showLottieSuccessAlert('Updated!', data.message || 'Transaction updated successfully.');
							} else {
								Swal.fire({
									icon: 'success',
									title: 'Updated!',
									text: data.message || 'Transaction updated successfully.',
									timer: 2000,
									showConfirmButton: false
								});
							}
							loadTransactionTable();
						} else {
							Swal.fire({
								icon: 'error',
								title: 'Update Failed',
								text: data.message || 'An error occurred while updating the transaction.'
							});
						}
					})
					.catch(err => {
						submitBtn.removeClass('d-none');
						loadingBtn.addClass('d-none');
						console.error('Error saving transaction:', err);
						Swal.fire({
							icon: 'error',
							title: 'Error',
							text: 'An unexpected network error occurred.'
						});
					});
			});

			// Delete Transaction Handler
			$(document).on('click', '.btn-delete-tx', function (e) {
				e.preventDefault();
				e.stopPropagation();

				const ttId = $(this).data('id');
				if (!ttId) return;

				const confirmPromise = (typeof showNeuConfirmDialog === 'function')
					? showNeuConfirmDialog({
						title: 'Delete Transaction',
						subtitle: 'Permanently remove transaction entry',
						text: 'Are you sure you want to delete this transaction? All associated receipts and running balances will be updated. This action cannot be undone.',
						confirmButtonText: '<i class="fas fa-trash-alt mr-2"></i> Delete Transaction'
					})
					: Swal.fire({
						icon: 'warning',
						title: 'Are you sure?',
						text: 'Delete this transaction? This action cannot be undone.',
						showCancelButton: true,
						confirmButtonColor: '#e11d48',
						confirmButtonText: 'Yes, delete it!'
					});

				confirmPromise.then((result) => {
					if (result.isConfirmed) {
						fetch('process.php?action=delete_transaction', {
							method: 'POST',
							headers: {
								'Content-Type': 'application/json'
							},
							body: JSON.stringify({ tt_id: ttId })
						})
							.then(res => res.json())
							.then(data => {
								if (data.status) {
									if (typeof showLottieSuccessAlert === 'function') {
										showLottieSuccessAlert('Deleted!', data.message || 'Transaction has been deleted.');
									} else {
										Swal.fire({
											icon: 'success',
											title: 'Deleted!',
											text: data.message || 'Transaction has been deleted.',
											timer: 2000,
											showConfirmButton: false
										});
									}
									loadTransactionTable();
								} else {
									Swal.fire({
										icon: 'error',
										title: 'Delete Failed',
										text: data.message || 'Unable to delete transaction.'
									});
								}
							})
							.catch(err => {
								console.error('Error deleting transaction:', err);
								Swal.fire({
									icon: 'error',
									title: 'Error',
									text: 'An error occurred while deleting transaction.'
								});
							});
					}
				});
			});
		});
	</script>