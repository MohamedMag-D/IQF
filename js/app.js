/**
 * Container Loading Report - Main JavaScript
 * Uses jQuery for DOM manipulation, AJAX, and validation
 */

// Global variables
let allReports = [];
let currentSort = { field: 'created_at', direction: 'desc' };
let photoBoxCounter = 8; // Start after predefined boxes (0-7)
let photoFiles = {}; // Store files by index

// Predefined photo titles for dynamically added boxes
const additionalPhotoTitles = [
    'Product Label',
];

$(document).ready(function() {
    // Initialize
    loadReports();
    initDatePickers();
    initBatchTable();
    initPhotoUpload();
    initFormSubmission();
    initSearch();
    initSorting();
});

function initDatePickers() {
    // Main date picker
    flatpickr('.date-picker', {
        dateFormat: 'd / m / Y',
        allowInput: true,
        altInput: false,
        clickOpens: true,
        disableMobile: true,
        onChange: function(selectedDates, dateStr, instance) {
            if (selectedDates.length > 0) {
                instance.element.classList.remove('is-invalid');
            }
        }
    });
    
    // Initialize batch date pickers
    initBatchDatePickers();
}
    /**
     * Initialize Flatpickr Date Pickers with DD/MM/YYYY format
     */
    function initDatePickers() {
        // Main date picker
        flatpickr('.date-picker', {
            dateFormat: 'd / m / Y',
            allowInput: true,
            altInput: false,
            clickOpens: true,
            disableMobile: true,
            onChange: function(selectedDates, dateStr, instance) {
                // Validate date on change
                if (selectedDates.length > 0) {
                    instance.element.classList.remove('is-invalid');
                }
            }
        });
        
        // Initialize batch date pickers
        initBatchDatePickers();
    }

/**
 * Initialize date pickers for batch table rows
 */
function initBatchDatePickers() {
    flatpickr('.batch-date-picker:not(.flatpickr-input)', {
        dateFormat: 'd / m / Y',
        allowInput: true,
        altInput: false,
        clickOpens: true,
        disableMobile: true
    });
}

/**
 * Format date for display (DD / MM / YYYY)
 */
function formatDateForDisplay(date) {
    const d = new Date(date);
    const day = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const year = d.getFullYear();
    return `${day} / ${month} / ${year}`;
}

/**
 * Parse date from DD / MM / YYYY to YYYY-MM-DD for MySQL
 */
function parseDateForMySQL(dateStr) {
    if (!dateStr) return null;
    
    // Remove spaces and split
    const parts = dateStr.replace(/\s/g, '').split('/');
    if (parts.length !== 3) return null;
    
    const day = parts[0].padStart(2, '0');
    const month = parts[1].padStart(2, '0');
    const year = parts[2];
    
    // Validate
    const testDate = new Date(`${year}-${month}-${day}`);
    if (isNaN(testDate.getTime())) return null;
    
    return `${year}-${month}-${day}`;
}

/**
 * Parse date from YYYY-MM-DD to DD / MM / YYYY for display
 */
function parseDateForDisplay(dateStr) {
    if (!dateStr) return '';
    
    const parts = dateStr.split('-');
    if (parts.length !== 3) return dateStr;
    
    return `${parts[2]} / ${parts[1]} / ${parts[0]}`;
}

/**
 * Initialize Batch Table Row Management
 */
function initBatchTable() {
    let rowCount = 1;
    
    // Add new row
    $('#addBatchRow').on('click', function() {
        rowCount++;
        const newRow = `
            <tr>
                <td>${$('#batchTableBody tr').length + 1}</td>
                <td><input type="text" class="form-control form-control-sm" name="batch_code[]"></td>
                <td><input type="text" class="form-control form-control-sm date-picker" name="batch_prd[]""></td>
                <td><input type="text" class="form-control form-control-sm date-picker" name="batch_bbd[]""></td>
                <td><input type="number" class="form-control form-control-sm" name="batch_qty[]"></td>
                <td><button type="button" class="btn btn-danger btn-sm remove-batch"><i class="bi bi-trash"></i></button></td>
            </tr>
        `;
        $('#batchTableBody').append(newRow);
        
        // Initialize date pickers for new row
        initBatchDatePickers();
    });
    
    // Remove row
    $(document).on('click', '.remove-batch', function() {
        if ($('#batchTableBody tr').length > 1) {
            $(this).closest('tr').remove();
            renumberBatchRows();
        } else {
            showToast('Warning', 'At least one batch row is required.', 'warning');
        }
    });
}

/**
 * Renumber batch table rows after deletion
 */
function renumberBatchRows() {
    $('#batchTableBody tr').each(function(index) {
        $(this).find('td:first').text(index + 1);
    });
}

/**
 * Initialize Photo Upload with Fixed Grid
 */
function initPhotoUpload() {
    // Handle photo input change
    $(document).on('change', '.photo-input', function(e) {
        const input = this;
        const index = $(this).data('index');
        const box = $(this).closest('.photo-box');
        const file = input.files[0];
        
        if (!file) return;
        
        // Validate file type
        const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!validTypes.includes(file.type)) {
            showToast('Error', 'Invalid file type. Please upload JPG, PNG, or WEBP images.', 'danger');
            input.value = '';
            return;
        }
        
        // Validate file size (10MB max)
        const maxSize = 10 * 1024 * 1024;
        if (file.size > maxSize) {
            showToast('Error', 'File size exceeds 10MB limit.', 'danger');
            input.value = '';
            return;
        }
        
        // Store file
        photoFiles[index] = {
            file: file,
            title: box.data('title')
        };
        
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            box.find('.photo-preview-img').attr('src', e.target.result).show();
            box.find('.photo-placeholder').hide();
            box.find('.btn-remove-photo').show();
            box.addClass('has-photo');
        };
        reader.readAsDataURL(file);
    });
    
    // Click on photo box to trigger upload
    $(document).on('click', '.photo-upload-area', function(e) {
        if (!$(e.target).hasClass('btn-remove-photo') && !$(e.target).closest('.btn-remove-photo').length) {
            $(this).find('.photo-input').click();
        }
    });
    
    // Remove photo
    $(document).on('click', '.btn-remove-photo', function(e) {
        e.stopPropagation();
        const box = $(this).closest('.photo-box');
        const index = box.data('index');
        
        // Clear file
        delete photoFiles[index];
        box.find('.photo-input').val('');
        box.find('.photo-preview-img').attr('src', '').hide();
        box.find('.photo-placeholder').show();
        $(this).hide();
        box.removeClass('has-photo');
    });
    
    // Add photo box button
    $('#addPhotoBox').on('click', function() {
        const newIndex = photoBoxCounter++;
        const titleIndex = (newIndex - 8) % additionalPhotoTitles.length;
        const title = additionalPhotoTitles[titleIndex] || `Additional Photo ${newIndex - 7}`;
        
        const newBox = `
            <div class="photo-box" data-index="${newIndex}" data-title="${title}">
                <div class="photo-upload-area">
                    <input type="file" class="photo-input" accept=".jpg,.jpeg,.png,.webp" data-index="${newIndex}">
                    <div class="photo-placeholder">
                        <i class="bi bi-camera-fill"></i>
                        <span>Click to upload</span>
                    </div>
                    <img class="photo-preview-img" src="" alt="">
                    <button type="button" class="btn-remove-photo" title="Remove photo">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                <div class="photo-title">${title}</div>
            </div>
        `;
        
        $('#photoGrid').append(newBox);
    });
    
    // Reset form handler
    $('#resetFormBtn').on('click', function() {
        setTimeout(function() {
            resetPhotoGrid();
        }, 10);
    });
}

/**
 * Reset photo grid to initial state
 */
function resetPhotoGrid() {
    // Clear all photo files
    photoFiles = {};
    
    // Reset predefined boxes
    $('.photo-box').each(function() {
        $(this).find('.photo-input').val('');
        $(this).find('.photo-preview-img').attr('src', '').hide();
        $(this).find('.photo-placeholder').show();
        $(this).find('.btn-remove-photo').hide();
        $(this).removeClass('has-photo');
    });
    
    // Remove dynamically added boxes
    $('.photo-box').each(function() {
        const index = $(this).data('index');
        if (index >= 8) {
            $(this).remove();
        }
    });
    
    photoBoxCounter = 8;
}

/**
 * Get photo data for form submission
 */
function getPhotoData() {
    const files = [];
    const titles = [];
    
    Object.keys(photoFiles).forEach(function(key) {
        if (photoFiles[key] && photoFiles[key].file) {
            files.push(photoFiles[key].file);
            titles.push(photoFiles[key].title);
        }
    });
    
    return { files, titles };
}

/**
 * Initialize Form Submission
 */
function initFormSubmission() {
    $('#containerForm').on('submit', function(e) {
        e.preventDefault();
        
        // Validate form
        if (!validateForm()) {
            return false;
        }
        
        // Create FormData
        const formData = new FormData();
        
        // Add text fields with date conversion
        formData.append('client', $('#client').val());
        formData.append('shipping_date', parseDateForMySQL($('#shipping_date').val()));
        formData.append('pol', $('#pol').val());
        formData.append('pod', $('#pod').val());
        formData.append('cleaning', $('#cleaning').val());
        formData.append('temperature', $('#temperature').val());
        formData.append('cntr_number', $('#cntr_number').val());
        formData.append('seal_number', $('#seal_number').val());
        formData.append('data_logger', $('#data_logger').val());
        formData.append('product', $('#product').val());
        formData.append('packing', $('#packing').val());
        formData.append('po_number', $('#po_number').val());
        formData.append('lot_number', $('#lot_number').val());
        formData.append('net_weight', $('#net_weight').val());
        formData.append('qty', $('#qty').val());
        formData.append('brand', $('#brand').val());
        formData.append('notes', $('#notes').val());
        
        // Add photos with titles
        const photoData = getPhotoData();
        photoData.files.forEach((file, index) => {
            formData.append('photos[]', file);
            formData.append('photo_titles[]', photoData.titles[index] || '');
        });
        
        // Collect batch data as JSON with date conversion
        const batchData = [];
        $('#batchTableBody tr').each(function() {
            const code = $(this).find('input[name="batch_code[]"]').val();
            const prd = parseDateForMySQL($(this).find('input[name="batch_prd[]"]').val());
            const bbd = parseDateForMySQL($(this).find('input[name="batch_bbd[]"]').val());
            const qty = $(this).find('input[name="batch_qty[]"]').val();
            
            if (code || prd || bbd || qty) {
                batchData.push({ code, prd, bbd, qty });
            }
        });
        formData.append('batch_data', JSON.stringify(batchData));
        
        // Show loading
        showLoading(true);
        
        // Submit via AJAX
        $.ajax({
            url: 'api/save_report.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                showLoading(false);
                if (response.success) {
                    showToast('Success', 'Report saved successfully!', 'success');
                    $('#containerForm')[0].reset();
                    resetPhotoGrid();
                    resetBatchTable();
                    
                    loadReports();
                } else {
                    showToast('Error', response.message || 'Failed to save report.', 'danger');
                }
            },
            error: function(xhr, status, error) {
                showLoading(false);
                showToast('Error', 'Server error. Please try again.', 'danger');
                console.error('AJAX Error:', error);
            }
        });
    });
}

/**
 * Reset batch table to initial state
 */
function resetBatchTable() {
    $('#batchTableBody').html(`
        <tr>
            <td>1</td>
            <td><input type="text" class="form-control form-control-sm" name="batch_code[]"></td>
            <td><input type="text" class="form-control form-control-sm" name="batch_prd[]"></td>
            <td><input type="text" class="form-control form-control-sm" name="batch_bbd[]"></td>
            <td><input type="number" class="form-control form-control-sm" name="batch_qty[]"></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-batch"><i class="bi bi-trash"></i></button></td>
        </tr>
    `);
    initBatchDatePickers();
}

/**
 * Validate Form
 */
function validateForm() {
    let isValid = true;
    const requiredFields = ['client', 'shipping_date', 'pol', 'pod', 'temperature', 'cntr_number', 'product', 'net_weight', 'qty'];
    
    requiredFields.forEach(function(fieldId) {
        const field = $('#' + fieldId);
        const value = field.val();
        
        if (!value || value.trim() === '') {
            field.addClass('is-invalid');
            isValid = false;
        } else {
            field.removeClass('is-invalid');
        }
    });
    
    // Validate date format
    const shippingDate = parseDateForMySQL($('#shipping_date').val());
    if (!shippingDate) {
        $('#shipping_date').addClass('is-invalid');
        isValid = false;
    }
    
    // Validate numeric fields
    const netWeight = parseFloat($('#net_weight').val());
    if (isNaN(netWeight) || netWeight <= 0) {
        $('#net_weight').addClass('is-invalid');
        isValid = false;
    }
    
    const qty = parseInt($('#qty').val());
    if (isNaN(qty) || qty <= 0) {
        $('#qty').addClass('is-invalid');
        isValid = false;
    }
    
    if (!isValid) {
        showToast('Validation Error', 'Please fill in all required fields correctly.', 'warning');
    }
    
    return isValid;
}

/**
 * Load Reports List
 */
function loadReports() {
    $.ajax({
        url: 'api/get_reports.php',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                allReports = response.data;
                renderReportsTable(allReports);
            } else {
                console.error('Failed to load reports:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading reports:', error);
        }
    });
}

/**
 * Initialize Search
 */
function initSearch() {
    $('#searchReports').on('input', function() {
        const query = $(this).val().toLowerCase().trim();
        
        if (!query) {
            renderReportsTable(allReports);
            return;
        }
        
        const filtered = allReports.filter(function(report) {
            return (
                (report.client && report.client.toLowerCase().includes(query)) ||
                (report.cntr_number && report.cntr_number.toLowerCase().includes(query)) ||
                (report.product && report.product.toLowerCase().includes(query)) ||
                (report.po_number && report.po_number.toLowerCase().includes(query)) ||
                (report.temperature && report.temperature.toLowerCase().includes(query)) ||
                (report.shipping_date && report.shipping_date.includes(query))
            );
        });
        
        renderReportsTable(filtered);
    });
}

/**
 * Initialize Sorting
 */
function initSorting() {
    $(document).on('click', '.sortable', function() {
        const field = $(this).data('sort');
        
        // Toggle direction
        if (currentSort.field === field) {
            currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
        } else {
            currentSort.field = field;
            currentSort.direction = 'asc';
        }
        
        // Update UI
        $('.sortable').removeClass('sort-asc sort-desc');
        $(this).addClass('sort-' + currentSort.direction);
        
        // Sort and render
        sortAndRenderReports();
    });
}

/**
 * Sort and render reports
 */
function sortAndRenderReports() {
    const query = $('#searchReports').val().toLowerCase().trim();
    let reports = query ? allReports.filter(r => 
        (r.client && r.client.toLowerCase().includes(query)) ||
        (r.cntr_number && r.cntr_number.toLowerCase().includes(query)) ||
        (r.product && r.product.toLowerCase().includes(query)) ||
        (r.po_number && r.po_number.toLowerCase().includes(query))
    ) : [...allReports];
    
    reports.sort((a, b) => {
        let aVal = a[currentSort.field] || '';
        let bVal = b[currentSort.field] || '';
        
        // Handle numeric sorting for id
        if (currentSort.field === 'id') {
            aVal = parseInt(aVal) || 0;
            bVal = parseInt(bVal) || 0;
        }
        
        if (aVal < bVal) return currentSort.direction === 'asc' ? -1 : 1;
        if (aVal > bVal) return currentSort.direction === 'asc' ? 1 : -1;
        return 0;
    });
    
    renderReportsTable(reports);
}

/**
 * Render Reports Table
 */
function renderReportsTable(reports) {
    const tbody = $('#reportsTableBody');
    tbody.empty();
    
    if (reports.length === 0) {
        tbody.html('<tr><td colspan="6" class="text-center text-muted py-4">No reports found. Submit a form to create your first report.</td></tr>');
        return;
    }
    
    reports.forEach(function(report) {
        const displayDate = parseDateForDisplay(report.shipping_date);
        
        const row = `
            <tr>
                <td>${escapeHtml(report.client)}</td>
                <td>${escapeHtml(report.cntr_number)}</td>
                <td>${escapeHtml(report.product)}</td>
                <td>${escapeHtml(report.po_number || '-')}</td>
                <td>${displayDate}</td>
                <td>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-primary btn-sm" onclick="viewReport(${report.id})" title="View">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button type="button" class="btn btn-success btn-sm" onclick="exportPDF(${report.id})" title="Export PDF">
                            <i class="bi bi-file-pdf"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteReport(${report.id})" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
}


/**
 * View Report Details
 */
function viewReport(id) {
    window.open('view_report.php?id=' + id, '_blank');
}

/**
 * Print Report
 */
function printReport(id) {
    window.open('view_report.php?id=' + id + '&print=1', '_blank');
}

/**
 * Export Report to PDF
 */
function exportPDF(id) {
    showLoading(true);
    window.location.href = 'api/export_pdf.php?id=' + id;
    setTimeout(function() {
        showLoading(false);
    }, 2000);
}

/**
 * Delete Report
 */
function deleteReport(id) {
    if (!confirm('Are you sure you want to delete this report? This action cannot be undone.')) {
        return;
    }
    
    showLoading(true);
    
    $.ajax({
        url: 'api/delete_reports.php',
        type: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function(response) {
            showLoading(false);
            if (response.success) {
                showToast('Success', 'Report deleted successfully.', 'success');
                loadReports();
            } else {
                showToast('Error', response.message || 'Failed to delete report.', 'danger');
            }
        },
        error: function(xhr, status, error) {
            showLoading(false);
            showToast('Error', 'Server error. Please try again.', 'danger');
        }
    });
}

/**
 * Refresh Reports Button
 */
$('#refreshReports').on('click', function() {
    $('#searchReports').val('');
    loadReports();
    showToast('Info', 'Reports list refreshed.', 'info');
});

/**
 * Show Toast Notification
 */
function showToast(title, message, type) {
    const toast = $('#notificationToast');
    const toastTitle = $('#toastTitle');
    const toastMessage = $('#toastMessage');
    
    // Set content
    toastTitle.text(title);
    toastMessage.text(message);
    
    // Set color based on type
    toast.removeClass('bg-success bg-danger bg-warning bg-info');
    if (type === 'success') {
        toast.addClass('bg-success text-white');
    } else if (type === 'danger') {
        toast.addClass('bg-danger text-white');
    } else if (type === 'warning') {
        toast.addClass('bg-warning');
    } else {
        toast.addClass('bg-info text-white');
    }
    
    // Show toast
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
}

/**
 * Show/Hide Loading Overlay
 */
function showLoading(show) {
    if (show) {
        $('#loadingOverlay').removeClass('d-none');
    } else {
        $('#loadingOverlay').addClass('d-none');
    }
}

/**
 * Escape HTML to prevent XSS
 */
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

