<?php
if (!defined('WEB_ROOT')) {
	header('Location: ../index.php');
	exit;
}
?>

<div class="section bg-primary text-dark py-3 py-md-4 import-export-page">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-12">

				<!-- Header Row: Title & Subtitle -->
				<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
					<div>
						<h1 class="h4 font-weight-black mb-1 d-flex align-items-center" style="letter-spacing: -0.02em;">
							<span class="d-inline-flex align-items-center justify-content-center rounded-circle mr-2" 
								  style="width: 38px; height: 38px; background: rgba(33, 172, 77, 0.12); color: #21AC4D;">
								<i class="fas fa-file-csv" style="font-size: 1.15rem;"></i>
							</span>
							Import & Export CSV
						</h1>
						<p class="text-muted small mb-0" style="font-size: 0.85rem;">
							Bulk export transaction data or seamlessly import transaction batches with auto-validation.
						</p>
					</div>

				</div>

				<!-- Navigation Pills: Export vs Import Segmented Track -->
				<div class="nav-wrapper position-relative mb-4">
					<div class="segmented-track-container p-1.5 rounded-pill shadow-inset border-light" id="importExportNavTrack">
						<ul class="nav nav-pills nav-fill flex-row m-0 p-0" id="importExportTabs" role="tablist">
							<li class="nav-item">
								<a class="nav-link custom-tab-pill active rounded-pill font-weight-bold py-2.5 px-4 d-flex align-items-center justify-content-center" 
								   id="export-tab" data-toggle="tab" href="#tab-export" role="tab" aria-controls="tab-export" aria-selected="true"
								   style="font-size: 0.88rem;">
									<i class="fas fa-file-export mr-2 tab-icon"></i> Export Transactions
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link custom-tab-pill rounded-pill font-weight-bold py-2.5 px-4 d-flex align-items-center justify-content-center" 
								   id="import-tab" data-toggle="tab" href="#tab-import" role="tab" aria-controls="tab-import" aria-selected="false"
								   style="font-size: 0.88rem;">
									<i class="fas fa-file-import mr-2 tab-icon"></i> Import Transactions
								</a>
							</li>
						</ul>
					</div>
				</div>

				<!-- Tab Contents -->
				<div class="tab-content" id="importExportTabContent">

					<!-- ========================================================
					     TAB 1: EXPORT TRANSACTIONS
					     ======================================================== -->
					<div class="tab-pane fade show active" id="tab-export" role="tabpanel" aria-labelledby="export-tab">
						<div class="card bg-primary border-light shadow-soft rounded-2xl p-4 mb-4 neu-module-card">
							
							<div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-light pb-3 neu-card-header-divider">
								<div>
									<h2 class="h6 font-weight-black mb-1 section-title">
										<i class="fas fa-filter text-success mr-2"></i> Export Filter Criteria
									</h2>
									<small class="text-muted section-subtitle">Choose date range and account parameters, or export all transactions directly.</small>
								</div>
							</div>

							<form id="form-export-csv" action="process.php" method="GET" target="_blank">
								<input type="hidden" name="action" value="export_csv">

								<div class="row">
									<!-- Start Date -->
									<div class="col-12 col-md-3 mb-3">
										<label class="font-weight-bold text-xs uppercase tracking-wider mb-2 filter-label" for="export-start-date">
											Start Date
										</label>
										<div class="filter-field-wrapper position-relative">
											<i class="far fa-calendar-alt filter-field-icon"></i>
											<input type="date" class="form-control rounded-pill modern-filter-input" id="export-start-date" name="start_date">
										</div>
									</div>

									<!-- End Date -->
									<div class="col-12 col-md-3 mb-3">
										<label class="font-weight-bold text-xs uppercase tracking-wider mb-2 filter-label" for="export-end-date">
											End Date
										</label>
										<div class="filter-field-wrapper position-relative">
											<i class="far fa-calendar-check filter-field-icon"></i>
											<input type="date" class="form-control rounded-pill modern-filter-input" id="export-end-date" name="end_date">
										</div>
									</div>

									<!-- Account Filter -->
									<div class="col-12 col-md-3 mb-3">
										<label class="font-weight-bold text-xs uppercase tracking-wider mb-2 filter-label" for="export-account">
											Account
										</label>
										<div class="filter-field-wrapper position-relative">
											<i class="fas fa-wallet filter-field-icon"></i>
											<select id="export-account" name="a_id" class="form-control rounded-pill modern-filter-input modern-filter-select">
												<option value="all">All Accounts</option>
											</select>
										</div>
									</div>

									<!-- Category Filter -->
									<div class="col-12 col-md-3 mb-3">
										<label class="font-weight-bold text-xs uppercase tracking-wider mb-2 filter-label" for="export-category">
											Category
										</label>
										<div class="filter-field-wrapper position-relative">
											<i class="fas fa-tag filter-field-icon"></i>
											<select id="export-category" name="c_id" class="form-control rounded-pill modern-filter-input modern-filter-select">
												<option value="all">All Categories</option>
											</select>
										</div>
									</div>

									<!-- Transaction Type -->
									<div class="col-12 col-md-3 mb-3">
										<label class="font-weight-bold text-xs uppercase tracking-wider mb-2 filter-label" for="export-type">
											Type
										</label>
										<div class="filter-field-wrapper position-relative">
											<i class="fas fa-arrows-alt-v filter-field-icon"></i>
											<select id="export-type" name="type" class="form-control rounded-pill modern-filter-input modern-filter-select">
												<option value="all">All Types</option>
												<option value="0">Inflow / Debits (IN)</option>
												<option value="1">Outflow / Credits (OUT)</option>
												<option value="transfer">Transfers</option>
											</select>
										</div>
									</div>

									<!-- Action Buttons -->
									<div class="col-12 col-md-9 mb-3 d-flex align-items-end justify-content-md-end">
										<div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
											<button type="button" id="btn-reset-export-filters" class="btn btn-sm btn-pill btn-reset-custom mr-2 px-3.5 py-2.5" style="border-radius: 50px;">
												<i class="fas fa-undo mr-1.5"></i> Reset
											</button>
											<button type="submit" class="btn btn-sm btn-pill btn-export-submit font-weight-bold px-4 py-2.5" style="border-radius: 50px;">
												<i class="fas fa-file-download mr-2"></i> Export to CSV
											</button>
										</div>
									</div>
								</div>
							</form>

						</div>

						<!-- Export Info Guidelines -->
						<div class="card bg-primary border-light shadow-soft rounded-2xl p-4">
							<div class="row align-items-center">
								<div class="col-auto">
									<div class="d-inline-flex align-items-center justify-content-center rounded-circle" 
										 style="width: 48px; height: 48px; background: rgba(33, 172, 77, 0.12); color: #21AC4D;">
										<i class="fas fa-info-circle fa-lg"></i>
									</div>
								</div>
								<div class="col">
									<h3 class="h6 font-weight-bold mb-1">CSV Format Notes</h3>
									<p class="text-muted small mb-0">
										The exported CSV file is encoded in UTF-8 with a Byte Order Mark (BOM) for direct compatibility with Microsoft Excel, Apple Numbers, and Google Sheets. All currency values are clean decimals for instant pivot tables.
									</p>
								</div>
							</div>
						</div>
					</div>

					<!-- ========================================================
					     TAB 2: IMPORT TRANSACTIONS
					     ======================================================== -->
					<div class="tab-pane fade" id="tab-import" role="tabpanel" aria-labelledby="import-tab">
						
						<!-- Step 1: Upload Card -->
						<div class="card bg-primary border-light shadow-soft rounded-2xl p-4 mb-4 neu-module-card" id="import-upload-card">
							
							<div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-light pb-3 neu-card-header-divider">
								<div>
									<h2 class="h6 font-weight-black mb-1 section-title">
										<i class="fas fa-cloud-upload-alt text-success mr-2"></i> Step 1: Select or Drop CSV File
									</h2>
									<small class="text-muted section-subtitle">Upload your CSV file to preview and validate the data before importing.</small>
								</div>
							</div>

							<!-- Drag & Drop Zone -->
							<div class="csv-dropzone p-4 p-md-5 text-center mb-3 rounded-2xl shadow-inset border-dashed" id="csv-dropzone" 
								 style="border: 2px dashed rgba(33, 172, 77, 0.4); cursor: pointer; transition: all 0.25s ease;">
								<input type="file" id="csv_file_input" name="csv_file" accept=".csv,text/csv" class="d-none">
								<div class="mb-3">
									<span class="d-inline-flex align-items-center justify-content-center rounded-circle dropzone-icon-circle" 
										  style="width: 58px; height: 58px; background: rgba(33, 172, 77, 0.15); color: #21AC4D;">
										<i class="fas fa-file-csv fa-2x"></i>
									</span>
								</div>
								<h3 class="h6 font-weight-bold mb-1" id="dropzone-text">Click to choose or drag & drop a .csv file</h3>
								<p class="text-muted small mb-0" id="dropzone-subtext">Columns required: <strong>Date, Account, Sub-Account, Type, Amount</strong></p>
								
								<div id="file-info-badge" class="mt-3 d-none">
									<span class="badge badge-success px-3 py-2 font-weight-bold" style="border-radius: 50px; font-size: 0.85rem;">
										<i class="fas fa-check-circle mr-1"></i> <span id="selected-file-name">filename.csv</span>
										(<span id="selected-file-size">0 KB</span>)
									</span>
								</div>
							</div>

							<!-- Auto Create Option -->
							<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between p-3 rounded-xl auto-create-box shadow-soft mb-3">
								<div class="custom-control custom-switch neu-custom-switch">
									<input type="checkbox" class="custom-control-input" id="auto_create_missing" checked>
									<label class="custom-control-label font-weight-bold text-sm filter-label" for="auto_create_missing" style="cursor: pointer;">
										Auto-create missing Accounts, Sub-Accounts, or Categories
									</label>
									<small class="form-text text-muted mt-0 d-block">
										If an account or category in the CSV is not found in your system, create it automatically.
									</small>
								</div>
								
								<div class="mt-3 mt-md-0 text-right">
									<button type="button" id="btn-parse-csv" class="btn btn-sm btn-pill btn-parse-submit font-weight-bold px-4 py-2.5" 
											style="border-radius: 50px;" disabled>
										<i class="fas fa-search mr-1.5"></i> Preview & Validate CSV
									</button>
								</div>
							</div>

						</div>

						<!-- Step 2: Live Preview & Validation Results -->
						<div class="card bg-primary border-light shadow-soft rounded-2xl p-4 mb-4 neu-module-card d-none" id="import-preview-card">
							
							<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-3 border-bottom border-light pb-3 neu-card-header-divider">
								<div>
									<h2 class="h6 font-weight-black mb-1 section-title">
										<i class="fas fa-tasks text-success mr-2"></i> Step 2: Data Preview & Verification
									</h2>
									<small class="text-muted section-subtitle">Review parsed rows. Invalid rows will be flagged and highlighted in red.</small>
								</div>
								<div class="mt-2 mt-md-0 d-flex align-items-center">
									<span class="badge badge-pill badge-info mr-2 px-3 py-2 font-weight-bold" id="badge-total-rows">0 Rows Total</span>
									<span class="badge badge-pill badge-success mr-2 px-3 py-2 font-weight-bold" id="badge-valid-rows">0 Valid</span>
									<span class="badge badge-pill badge-danger px-3 py-2 font-weight-bold" id="badge-error-rows">0 Errors</span>
								</div>
							</div>

							<!-- Preview Table -->
							<div class="table-responsive rounded-xl shadow-inset p-2 mb-3 preview-table-container" style="max-height: 420px; overflow-y: auto;">
								<table class="table table-sm table-striped align-items-center mb-0" id="preview-table">
									<thead>
										<tr>
											<th class="border-0 text-xs font-weight-bold">#</th>
											<th class="border-0 text-xs font-weight-bold">Status</th>
											<th class="border-0 text-xs font-weight-bold">Date</th>
											<th class="border-0 text-xs font-weight-bold">Account</th>
											<th class="border-0 text-xs font-weight-bold">Sub-Account</th>
											<th class="border-0 text-xs font-weight-bold">Category</th>
											<th class="border-0 text-xs font-weight-bold">Type</th>
											<th class="border-0 text-xs font-weight-bold text-right">Amount</th>
											<th class="border-0 text-xs font-weight-bold">Description</th>
										</tr>
									</thead>
									<tbody id="preview-table-body">
										<!-- Injected dynamically via JS -->
									</tbody>
								</table>
							</div>

							<!-- Actions -->
							<div class="d-flex align-items-center justify-content-between pt-2">
								<button type="button" id="btn-cancel-preview" class="btn btn-sm btn-pill btn-reset-custom px-3.5 py-2.5" style="border-radius: 50px;">
									<i class="fas fa-times mr-1.5"></i> Cancel & Choose Another File
								</button>

								<button type="button" id="btn-commit-import" class="btn btn-sm btn-pill btn-export-submit font-weight-bold px-4 py-2.5" 
										style="border-radius: 50px;">
									<i class="fas fa-check mr-1.5"></i> Confirm & Import Transactions
								</button>
							</div>

						</div>

						<!-- Step 3: Result Summary Card -->
						<div class="card bg-primary border-light shadow-soft rounded-2xl p-4 neu-module-card d-none" id="import-result-card">
							<div class="text-center py-4">
								<div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 result-success-circle" 
									 style="width: 68px; height: 68px; background: rgba(33, 172, 77, 0.15); color: #21AC4D;">
									<i class="fas fa-check fa-2x"></i>
								</div>
								<h3 class="h5 font-weight-black mb-2 section-title" id="import-result-title">Import Completed!</h3>
								<p class="text-muted mb-4 section-subtitle" id="import-result-desc">Transactions have been successfully added to your ledger.</p>
								
								<div class="d-flex align-items-center justify-content-center gap-3">
									<a href="<?= WEB_ROOT; ?>transaction" class="btn btn-sm btn-pill btn-export-submit font-weight-bold px-4 py-2.5 mr-2" style="border-radius: 50px;">
										<i class="fas fa-list mr-1.5"></i> View in Transactions
									</a>
									<button type="button" id="btn-import-another" class="btn btn-sm btn-pill btn-reset-custom px-3.5 py-2.5" style="border-radius: 50px;">
										<i class="fas fa-redo mr-1.5"></i> Import Another File
									</button>
								</div>
							</div>
						</div>

					</div>

				</div>

			</div>
		</div>
	</div>
</div>

<style>
/* =========================================================
   LIGHT MODE DESIGN SYSTEM & NEUMORPHIC BASE
   ========================================================= */
.segmented-track-container {
	background: #e6e7ee;
	border: 1px solid rgba(255, 255, 255, 0.8);
	box-shadow: inset 3px 3px 6px #b8b9be, inset -3px -3px 6px #ffffff;
}

.custom-tab-pill {
	color: #64748b !important;
	background: transparent !important;
	border: none !important;
	box-shadow: none !important;
	transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

.custom-tab-pill .tab-icon {
	color: #64748b;
	transition: all 0.25s ease;
}

.custom-tab-pill:hover {
	color: #1e293b !important;
}

.custom-tab-pill.active {
	background: #e6e7ee !important;
	color: #21AC4D !important;
	box-shadow: 4px 4px 10px #b8b9be, -4px -4px 10px #ffffff !important;
}

.custom-tab-pill.active .tab-icon {
	color: #21AC4D !important;
	transform: scale(1.1);
}

/* Sample Template Button */
.btn-sample-template {
	background: #e6e7ee;
	color: #1e293b !important;
	border: 1px solid rgba(255, 255, 255, 0.7);
	box-shadow: 3px 3px 6px #b8b9be, -3px -3px 6px #ffffff;
	transition: all 0.2s ease;
}

.btn-sample-template:hover {
	background: #dfe1e9;
	color: #21AC4D !important;
	transform: translateY(-1px);
	box-shadow: 4px 4px 10px #b0b1b6, -4px -4px 10px #ffffff;
}

/* Reset Button */
.btn-reset-custom {
	background: #e6e7ee;
	color: #475569 !important;
	border: 1px solid rgba(255, 255, 255, 0.7);
	box-shadow: 3px 3px 6px #b8b9be, -3px -3px 6px #ffffff;
	font-weight: 600;
	transition: all 0.2s ease;
}

.btn-reset-custom:hover {
	background: #dfe1e9;
	color: #0f172a !important;
	transform: translateY(-1px);
}

/* Export / Confirm Action Button (Vibrant Emerald Gradient) */
.btn-export-submit {
	background: linear-gradient(135deg, #25ba54 0%, #1c9441 100%) !important;
	color: #ffffff !important;
	border: none !important;
	box-shadow: 3px 3px 8px rgba(33, 172, 77, 0.45) !important;
	transition: all 0.2s ease !important;
}

.btn-export-submit:hover {
	background: linear-gradient(135deg, #28c962 0%, #21AC4D 100%) !important;
	transform: translateY(-1.5px) !important;
	box-shadow: 0 6px 18px rgba(33, 172, 77, 0.5) !important;
	color: #ffffff !important;
}

.btn-export-submit:active {
	transform: scale(0.98) !important;
}

/* Parse Button */
.btn-parse-submit {
	background: linear-gradient(135deg, #25ba54 0%, #1c9441 100%) !important;
	color: #ffffff !important;
	border: none !important;
	box-shadow: 3px 3px 8px rgba(33, 172, 77, 0.45) !important;
	transition: all 0.2s ease !important;
}

.btn-parse-submit:hover:not(:disabled) {
	background: linear-gradient(135deg, #28c962 0%, #21AC4D 100%) !important;
	transform: translateY(-1.5px) !important;
	box-shadow: 0 6px 18px rgba(33, 172, 77, 0.5) !important;
	color: #ffffff !important;
}

.btn-parse-submit:disabled {
	background: #94a3b8 !important;
	box-shadow: none !important;
	opacity: 0.6;
	cursor: not-allowed;
}

.auto-create-box {
	background: #e6e7ee;
}

.filter-label {
	color: #475569;
}

/* Custom Neumorphic Switch for Auto-Create */
.neu-custom-switch {
	padding-left: 3.2rem !important;
	min-height: 1.6rem !important;
	position: relative;
}

.neu-custom-switch .custom-control-label {
	cursor: pointer !important;
	user-select: none !important;
	padding-top: 1px;
}

.neu-custom-switch .custom-control-label::before {
	top: 0.15rem !important;
	left: -3.2rem !important;
	width: 2.5rem !important;
	height: 1.35rem !important;
	background-color: #d1d5db !important;
	border-radius: 50px !important;
	border: 1px solid rgba(255, 255, 255, 0.8) !important;
	box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff !important;
	transition: all 0.22s cubic-bezier(0.23, 1, 0.32, 1) !important;
}

.neu-custom-switch .custom-control-input:checked ~ .custom-control-label::before {
	background-color: #21AC4D !important;
	border-color: #178338 !important;
	box-shadow: inset 1px 1px 3px rgba(0, 0, 0, 0.25), 0 2px 6px rgba(33, 172, 77, 0.35) !important;
}

.neu-custom-switch .custom-control-label::after {
	top: calc(0.15rem + 2px) !important;
	left: calc(-3.2rem + 2px) !important;
	width: calc(1.35rem - 4px) !important;
	height: calc(1.35rem - 4px) !important;
	border-radius: 50% !important;
	background-color: #ffffff !important;
	box-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2), -1px -1px 2px #ffffff !important;
	transition: transform 0.22s cubic-bezier(0.23, 1, 0.32, 1) !important;
}

.neu-custom-switch .custom-control-input:checked ~ .custom-control-label::after {
	background-color: #ffffff !important;
	box-shadow: -2px 2px 4px rgba(0, 0, 0, 0.2) !important;
	transform: translateX(1.15rem) !important;
}

/* =========================================================
   MODERN UNIFIED FILTER INPUTS (No Double-Bubble Nesting)
   ========================================================= */
.filter-field-wrapper {
	position: relative;
	width: 100%;
}

.filter-field-icon {
	position: absolute;
	left: 16px;
	top: 50%;
	transform: translateY(-50%);
	font-size: 0.88rem;
	color: #64748b;
	pointer-events: none;
	z-index: 3;
	transition: color 0.2s ease;
}

.filter-field-wrapper:focus-within .filter-field-icon {
	color: #21AC4D;
}

.modern-filter-input {
	height: 44px !important;
	padding-left: 42px !important;
	padding-right: 18px !important;
	font-size: 0.88rem !important;
	font-weight: 600 !important;
	background: #e6e7ee !important;
	border: 1px solid rgba(255, 255, 255, 0.9) !important;
	box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff !important;
	color: #0f172a !important;
	transition: all 0.2s ease !important;
}

.modern-filter-input:focus {
	border-color: #21AC4D !important;
	box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff, 0 0 0 3px rgba(33, 172, 77, 0.15) !important;
	outline: none !important;
}

.modern-filter-select {
	cursor: pointer;
	appearance: none;
	-webkit-appearance: none;
	background-image: url("data:image/svg2+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
	background-repeat: no-repeat !important;
	background-position: right 14px center !important;
	background-size: 12px 10px !important;
}

/* Clean calendar picker icon */
.modern-filter-input::-webkit-calendar-picker-indicator {
	cursor: pointer;
	opacity: 0.6;
	transition: opacity 0.2s ease;
}

.modern-filter-input::-webkit-calendar-picker-indicator:hover {
	opacity: 1;
}

/* =========================================================
   DARK MODE COMPREHENSIVE OVERRIDES
   ========================================================= */
body.dark-mode .section.bg-primary {
	background: #121214 !important;
}

body.dark-mode .neu-module-card {
	background: #18191c !important;
	border: 1px solid rgba(255, 255, 255, 0.08) !important;
	box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.5) !important;
}

body.dark-mode .neu-card-header-divider {
	border-bottom-color: rgba(255, 255, 255, 0.08) !important;
}

body.dark-mode .section-title {
	color: #f1f5f9 !important;
}

body.dark-mode .section-subtitle {
	color: #94a3b8 !important;
}

body.dark-mode .filter-label {
	color: #cbd5e1 !important;
}

/* Dark Mode Segmented Nav Track */
body.dark-mode .segmented-track-container {
	background: #141416 !important;
	border: 1px solid rgba(255, 255, 255, 0.08) !important;
	box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.6) !important;
}

body.dark-mode .custom-tab-pill {
	color: #94a3b8 !important;
}

body.dark-mode .custom-tab-pill .tab-icon {
	color: #94a3b8 !important;
}

body.dark-mode .custom-tab-pill:hover {
	color: #e2e8f0 !important;
	background: rgba(255, 255, 255, 0.03) !important;
}

body.dark-mode .custom-tab-pill.active {
	background: #232428 !important;
	color: #21AC4D !important;
	border: 1px solid rgba(33, 172, 77, 0.4) !important;
	box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4) !important;
}

body.dark-mode .custom-tab-pill.active .tab-icon {
	color: #21AC4D !important;
}

/* Dark Mode Download Sample Template Button */
body.dark-mode .btn-sample-template {
	background: #1c1c1f !important;
	color: #e2e8f0 !important;
	border: 1px solid rgba(255, 255, 255, 0.08) !important;
	box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3) !important;
}

body.dark-mode .btn-sample-template:hover {
	background: #232428 !important;
	border-color: #21AC4D !important;
	color: #21AC4D !important;
	box-shadow: 0 4px 12px rgba(33, 172, 77, 0.25) !important;
}

/* Dark Mode Reset Button */
body.dark-mode .btn-reset-custom {
	background: #1c1c1f !important;
	color: #cbd5e1 !important;
	border: 1px solid rgba(255, 255, 255, 0.08) !important;
	box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3) !important;
}

body.dark-mode .btn-reset-custom:hover {
	background: #232428 !important;
	border-color: #475569 !important;
	color: #ffffff !important;
}

/* Dark Mode Modern Unified Filter Inputs */
body.dark-mode .filter-field-icon {
	color: #64748b;
}

body.dark-mode .filter-field-wrapper:focus-within .filter-field-icon {
	color: #21AC4D;
}

body.dark-mode .modern-filter-input {
	background: #141416 !important;
	border: 1px solid rgba(255, 255, 255, 0.1) !important;
	color: #f1f5f9 !important;
	box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.5) !important;
}

body.dark-mode .modern-filter-input:focus {
	border-color: #21AC4D !important;
	color: #ffffff !important;
	box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.5), 0 0 0 3px rgba(33, 172, 77, 0.15) !important;
}

body.dark-mode .modern-filter-input option {
	background: #18191c !important;
	color: #f1f5f9 !important;
}

body.dark-mode .modern-filter-input::-webkit-calendar-picker-indicator {
	filter: invert(1) brightness(0.8) !important;
	opacity: 0.7;
}

body.dark-mode .modern-filter-input::-webkit-calendar-picker-indicator:hover {
	opacity: 1;
}

body.dark-mode .modern-filter-select {
	background-image: url("data:image/svg2+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
}

/* Dark Mode Dropzone */
body.dark-mode .csv-dropzone {
	background: #141416 !important;
	border: 2px dashed rgba(255, 255, 255, 0.12) !important;
	box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.4) !important;
}

body.dark-mode .csv-dropzone:hover,
body.dark-mode .csv-dropzone.dragover {
	background: #1c1c1f !important;
	border-color: #21AC4D !important;
}

body.dark-mode #dropzone-text {
	color: #f1f5f9 !important;
}

body.dark-mode .dropzone-icon-circle {
	background: rgba(33, 172, 77, 0.18) !important;
	box-shadow: 0 0 16px rgba(33, 172, 77, 0.25) !important;
}

/* Dark Mode Auto-create container */
body.dark-mode .auto-create-box {
	background: #141416 !important;
	border: 1px solid rgba(255, 255, 255, 0.08) !important;
	box-shadow: none !important;
}

body.dark-mode .neu-custom-switch .custom-control-label::before {
	background-color: #1c1c1f !important;
	border-color: rgba(255, 255, 255, 0.1) !important;
	box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.4) !important;
}

body.dark-mode .neu-custom-switch .custom-control-input:checked ~ .custom-control-label::before {
	background-color: #21AC4D !important;
	border-color: #178338 !important;
	box-shadow: 0 0 12px rgba(33, 172, 77, 0.4) !important;
}

body.dark-mode .neu-custom-switch .custom-control-label::after {
	background-color: #94a3b8 !important;
	box-shadow: none !important;
}

body.dark-mode .neu-custom-switch .custom-control-input:checked ~ .custom-control-label::after {
	background-color: #ffffff !important;
	box-shadow: 0 2px 4px rgba(0, 0, 0, 0.4) !important;
}

/* Dark Mode Table Preview */
body.dark-mode .preview-table-container {
	background: #141416 !important;
	border: 1px solid rgba(255, 255, 255, 0.08) !important;
	box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.5) !important;
}

body.dark-mode #preview-table th {
	background: #18191c !important;
	color: #94a3b8 !important;
	border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
}

body.dark-mode #preview-table td {
	color: #cbd5e1 !important;
	border-color: rgba(255, 255, 255, 0.06) !important;
}

body.dark-mode #preview-table tr.table-danger td {
	background: rgba(220, 38, 38, 0.15) !important;
	color: #fca5a5 !important;
}

body.dark-mode .badge-light {
	background: #1c1c1f !important;
	color: #cbd5e1 !important;
	border-color: rgba(255, 255, 255, 0.08) !important;
}

/* Dark Mode Result Card */
body.dark-mode .result-success-circle {
	background: rgba(33, 172, 77, 0.2) !important;
	box-shadow: 0 0 20px rgba(33, 172, 77, 0.3) !important;
}

/* =========================================================
   MOBILE-ONLY MODERN REDESIGN (max-width: 768px)
   Premium App-Like Experience for Mobile
   ========================================================= */
@media screen and (max-width: 768px) {
	/* Page background */
	.import-export-page.section.bg-primary {
		padding-top: 1rem !important;
		padding-bottom: 2rem !important;
	}

	/* Container - Edge to edge with breathing room */
	.import-export-page .container {
		padding-left: 1rem !important;
		padding-right: 1rem !important;
	}

	/* Header - Cleaner, more compact */
	.import-export-page .d-flex.flex-column.flex-md-row {
		margin-bottom: 1.25rem !important;
	}

	.import-export-page h1.h4 {
		font-size: 1.35rem !important;
		margin-bottom: 0.35rem !important;
		letter-spacing: -0.02em !important;
	}

	.import-export-page h1.h4 span[style*="width"] {
		width: 34px !important;
		height: 34px !important;
	}

	.import-export-page h1.h4 i {
		font-size: 1rem !important;
	}

	.import-export-page p.text-muted.small {
		font-size: 0.82rem !important;
		opacity: 0.85 !important;
	}

	/* Segmented Control - Premium iOS 17 Style */
	.import-export-page .mb-4.d-flex.justify-content-center {
		padding: 0 !important;
		margin-bottom: 1.5rem !important;
		margin-top: 0 !important;
	}

	.import-export-page .segmented-track-container {
		width: 100% !important;
		border-radius: 1rem !important;
		padding: 4px !important;
		margin: 0 !important;
		display: flex !important;
		box-shadow: inset 2px 2px 5px rgba(184, 185, 190, 0.5), inset -2px -2px 5px rgba(255, 255, 255, 0.7) !important;
	}

	body.dark-mode .import-export-page .segmented-track-container {
		box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.6) !important;
	}

	.import-export-page .segmented-track-container .nav-pills {
		gap: 5px !important;
		width: 100% !important;
		margin: 0 !important;
		padding: 0 !important;
		display: flex !important;
	}

	.import-export-page .segmented-track-container .nav-item {
		flex: 1 !important;
		margin: 0 !important;
		padding: 0 !important;
	}

	.import-export-page .custom-tab-pill {
		font-size: 0.82rem !important;
		font-weight: 700 !important;
		padding: 0.7rem 0.5rem !important;
		border-radius: 0.8rem !important;
		transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
		width: 100% !important;
		margin: 0 !important;
		display: flex !important;
		align-items: center !important;
		justify-content: center !important;
		min-height: 44px !important;
		line-height: 1.2 !important;
	}

	.import-export-page .custom-tab-pill .tab-icon {
		font-size: 0.95rem !important;
		margin-right: 0.45rem !important;
	}

	.import-export-page .custom-tab-pill .tab-label {
		font-size: 0.8rem !important;
		letter-spacing: -0.01em !important;
	}

	.import-export-page .custom-tab-pill.active {
		transform: scale(1) !important;
		box-shadow: 3px 3px 8px rgba(184, 185, 190, 0.4), -3px -3px 8px rgba(255, 255, 255, 0.9) !important;
	}

	body.dark-mode .import-export-page .custom-tab-pill.active {
		box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5) !important;
	}

	/* Module Cards - Softer, More Premium */
	.import-export-page .neu-module-card {
		padding: 1.25rem !important;
		border-radius: 1.25rem !important;
		margin-bottom: 1.25rem !important;
		box-shadow: 3px 3px 10px rgba(184, 185, 190, 0.35), -3px -3px 10px rgba(255, 255, 255, 0.8) !important;
	}

	body.dark-mode .import-export-page .neu-module-card {
		box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4) !important;
	}

	.import-export-page .neu-card-header-divider {
		margin-bottom: 1.15rem !important;
		padding-bottom: 1rem !important;
	}

	.import-export-page .section-title {
		font-size: 1rem !important;
		margin-bottom: 0.3rem !important;
	}

	.import-export-page .section-title i {
		font-size: 0.95rem !important;
	}

	.import-export-page .section-subtitle {
		font-size: 0.8rem !important;
		line-height: 1.45 !important;
		opacity: 0.8 !important;
	}

	/* Form Rows - Better Spacing */
	.import-export-page .neu-module-card .row {
		margin-left: -0.5rem !important;
		margin-right: -0.5rem !important;
	}

	.import-export-page .neu-module-card .row > [class*="col-"] {
		padding-left: 0.5rem !important;
		padding-right: 0.5rem !important;
		margin-bottom: 1rem !important;
	}

	.import-export-page .neu-module-card .row > [class*="col-"]:last-child {
		margin-bottom: 0 !important;
	}

	/* Filter Labels - Modern Typography */
	.import-export-page .filter-label {
		font-size: 0.7rem !important;
		font-weight: 800 !important;
		text-transform: uppercase !important;
		letter-spacing: 0.06em !important;
		margin-bottom: 0.5rem !important;
		color: #64748b !important;
	}

	body.dark-mode .import-export-page .filter-label {
		color: #94a3b8 !important;
	}

	/* Filter Inputs - Optimized Touch Targets */
	.import-export-page .filter-field-wrapper {
		width: 100% !important;
	}

	.import-export-page .filter-field-icon {
		left: 16px !important;
		font-size: 0.95rem !important;
	}

	.import-export-page .modern-filter-input {
		height: 48px !important;
		padding-left: 44px !important;
		padding-right: 16px !important;
		font-size: 0.9rem !important;
		font-weight: 600 !important;
		border-radius: 1rem !important;
		border-width: 1.5px !important;
	}

	.import-export-page .modern-filter-select {
		background-position: right 16px center !important;
		background-size: 14px 11px !important;
	}

	/* Buttons - Full Width, Better Touch */
	.import-export-page .d-flex.justify-content-md-end,
	.import-export-page .d-flex.align-items-center.gap-2 {
		flex-direction: column !important;
		align-items: stretch !important;
		width: 100% !important;
		gap: 0.75rem !important;
		margin-top: 0.25rem !important;
	}

	.import-export-page .btn-reset-custom,
	.import-export-page .btn-export-submit,
	.import-export-page .btn-parse-submit,
	.import-export-page .btn-sample-template {
		width: 100% !important;
		min-height: 50px !important;
		margin: 0 !important;
		padding: 0.85rem 1.5rem !important;
		font-size: 0.92rem !important;
		font-weight: 700 !important;
		border-radius: 1rem !important;
		display: flex !important;
		align-items: center !important;
		justify-content: center !important;
		letter-spacing: -0.01em !important;
	}

	.import-export-page .btn-export-submit,
	.import-export-page .btn-parse-submit {
		order: -1 !important;
		box-shadow: 0 4px 14px rgba(33, 172, 77, 0.35) !important;
	}

	.import-export-page .btn-reset-custom {
		order: 1 !important;
	}

	.import-export-page .btn i,
	.import-export-page .btn .fas,
	.import-export-page .btn .far {
		margin-right: 0.55rem !important;
		font-size: 0.9rem !important;
	}

	/* Info Card - Compact */
	.import-export-page .card.bg-primary.border-light.shadow-soft {
		padding: 1.15rem !important;
		border-radius: 1.15rem !important;
	}

	.import-export-page .card .col-auto [style*="width: 48px"] {
		width: 44px !important;
		height: 44px !important;
	}

	.import-export-page .card h3.h6 {
		font-size: 0.95rem !important;
		margin-bottom: 0.4rem !important;
	}

	.import-export-page .card p.text-muted.small {
		font-size: 0.8rem !important;
		line-height: 1.5 !important;
	}

	/* Dropzone - Premium Upload Area */
	.import-export-page .csv-dropzone {
		padding: 2rem 1.25rem !important;
		border-radius: 1.15rem !important;
		border-width: 2.5px !important;
		transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
	}

	.import-export-page .csv-dropzone:hover,
	.import-export-page .csv-dropzone.dragover {
		border-color: #21AC4D !important;
		background: rgba(33, 172, 77, 0.03) !important;
		transform: scale(1.01) !important;
	}

	body.dark-mode .import-export-page .csv-dropzone:hover,
	body.dark-mode .import-export-page .csv-dropzone.dragover {
		background: rgba(33, 172, 77, 0.08) !important;
	}

	.import-export-page .dropzone-icon-circle {
		width: 60px !important;
		height: 60px !important;
		margin-bottom: 1rem !important;
	}

	.import-export-page .dropzone-icon-circle i {
		font-size: 1.6rem !important;
	}

	.import-export-page #dropzone-text {
		font-size: 0.95rem !important;
		font-weight: 700 !important;
		margin-bottom: 0.4rem !important;
	}

	.import-export-page #dropzone-subtext {
		font-size: 0.8rem !important;
		line-height: 1.5 !important;
	}

	.import-export-page #file-info-badge {
		margin-top: 1rem !important;
	}

	.import-export-page #file-info-badge .badge {
		font-size: 0.82rem !important;
		padding: 0.6rem 1.15rem !important;
		border-radius: 2rem !important;
	}

	/* Auto-Create Box - Stack Vertically */
	.import-export-page .auto-create-box {
		flex-direction: column !important;
		align-items: flex-start !important;
		padding: 1.15rem !important;
		border-radius: 1rem !important;
		gap: 1rem !important;
	}

	.import-export-page .auto-create-box .neu-custom-switch {
		width: 100% !important;
	}

	.import-export-page .auto-create-box .text-right {
		width: 100% !important;
		text-align: left !important;
		margin: 0 !important;
	}

	.import-export-page .neu-custom-switch .custom-control-label {
		font-size: 0.88rem !important;
		font-weight: 700 !important;
	}

	.import-export-page .neu-custom-switch small.form-text {
		font-size: 0.76rem !important;
		margin-top: 0.35rem !important;
		line-height: 1.4 !important;
	}

	/* Preview Card - Better Layout */
	.import-export-page #import-preview-card .d-flex.justify-content-between {
		flex-direction: column !important;
		align-items: flex-start !important;
		gap: 1rem !important;
	}

	.import-export-page #import-preview-card .d-flex.align-items-center {
		flex-wrap: wrap !important;
		gap: 0.5rem !important;
	}

	.import-export-page .badge-pill {
		font-size: 0.74rem !important;
		font-weight: 700 !important;
		padding: 0.4rem 0.85rem !important;
		border-radius: 2rem !important;
	}

	/* Preview Table - Smooth Scroll */
	.import-export-page .preview-table-container {
		max-height: 380px !important;
		border-radius: 1rem !important;
		padding: 0.65rem !important;
		overflow-x: auto !important;
		overflow-y: auto !important;
		-webkit-overflow-scrolling: touch !important;
	}

	.import-export-page #preview-table {
		font-size: 0.78rem !important;
		min-width: 750px !important;
	}

	.import-export-page #preview-table th {
		font-size: 0.72rem !important;
		font-weight: 800 !important;
		text-transform: uppercase !important;
		letter-spacing: 0.04em !important;
		padding: 0.65rem 0.75rem !important;
	}

	.import-export-page #preview-table td {
		padding: 0.7rem 0.75rem !important;
	}

	/* Preview Actions - Stack */
	.import-export-page #import-preview-card .d-flex.pt-2 {
		flex-direction: column-reverse !important;
		gap: 0.75rem !important;
		padding-top: 1.25rem !important;
	}

	.import-export-page #import-preview-card .d-flex.pt-2 button {
		width: 100% !important;
	}

	/* Result Card - Celebration Style */
	.import-export-page #import-result-card .text-center {
		padding: 2.5rem 1.25rem !important;
	}

	.import-export-page .result-success-circle {
		width: 70px !important;
		height: 70px !important;
		margin-bottom: 1.25rem !important;
	}

	.import-export-page .result-success-circle i {
		font-size: 1.8rem !important;
	}

	.import-export-page #import-result-title {
		font-size: 1.25rem !important;
		font-weight: 800 !important;
		margin-bottom: 0.6rem !important;
	}

	.import-export-page #import-result-desc {
		font-size: 0.88rem !important;
		margin-bottom: 1.75rem !important;
		opacity: 0.85 !important;
	}

	.import-export-page #import-result-card .d-flex.gap-3 {
		flex-direction: column !important;
		width: 100% !important;
		gap: 0.75rem !important;
	}

	.import-export-page #import-result-card .btn {
		width: 100% !important;
		margin: 0 !important;
	}
}

</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
	// 1. Load Filter Options (Accounts & Categories for Export)
	fetch('process.php?action=filter_options')
		.then(res => res.json())
		.then(res => {
			if (res.status) {
				const accSelect = document.getElementById('export-account');
				if (accSelect && Array.isArray(res.accounts)) {
					res.accounts.forEach(acc => {
						const opt = document.createElement('option');
						opt.value = acc.a_id;
						opt.textContent = acc.account_name;
						accSelect.appendChild(opt);
					});
				}

				const catSelect = document.getElementById('export-category');
				if (catSelect && Array.isArray(res.categories)) {
					res.categories.forEach(cat => {
						const opt = document.createElement('option');
						opt.value = cat.c_id;
						opt.textContent = cat.category_name;
						catSelect.appendChild(opt);
					});
				}
			}
		})
		.catch(err => console.error('Error fetching filter options:', err));

	// Reset Export Filters
	const btnResetExport = document.getElementById('btn-reset-export-filters');
	if (btnResetExport) {
		btnResetExport.addEventListener('click', function () {
			document.getElementById('form-export-csv').reset();
		});
	}

	// 2. CSV Drag & Drop and File Selection Handlers
	const dropzone = document.getElementById('csv-dropzone');
	const fileInput = document.getElementById('csv_file_input');
	const fileInfoBadge = document.getElementById('file-info-badge');
	const selectedFileName = document.getElementById('selected-file-name');
	const selectedFileSize = document.getElementById('selected-file-size');
	const btnParse = document.getElementById('btn-parse-csv');
	let currentSelectedFile = null;
	let parsedTransactions = [];

	if (dropzone && fileInput) {
		dropzone.addEventListener('click', () => fileInput.click());

		dropzone.addEventListener('dragover', (e) => {
			e.preventDefault();
			dropzone.classList.add('dragover');
		});

		dropzone.addEventListener('dragleave', () => {
			dropzone.classList.remove('dragover');
		});

		dropzone.addEventListener('drop', (e) => {
			e.preventDefault();
			dropzone.classList.remove('dragover');
			if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
				handleFileSelection(e.dataTransfer.files[0]);
			}
		});

		fileInput.addEventListener('change', () => {
			if (fileInput.files && fileInput.files.length > 0) {
				handleFileSelection(fileInput.files[0]);
			}
		});
	}

	function handleFileSelection(file) {
		if (!file.name.toLowerCase().endsWith('.csv') && !file.name.toLowerCase().endsWith('.txt')) {
			if (window.Swal) {
				Swal.fire({
					icon: 'error',
					title: 'Invalid File Type',
					text: 'Please select a valid CSV file (.csv).'
				});
			} else {
				alert('Please select a valid CSV file (.csv).');
			}
			return;
		}

		currentSelectedFile = file;
		selectedFileName.textContent = file.name;
		selectedFileSize.textContent = (file.size / 1024).toFixed(1) + ' KB';
		fileInfoBadge.classList.remove('d-none');
		btnParse.removeAttribute('disabled');
	}

	// 3. Parse & Preview CSV
	if (btnParse) {
		btnParse.addEventListener('click', function () {
			if (!currentSelectedFile) return;

			const formData = new FormData();
			formData.append('csv_file', currentSelectedFile);

			btnParse.disabled = true;
			btnParse.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Parsing CSV...';

			fetch('process.php?action=preview_import', {
				method: 'POST',
				body: formData
			})
			.then(res => res.json())
			.then(res => {
				btnParse.disabled = false;
				btnParse.innerHTML = '<i class="fas fa-search mr-1"></i> Preview & Validate CSV';

				if (!res.status) {
					if (window.Swal) {
						Swal.fire({
							icon: 'error',
							title: 'Preview Failed',
							text: res.message || 'Unable to parse CSV.'
						});
					} else {
						alert(res.message || 'Unable to parse CSV.');
					}
					return;
				}

				parsedTransactions = res.rows || [];
				renderPreviewTable(res);
			})
			.catch(err => {
				btnParse.disabled = false;
				btnParse.innerHTML = '<i class="fas fa-search mr-1"></i> Preview & Validate CSV';
				console.error(err);
				alert('Error communicating with server.');
			});
		});
	}

	function renderPreviewTable(data) {
		const previewCard = document.getElementById('import-preview-card');
		const uploadCard = document.getElementById('import-upload-card');
		const tbody = document.getElementById('preview-table-body');

		document.getElementById('badge-total-rows').textContent = data.total_rows + ' Rows Total';
		document.getElementById('badge-valid-rows').textContent = data.valid_count + ' Valid';
		document.getElementById('badge-error-rows').textContent = data.error_count + ' Errors';

		tbody.innerHTML = '';

		data.rows.forEach(r => {
			const tr = document.createElement('tr');
			if (!r.is_valid) {
				tr.classList.add('table-danger');
			}

			const statusBadge = r.is_valid 
				? '<span class="badge badge-success text-xs">Valid</span>' 
				: `<span class="badge badge-danger text-xs" title="${r.errors.join(', ')}">Error</span>`;

			tr.innerHTML = `
				<td class="text-xs text-muted font-weight-bold">${r.line}</td>
				<td>${statusBadge}</td>
				<td class="text-xs font-weight-bold">${r.date}</td>
				<td class="text-xs font-weight-bold">${r.account}</td>
				<td class="text-xs">${r.sub_account}</td>
				<td class="text-xs"><span class="badge badge-light border text-xs">${r.category}</span></td>
				<td class="text-xs font-weight-bold ${r.type == 0 ? 'text-success' : 'text-danger'}">${r.type_label}</td>
				<td class="text-xs font-weight-black text-right ${r.type == 0 ? 'text-success' : 'text-danger'}">${r.amount_formatted}</td>
				<td class="text-xs text-truncate" style="max-width: 140px;" title="${r.description}">${r.description || '-'}</td>
			`;
			tbody.appendChild(tr);
		});

		uploadCard.classList.add('d-none');
		previewCard.classList.remove('d-none');
	}

	// Cancel Preview
	const btnCancelPreview = document.getElementById('btn-cancel-preview');
	if (btnCancelPreview) {
		btnCancelPreview.addEventListener('click', function () {
			document.getElementById('import-preview-card').classList.add('d-none');
			document.getElementById('import-upload-card').classList.remove('d-none');
		});
	}

	// 4. Commit Import
	const btnCommit = document.getElementById('btn-commit-import');
	if (btnCommit) {
		btnCommit.addEventListener('click', function () {
			const validRows = parsedTransactions.filter(r => r.is_valid);
			if (validRows.length === 0) {
				if (window.Swal) {
					Swal.fire({
						icon: 'warning',
						title: 'No Valid Rows',
						text: 'All rows contain validation errors. Please check your CSV.'
					});
				} else {
					alert('No valid rows to import.');
				}
				return;
			}

			const autoCreate = document.getElementById('auto_create_missing').checked;

			btnCommit.disabled = true;
			btnCommit.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Importing...';

			fetch('process.php?action=process_import', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({
					transactions: validRows,
					auto_create_missing: autoCreate
				})
			})
			.then(res => res.json())
			.then(res => {
				btnCommit.disabled = false;
				btnCommit.innerHTML = '<i class="fas fa-check mr-1.5"></i> Confirm & Import Transactions';

				if (res.status) {
					document.getElementById('import-preview-card').classList.add('d-none');
					const resultCard = document.getElementById('import-result-card');
					resultCard.classList.remove('d-none');
					document.getElementById('import-result-desc').innerHTML = res.message;

					if (typeof showLottieSuccessAlert === 'function') {
						showLottieSuccessAlert('Import Successful', res.message);
					} else if (window.Swal) {
						Swal.fire({
							icon: 'success',
							title: 'Success!',
							text: res.message
						});
					}
				} else {
					if (window.Swal) {
						Swal.fire({
							icon: 'error',
							title: 'Import Failed',
							text: res.message || 'Error processing import.'
						});
					} else {
						alert(res.message || 'Error processing import.');
					}
				}
			})
			.catch(err => {
				btnCommit.disabled = false;
				btnCommit.innerHTML = '<i class="fas fa-check mr-1.5"></i> Confirm & Import Transactions';
				console.error(err);
				alert('An error occurred during import.');
			});
		});
	}

	// Import Another button
	const btnImportAnother = document.getElementById('btn-import-another');
	if (btnImportAnother) {
		btnImportAnother.addEventListener('click', function () {
			document.getElementById('import-result-card').classList.add('d-none');
			document.getElementById('import-upload-card').classList.remove('d-none');
			fileInput.value = '';
			currentSelectedFile = null;
			fileInfoBadge.classList.add('d-none');
			btnParse.setAttribute('disabled', 'disabled');
		});
	}
});
</script>
