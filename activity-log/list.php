<?php
if (!defined('WEB_ROOT')) {
	header('Location: ../index.php');
	exit;
}

if (!canUser('activity_log_view')) {
	header('Location: ' . WEB_ROOT . '?error=' . urlencode('Access denied. You do not have permission to view activity logs.'));
	exit;
}
?>
<div class="section bg-primary text-dark py-3 py-md-4">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-12">
				<div class="mb-4">
					
					<!-- Header Row: Title -->
					<div class="d-flex align-items-center justify-content-between mb-3">
						<div>
							<span class="h5 mb-0 font-weight-bold d-block">Activity Logs</span>
							<small class="text-muted d-block d-md-none" style="font-size: 0.72rem; margin-top: 2px;">Timeline of system events & transactions</small>
						</div>
					</div>

<style>
	@media (max-width: 768px) {
		.card-log-table {
			padding: 1.15rem 0.85rem !important;
			border-radius: 1.25rem !important;
		}

		/* Search & Length Controls Layout */
		.card-log-table .dataTables_wrapper .row:first-child {
			display: flex !important;
			flex-direction: column-reverse !important;
			gap: 12px !important;
			margin-bottom: 1.15rem !important;
			margin-left: 0 !important;
			margin-right: 0 !important;
		}

		.card-log-table .dataTables_wrapper .dataTables_filter {
			width: 100% !important;
			text-align: left !important;
			float: none !important;
			padding: 0 !important;
		}

		.card-log-table .dataTables_wrapper .dataTables_filter label {
			display: flex !important;
			align-items: center !important;
			width: 100% !important;
			margin-bottom: 0 !important;
			font-size: 0.82rem !important;
			font-weight: 700 !important;
			color: #475569 !important;
			gap: 8px !important;
		}

		.card-log-table .dataTables_wrapper .dataTables_filter input {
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

		.card-log-table .dataTables_wrapper .dataTables_filter input:focus {
			border-color: #21AC4D !important;
			box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff, 0 0 0 3px rgba(33, 172, 77, 0.2) !important;
		}

		.card-log-table .dataTables_wrapper .dataTables_length {
			width: 100% !important;
			text-align: center !important;
			float: none !important;
			padding: 0 !important;
			display: flex !important;
			justify-content: center !important;
		}

		.card-log-table .dataTables_wrapper .dataTables_length label {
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

		.card-log-table .dataTables_wrapper .dataTables_length select {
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

		.card-log-table .dataTables_wrapper .dataTables_length select:hover {
			background-color: #dee0e7 !important;
			box-shadow: inset 1px 1px 3px #b8b9be, inset -1px -1px 3px #ffffff !important;
		}

		.card-log-table .dataTables_wrapper .dataTables_length select:focus {
			border-color: #21AC4D !important;
			box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff, 0 0 0 3px rgba(33, 172, 77, 0.18) !important;
		}

		/* Hide rigid desktop table header on mobile */
		.card-log-table #dataTable thead {
			display: none !important;
		}

		/* Reset table display */
		.card-log-table #dataTable,
		.card-log-table #dataTable tbody {
			display: block !important;
			width: 100% !important;
			border: none !important;
		}

		/* Remove default table striping & cell backgrounds on mobile */
		.card-log-table #dataTable tbody tr > *,
		.card-log-table #dataTable tbody tr td,
		.card-log-table #dataTable.table-striped tbody tr.odd > *,
		.card-log-table #dataTable.table-striped tbody tr.even > *,
		.card-log-table #dataTable.table-striped tbody tr:nth-of-type(odd) > *,
		.card-log-table #dataTable.table-striped tbody tr:nth-of-type(even) > *,
		.card-log-table table.dataTable.table-striped > tbody > tr:nth-of-type(odd) > *,
		.card-log-table table.dataTable.table-striped > tbody > tr:nth-of-type(even) > *,
		.card-log-table table.dataTable.table-striped > tbody > tr.odd > *,
		.card-log-table table.dataTable.table-striped > tbody > tr.even > *,
		.card-log-table table.dataTable > tbody > tr > *,
		.card-log-table table.dataTable.table-hover > tbody > tr:hover > * {
			box-shadow: none !important;
			background-color: transparent !important;
			background: transparent !important;
		}

		/* Mobile Card Container - Refined Soft Neumorphic Elevation */
		.card-log-table #dataTable tbody tr {
			display: block !important;
			position: relative !important;
			width: 100% !important;
			box-sizing: border-box !important;
			background: #e6e7ee !important;
			border-radius: 14px !important;
			box-shadow: 2px 3px 6px rgba(184, 185, 190, 0.45), -2px -2px 6px rgba(255, 255, 255, 0.85) !important;
			border: 1px solid rgba(255, 255, 255, 0.6) !important;
			margin-bottom: 1rem !important;
			padding: 1.15rem 1.25rem !important;
			overflow: hidden !important;
			touch-action: pan-y !important;
		}

		/* Hide desktop columns on mobile */
		.card-log-table #dataTable tbody tr td.cell-index,
		.card-log-table #dataTable tbody tr td:nth-child(1):not(.dataTables_empty),
		.card-log-table #dataTable tbody tr td.cell-module,
		.card-log-table #dataTable tbody tr td:nth-child(2),
		.card-log-table #dataTable tbody tr td.cell-action,
		.card-log-table #dataTable tbody tr td:nth-child(3),
		.card-log-table #dataTable tbody tr td.cell-action-by,
		.card-log-table #dataTable tbody tr td:nth-child(5),
		.card-log-table #dataTable tbody tr td.cell-date,
		.card-log-table #dataTable tbody tr td:nth-child(6) {
			display: none !important;
		}

		/* Mobile Content Layout */
		.card-log-table #dataTable tbody tr td.cell-desc,
		.card-log-table #dataTable tbody tr td:nth-child(4) {
			display: block !important;
			width: 100% !important;
			padding: 0 !important;
			border: none !important;
			background: transparent !important;
		}

		/* Empty table state */
		.card-log-table #dataTable tbody tr:has(td.dataTables_empty),
		.card-log-table #dataTable tbody tr.odd:has(td.dataTables_empty),
		.card-log-table #dataTable tbody tr.even:has(td.dataTables_empty) {
			display: block !important;
			width: 100% !important;
			text-align: center !important;
			padding: 0 !important;
			margin: 0 0 0.65rem 0 !important;
			background: #e6e7ee !important;
		}

		.card-log-table #dataTable tbody tr td.dataTables_empty,
		.card-log-table table.dataTable tbody tr td.dataTables_empty {
			display: flex !important;
			align-items: center !important;
			justify-content: center !important;
			width: 100% !important;
			min-width: 100% !important;
			max-width: 100% !important;
			text-align: center !important;
			padding: 2.25rem 0.5rem !important;
			font-weight: 600 !important;
			font-size: 0.95rem !important;
			color: #64748b !important;
			border: none !important;
			margin: 0 auto !important;
			box-sizing: border-box !important;
			float: none !important;
		}

		/* Pagination & Info on mobile */
		.card-log-table .dataTables_wrapper .row:last-child {
			display: flex !important;
			flex-direction: column !important;
			align-items: center !important;
			gap: 12px !important;
			margin-top: 1.25rem !important;
			margin-left: 0 !important;
			margin-right: 0 !important;
		}

		.card-log-table .dataTables_wrapper .dataTables_info {
			text-align: center !important;
			font-size: 0.82rem !important;
			font-weight: 600 !important;
			color: #64748b !important;
			padding-top: 0 !important;
			width: 100% !important;
		}

		.card-log-table .dataTables_wrapper .dataTables_paginate {
			display: flex !important;
			justify-content: center !important;
			width: 100% !important;
			padding: 0 !important;
		}

		.card-log-table .dataTables_wrapper .dataTables_paginate .pagination {
			display: flex !important;
			gap: 8px !important;
			justify-content: center !important;
			flex-wrap: wrap !important;
			margin: 0 !important;
		}

		.card-log-table .dataTables_wrapper .dataTables_paginate .page-item .page-link {
			border-radius: 50px !important;
			background: #e6e7ee !important;
			box-shadow: 2px 2px 5px #b8b9be, -2px -2px 5px #ffffff !important;
			border: 1px solid rgba(255, 255, 255, 0.9) !important;
			color: #1e293b !important;
			font-weight: 700 !important;
			font-size: 0.82rem !important;
			padding: 0.45rem 1rem !important;
		}

		.card-log-table .dataTables_wrapper .dataTables_paginate .page-item.active .page-link {
			background: #21AC4D !important;
			color: #ffffff !important;
			box-shadow: 2px 2px 6px rgba(33, 172, 77, 0.4) !important;
			border-color: #21AC4D !important;
		}

		.card-log-table .dataTables_wrapper .dataTables_paginate .page-item.disabled .page-link {
			opacity: 0.55 !important;
			box-shadow: inset 1px 1px 2px #b8b9be, inset -1px -1px 2px #ffffff !important;
			background: #e6e7ee !important;
			color: #94a3b8 !important;
		}
	}

	/* Consistent Desktop styling for DataTables length select dropdown */
	.card-log-table .dataTables_wrapper .dataTables_length label {
		display: inline-flex !important;
		align-items: center !important;
		font-size: 0.84rem !important;
		font-weight: 600 !important;
		color: #64748b !important;
		gap: 8px !important;
		margin-bottom: 0 !important;
	}

	.card-log-table .dataTables_wrapper .dataTables_length select {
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
		margin: 0 4px !important;
		cursor: pointer !important;
		-webkit-appearance: none !important;
		-moz-appearance: none !important;
		appearance: none !important;
		transition: all 0.2s cubic-bezier(0.23, 1, 0.32, 1) !important;
	}

	.card-log-table .dataTables_wrapper .dataTables_length select:hover {
		background-color: #dee0e7 !important;
		box-shadow: inset 1px 1px 3px #b8b9be, inset -1px -1px 3px #ffffff !important;
	}

	.card-log-table .dataTables_wrapper .dataTables_length select:focus {
		border-color: #21AC4D !important;
		box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff, 0 0 0 3px rgba(33, 172, 77, 0.18) !important;
	}
	/* Desktop Table & Component Styling (/impeccable standards) */
	@media (min-width: 769px) {
		.card-log-table {
			border-radius: 1.25rem !important;
			padding: 1.5rem !important;
			background: #e6e7ee !important;
			border: 1px solid rgba(255, 255, 255, 0.7) !important;
			box-shadow: 2px 3px 6px rgba(184, 185, 190, 0.45), -2px -2px 6px rgba(255, 255, 255, 0.85) !important;
		}

		/* DataTables Controls Row on Desktop */
		.card-log-table .dataTables_wrapper .row:first-child {
			display: flex !important;
			align-items: center !important;
			justify-content: space-between !important;
			margin-bottom: 1.25rem !important;
		}

		.card-log-table .dataTables_wrapper .dataTables_filter input {
			height: 38px !important;
			min-width: 240px !important;
			padding: 0.4rem 1rem !important;
			font-size: 0.86rem !important;
			background: #e6e7ee !important;
			box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff !important;
			border: 1px solid rgba(255, 255, 255, 0.8) !important;
			border-radius: 50px !important;
			color: #0f172a !important;
			font-weight: 600 !important;
			outline: none !important;
			transition: all 0.2s ease !important;
		}

		.card-log-table .dataTables_wrapper .dataTables_filter input:focus {
			border-color: #21AC4D !important;
			box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff, 0 0 0 3px rgba(33, 172, 77, 0.2) !important;
		}

		/* Table Header Styling — matches account/user/category pages */
		.card-log-table #dataTable thead th {
			background-color: #e6e7ee !important;
			border-top: none !important;
			border-bottom: 2px solid rgba(184, 185, 190, 0.5) !important;
			color: #44476A !important;
			font-size: 0.78rem !important;
			font-weight: 700 !important;
			text-transform: uppercase !important;
			letter-spacing: 0.02em !important;
			padding: 0.85rem 1rem !important;
			box-shadow: 0 2px 4px rgba(38, 40, 51, 0.04) !important;
			transition: background-color 0.25s ease, color 0.25s ease !important;
		}

		.card-log-table #dataTable thead th:hover {
			background-color: #dfe0e9 !important;
			box-shadow: inset 2px 2px 5px rgba(0, 0, 0, 0.08), inset -3px -3px 7px rgba(255, 255, 255, 0.5) !important;
		}

		body.dark-mode .card-log-table #dataTable thead th:hover {
			background-color: rgba(255, 255, 255, 0.07) !important;
			box-shadow: none !important;
		}

		/* Row Hover & Striping Transition */
		.card-log-table #dataTable tbody tr {
			transition: background-color 0.15s ease !important;
		}

		.card-log-table #dataTable tbody tr:hover td {
			background-color: rgba(255, 255, 255, 0.5) !important;
		}

		.card-log-table #dataTable tbody td {
			background-color: #e6e7ee !important;
			padding: 1rem 1rem !important;
			border-top: 1px solid rgba(184, 185, 190, 0.4) !important;
			border-bottom: none !important;
			vertical-align: middle !important;
			color: #44476A !important;
			font-size: 0.88rem;
			transition: background-color 0.15s ease !important;
		}
	}

	/* Module Badges */
	.neu-log-module-badge {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		color: #ffffff;
		font-size: 0.72rem;
		font-weight: 700;
		letter-spacing: 0.02em;
		padding: 0.28rem 0.65rem;
		border-radius: 6px;
		box-shadow: 1px 1px 3px rgba(0, 0, 0, 0.15);
		text-transform: uppercase;
		white-space: nowrap;
	}

	.neu-log-module-badge i {
		font-size: 0.75rem;
	}

	/* Action Badges */
	.neu-log-action-badge {
		display: inline-flex;
		align-items: center;
		padding: 0.22rem 0.6rem;
		border-radius: 6px;
		font-size: 0.74rem;
		font-weight: 700;
		letter-spacing: 0.02em;
		text-transform: uppercase;
		white-space: nowrap;
	}

	.neu-log-action-add {
		background: rgba(33, 172, 77, 0.12);
		color: #15803d;
		border: 1px solid rgba(33, 172, 77, 0.25);
	}

	.neu-log-action-edit {
		background: rgba(2, 132, 199, 0.12);
		color: #0284c7;
		border: 1px solid rgba(2, 132, 199, 0.25);
	}

	.neu-log-action-delete {
		background: rgba(225, 29, 72, 0.12);
		color: #e11d48;
		border: 1px solid rgba(225, 29, 72, 0.25);
	}

	.neu-log-action-info {
		background: rgba(100, 116, 139, 0.12);
		color: #475569;
		border: 1px solid rgba(100, 116, 139, 0.25);
	}

	/* Compact In-Row Description & View Details Pill Button */
	.neu-log-compact-desc {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 12px;
		width: 100%;
	}

	.neu-log-summary-content {
		display: flex;
		align-items: center;
		flex-wrap: wrap;
		gap: 8px 12px;
		font-size: 0.88rem;
		color: #1e293b;
		line-height: 1.5;
		margin-top: 0.75rem;
	}

	.neu-log-summary-item {
		display: inline-flex;
		align-items: center;
		gap: 5px;
	}

	.neu-log-summary-item .sum-label {
		color: #64748b;
		font-size: 0.74rem;
		font-weight: 600;
		text-transform: capitalize;
	}

	.neu-log-summary-item .sum-val {
		color: #0f172a;
		font-weight: 700;
	}

	/* Authentic Neumorphic "View Details" Pill Button */
	.neu-btn-view-details {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		height: 30px;
		padding: 0 12px;
		border-radius: 50px;
		background: #e6e7ee !important;
		border: 1px solid rgba(255, 255, 255, 0.8) !important;
		box-shadow: 2px 2px 5px #b8b9be, -2px -2px 5px #ffffff !important;
		font-size: 0.74rem;
		font-weight: 700;
		color: #334155 !important;
		cursor: pointer;
		white-space: nowrap;
		flex-shrink: 0;
		letter-spacing: -0.01em;
		transition: all 0.16s cubic-bezier(0.23, 1, 0.32, 1);
		outline: none !important;
	}

	.neu-btn-view-details i {
		font-size: 0.76rem;
		color: #21AC4D !important;
		transition: transform 0.16s ease;
	}

	.neu-btn-view-details:hover {
		background: #e6e7ee !important;
		border-color: rgba(255, 255, 255, 0.9) !important;
		color: #0f172a !important;
		box-shadow: 3px 3px 7px #b8b9be, -3px -3px 7px #ffffff !important;
		transform: translateY(-1px);
	}

	.neu-btn-view-details:hover i {
		transform: scale(1.12);
	}

	.neu-btn-view-details:active {
		background: #e6e7ee !important;
		box-shadow: inset 1px 1px 3px #b8b9be, inset -1px -1px 3px #ffffff !important;
		transform: scale(0.97);
	}

	/* Modal Dialog Elevation & Typography */
	#modal-log-details .modal-content {
		border-radius: 18px !important;
		background: #e6e7ee !important;
		box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.8) !important;
		border: none !important;
	}

	#modal-log-details .modal-header {
		padding: 1.25rem 1.5rem !important;
		border-bottom: 1px solid rgba(184, 185, 190, 0.4) !important;
	}

	#modal-log-details-title {
		font-size: 1.45rem !important;
		font-weight: 800 !important;
		letter-spacing: -0.03em !important;
		color: #0f172a !important;
		line-height: 1.25 !important;
		margin-bottom: 0.15rem !important;
	}

	#modal-log-subtitle {
		font-size: 0.84rem !important;
		font-weight: 500 !important;
		color: #64748b !important;
		letter-spacing: -0.01em !important;
	}

	#modal-log-details .modal-body {
		padding: 1.5rem !important;
		background: #e6e7ee !important;
	}

	#modal-log-details .modal-footer {
		padding: 1rem 1.5rem !important;
		border-top: 1px solid rgba(184, 185, 190, 0.4) !important;
		background: #e6e7ee !important;
	}

	/* Top Meta Information Tray: Recessed Well (No White) */
	.neu-log-modal-meta-tray {
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding: 0.65rem 0.85rem;
		border-radius: 12px;
		background: #e6e7ee !important;
		box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff !important;
		border: 1px solid rgba(255, 255, 255, 0.5) !important;
		margin-bottom: 1.15rem;
	}

	/* Modal Breakdown Container: Pure Neumorphic Recessed Tray (NO WHITE) */
	.neu-log-modal-breakdown {
		background: #e6e7ee !important;
		border-radius: 14px !important;
		box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff !important;
		border: 1px solid rgba(255, 255, 255, 0.6) !important;
		padding: 0.35rem 0.5rem !important;
		overflow: hidden;
	}

	.neu-log-modal-row {
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding: 0.65rem 0.75rem;
		border-bottom: 1px solid rgba(184, 185, 190, 0.35);
		transition: background-color 0.12s ease;
	}

	.neu-log-modal-row:last-child {
		border-bottom: none;
	}

	.neu-log-modal-row:hover {
		background: rgba(255, 255, 255, 0.25);
		border-radius: 8px;
	}

	.neu-log-modal-row .m-key {
		font-size: 0.8rem;
		font-weight: 600;
		color: #64748b;
		text-transform: capitalize;
		letter-spacing: -0.01em;
	}

	.neu-log-modal-row .m-val {
		font-size: 0.88rem;
		font-weight: 700;
		color: #1e293b;
		text-align: right;
		letter-spacing: -0.01em;
	}

	.neu-log-modal-row .m-val-amount {
		font-size: 0.95rem;
		font-weight: 800;
		color: #0f172a;
	}

	.neu-log-modal-row .m-val-out {
		color: #e11d48;
		font-weight: 800;
	}

	.neu-log-modal-row .m-val-in {
		color: #15803d;
		font-weight: 800;
	}

	/* Neumorphic Circular Header Close Button */
	.btn-close-neu {
		width: 32px !important;
		height: 32px !important;
		border-radius: 50% !important;
		background: #e6e7ee !important;
		box-shadow: 2px 2px 5px #b8b9be, -2px -2px 5px #ffffff !important;
		display: flex !important;
		align-items: center !important;
		justify-content: center !important;
		border: 1px solid rgba(255, 255, 255, 0.8) !important;
		outline: none !important;
		transition: transform 0.16s cubic-bezier(0.23, 1, 0.32, 1), box-shadow 0.16s cubic-bezier(0.23, 1, 0.32, 1) !important;
		color: #64748b !important;
		cursor: pointer !important;
		font-size: 1.15rem !important;
		padding: 0 !important;
		line-height: 1 !important;
	}

	.btn-close-neu:hover {
		box-shadow: inset 1px 1px 3px #b8b9be, inset -1px -1px 3px #ffffff !important;
		transform: scale(0.94) !important;
		color: #0f172a !important;
	}

	/* Neumorphic Clay Footer Close Pill Button */
	.btn-modal-close-custom {
		border-radius: 50px !important;
		background: #e6e7ee !important;
		box-shadow: 3px 3px 6px #b8b9be, -3px -3px 6px #ffffff !important;
		border: 1px solid rgba(255, 255, 255, 0.8) !important;
		color: #334155 !important;
		font-weight: 700 !important;
		font-size: 0.84rem !important;
		padding: 0.45rem 1.6rem !important;
		transition: all 0.16s cubic-bezier(0.23, 1, 0.32, 1) !important;
		outline: none !important;
		cursor: pointer !important;
	}

	.btn-modal-close-custom:hover {
		color: #0f172a !important;
		box-shadow: 4px 4px 8px #b8b9be, -4px -4px 8px #ffffff !important;
		transform: translateY(-1px) !important;
	}

	.btn-modal-close-custom:active {
		transform: scale(0.97) !important;
		box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff !important;
	}

	.neu-log-single-desc {
		font-size: 0.9rem;
		color: #1e293b;
		line-height: 1.6;
		font-weight: 500;
		margin-top: 0.75rem;
	}

	/* Transfer Card Presentation - Clean, airy financial routing flow */
	.neu-log-transfer-card {
		display: flex;
		flex-direction: column;
		gap: 8px;
		margin-top: 0.75rem;
	}

	.neu-log-transfer-amount {
		display: inline-flex;
		align-items: baseline;
		gap: 3px;
		font-size: 1.1rem;
		font-weight: 800;
		color: #0f172a;
		letter-spacing: -0.02em;
	}

	.neu-log-transfer-amount .curr-sign {
		font-size: 0.9rem;
		font-weight: 700;
		color: #21AC4D;
		margin-right: 1px;
	}

	.neu-log-transfer-route {
		display: flex;
		align-items: center;
		flex-wrap: wrap;
		gap: 8px 10px;
		font-size: 0.84rem;
		line-height: 1.5;
	}

	.neu-log-transfer-route .route-point {
		display: inline-flex;
		align-items: center;
		gap: 5px;
	}

	.neu-log-transfer-route .route-label {
		font-size: 0.72rem;
		font-weight: 600;
		text-transform: uppercase;
		letter-spacing: 0.03em;
		color: #64748b;
	}

	.neu-log-transfer-route .route-name {
		font-weight: 700;
		color: #1e293b;
	}

	.neu-log-transfer-route .route-arrow {
		display: inline-flex;
		align-items: center;
		color: #94a3b8;
		font-size: 0.72rem;
	}

	/* Mobile Card Typography & Hierarchy */
	.neu-mobile-card-header {
		margin-bottom: 0;
	}

	.neu-mobile-card-time-row {
		padding: 0;
		background: transparent;
		border: none;
		color: #64748b;
	}

	.neu-log-time {
		font-size: 0.74rem;
		font-weight: 600;
		color: #64748b;
		white-space: nowrap;
	}

	@media (max-width: 768px) {
		.neu-log-compact-desc {
			flex-direction: column !important;
			align-items: flex-start !important;
			gap: 10px !important;
		}
		.neu-log-summary-content {
			display: flex !important;
			flex-direction: column !important;
			align-items: flex-start !important;
			gap: 4px !important;
		}
		.neu-log-sep {
			display: none !important;
		}
	}

	.neu-log-user {
		font-size: 0.8rem;
		font-weight: 700;
		color: #1e293b;
	}

	.neu-mobile-card-body {
		margin: 0;
	}

	.neu-mobile-card-footer {
		border-color: rgba(184, 185, 190, 0.35) !important;
		padding-top: 0.85rem !important;
		margin-top: 0.85rem !important;
		border-top-width: 1px !important;
		border-top-style: solid !important;
	}

	.neu-mobile-footer-label {
		font-size: 0.7rem;
		font-weight: 700;
		color: #64748b;
		letter-spacing: 0.04em;
		text-transform: uppercase;
	}

	.neu-mobile-footer-user {
		display: flex;
		align-items: center;
	}

	/* User Avatar & Name Badge */
	.neu-log-user-badge {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		white-space: nowrap;
	}

	.neu-avatar-circle {
		width: 28px;
		height: 28px;
		border-radius: 50%;
		background: #e6e7ee;
		box-shadow: 1px 1px 3px #b8b9be, -1px -1px 3px #ffffff;
		border: 1px solid rgba(255, 255, 255, 0.8);
		display: flex;
		align-items: center;
		justify-content: center;
		font-weight: 800;
		font-size: 0.76rem;
		color: #21AC4D;
	}

	/* Timestamp */
	.neu-log-timestamp {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		font-size: 0.8rem;
		font-weight: 600;
		color: #64748b;
		white-space: nowrap;
	}

	.neu-log-timestamp i {
		font-size: 0.78rem;
		color: #94a3b8;
	}

	/* High-Contrast Dark Mode Overrides (/impeccable) */
	body.dark-mode .neu-avatar-circle {
		background: #141416 !important;
		border: 1px solid rgba(255, 255, 255, 0.08) !important;
		box-shadow: none !important;
		color: #21AC4D !important;
	}

	body.dark-mode .neu-btn-view-details {
		background: #141416 !important;
		border: 1px solid rgba(255, 255, 255, 0.08) !important;
		box-shadow: none !important;
		color: #cbd5e1 !important;
	}

	body.dark-mode .neu-btn-view-details:hover {
		background: #18191c !important;
		border-color: #21AC4D !important;
		color: #21AC4D !important;
	}

	body.dark-mode .neu-log-timestamp {
		color: #94a3b8 !important;
	}

	body.dark-mode .neu-log-single-desc {
		color: #cbd5e1 !important;
	}

	body.dark-mode .neu-log-summary-item .sum-label {
		color: #94a3b8 !important;
	}

	body.dark-mode .neu-log-summary-item .sum-val {
		color: #f8fafc !important;
	}

	body.dark-mode .neu-log-user-badge strong,
	body.dark-mode .neu-log-user-badge span {
		color: #f8fafc !important;
	}

	body.dark-mode #modal-log-details .modal-content,
	body.dark-mode #modal-log-details .modal-header,
	body.dark-mode #modal-log-details .modal-body,
	body.dark-mode #modal-log-details .modal-footer {
		background: #18191c !important;
		border-color: rgba(255, 255, 255, 0.08) !important;
	}

	body.dark-mode #modal-log-details-title {
		color: #f8fafc !important;
	}

	body.dark-mode #modal-log-subtitle {
		color: #94a3b8 !important;
	}

	body.dark-mode .neu-log-modal-meta-tray,
	body.dark-mode .neu-log-modal-breakdown {
		background: #141416 !important;
		border: 1px solid rgba(255, 255, 255, 0.08) !important;
		box-shadow: none !important;
	}

	body.dark-mode .neu-log-modal-row {
		border-color: rgba(255, 255, 255, 0.06) !important;
	}

	body.dark-mode .neu-log-modal-row .m-key {
		color: #94a3b8 !important;
	}

	body.dark-mode .neu-log-modal-row .m-val {
		color: #f8fafc !important;
	}

	body.dark-mode .btn-modal-close-custom {
		background: #141416 !important;
		border: 1px solid rgba(255, 255, 255, 0.08) !important;
		color: #cbd5e1 !important;
		box-shadow: none !important;
	}

	body.dark-mode .btn-modal-close-custom:hover {
		background: #18191c !important;
		color: #f8fafc !important;
		border-color: #475569 !important;
	}

	/* =============================================
	   DARK MODE: Table Card & DataTable Components
	   ============================================= */

	/* Card container */
	body.dark-mode .card-log-table {
		background: #18191c !important;
		border: 1px solid rgba(255, 255, 255, 0.08) !important;
		box-shadow: 0 4px 24px rgba(0, 0, 0, 0.4) !important;
	}

	/* Table base */
	body.dark-mode .card-log-table #dataTable,
	body.dark-mode .card-log-table table.dataTable {
		background: transparent !important;
		color: #e2e8f0 !important;
	}

	/* Table base in dark mode */
	body.dark-mode .card-log-table #dataTable,
	body.dark-mode .card-log-table #dataTable thead,
	body.dark-mode .card-log-table #dataTable tbody,
	body.dark-mode .card-log-table #dataTable tbody tr,
	body.dark-mode .card-log-table #dataTable tbody tr td {
		background-color: transparent !important;
		background: transparent !important;
		border-color: rgba(255, 255, 255, 0.08) !important;
		box-shadow: none !important;
		color: #cbd5e1 !important;
	}

	/* Table head — matches account/user/category pages #0f172a header */
	body.dark-mode .card-log-table #dataTable thead th,
	body.dark-mode .card-log-table table.dataTable thead th {
		background-color: #141416 !important;
		background: #141416 !important;
		color: #94a3b8 !important;
		border-bottom: 2px solid rgba(255, 255, 255, 0.08) !important;
		border-top: none !important;
		transition: background-color 0.25s ease, color 0.25s ease !important;
	}

	/* Table body cells */
	body.dark-mode .card-log-table #dataTable tbody td,
	body.dark-mode .card-log-table table.dataTable tbody td {
		border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
		border-bottom: none !important;
		color: #cbd5e1 !important;
		background: transparent !important;
	}

	/* Row striping overrides */
	body.dark-mode .card-log-table #dataTable.table-striped tbody tr.odd > *,
	body.dark-mode .card-log-table #dataTable.table-striped tbody tr.even > *,
	body.dark-mode .card-log-table table.dataTable.table-striped > tbody > tr.odd > *,
	body.dark-mode .card-log-table table.dataTable.table-striped > tbody > tr.even > *,
	body.dark-mode .card-log-table table.dataTable > tbody > tr > * {
		box-shadow: none !important;
		background-color: transparent !important;
	}

	/* Row hover */
	body.dark-mode .card-log-table #dataTable tbody tr:hover > td,
	body.dark-mode .card-log-table table.dataTable tbody tr:hover > td {
		background-color: rgba(255, 255, 255, 0.05) !important;
		box-shadow: none !important;
	}

	/* DataTables controls: length select */
	body.dark-mode .card-log-table .dataTables_wrapper .dataTables_length label,
	body.dark-mode .card-log-table .dataTables_wrapper .dataTables_filter label {
		color: #94a3b8 !important;
	}

	body.dark-mode .card-log-table .dataTables_wrapper .dataTables_length select {
		background-color: #141416 !important;
		background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%2394a3b8'%3E%3Cpath fill-rule='evenodd' d='M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z' clip-rule='evenodd'/%3E") !important;
		border: 1px solid rgba(255, 255, 255, 0.08) !important;
		box-shadow: none !important;
		color: #cbd5e1 !important;
	}

	/* DataTables controls: search input */
	body.dark-mode .card-log-table .dataTables_wrapper .dataTables_filter input {
		background: #141416 !important;
		box-shadow: none !important;
		border: 1px solid rgba(255, 255, 255, 0.08) !important;
		color: #f8fafc !important;
	}

	body.dark-mode .card-log-table .dataTables_wrapper .dataTables_filter input:focus {
		border-color: #21AC4D !important;
		box-shadow: 0 0 0 3px rgba(33, 172, 77, 0.2) !important;
	}

	/* DataTables info text */
	body.dark-mode .card-log-table .dataTables_wrapper .dataTables_info {
		color: #94a3b8 !important;
	}

	/* DataTables pagination */
	body.dark-mode .card-log-table .dataTables_wrapper .dataTables_paginate .page-item .page-link {
		background: #141416 !important;
		border: 1px solid rgba(255, 255, 255, 0.08) !important;
		box-shadow: none !important;
		color: #cbd5e1 !important;
	}

	body.dark-mode .card-log-table .dataTables_wrapper .dataTables_paginate .page-item.active .page-link {
		background: #21AC4D !important;
		border-color: #21AC4D !important;
		color: #ffffff !important;
		box-shadow: 0 2px 8px rgba(33, 172, 77, 0.35) !important;
	}

	body.dark-mode .card-log-table .dataTables_wrapper .dataTables_paginate .page-item.disabled .page-link {
		background: #141416 !important;
		border-color: rgba(255, 255, 255, 0.06) !important;
		color: #475569 !important;
		opacity: 0.6 !important;
	}

	/* Mobile card rows in dark mode */
	@media (max-width: 768px) {
		body.dark-mode .card-log-table #dataTable tbody tr {
			background: #141416 !important;
			box-shadow: 0 1px 3px rgba(0, 0, 0, 0.4) !important;
			border: 1px solid rgba(255, 255, 255, 0.08) !important;
		}

		body.dark-mode .card-log-table #dataTable tbody td,
		body.dark-mode .card-log-table table.dataTable tbody td {
			border-top: none !important;
			border-bottom: none !important;
		}

		body.dark-mode .card-log-table .dataTables_wrapper .dataTables_paginate .page-item .page-link {
			background: #141416 !important;
			border: 1px solid rgba(255, 255, 255, 0.08) !important;
			color: #cbd5e1 !important;
		}

		body.dark-mode .card-log-table .dataTables_wrapper .dataTables_paginate .page-item.disabled .page-link {
			background: #141416 !important;
			color: #475569 !important;
		}

		body.dark-mode .card-log-table .dataTables_wrapper .dataTables_info {
			color: #94a3b8 !important;
		}

		body.dark-mode .card-log-table .dataTables_wrapper .dataTables_filter label {
			color: #94a3b8 !important;
		}

		body.dark-mode .card-log-table .dataTables_wrapper .dataTables_filter input {
			background: #141416 !important;
			box-shadow: none !important;
			border: 1px solid rgba(255, 255, 255, 0.08) !important;
			color: #f8fafc !important;
		}

		body.dark-mode .card-log-table .dataTables_wrapper .dataTables_length select {
			background-color: #141416 !important;
			border: 1px solid rgba(255, 255, 255, 0.08) !important;
			box-shadow: none !important;
			color: #cbd5e1 !important;
		}
	}

	/* Action badge dark mode text adjustments */
	body.dark-mode .neu-log-action-add {
		background: rgba(33, 172, 77, 0.18) !important;
		color: #4ade80 !important;
		border-color: rgba(33, 172, 77, 0.35) !important;
	}

	body.dark-mode .neu-log-action-edit {
		background: rgba(2, 132, 199, 0.18) !important;
		color: #38bdf8 !important;
		border-color: rgba(2, 132, 199, 0.35) !important;
	}

	body.dark-mode .neu-log-action-delete {
		background: rgba(225, 29, 72, 0.18) !important;
		color: #fb7185 !important;
		border-color: rgba(225, 29, 72, 0.35) !important;
	}

	body.dark-mode .neu-log-action-info {
		background: rgba(100, 116, 139, 0.18) !important;
		color: #94a3b8 !important;
		border-color: rgba(100, 116, 139, 0.35) !important;
	}

	/* Summary description text in dark mode */
	body.dark-mode .neu-log-summary-content {
		color: #cbd5e1 !important;
	}

	body.dark-mode .neu-log-summary-item .sum-val {
		color: #f8fafc !important;
	}

	/* Transfer card in dark mode */
	body.dark-mode .neu-log-transfer-amount {
		color: #f8fafc !important;
	}

	body.dark-mode .neu-log-transfer-amount .curr-sign {
		color: #4ade80 !important;
	}

	body.dark-mode .neu-log-transfer-route .route-label {
		color: #94a3b8 !important;
	}

	body.dark-mode .neu-log-transfer-route .route-name {
		color: #e2e8f0 !important;
	}

	body.dark-mode .neu-log-transfer-route .route-arrow {
		color: #64748b !important;
	}

	body.dark-mode .neu-mobile-card-footer {
		border-color: rgba(255, 255, 255, 0.08) !important;
	}

	body.dark-mode .neu-mobile-card-time-row {
		background: transparent !important;
		border: none !important;
		color: #94a3b8 !important;
	}

	body.dark-mode .neu-log-time {
		color: #94a3b8 !important;
	}

	body.dark-mode .neu-log-user {
		color: #f8fafc !important;
	}

	body.dark-mode .neu-mobile-footer-label {
		color: #94a3b8 !important;
	}

	body.dark-mode .neu-log-user {
		color: #cbd5e1 !important;
	}

	body.dark-mode .neu-log-time {
		color: #94a3b8 !important;
	}
</style>
					<!-- Table Container -->
					<div class="table-responsive-sm shadow-soft card p-3 rounded-2xl card-log-table">
						<table id="dataTable" class="table w-100">
							<thead>
								<tr>
									<th class="cell-index" style="width: 45px;">#</th>
									<th class="cell-module" style="width: 140px;">Module</th>
									<th class="cell-action" style="width: 100px;">Action</th>
									<th class="cell-desc">Description</th>
									<th class="cell-action-by" style="width: 170px;">Action by</th>
									<th class="cell-date" style="width: 180px;">Date | Time</th>
								</tr>
							</thead>
							<tbody>
							</tbody>
						</table>
					</div>

					<!-- Activity Log Details Modal -->
					<div class="modal fade" id="modal-log-details" tabindex="-1" role="dialog" aria-labelledby="modal-log-details-title" aria-hidden="true">
						<div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 520px;">
							<div class="modal-content shadow-soft border-light" style="border-radius: 1.25rem; background: #e6e7ee;">
								<div class="modal-header border-bottom border-light pb-3">
									<div>
										<h3 class="modal-title font-weight-bold mb-1 text-dark" id="modal-log-details-title">Event Details</h3>
										<span class="text-muted" id="modal-log-subtitle">Activity Information</span>
									</div>
									<button type="button" class="close btn-close-neu" data-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<div class="modal-body py-4">
									<div class="neu-log-modal-meta-tray">
										<div class="d-flex align-items-center" style="gap: 8px;">
											<span id="modal-log-module-badge"></span>
											<span id="modal-log-action-badge"></span>
										</div>
										<span class="text-xs font-weight-bold text-muted" id="modal-log-time"></span>
									</div>

									<div class="mb-3">
										<label class="text-xs font-weight-bold text-muted text-uppercase tracking-wider mb-2">Event Breakdown</label>
										<div id="modal-log-breakdown" class="neu-log-modal-breakdown">
										</div>
									</div>

									<div class="d-flex align-items-center justify-content-between pt-2 border-top border-light-2 text-xs">
										<span class="text-muted font-weight-semibold">Triggered by:</span>
										<div class="neu-log-user-badge">
											<div class="neu-avatar-circle" id="modal-log-user-avatar" style="width: 24px; height: 24px; font-size: 0.68rem;">U</div>
											<strong class="text-dark" id="modal-log-user-name">User</strong>
										</div>
									</div>
								</div>
								<div class="modal-footer border-top border-light pt-3">
									<button type="button" class="btn btn-modal-close-custom" data-dismiss="modal">Close</button>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
</div>

<script src="<?= WEB_ROOT; ?>assets/js/activityLog.js?v=<?= APP_VERSION; ?>"></script>