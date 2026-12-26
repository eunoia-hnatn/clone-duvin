// DUVIN GOOGLE SHEETS 1-WAY SYNC SCRIPT (Duvin_v1 - 19 cot)
// Huong dan: Ctrl+A xoa sach Code.gs cu -> Dan toan bo file nay -> Ctrl+S -> F5 lai Google Sheet -> Menu "Duvin Sync"

var DUVIN_CONFIG = {
  EXPECTED_HEADERS: [
    'Mã sản phẩm',
    'Tên sản phẩm',
    'Niên vụ',
    'Loại rượu',
    'Giống nho',
    'Xuất xứ',
    'Nhà sản xuất',
    'Nồng độ (% ABV)',
    'Đẳng cấp',
    'Giới thiệu tổng quan',
    'Tasting notes: Màu sắc',
    'Tasting notes: Mùi hương',
    'Tasting notes: Hương vị',
    'Tasting notes: Hậu vị',
    'Thông tin chi tiết sản phẩm',
    'Bảo quản & Cách thưởng thức',
    'Sản phẩm dành cho ai?',
    'Ảnh chính',
    'Thứ tự hiển thị'
  ],
  READ_CHUNK_SIZE: 50,        // Đọc mỗi lượt 50 dòng từ Google Sheet
  MAX_PAYLOAD_BYTES: 1800000, // Tối đa ~1.8MB mỗi HTTP POST (an toàn cho Shared Hosting)
  MAX_IMAGES_PER_REQ: 8,      // Tối đa 8 ảnh Base64 mới trong 1 request
  SAFE_RUNTIME_MS: 270000     // 4.5 phút -> lưu cursor & hẹn Trigger chạy tiếp trước ngưỡng 6 phút
};

/**
 * Tự động tạo menu "Duvin Sync" khi mở Google Sheet.
 */
function onOpen() {
  SpreadsheetApp.getUi()
    .createMenu('Duvin Sync')
    .addItem('Đồng bộ toàn bộ sản phẩm', 'syncAllRows')
    .addItem('Đồng bộ các dòng đang chọn', 'syncSelectedRows')
    .addSeparator()
    .addItem('Sắp xếp & đánh lại Thứ tự (1..N)', 'normalizeDisplayOrder')
    .addItem('Xóa bộ nhớ đệm ảnh (Gửi lại toàn bộ ảnh)', 'clearImageHashCache')
    .addItem('Cài đặt đường dẫn & mã kết nối', 'configureSettings')
    .addToUi();
}

/**
 * Tự động điền Thứ tự hiển thị (max + 1) khi nhập dòng mới hoặc dán nhiều dòng ở cột A/B.
 */
function onEdit(e) {
  if (!e || !e.range) return;
  var sheet = e.range.getSheet();
  if (!sheet || sheet.getName() === 'Sync Error Log') return;

  var startCol = e.range.getColumn();
  var endCol = startCol + e.range.getNumColumns() - 1;
  if (startCol > 2 || endCol < 1) return;

  var startRow = Math.max(2, e.range.getRow());
  var endRow = e.range.getLastRow();
  if (endRow < 2) return;

  if (sheet.getLastColumn() < DUVIN_CONFIG.EXPECTED_HEADERS.length) return;
  if (!validateHeadersClient_(getSheetHeaders_(sheet)).valid) return;

  var lastRow = Math.max(sheet.getLastRow(), endRow);
  var orderRange = sheet.getRange(2, 19, lastRow - 1, 1);
  var orderDisplay = orderRange.getDisplayValues();
  var maxOrder = 0;
  for (var i = 0; i < orderDisplay.length; i++) {
    var val = String(orderDisplay[i][0] || '').trim();
    if (/^\d+$/.test(val)) {
      var num = Number(val);
      if (num > maxOrder) maxOrder = num;
    }
  }

  var abValues = sheet.getRange(startRow, 1, endRow - startRow + 1, 2).getDisplayValues();
  var targetOrderRange = sheet.getRange(startRow, 19, endRow - startRow + 1, 1);
  var targetOrders = targetOrderRange.getDisplayValues();
  var updated = false;

  for (var r = 0; r < abValues.length; r++) {
    var sku = String(abValues[r][0] || '').trim();
    var name = String(abValues[r][1] || '').trim();
    var curOrder = String(targetOrders[r][0] || '').trim();
    if ((sku !== '' || name !== '') && curOrder === '') {
      maxOrder += 1;
      targetOrders[r][0] = maxOrder;
      updated = true;
    }
  }

  if (updated) {
    targetOrderRange.setValues(targetOrders);
  }
}

/**
 * Dọn dòng trống giữa bảng, kiểm tra lỗi định dạng Thứ tự hiển thị, sắp xếp tăng dần và đánh lại 1..N.
 */
function normalizeDisplayOrder() {
  var ui = SpreadsheetApp.getUi();
  var ss = SpreadsheetApp.getActiveSpreadsheet();
  var sheet = resolveDataSheet_(ss);
  if (!validateHeadersClient_(getSheetHeaders_(sheet)).valid) {
    ui.alert('Không tìm thấy trang tính dữ liệu chuẩn 19 cột.');
    return;
  }

  var lastRow = sheet.getLastRow();
  if (lastRow < 2) {
    ui.alert('Bảng tính chưa có dòng dữ liệu sản phẩm nào.');
    return;
  }

  var colCount = DUVIN_CONFIG.EXPECTED_HEADERS.length;
  var dataRange = sheet.getRange(2, 1, lastRow - 1, colCount);
  var displayRows = dataRange.getDisplayValues();
  var rawRows = dataRange.getValues();
  var blankRowNums = [];
  var invalidRows = [];

  dataRange.setBackground(null);

  for (var i = 0; i < displayRows.length; i++) {
    var rowNum = i + 2;
    var row = displayRows[i];
    var hasCellImage = rawRows[i][17] && typeof rawRows[i][17].getContentUrl === 'function';
    var isBlankRow = !hasCellImage;
    if (isBlankRow) {
      for (var c = 0; c < colCount; c++) {
        if (String(row[c] || '').trim() !== '') {
          isBlankRow = false;
          break;
        }
      }
    }
    if (isBlankRow) {
      blankRowNums.push(rowNum);
      continue;
    }

    var orderStr = String(row[18] || '').trim();
    if (orderStr !== '' && (!/^\d+$/.test(orderStr) || Number(orderStr) <= 0)) {
      invalidRows.push({ row: rowNum, value: orderStr });
    }
  }

  if (invalidRows.length > 0) {
    var lines = ['Không thể sắp xếp vì có dòng nhập sai định dạng Thứ tự hiển thị (chỉ nhận số nguyên dương 1, 2, 3...):'];
    for (var k = 0; k < invalidRows.length; k++) {
      sheet.getRange(invalidRows[k].row, 1, 1, colCount).setBackground('#FDE8E8');
      if (k < 10) {
        lines.push('  - Dòng ' + invalidRows[k].row + ': "' + invalidRows[k].value + '"');
      }
    }
    if (invalidRows.length > 10) {
      lines.push('  ... và ' + (invalidRows.length - 10) + ' dòng khác (đã tô đỏ trên bảng tính).');
    }
    lines.push('\nVui lòng sửa lại các dòng được tô đỏ rồi chạy lại.');
    ui.alert(lines.join('\n'));
    return;
  }

  // Xóa các dòng trống xen giữa từ dưới lên trên để không lệch chỉ số dòng
  for (var b = blankRowNums.length - 1; b >= 0; b--) {
    sheet.deleteRow(blankRowNums[b]);
  }

  var newLastRow = sheet.getLastRow();
  if (newLastRow < 2) {
    ui.alert('Đã dọn ' + blankRowNums.length + ' dòng trống. Bảng tính hiện chưa có sản phẩm nào.');
    return;
  }

  var dataCount = newLastRow - 1;
  var orderRange = sheet.getRange(2, 19, dataCount, 1);
  var orders = orderRange.getDisplayValues();
  var needsTempFill = false;
  var tempBase = 999999;

  for (var idx = 0; idx < orders.length; idx++) {
    var rawOrd = String(orders[idx][0] || '').trim();
    if (rawOrd === '') {
      orders[idx][0] = tempBase + idx;
      needsTempFill = true;
    } else {
      orders[idx][0] = Number(rawOrd);
    }
  }
  if (needsTempFill) {
    orderRange.setValues(orders);
  }

  // Sắp xếp toàn bộ vùng dữ liệu theo cột 19 (giữ nguyên 100% ảnh trong ô)
  sheet.getRange(2, 1, dataCount, colCount).sort([{ column: 19, ascending: true }]);

  // Đánh lại dãy số liền mạch 1..N
  var sequential = [];
  for (var s = 1; s <= dataCount; s++) {
    sequential.push([s]);
  }
  sheet.getRange(2, 19, dataCount, 1).setValues(sequential);

  ui.alert(
    'Đã chuẩn hóa xong Thứ tự hiển thị (1..' + dataCount + ').' +
    (blankRowNums.length > 0 ? '\n- Đã dọn ' + blankRowNums.length + ' dòng trống.' : '') +
    '\n\nLưu ý: Hãy chạy "Đồng bộ toàn bộ sản phẩm" để cập nhật thứ tự mới lên website.'
  );
}

/**
 * Hộp thoại cấu hình đường dẫn đồng bộ và mã bảo mật.
 */
function configureSettings() {
  var ui = SpreadsheetApp.getUi();
  var props = PropertiesService.getScriptProperties();

  var currentUrl = props.getProperty('DUVIN_API_URL') || 'https://duvin.gt.tc/api/admin/sheet-sync';
  var urlRes = ui.prompt(
    'Cài đặt đường dẫn đồng bộ Duvin',
    'Nhập đường dẫn đồng bộ (hiện tại: ' + currentUrl + '):',
    ui.ButtonSet.OK_CANCEL
  );
  if (urlRes.getSelectedButton() !== ui.Button.OK) return;
  var newUrl = (urlRes.getResponseText() || '').trim() || currentUrl;

  var keyRes = ui.prompt(
    'Cài đặt mã kết nối bảo mật',
    'Nhập mã kết nối trùng với cấu hình trên máy chủ:',
    ui.ButtonSet.OK_CANCEL
  );
  if (keyRes.getSelectedButton() !== ui.Button.OK) return;
  var newKey = (keyRes.getResponseText() || '').trim();

  props.setProperty('DUVIN_API_URL', newUrl);
  if (newKey !== '') {
    props.setProperty('DUVIN_SECRET_KEY', newKey);
  }

  ui.alert('Đã lưu cấu hình thành công.\nĐường dẫn: ' + newUrl);
}

/**
 * Xóa toàn bộ hash ảnh đã lưu để ép gửi lại toàn bộ ảnh trong lần đồng bộ kế tiếp.
 */
function clearImageHashCache() {
  var props = PropertiesService.getScriptProperties();
  var all = props.getProperties();
  var removed = 0;
  for (var k in all) {
    if (k.indexOf('IMG_HASH_') === 0) {
      props.deleteProperty(k);
      removed++;
    }
  }
  SpreadsheetApp.getUi().alert('Đã xóa cache của ' + removed + ' ảnh sản phẩm.');
}

/**
 * Đồng bộ toàn bộ dữ liệu sản phẩm từ dòng 2 đến dòng cuối cùng.
 */
function syncAllRows() {
  var ui = SpreadsheetApp.getUi();
  var ss = SpreadsheetApp.getActiveSpreadsheet();
  var sheet = resolveDataSheet_(ss);
  var lastRow = sheet.getLastRow();
  if (lastRow < 2) {
    ui.alert('Bảng tính chưa có dòng dữ liệu sản phẩm nào (từ dòng 2).');
    return;
  }

  var headers = getSheetHeaders_(sheet);
  var check = validateHeadersClient_(headers);
  if (!check.valid) {
    ui.alert('Lỗi cấu trúc bảng (VR-01):\n' + check.message);
    return;
  }

  var confirm = ui.alert(
    'Xác nhận đồng bộ toàn bộ sản phẩm',
    'Hệ thống sẽ đồng bộ toàn bộ dòng dữ liệu trên tab "' + sheet.getName() + '" và tự động ẩn trên website các sản phẩm không còn trong bảng tính.\n\nBạn có muốn tiếp tục?',
    ui.ButtonSet.YES_NO
  );
  if (confirm !== ui.Button.YES) {
    return;
  }

  sheet.getRange(2, 1, lastRow - 1, DUVIN_CONFIG.EXPECTED_HEADERS.length).setBackground(null);

  var batchId = 'gas_' + Utilities.formatDate(new Date(), 'GMT+7', 'yyyyMMdd_HHmmss');
  clearContinuationState_();

  runSyncLoop_(sheet, headers, 2, lastRow, batchId, {
    total_rows: 0,
    success_rows: 0,
    error_rows: 0,
    inserted: 0,
    updated: 0,
    deactivated: 0,
    errors: [],
    warnings: [],
    seen_skus: {},
    seen_display_orders: {},
    sheet_skus: [],
    is_full_sync: true
  });
}

/**
 * Chỉ đồng bộ các dòng đang được bôi đen trên Google Sheet.
 */
function syncSelectedRows() {
  var sheet = SpreadsheetApp.getActiveSpreadsheet().getActiveSheet();
  if (sheet.getName() === 'Sync Error Log') {
    SpreadsheetApp.getUi().alert('Bạn đang đứng ở tab "Sync Error Log". Vui lòng chuyển sang tab dữ liệu sản phẩm để bôi đen dòng cần đồng bộ.');
    return;
  }
  var range = sheet.getActiveRange();
  if (!range) {
    SpreadsheetApp.getUi().alert('Vui lòng bôi đen ít nhất 1 dòng sản phẩm (từ dòng 2 trở đi).');
    return;
  }

  var startRow = Math.max(2, range.getRow());
  var endRow = range.getLastRow();
  if (endRow < 2) {
    SpreadsheetApp.getUi().alert('Không thể đồng bộ dòng tiêu đề (dòng 1). Hãy chọn từ dòng 2.');
    return;
  }

  var headers = getSheetHeaders_(sheet);
  var check = validateHeadersClient_(headers);
  if (!check.valid) {
    SpreadsheetApp.getUi().alert('Lỗi cấu trúc bảng (VR-01):\n' + check.message);
    return;
  }

  sheet.getRange(startRow, 1, endRow - startRow + 1, DUVIN_CONFIG.EXPECTED_HEADERS.length).setBackground(null);

  var batchId = 'gas_sel_' + Utilities.formatDate(new Date(), 'GMT+7', 'yyyyMMdd_HHmmss');
  runSyncLoop_(sheet, headers, startRow, endRow, batchId, {
    total_rows: 0,
    success_rows: 0,
    error_rows: 0,
    inserted: 0,
    updated: 0,
    deactivated: 0,
    errors: [],
    warnings: [],
    seen_skus: {},
    seen_display_orders: {},
    sheet_skus: [],
    is_full_sync: false
  });
}

/**
 * Hàm được Trigger tự động gọi khi đồng bộ danh sách lớn (1.000 SP có ảnh) vượt quá 4.5 phút.
 */
function continueSyncFromTrigger_() {
  var props = PropertiesService.getScriptProperties();
  var stateRaw = props.getProperty('SYNC_CONT_STATE');
  if (!stateRaw) return;

  var state = JSON.parse(stateRaw);
  var ss = SpreadsheetApp.getActiveSpreadsheet();
  var sheet = ss.getSheetByName(state.sheet_name) || ss.getActiveSheet();
  var headers = getSheetHeaders_(sheet);

  runSyncLoop_(
    sheet,
    headers,
    state.next_row,
    state.end_row,
    state.batch_id,
    state.stats
  );
}

/**
 * Vòng lặp đọc lô 50 dòng -> tách mini-batch <= 1.8MB -> gửi POST về API.
 */
function runSyncLoop_(sheet, headers, startRow, endRow, batchId, stats) {
  var startTime = Date.now();
  var props = PropertiesService.getScriptProperties();
  var apiUrl = (props.getProperty('DUVIN_API_URL') || 'https://duvin.gt.tc/api/admin/sheet-sync').trim();
  var secretKey = (props.getProperty('DUVIN_SECRET_KEY') || '').trim();

  if (!secretKey) {
    SpreadsheetApp.getUi().alert('Chưa cấu hình mã kết nối bảo mật.\nVào menu "Duvin Sync -> Cài đặt đường dẫn & mã kết nối" để thiết lập.');
    return;
  }

  var cursor = startRow;
  while (cursor <= endRow) {
    // Kiểm tra thời gian chạy để tránh chạm giới hạn 6 phút của Google
    if (Date.now() - startTime >= DUVIN_CONFIG.SAFE_RUNTIME_MS) {
      saveContinuationAndSchedule_(sheet.getName(), cursor, endRow, batchId, stats);
      SpreadsheetApp.getActiveSpreadsheet().toast(
        'Đã xử lý tới dòng ' + (cursor - 1) + '/' + endRow + '. Hệ thống sẽ tự chạy tiếp sau 10 giây.',
        'Duvin Sync (Đang chạy nền)',
        10
      );
      return;
    }

    var numRows = Math.min(DUVIN_CONFIG.READ_CHUNK_SIZE, endRow - cursor + 1);
    var batchRows = readSheetChunkWithImages_(sheet, cursor, numRows, props);

    if (batchRows.length > 0) {
      batchRows = filterDuplicateSkusInRun_(batchRows, stats);
    }

    if (batchRows.length > 0) {
      sendChunkedRequests_(apiUrl, secretKey, headers, batchRows, batchId, stats);
    }

    SpreadsheetApp.getActiveSpreadsheet().toast(
      'Đã đồng bộ tới dòng ' + (cursor + numRows - 1) + '/' + endRow + '...',
      'Duvin Sync',
      4
    );

    cursor += numRows;
  }

  if (stats.is_full_sync && Array.isArray(stats.sheet_skus) && stats.sheet_skus.length > 0) {
    reconcileMissingSkus_(apiUrl, secretKey, headers, stats.sheet_skus, batchId, stats);
  }

  clearContinuationState_();
  highlightErrorRows_(sheet, stats);
  writeErrorLogSheet_(stats, batchId);
  showFinalReport_(batchId, stats);
}

/**
 * Đọc 1 lô dòng từ Sheet kèm trích xuất ảnh cột 18 (index 17 - Ảnh chính) sang Base64.
 */
function readSheetChunkWithImages_(sheet, startRow, numRows, props) {
  var range = sheet.getRange(startRow, 1, numRows, DUVIN_CONFIG.EXPECTED_HEADERS.length);
  var values = range.getValues();
  var displayValues = range.getDisplayValues();
  var formulas = range.getFormulas();
  var rows = [];

  for (var i = 0; i < values.length; i++) {
    var rowVals = values[i];
    var rowDisplay = displayValues[i];
    var rowFormulas = formulas[i];
    var rowNumber = startRow + i;

    var sku = String(rowDisplay[0] || '').trim().toUpperCase();
    var name = String(rowDisplay[1] || '').trim();
    if (sku === '' && name === '') {
      continue; // Bỏ qua dòng trống hoàn toàn
    }

    var rawImageCell = rowVals[17];
    var formulaImageCell = rowFormulas[17];
    var imageResult = extractImageBase64_(rawImageCell, formulaImageCell, sku, props);

    var cleanCells = [];
    for (var c = 0; c < DUVIN_CONFIG.EXPECTED_HEADERS.length; c++) {
      if (c === 17) {
        cleanCells.push(imageResult.label);
      } else {
        cleanCells.push(rowDisplay[c] !== null && rowDisplay[c] !== undefined ? String(rowDisplay[c]).trim() : '');
      }
    }

    rows.push({
      row_number: rowNumber,
      cells: cleanCells,
      image_base64: imageResult.base64,
      image_hash: imageResult.hash,
      _sourceUrl: imageResult.sourceUrl || ''
    });
  }

  return rows;
}

/**
 * Chặn trùng Mã sản phẩm (VR-04) và trùng Thứ tự hiển thị (VR-14) xuyên suốt nhiều lượt gửi trong cùng 1 phiên đồng bộ.
 */
function filterDuplicateSkusInRun_(rows, stats) {
  stats.seen_skus = stats.seen_skus || {};
  stats.seen_display_orders = stats.seen_display_orders || {};
  stats.sheet_skus = stats.sheet_skus || [];
  var validRows = [];
  for (var i = 0; i < rows.length; i++) {
    var r = rows[i];
    var sku = String((r.cells && r.cells[0]) || '').trim().toUpperCase();
    var displayOrder = String((r.cells && r.cells[18]) || '').trim();
    if (sku !== '' && stats.seen_skus[sku]) {
      stats.total_rows += 1;
      stats.error_rows += 1;
      stats.errors.push({
        row: r.row_number,
        sku: sku,
        code: 'VR-04',
        message: 'Dòng ' + r.row_number + ' (' + sku + '): Trùng Mã sản phẩm với dòng ' + stats.seen_skus[sku] + ' trong cùng phiên đồng bộ.'
      });
      continue;
    }
    if (displayOrder !== '' && /^\d+$/.test(displayOrder) && Number(displayOrder) > 0) {
      var orderKey = String(Number(displayOrder));
      if (stats.seen_display_orders[orderKey]) {
        stats.total_rows += 1;
        stats.error_rows += 1;
        stats.errors.push({
          row: r.row_number,
          sku: sku,
          code: 'VR-14',
          message: 'Dòng ' + r.row_number + ' (' + sku + '): Trùng Thứ tự hiển thị ' + orderKey + ' với dòng ' + stats.seen_display_orders[orderKey] + '.'
        });
        if (sku !== '') {
          stats.sheet_skus.push(sku);
        }
        continue;
      }
      stats.seen_display_orders[orderKey] = r.row_number;
    }
    if (sku !== '') {
      stats.seen_skus[sku] = r.row_number;
      stats.sheet_skus.push(sku);
    }
    validRows.push(r);
  }
  return validRows;
}

/**
 * Đối chiếu cuối phiên (chỉ khi Đồng bộ toàn bộ): ẩn các SKU đã bị xóa khỏi Google Sheet.
 */
function reconcileMissingSkus_(apiUrl, secretKey, headers, activeSkus, batchId, stats) {
  var payload = {
    batch_id: batchId + '_reconcile',
    triggered_by: 'google_apps_script',
    headers: headers,
    rows: [],
    reconcile_active_skus: activeSkus
  };
  var res = UrlFetchApp.fetch(apiUrl, {
    method: 'post',
    contentType: 'application/json',
    headers: { 'X-Gateway-Key': secretKey, 'Accept': 'application/json' },
    payload: JSON.stringify(payload),
    muteHttpExceptions: true
  });
  try {
    var data = JSON.parse(res.getContentText());
    stats.deactivated = (stats.deactivated || 0) + Number(data.deactivated || 0);
  } catch (e) {}
}

/**
 * Tô màu đỏ nhạt cho các dòng bị lỗi trên trang tính dữ liệu để dễ nhận biết.
 */
function highlightErrorRows_(sheet, stats) {
  if (!sheet || !stats.errors || stats.errors.length === 0) return;
  var colCount = DUVIN_CONFIG.EXPECTED_HEADERS.length;
  var seenRows = {};
  for (var i = 0; i < stats.errors.length; i++) {
    var rowNum = Number(stats.errors[i].row || 0);
    if (rowNum >= 2 && !seenRows[rowNum]) {
      seenRows[rowNum] = true;
      sheet.getRange(rowNum, 1, 1, colCount).setBackground('#FDE8E8');
    }
  }
}

/**
 * Làm mới tab "Sync Error Log" và ghi toàn bộ lỗi của phiên đồng bộ hiện tại.
 */
function writeErrorLogSheet_(stats, batchId) {
  var ss = SpreadsheetApp.getActiveSpreadsheet();
  var logSheet = ss.getSheetByName('Sync Error Log');
  if (!stats.errors || stats.errors.length === 0) {
    if (logSheet && logSheet.getLastRow() > 1) {
      logSheet.getRange(2, 1, logSheet.getLastRow() - 1, 6).clearContent();
    }
    return;
  }
  if (!logSheet) {
    logSheet = ss.insertSheet('Sync Error Log');
    logSheet.appendRow(['Thời gian', 'Mã phiên', 'Dòng', 'Mã sản phẩm', 'Mã lỗi', 'Chi tiết lỗi']);
  } else if (logSheet.getLastRow() > 1) {
    logSheet.getRange(2, 1, logSheet.getLastRow() - 1, 6).clearContent();
  }
  var nowStr = Utilities.formatDate(new Date(), 'GMT+7', 'yyyy-MM-dd HH:mm:ss');
  var rowsToAppend = stats.errors.map(function(err) {
    return [
      nowStr,
      batchId,
      err.row || '',
      err.sku || '',
      err.code || '',
      err.message || JSON.stringify(err)
    ];
  });
  logSheet.getRange(2, 1, rowsToAppend.length, 6).setValues(rowsToAppend);
}

/**
 * Trích xuất ảnh trong ô (CellImage / =IMAGE("url") / URL trực tiếp) sang Base64 + kiểm tra MD5 hash.
 */
function extractImageBase64_(cellValue, cellFormula, sku, props) {
  try {
    var imageUrl = null;

    // 1. Ảnh chèn trực tiếp trong ô (Insert -> Image -> Insert image in cell)
    if (cellValue && typeof cellValue.getContentUrl === 'function') {
      imageUrl = cellValue.getContentUrl();
    }

    // 2. Công thức =IMAGE("https://...")
    if (!imageUrl && cellFormula) {
      var m = cellFormula.match(/=IMAGE\s*\(\s*["']([^"']+)["']/i);
      if (m && m[1]) {
        imageUrl = m[1];
      }
    }

    // 3. Dán trực tiếp URL http(s) vào ô
    if (!imageUrl && typeof cellValue === 'string' && /^https?:\/\/.+/i.test(cellValue.trim())) {
      imageUrl = cellValue.trim();
    }

    if (!imageUrl) {
      return { base64: '', hash: '', label: '' };
    }

    var response = UrlFetchApp.fetch(imageUrl, { muteHttpExceptions: true });
    if (response.getResponseCode() !== 200) {
      return { base64: '', hash: '', label: '[Fetch Error ' + response.getResponseCode() + ']' };
    }

    var blob = response.getBlob();
    var bytes = blob.getBytes();
    var hashBytes = Utilities.computeDigest(Utilities.DigestAlgorithm.MD5, bytes);
    var hashHex = hashBytes.map(function(b) {
      var v = (b < 0 ? b + 256 : b).toString(16);
      return v.length === 1 ? '0' + v : v;
    }).join('');

    // Nếu ảnh của SKU này không thay đổi so với lần sync trước -> bỏ qua gửi lại Base64
    if (sku && props.getProperty('IMG_HASH_' + sku) === hashHex) {
      return { base64: '', hash: hashHex, label: '[Unchanged Image]', sourceUrl: imageUrl };
    }

    var mime = blob.getContentType() || 'image/png';
    var b64 = 'data:' + mime + ';base64,' + Utilities.base64Encode(bytes);
    return { base64: b64, hash: hashHex, label: '[CellImage]' };
  } catch (err) {
    return { base64: '', hash: '', label: '[Image Error: ' + err.message + ']' };
  }
}

/**
 * Tự động cắt thành các mini-batch <= 1.8MB hoặc <= 8 ảnh rồi gửi POST tuần tự về API.
 */
function sendChunkedRequests_(apiUrl, secretKey, headers, rows, batchId, stats) {
  var props = PropertiesService.getScriptProperties();
  var currentBatch = [];
  var currentBytes = 0;
  var currentImages = 0;

  for (var i = 0; i < rows.length; i++) {
    var r = rows[i];
    var rowSize = JSON.stringify(r).length;
    var hasImg = r.image_base64 && r.image_base64.length > 0;

    if (
      currentBatch.length > 0 &&
      (currentBytes + rowSize > DUVIN_CONFIG.MAX_PAYLOAD_BYTES ||
       (hasImg && currentImages >= DUVIN_CONFIG.MAX_IMAGES_PER_REQ))
    ) {
      flushMiniBatch_(apiUrl, secretKey, headers, currentBatch, batchId, stats, props);
      currentBatch = [];
      currentBytes = 0;
      currentImages = 0;
    }

    currentBatch.push(r);
    currentBytes += rowSize;
    if (hasImg) currentImages++;
  }

  if (currentBatch.length > 0) {
    flushMiniBatch_(apiUrl, secretKey, headers, currentBatch, batchId, stats, props);
  }
}

/**
 * Gửi 1 HTTP POST request về POST /api/admin/sheet-sync và cộng dồn kết quả.
 */
function flushMiniBatch_(apiUrl, secretKey, headers, batchRows, batchId, stats, props, isRetry) {
  var cleanBatch = batchRows.map(function(r) {
    return {
      row_number: r.row_number,
      cells: r.cells,
      image_base64: r.image_base64,
      image_hash: r.image_hash
    };
  });
  var payload = {
    batch_id: batchId,
    triggered_by: 'google_apps_script',
    headers: headers,
    rows: cleanBatch
  };

  var res = UrlFetchApp.fetch(apiUrl, {
    method: 'post',
    contentType: 'application/json',
    headers: {
      'X-Gateway-Key': secretKey,
      'Accept': 'application/json'
    },
    payload: JSON.stringify(payload),
    muteHttpExceptions: true
  });

  var code = res.getResponseCode();
  var text = res.getContentText();
  var data = null;
  try {
    data = JSON.parse(text);
  } catch (e) {
    throw new Error('Máy chủ trả về phản hồi không hợp lệ (mã ' + code + '): ' + text.substring(0, 200));
  }

  if (code === 401) {
    throw new Error('Sai mã kết nối bảo mật. Vui lòng kiểm tra lại trong mục Cài đặt.');
  }

  // Tự động gửi lại ảnh nếu sản phẩm mới trên máy chủ chưa có ảnh do bộ nhớ đệm ảnh cũ
  var retryRows = [];
  var remainingErrors = [];
  if (!isRetry && Array.isArray(data.errors) && data.errors.length > 0) {
    var rowBySku = {};
    batchRows.forEach(function(r) {
      var s = String((r.cells && r.cells[0]) || '').trim().toUpperCase();
      if (s) rowBySku[s] = r;
    });
    data.errors.forEach(function(err) {
      var errSku = String((err && err.sku) || '').trim().toUpperCase();
      var orig = rowBySku[errSku];
      if (err && err.code === 'VR-11' && orig && orig._sourceUrl) {
        props.deleteProperty('IMG_HASH_' + errSku);
        var fetched = fetchImageAsBase64ByUrl_(orig._sourceUrl);
        if (fetched.base64) {
          orig.image_base64 = fetched.base64;
          orig.image_hash = fetched.hash;
          orig.cells[17] = '[CellImage]';
          orig._sourceUrl = '';
          retryRows.push(orig);
          return;
        }
      }
      remainingErrors.push(err);
    });
  } else if (Array.isArray(data.errors)) {
    remainingErrors = data.errors;
  }

  stats.total_rows += Number(data.total_rows || batchRows.length) - retryRows.length;
  stats.success_rows += Number(data.success_rows || 0);
  stats.error_rows += remainingErrors.length;
  stats.inserted += Number(data.inserted || 0);
  stats.updated += Number(data.updated || 0);

  if (remainingErrors.length > 0) {
    stats.errors = stats.errors.concat(remainingErrors);
  }
  if (Array.isArray(data.warnings)) {
    stats.warnings = stats.warnings.concat(data.warnings);
  }

  // Lưu hash ảnh của các sản phẩm đã đồng bộ thành công để lần sau không gửi trùng
  var failedSkus = {};
  remainingErrors.forEach(function(err) {
    if (err && err.sku) failedSkus[String(err.sku).toUpperCase()] = true;
  });
  batchRows.forEach(function(r) {
    var sku = String((r.cells && r.cells[0]) || '').trim().toUpperCase();
    if (sku && r.image_base64 && r.image_hash && !failedSkus[sku]) {
      props.setProperty('IMG_HASH_' + sku, r.image_hash);
    }
  });

  if (retryRows.length > 0) {
    flushMiniBatch_(apiUrl, secretKey, headers, retryRows, batchId + '_img', stats, props, true);
  }
}

function fetchImageAsBase64ByUrl_(imageUrl) {
  try {
    var response = UrlFetchApp.fetch(imageUrl, { muteHttpExceptions: true });
    if (response.getResponseCode() !== 200) return { base64: '', hash: '' };
    var blob = response.getBlob();
    var bytes = blob.getBytes();
    var hashBytes = Utilities.computeDigest(Utilities.DigestAlgorithm.MD5, bytes);
    var hashHex = hashBytes.map(function(b) {
      var v = (b < 0 ? b + 256 : b).toString(16);
      return v.length === 1 ? '0' + v : v;
    }).join('');
    var mime = blob.getContentType() || 'image/png';
    return { base64: 'data:' + mime + ';base64,' + Utilities.base64Encode(bytes), hash: hashHex };
  } catch (e) {
    return { base64: '', hash: '' };
  }
}

function getSheetHeaders_(sheet) {
  return sheet.getRange(1, 1, 1, DUVIN_CONFIG.EXPECTED_HEADERS.length).getValues()[0].map(function(h) {
    return String(h || '').trim();
  });
}

function resolveDataSheet_(ss) {
  var active = ss.getActiveSheet();
  if (active && active.getName() !== 'Sync Error Log') {
    if (validateHeadersClient_(getSheetHeaders_(active)).valid) {
      return active;
    }
  }
  var sheets = ss.getSheets();
  for (var i = 0; i < sheets.length; i++) {
    var s = sheets[i];
    if (s.getName() === 'Sync Error Log') continue;
    if (validateHeadersClient_(getSheetHeaders_(s)).valid) {
      return s;
    }
  }
  return active;
}

function validateHeadersClient_(headers) {
  for (var i = 0; i < DUVIN_CONFIG.EXPECTED_HEADERS.length; i++) {
    var expected = DUVIN_CONFIG.EXPECTED_HEADERS[i];
    var actual = String(headers[i] || '').trim();
    if (actual.toLowerCase() !== expected.toLowerCase()) {
      return {
        valid: false,
        message: 'Cột thứ ' + (i + 1) + ' đang là "' + actual + '", yêu cầu phải là "' + expected + '".'
      };
    }
  }
  return { valid: true, message: 'OK' };
}

function saveContinuationAndSchedule_(sheetName, nextRow, endRow, batchId, stats) {
  var props = PropertiesService.getScriptProperties();
  props.setProperty('SYNC_CONT_STATE', JSON.stringify({
    sheet_name: sheetName,
    next_row: nextRow,
    end_row: endRow,
    batch_id: batchId,
    stats: stats
  }));

  deleteContinuationTriggers_();
  ScriptApp.newTrigger('continueSyncFromTrigger_')
    .timeBased()
    .after(10 * 1000)
    .create();
}

function clearContinuationState_() {
  PropertiesService.getScriptProperties().deleteProperty('SYNC_CONT_STATE');
  deleteContinuationTriggers_();
}

function deleteContinuationTriggers_() {
  var triggers = ScriptApp.getProjectTriggers();
  for (var i = 0; i < triggers.length; i++) {
    if (triggers[i].getHandlerFunction() === 'continueSyncFromTrigger_') {
      ScriptApp.deleteTrigger(triggers[i]);
    }
  }
}

function showFinalReport_(batchId, stats) {
  var lines = [
    'ĐỒNG BỘ HOÀN TẤT (Mã phiên: ' + batchId + ')',
    '----------------------------------------',
    '- Tổng số dòng xử lý: ' + stats.total_rows,
    '- Thành công: ' + stats.success_rows + ' (Thêm mới: ' + stats.inserted + ', Cập nhật: ' + stats.updated + (stats.deactivated ? ', Đã ẩn do xóa khỏi bảng tính: ' + stats.deactivated : '') + ')',
    '- Lỗi bỏ qua: ' + stats.error_rows + (stats.error_rows > 0 ? ' (đã tô đỏ dòng lỗi và ghi đầy đủ vào tab "Sync Error Log")' : ''),
    '- Cảnh báo: ' + stats.warnings.length
  ];

  if (stats.errors.length > 0) {
    lines.push('\nChi tiết lỗi (tối đa 10 dòng đầu):');
    stats.errors.slice(0, 10).forEach(function(e) {
      lines.push('  - ' + (e.message || JSON.stringify(e)));
    });
  }

  if (stats.warnings.length > 0) {
    lines.push('\nCảnh báo (tối đa 5 dòng đầu):');
    stats.warnings.slice(0, 5).forEach(function(w) {
      lines.push('  - ' + (w.message || JSON.stringify(w)));
    });
  }

  try {
    SpreadsheetApp.getUi().alert(lines.join('\n'));
  } catch (e) {
    // Khi chạy từ Trigger nền không có UI context -> hiển thị qua Toast
    SpreadsheetApp.getActiveSpreadsheet().toast(
      'Thành công: ' + stats.success_rows + '/' + stats.total_rows + ' (Lỗi: ' + stats.error_rows + ')',
      'Duvin Sync hoàn tất',
      15
    );
  }
}

