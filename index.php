<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IQF Container Loading Report</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Flatpickr Date Picker CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="report-header text-center mb-4">
            <h1 class="display-5 fw-bold text-primary">
                <i class="bi bi-box-seam me-2"></i>IQF Container Loading Report
            </h1>
            <p class="text-muted">Data Entry System</p>
        </div>

        <!-- Main Form -->
        <form id="containerForm" enctype="multipart/form-data">
            <!-- Section 1: Client Information -->
            <div class="card mb-4 section-card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Client Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="client" class="form-label">Client <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="client" name="client" required>
                        </div>
                        <div class="col-md-6">
                            <label for="shipping_date" class="form-label">Shipping Date <span class="text-danger">*</span></label>
                            <input type="text" class="form-control date-picker" id="shipping_date" name="shipping_date" placeholder="DD / MM / YYYY" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Port Information -->
            <div class="card mb-4 section-card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Port Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="col-md-4">
                                <label for="pol" class="form-label">POL (Port of Loading)<span class="text-danger">*</span></label>
                                <select class="form-select" id="pol" name="pol" required>
                                    <option value="">-- Select --</option>
                                    <option value="Alexandria, Egypt">Alexandria, Egypt</option>
                                    <option value="El Dekheila, Egypt">El Dekheila, Egypt</option>
                                    <option value="Damietta, Egypt">Damietta, Egypt</option>
                                    <option value="Port Said, Egypt">Port Said, Egypt</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="col-md-4">
                                <label for="pod" class="form-label">POD (Port of Discharge)<span class="text-danger">*</span></label>
                                <select class="form-select" id="pod" name="pod" required>
                                    <option value="">-- Select --</option>
                                    <option value="Shanghai - China">Shanghai, China</option>
                                    <option value="London Gateway, UK">London Gateway, UK</option>
                                    <option value="London, UK">London, UK</option>
                                    <option value="Felixstowe, UK">Felixstowe, UK</option>
                                    <option value="Chicago, US">Chicago, US</option>
                                    <option value="Miami, US">Miami, US</option>
                                    <option value="New York, US">New York, US</option>
                                    <option value="Norfolk, US">Norfolk, US</option>
                                    <option value="Houston, US">Houston, US</option>
                                    <option value="Nashville, US">Nashville, US</option>
                                    <option value="St. Louis, US">St. Louis, US</option>
                                    <option value="Philadelphia, US">Philadelphia, US</option>
                                    <option value="Newark, US">Newark, US</option>
                                    <option value="Oakland, US">Oakland, US</option>
                                    <option value="Long Beach, US">Long Beach, US</option>
                                    <option value="Seattle, US">Seattle, US</option>
                                    <option value="Los Angeles, US">Los Angeles, US</option>
                                    <option value="Charleston, US">Charleston, US</option>
                                    <option value="Jacksonville, US">Jacksonville, US</option>
                                    <option value="Baltimore, US">Baltimore, US</option>
                                    <option value="Savannah, US">Savannah, US</option>
                                    <option value="Hamburg, Germany">Hamburg, Germany</option>
                                    <option value="Gdynia, Poland">Gdynia, Poland</option>
                                    <option value="Barcelona, Spain">Barcelona, Spain</option>
                                    <option value="Rotterdam, Netherlands">Rotterdam, Netherlands</option>
                                    <option value="Rijeka, Croatia">Rijeka, Croatia</option>
                                    <option value="Puerto Barrios, Guatemala">Puerto Barrios, Guatemala</option>
                                    <option value="Montreal, Canada">Montreal, Canada</option>
                                    <option value="San Juan, Puerto Rico">San Juan, Puerto Rico</option>
                                </select>
                            </div>
                    </div>
                </div>
            </div>

            <!-- Section 3: Shipping Details -->
            <div class="card mb-4 section-card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-truck me-2"></i>Shipping Details</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="cleaning" class="form-label">Cleaning<span class="text-danger">*</span></label>
                            <select class="form-select" id="cleaning" name="cleaning">
                                <option value="">-- Select --</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="temperature" class="form-label">Temperature<span class="text-danger">*</span></label>
                            <select class="form-select" id="temperature" name="temperature" required>
                                <option value="">-- Select --</option>
                                <option value="Ambient">Ambient</option>
                                <option value="Frozen">Frozen</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="cntr_number" class="form-label">CNTR #<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="cntr_number" name="cntr_number" required>
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-4">
                            <label for="seal_number" class="form-label">Seal No.<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="seal_number" name="seal_number">
                        </div>
                        <div class="col-md-4">
                            <label for="data_logger" class="form-label">Data Logger ID<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="data_logger" name="data_logger">
                        </div>
                        <div class="col-md-4">
                            <label for="packing" class="form-label">Packing Type<span class="text-danger">*</span></label>
                            <select class="form-select" id="packing" name="packing" required>
                                <option value="">-- Select --</option>
                                <option value="Carton">Carton</option>
                                <option value="Carton/Pallet">Carton/Pallet</option>
                                <option value="Pails/Pallet">Pails/Pallet</option>
                                <option value="Drum/Pallet">Drum/Pallet</option>
                            </select>                        
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 4: Product Information -->
            <div class="card mb-4 section-card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-box me-2"></i>Product Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="product" class="form-label">Product <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="product" name="product" required>
                        </div>
                        <div class="col-md-4">
                            <label for="po_number" class="form-label">PO #<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="po_number" name="po_number">
                        </div>
                        <div class="col-md-4">
                         <div class="col-md-6">
                                <label for="net_weight" class="form-label">Net Weight<span class="text-danger">*</span></label>
                                <select class="form-select" id="net_weight" name="net_weight" required>
                                    <option value="">-- Select --</option>
                                    <option value="1 Kg">1 Kg</option>
                                    <option value="2 Kg">2 Kg</option>
                                    <option value="1.36*8 Packs">1.36 × 8 Packs</option>
                                    <option value="2.95 Kg * 6 Pail">2.95 Kg × 6 Pail</option>
                                    <option value="4.5 Kg">4.5 Kg</option>
                                    <option value="5 Kg">5 Kg</option>
                                    <option value="9 Kg">9 Kg</option>
                                    <option value="10 Kg">10 Kg</option>
                                    <option value="10.8 Kg">10.8 Kg</option>
                                    <option value="12 Kg">12 Kg</option>
                                    <option value="12.25 Kg">12.25 Kg</option>
                                    <option value="12.5 Kg">12.5 Kg</option>
                                    <option value="12.7 Kg">12.7 Kg</option>
                                    <option value="13 Kg">13 Kg</option>
                                    <option value="13.6 Kg">13.6 Kg</option>
                                    <option value="14.4 Kg">14.4 Kg</option>
                                    <option value="20 Kg">20 Kg</option>
                                    <option value="150 Kg">150 Kg</option>
                                    <option value="200 Kg">200 Kg</option>
                                    <option value="500 Kg">500 Kg</option>
                                    <option value="544 Kg">544 Kg</option>

                                </select>
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-4">
                            <label for="qty" class="form-label">QTY<span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="qty" name="qty" required>
                        </div>
                        <div class="col-md-4">
                            <label for="brand" class="form-label">Brand</label>
                            <input type="text" class="form-control" id="brand" name="brand">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 5: Batch/Can Code Details -->
            <div class="card mb-4 section-card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-list-ol me-2"></i>Lot Number Details</h5>
                    <button type="button" class="btn btn-light btn-sm" id="addBatchRow">
                        <i class="bi bi-plus-circle me-1"></i>Add Row
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="batchTable">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>Lot Number#</th>
                                    <th>PRD (Production Date)</th>
                                    <th>BBD (Best Before Date)</th>
                                    <th>QTY</th>
                                    <th style="width: 60px;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="batchTableBody">
                                <tr>
                                    <td>1</td>
                                    <td><input type="text" class="form-control form-control-sm" name="batch_code[]"></td>
                                    <td><input type="text" class="form-control form-control-sm date-picker" name="batch_prd[]"></td>
                                    <td><input type="text" class="form-control form-control-sm date-picker" name="batch_bbd[]"></td>
                                    <td><input type="number" class="form-control form-control-sm" name="batch_qty[]"></td>
                                    <td><button type="button" class="btn btn-danger btn-sm remove-batch"><i class="bi bi-trash"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Section 6: Photos -->
            <div class="card mb-4 section-card">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-camera me-2"></i>Photos Section</h5>
                    <button type="button" class="btn btn-light btn-sm" id="addPhotoBox">
                        <i class="bi bi-plus-circle me-1"></i>Add Photo Box
                    </button>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Click on each photo box to upload an image. Supported formats: JPG, PNG, WEBP (Max: 10MB each)
                    </p>
                    <div id="photoGrid" class="photo-grid">
                        <!-- Predefined Photo Boxes -->
                         <div class="photo-box" data-index="0" data-title="Container After Close">
                            <div class="photo-upload-area">
                                <input type="file" class="photo-input" accept=".jpg,.jpeg,.png,.webp" data-index="0">
                                <div class="photo-placeholder">
                                    <i class="bi bi-camera-fill"></i>
                                    <span>Click to upload</span>
                                </div>
                                <img class="photo-preview-img" src="" alt="">
                                <button type="button" class="btn-remove-photo" title="Remove photo">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                            <div class="photo-title">Container After Close</div>
                        </div>
                        <div class="photo-box" data-index="0" data-title="Container After Loading">
                            <div class="photo-upload-area">
                                <input type="file" class="photo-input" accept=".jpg,.jpeg,.png,.webp" data-index="1">
                                <div class="photo-placeholder">
                                    <i class="bi bi-camera-fill"></i>
                                    <span>Click to upload</span>
                                </div>
                                <img class="photo-preview-img" src="" alt="">
                                <button type="button" class="btn-remove-photo" title="Remove photo">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                            <div class="photo-title">Container After Loading</div>
                        </div>
                        <div class="photo-box" data-index="1" data-title="Container Before">
                            <div class="photo-upload-area">
                                <input type="file" class="photo-input" accept=".jpg,.jpeg,.png,.webp" data-index="2">
                                <div class="photo-placeholder">
                                    <i class="bi bi-camera-fill"></i>
                                    <span>Click to upload</span>
                                </div>
                                <img class="photo-preview-img" src="" alt="">
                                <button type="button" class="btn-remove-photo" title="Remove photo">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                            <div class="photo-title">Container Before</div>
                        </div>
                        <div class="photo-box" data-index="2" data-title="Product Label">
                            <div class="photo-upload-area">
                                <input type="file" class="photo-input" accept=".jpg,.jpeg,.png,.webp" data-index="3">
                                <div class="photo-placeholder">
                                    <i class="bi bi-camera-fill"></i>
                                    <span>Click to upload</span>
                                </div>
                                <img class="photo-preview-img" src="" alt="">
                                <button type="button" class="btn-remove-photo" title="Remove photo">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                            <div class="photo-title">Product Label</div>
                        </div>
                        <div class="photo-box" data-index="3" data-title="Seal Number">
                            <div class="photo-upload-area">
                                <input type="file" class="photo-input" accept=".jpg,.jpeg,.png,.webp" data-index="4">
                                <div class="photo-placeholder">
                                    <i class="bi bi-camera-fill"></i>
                                    <span>Click to upload</span>
                                </div>
                                <img class="photo-preview-img" src="" alt="">
                                <button type="button" class="btn-remove-photo" title="Remove photo">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                            <div class="photo-title">Seal No </div>
                        </div>
                        <div class="photo-box" data-index="4" data-title="Loading Order">
                            <div class="photo-upload-area">
                                <input type="file" class="photo-input" accept=".jpg,.jpeg,.png,.webp" data-index="5">
                                <div class="photo-placeholder">
                                    <i class="bi bi-camera-fill"></i>
                                    <span>Click to upload</span>
                                </div>
                                <img class="photo-preview-img" src="" alt="">
                                <button type="button" class="btn-remove-photo" title="Remove photo">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                            <div class="photo-title">Loading Order</div>
                        </div>
                        <div class="photo-box" data-index="0" data-title="Container Temperature">
                            <div class="photo-upload-area">
                                <input type="file" class="photo-input" accept=".jpg,.jpeg,.png,.webp" data-index="6">
                                <div class="photo-placeholder">
                                    <i class="bi bi-camera-fill"></i>
                                    <span>Click to upload</span>
                                </div>
                                <img class="photo-preview-img" src="" alt="">
                                <button type="button" class="btn-remove-photo" title="Remove photo">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                            <div class="photo-title">Container Temperature</div>
                        </div>
                        <div class="photo-box" data-index="0" data-title="Data Logger">
                            <div class="photo-upload-area">
                                <input type="file" class="photo-input" accept=".jpg,.jpeg,.png,.webp" data-index="7">
                                <div class="photo-placeholder">
                                    <i class="bi bi-camera-fill"></i>
                                    <span>Click to upload</span>
                                </div>
                                <img class="photo-preview-img" src="" alt="">
                                <button type="button" class="btn-remove-photo" title="Remove photo">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                            <div class="photo-title">Data Logger</div>
                        </div>
                        <div class="photo-box" data-index="5" data-title="Product">
                            <div class="photo-upload-area">
                                <input type="file" class="photo-input" accept=".jpg,.jpeg,.png,.webp" data-index="8">
                                <div class="photo-placeholder">
                                    <i class="bi bi-camera-fill"></i>
                                    <span>Click to upload</span>
                                </div>
                                <img class="photo-preview-img" src="" alt="">
                                <button type="button" class="btn-remove-photo" title="Remove photo">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                            <div class="photo-title">Product</div>
                        </div>
                        <div class="photo-box" data-index="6" data-title="Mid Stack">
                            <div class="photo-upload-area">
                                <input type="file" class="photo-input" accept=".jpg,.jpeg,.png,.webp" data-index="9">
                                <div class="photo-placeholder">
                                    <i class="bi bi-camera-fill"></i>
                                    <span>Click to upload</span>
                                </div>
                                <img class="photo-preview-img" src="" alt="">
                                <button type="button" class="btn-remove-photo" title="Remove photo">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                            <div class="photo-title">Mid Stack</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 7: Notes -->
            <div class="card mb-4 section-card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="bi bi-journal-text me-2"></i>Additional Notes</h5>
                </div>
                <div class="card-body">
                    <textarea class="form-control" id="notes" name="notes" rows="4" placeholder="Enter any additional notes here..."></textarea>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="d-flex justify-content-center gap-3 mb-5">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-save me-2"></i>Save Report
                </button>
                <button type="reset" class="btn btn-outline-secondary btn-lg" id="resetFormBtn">
                    <i class="bi bi-arrow-clockwise me-2"></i>Reset Form
                </button>
            </div>
        </form>

        <!-- Reports List -->
        <div class="card section-card">
            <div class="card-header bg-dark text-white">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0"><i class="bi bi-table me-2"></i>Saved Reports</h5>
                    <div class="d-flex gap-2 align-items-center flex-wrap">
                        <div class="input-group input-group-sm" style="width: 250px;">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" id="searchReports" placeholder="Search reports...">
                        </div>
                        <button type="button" class="btn btn-light btn-sm" id="refreshReports">
                            <i class="bi bi-arrow-clockwise me-1"></i>Refresh
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="reportsTable">
                        <thead>
                            <tr>
                                <th class="sortable" data-sort="client">Client Name <i class="bi bi-arrow-down-up"></i></th>
                                <th class="sortable" data-sort="cntr_number">Container Number <i class="bi bi-arrow-down-up"></i></th>
                                <th class="sortable" data-sort="product">Product <i class="bi bi-arrow-down-up"></i></th>
                                <th class="sortable" data-sort="po_number">PO Number <i class="bi bi-arrow-down-up"></i></th>
                                <th class="sortable" data-sort="shipping_date">Shipping Date <i class="bi bi-arrow-down-up"></i></th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="reportsTableBody">
                            <!-- Reports will be loaded here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="notificationToast" class="toast" role="alert">
            <div class="toast-header">
                <strong class="me-auto" id="toastTitle">Notification</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toastMessage"></div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="d-none">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
    <!-- Footer Info -->
    <footer class="footer">
        <div class="container text-center">
            Made by Mohamed Magdy&copy; <?php echo date('Y'); ?>
        </div>
    </footer>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Flatpickr Date Picker JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <!-- Custom JS -->
    <script src="js/app.js"></script>
</body>
</html>