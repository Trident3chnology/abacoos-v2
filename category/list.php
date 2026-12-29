<?php
if (!defined('WEB_ROOT')) {
	header('Location: ../index.php');
	exit;
}

if (!canUser('category_view')) {
	header('Location: ' . WEB_ROOT . '?error=' . urlencode('Access denied. You do not have permission to view categories.'));
	exit;
}

include 'modal-add-category.php';
include 'modal-edit-category.php';
?>
<div class="section bg-primary text-dark py-3 py-md-4">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-12">
				<div class="mb-4">
					
					<!-- Header Row: Title & Add Category Button -->
					<div class="d-flex align-items-center justify-content-between mb-3">
						<div>
							<span class="h5 mb-0 font-weight-bold d-block">List of Categories</span>
							<small class="text-muted d-block d-md-none" style="font-size: 0.72rem; margin-top: 2px;">Swipe left or tap to edit / delete</small>
						</div>

						<?php if (canUser('category_add')): ?>
						<button class="btn btn-icon-only btn-pill btn-primary shadow-soft neu-btn-press" type="button"
							aria-label="Add category" title="Add category" data-toggle="modal" data-target="#modal-add-category">
							<span aria-hidden="true" class="fas fa-plus"></span>
						</button>
						<?php endif; ?>
					</div>

<style>
	@media (max-width: 768px) {
		.card-category-table {
			padding: 1.15rem 0.85rem !important;
			border-radius: 1.25rem !important;
		}

		/* Search & Length Controls Layout */
		.card-category-table .dataTables_wrapper .row:first-child {
			display: flex !important;
			flex-direction: column-reverse !important;
			gap: 12px !important;
			margin-bottom: 1.15rem !important;
			margin-left: 0 !important;
			margin-right: 0 !important;
		}

		.card-category-table .dataTables_wrapper .dataTables_filter {
			width: 100% !important;
			text-align: left !important;
			float: none !important;
			padding: 0 !important;
		}

		.card-category-table .dataTables_wrapper .dataTables_filter label {
			display: flex !important;
			align-items: center !important;
			width: 100% !important;
			margin-bottom: 0 !important;
			font-size: 0.82rem !important;
			font-weight: 700 !important;
			color: #475569 !important;
			gap: 8px !important;
		}

		.card-category-table .dataTables_wrapper .dataTables_filter input {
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

		.card-category-table .dataTables_wrapper .dataTables_filter input:focus {
			border-color: #21AC4D !important;
			box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff, 0 0 0 3px rgba(33, 172, 77, 0.2) !important;
		}

		.card-category-table .dataTables_wrapper .dataTables_length {
			width: 100% !important;
			text-align: center !important;
			float: none !important;
			padding: 0 !important;
			display: flex !important;
			justify-content: center !important;
		}

		.card-category-table .dataTables_wrapper .dataTables_length label {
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

		.card-category-table .dataTables_wrapper .dataTables_length select {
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

		.card-category-table .dataTables_wrapper .dataTables_length select:hover {
			background-color: #dee0e7 !important;
			box-shadow: inset 1px 1px 3px #b8b9be, inset -1px -1px 3px #ffffff !important;
		}

		.card-category-table .dataTables_wrapper .dataTables_length select:focus {
			border-color: #21AC4D !important;
			box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff, 0 0 0 3px rgba(33, 172, 77, 0.18) !important;
		}

		/* Hide rigid desktop table header on mobile */
		.card-category-table #dataTable thead {
			display: none !important;
		}

		/* Reset table display */
		.card-category-table #dataTable,
		.card-category-table #dataTable tbody {
			display: block !important;
			width: 100% !important;
			border: none !important;
		}

		/* Remove default table striping & cell backgrounds on mobile */
		.card-category-table #dataTable tbody tr > *,
		.card-category-table #dataTable tbody tr td,
		.card-category-table #dataTable.table-striped tbody tr.odd > *,
		.card-category-table #dataTable.table-striped tbody tr.even > *,
		.card-category-table #dataTable.table-striped tbody tr:nth-of-type(odd) > *,
		.card-category-table #dataTable.table-striped tbody tr:nth-of-type(even) > *,
		.card-category-table table.dataTable.table-striped > tbody > tr:nth-of-type(odd) > *,
		.card-category-table table.dataTable.table-striped > tbody > tr:nth-of-type(even) > *,
		.card-category-table table.dataTable.table-striped > tbody > tr.odd > *,
		.card-category-table table.dataTable.table-striped > tbody > tr.even > *,
		.card-category-table table.dataTable > tbody > tr > *,
		.card-category-table table.dataTable.table-hover > tbody > tr:hover > * {
			box-shadow: none !important;
			background-color: transparent !important;
			background: transparent !important;
		}

		/* Mobile Card Container - High-Craft Soft Neumorphism (Preserves smooth sliding) */
		.card-category-table #dataTable tbody tr {
			display: block !important;
			position: relative !important;
			width: 100% !important;
			box-sizing: border-box !important;
			background: #e6e7ee !important;
			border-radius: 14px !important;
			/* Refined, organic soft neumorphic elevation: diffuse, non-muddy dual light */
			box-shadow: 2px 3px 6px rgba(184, 185, 190, 0.45), -2px -2px 6px rgba(255, 255, 255, 0.85) !important;
			border: 1px solid rgba(255, 255, 255, 0.6) !important;
			margin-bottom: 0.75rem !important;
			padding: 0 !important;
			overflow: hidden !important;
			touch-action: pan-y !important; /* Preserves vertical native touch scrolling */
			user-select: none !important;
			-webkit-user-select: none !important;
			transition: box-shadow 220ms cubic-bezier(0.23, 1, 0.32, 1), border-color 220ms cubic-bezier(0.23, 1, 0.32, 1) !important;
		}

		/* Hide # index column on mobile (except when empty state) */
		.card-category-table #dataTable tbody tr td.cell-index,
		.card-category-table #dataTable tbody tr td:nth-child(1):not(.dataTables_empty) {
			display: none !important;
		}

		/* Action Buttons Tray Behind Card - Subtle recessed action bed */
		.card-category-table #dataTable tbody tr td.cell-actions,
		.card-category-table #dataTable tbody tr td:nth-child(3) {
			position: absolute !important;
			top: 0 !important;
			right: 0 !important;
			bottom: 0 !important;
			width: 116px !important;
			height: 100% !important;
			z-index: 1 !important;
			display: flex !important;
			align-items: center !important;
			justify-content: flex-end !important;
			padding: 0 12px !important;
			margin: 0 !important;
			border: none !important;
			background: #e1e3ea !important;
			box-shadow: inset 2px 2px 4px rgba(184, 185, 190, 0.3) !important;
			border-top-right-radius: 14px !important;
			border-bottom-right-radius: 14px !important;
			box-sizing: border-box !important;
			opacity: 0 !important;
			pointer-events: none !important;
			transform: translateX(12px);
			transition: opacity 220ms cubic-bezier(0.23, 1, 0.32, 1), transform 220ms cubic-bezier(0.32, 0.72, 0, 1) !important;
		}

		/* Reveal buttons when row is swiped */
		.card-category-table #dataTable tbody tr.is-swiped td.cell-actions {
			opacity: 1 !important;
			pointer-events: auto !important;
			transform: translateX(0) !important;
		}

		.card-category-table #dataTable tbody tr td.cell-actions .category-btn-group {
			display: flex !important;
			align-items: center !important;
			gap: 10px !important;
		}

		.card-category-table #dataTable tbody tr td.cell-actions .btn-action-item {
			width: 36px !important;
			height: 36px !important;
			min-width: 36px !important;
			padding: 0 !important;
			display: inline-flex !important;
			align-items: center !important;
			justify-content: center !important;
			border-radius: 50% !important;
			background: #e6e7ee !important;
			box-shadow: 2px 2px 5px rgba(184, 185, 190, 0.5), -2px -2px 5px rgba(255, 255, 255, 0.9) !important;
			border: 1px solid rgba(255, 255, 255, 0.7) !important;
			transition: transform 160ms cubic-bezier(0.23, 1, 0.32, 1), box-shadow 160ms ease !important;
		}

		.card-category-table #dataTable tbody tr td.cell-actions .btn-action-edit {
			color: #334155 !important;
		}

		.card-category-table #dataTable tbody tr td.cell-actions .btn-action-delete {
			color: #e11d48 !important;
		}

		.card-category-table #dataTable tbody tr td.cell-actions .btn-action-item:active {
			transform: scale(0.92) !important;
			box-shadow: inset 1px 1px 3px rgba(184, 185, 190, 0.6), inset -1px -1px 3px #ffffff !important;
		}

		/* Mobile Dark Mode Action Buttons & Trays */
		body.dark-mode .card-category-table #dataTable tbody tr td.cell-actions,
		body.dark-mode .card-category-table #dataTable tbody tr td:nth-child(3) {
			background: #141416 !important;
			box-shadow: none !important;
		}

		body.dark-mode .card-category-table #dataTable tbody tr,
		body.dark-mode .card-category-table #dataTable tbody tr td.cell-name {
			background: #18191c !important;
			border-color: rgba(255, 255, 255, 0.08) !important;
			box-shadow: none !important;
		}

		body.dark-mode .card-category-table #dataTable tbody tr td.cell-actions .btn-action-item {
			background: #141416 !important;
			border: 1px solid rgba(255, 255, 255, 0.08) !important;
			box-shadow: none !important;
			color: #94a3b8 !important;
		}

		body.dark-mode .card-category-table #dataTable tbody tr td.cell-actions .btn-action-item:hover {
			background: #18191c !important;
			border-color: #21AC4D !important;
			color: #21AC4D !important;
			box-shadow: none !important;
		}

		body.dark-mode .card-category-table #dataTable tbody tr td.cell-actions .btn-action-item:active {
			box-shadow: none !important;
		}

		body.dark-mode .card-category-table #dataTable tbody tr td.cell-actions .btn-action-delete {
			color: #f43f5e !important;
		}

		/* Foreground Sliding Card Surface */
		.card-category-table #dataTable tbody tr td.cell-name,
		.card-category-table #dataTable tbody tr td:nth-child(2) {
			position: relative !important;
			z-index: 2 !important;
			display: flex !important;
			align-items: center !important;
			justify-content: flex-start !important;
			width: 100% !important;
			max-width: 100% !important;
			box-sizing: border-box !important;
			background: #e6e7ee !important;
			border-radius: 12px !important;
			box-shadow: none !important;
			padding: 0.85rem 1rem !important;
			border: none !important;
			margin: 0 !important;
			transform: translateX(0);
			will-change: transform;
			transition: transform 260ms cubic-bezier(0.32, 0.72, 0, 1);
			cursor: grab !important;
		}

		.card-category-table #dataTable tbody tr.is-swiped td.cell-name {
			cursor: pointer !important;
		}

		.card-category-table #dataTable tbody tr td.cell-name:active {
			cursor: grabbing !important;
		}

		/* Subtle theme-color accent indicator on swiping */
		.card-category-table #dataTable tbody tr td.cell-name .swipe-accent-line {
			position: absolute !important;
			top: 20% !important;
			bottom: 20% !important;
			right: 4px !important;
			width: 3px !important;
			border-radius: 4px !important;
			opacity: 0 !important;
			transform: scaleY(0.4) !important;
			transition: opacity 220ms cubic-bezier(0.23, 1, 0.32, 1), transform 220ms cubic-bezier(0.32, 0.72, 0, 1) !important;
			pointer-events: none !important;
		}

		.card-category-table #dataTable tbody tr.is-swiped td.cell-name .swipe-accent-line {
			opacity: 0.9 !important;
			transform: scaleY(1) !important;
		}

		.card-category-table #dataTable tbody tr.is-swiped {
			border-color: rgba(33, 172, 77, 0.45) !important;
		}

		.card-category-table #dataTable tbody tr td.cell-name .category-item-wrapper {
			display: flex !important;
			align-items: center !important;
			min-width: 0 !important;
			flex: 1 1 auto !important;
		}

		.card-category-table #dataTable tbody tr td.cell-name .category-name-text {
			font-size: 0.95rem !important;
			font-weight: 700 !important;
			color: #1e293b !important;
			white-space: nowrap !important;
			overflow: hidden !important;
			text-overflow: ellipsis !important;
			min-width: 0 !important;
		}

		@media (prefers-reduced-motion: reduce) {
			.card-category-table #dataTable tbody tr td.cell-name {
				transition: none !important;
			}
		}

		/* Empty table state */
		.card-category-table #dataTable tbody tr:has(td.dataTables_empty),
		.card-category-table #dataTable tbody tr.odd:has(td.dataTables_empty),
		.card-category-table #dataTable tbody tr.even:has(td.dataTables_empty) {
			display: block !important;
			width: 100% !important;
			text-align: center !important;
			padding: 0 !important;
			margin: 0 0 0.65rem 0 !important;
			background: #e6e7ee !important;
		}

		.card-category-table #dataTable tbody tr td.dataTables_empty,
		.card-category-table table.dataTable tbody tr td.dataTables_empty {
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
		.card-category-table .dataTables_wrapper .row:last-child {
			display: flex !important;
			flex-direction: column !important;
			align-items: center !important;
			gap: 12px !important;
			margin-top: 1.25rem !important;
			margin-left: 0 !important;
			margin-right: 0 !important;
		}

		.card-category-table .dataTables_wrapper .dataTables_info {
			text-align: center !important;
			font-size: 0.82rem !important;
			font-weight: 600 !important;
			color: #64748b !important;
			padding-top: 0 !important;
			width: 100% !important;
		}

		.card-category-table .dataTables_wrapper .dataTables_paginate {
			display: flex !important;
			justify-content: center !important;
			width: 100% !important;
			padding: 0 !important;
		}

		.card-category-table .dataTables_wrapper .dataTables_paginate .pagination {
			display: flex !important;
			gap: 8px !important;
			justify-content: center !important;
			flex-wrap: wrap !important;
			margin: 0 !important;
		}

		.card-category-table .dataTables_wrapper .dataTables_paginate .page-item .page-link {
			border-radius: 50px !important;
			background: #e6e7ee !important;
			box-shadow: 2px 2px 5px #b8b9be, -2px -2px 5px #ffffff !important;
			border: 1px solid rgba(255, 255, 255, 0.9) !important;
			color: #1e293b !important;
			font-weight: 700 !important;
			font-size: 0.82rem !important;
			padding: 0.45rem 1rem !important;
		}

		.card-category-table .dataTables_wrapper .dataTables_paginate .page-item.active .page-link {
			background: #21AC4D !important;
			color: #ffffff !important;
			box-shadow: 2px 2px 6px rgba(33, 172, 77, 0.4) !important;
			border-color: #21AC4D !important;
		}

		.card-category-table .dataTables_wrapper .dataTables_paginate .page-item.disabled .page-link {
			opacity: 0.55 !important;
			box-shadow: inset 1px 1px 2px #b8b9be, inset -1px -1px 2px #ffffff !important;
			background: #e6e7ee !important;
			color: #94a3b8 !important;
		}

		body.dark-mode .card-category-table .dataTables_wrapper .dataTables_paginate .page-item .page-link {
			background: #141416 !important;
			border: 1px solid rgba(255, 255, 255, 0.08) !important;
			color: #94a3b8 !important;
			box-shadow: none !important;
		}

		body.dark-mode .card-category-table .dataTables_wrapper .dataTables_paginate .page-item.active .page-link {
			background: #21AC4D !important;
			border-color: #21AC4D !important;
			color: #ffffff !important;
			box-shadow: none !important;
		}

		body.dark-mode .card-category-table .dataTables_wrapper .dataTables_paginate .page-item.disabled .page-link {
			background: #141416 !important;
			border-color: #1e293b !important;
			color: #475569 !important;
			box-shadow: none !important;
		}
	}

	/* Consistent Desktop styling for DataTables length select dropdown */
	.card-category-table .dataTables_wrapper .dataTables_length label {
		display: inline-flex !important;
		align-items: center !important;
		font-size: 0.84rem !important;
		font-weight: 600 !important;
		color: #64748b !important;
		gap: 8px !important;
		margin-bottom: 0 !important;
	}

	.card-category-table .dataTables_wrapper .dataTables_length select {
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

	.card-category-table .dataTables_wrapper .dataTables_length select:hover {
		background-color: #dee0e7 !important;
		box-shadow: inset 1px 1px 3px #b8b9be, inset -1px -1px 3px #ffffff !important;
	}

	.card-category-table .dataTables_wrapper .dataTables_length select:focus {
		border-color: #21AC4D !important;
		box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff, 0 0 0 3px rgba(33, 172, 77, 0.18) !important;
	}

	/* Desktop & Dark Mode Table Styling */
	.card-category-table #dataTable thead th {
		letter-spacing: 0.02em !important;
		padding: 0.75rem 1rem !important;
		white-space: nowrap !important;
	}

	.card-category-table #dataTable thead th.cell-actions {
		padding-right: 3.5rem !important;
		min-width: 140px !important;
	}

	.card-category-table #dataTable tbody td {
		padding: 0.75rem 1rem !important;
	}

	body.dark-mode .card-category-table {
		background-color: #18191c !important;
		border: 1px solid rgba(255, 255, 255, 0.08) !important;
		box-shadow: none !important;
	}

	body.dark-mode .card-category-table #dataTable,
	body.dark-mode .card-category-table #dataTable thead,
	body.dark-mode .card-category-table #dataTable thead th,
	body.dark-mode .card-category-table #dataTable tbody,
	body.dark-mode .card-category-table #dataTable tbody tr,
	body.dark-mode .card-category-table #dataTable tbody tr td {
		background-color: transparent !important;
		background: transparent !important;
		border-color: rgba(255, 255, 255, 0.08) !important;
		box-shadow: none !important;
		color: #cbd5e1 !important;
	}

	body.dark-mode .card-category-table #dataTable thead th {
		background-color: #141416 !important;
		color: #94a3b8 !important;
		border-bottom: 2px solid #334155 !important;
	}

	body.dark-mode .card-category-table #dataTable tbody tr td.cell-name .category-name-text {
		color: #f8fafc !important;
	}

	body.dark-mode .card-category-table #dataTable tbody tr:hover td {
		background-color: rgba(255, 255, 255, 0.04) !important;
	}
</style>
					<!-- Table Container -->
					<div class="table-responsive-sm shadow-soft card p-3 rounded-2xl card-category-table">
						<table id="dataTable" class="table table-striped w-100">
							<thead>
								<tr>
									<th class="cell-index">#</th>
									<th class="cell-name">Name</th>
									<th class="cell-actions text-right">Action</th>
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
</div>

<script>
window.canUserEditCategory = <?= canUser('category_edit') ? 'true' : 'false'; ?>;
window.canUserDeleteCategory = <?= canUser('category_delete') ? 'true' : 'false'; ?>;
</script>
<script src="<?= WEB_ROOT; ?>assets/js/setupValidation.js"></script>
<script src="<?= WEB_ROOT; ?>assets/js/category.js?v=<?= APP_VERSION; ?>"></script>
<script src="<?= WEB_ROOT; ?>assets/js/sweetAlert.js?v=<?= APP_VERSION; ?>"></script>